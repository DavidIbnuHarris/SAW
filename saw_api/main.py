import os
from pathlib import Path
from typing import Dict, List, Any, Optional

import pymysql
from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware

app = FastAPI(title="SAW Calculation Microservice", version="2.1.0")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


# ----------------------------------------------------------------------
# KONFIGURASI DATABASE (dibaca dari .env Laravel di folder induk)
# ----------------------------------------------------------------------
def load_laravel_env() -> Dict[str, str]:
    env_file = Path(__file__).resolve().parent.parent / ".env"
    values: Dict[str, str] = {}
    if env_file.exists():
        for line in env_file.read_text(encoding="utf-8").splitlines():
            line = line.strip()
            if not line or line.startswith("#") or "=" not in line:
                continue
            key, _, val = line.partition("=")
            values[key.strip()] = val.strip().strip('"').strip("'")
    return values


_ENV = load_laravel_env()


def cfg(key: str, default: str = "") -> str:
    return os.getenv(key) or _ENV.get(key) or default


DB_HOST = cfg("DB_HOST", "127.0.0.1")
DB_PORT = int(cfg("DB_PORT", "3306"))
DB_NAME = cfg("DB_DATABASE", "sawdb")
DB_USER = cfg("DB_USERNAME", "root")
DB_PASS = cfg("DB_PASSWORD", "")

DB_PATH = f"mysql://{DB_HOST}:{DB_PORT}/{DB_NAME}"


class _Cursor:
    """Membuat cursor MySQL kompatibel dengan query gaya SQLite di bawah."""

    def __init__(self, cur):
        self._cur = cur

    def execute(self, sql, params=()):
        sql = sql.replace("?", "%s").replace("AS REAL", "AS DOUBLE")
        self._cur.execute(sql, params)
        return self

    def fetchone(self):
        return self._cur.fetchone()

    def fetchall(self):
        return self._cur.fetchall()


class _Connection:
    def __init__(self, conn):
        self._conn = conn

    def cursor(self):
        return _Cursor(self._conn.cursor())

    def close(self):
        self._conn.close()


def get_db_connection() -> _Connection:
    try:
        conn = pymysql.connect(
            host=DB_HOST,
            port=DB_PORT,
            user=DB_USER,
            password=DB_PASS,
            database=DB_NAME,
            cursorclass=pymysql.cursors.DictCursor,
            charset="utf8mb4",
        )
    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=f"Gagal konek MySQL ({DB_PATH}): {e}",
        )
    return _Connection(conn)


# ----------------------------------------------------------------------
# PERHITUNGAN SAW
# ----------------------------------------------------------------------
def compute_saw_payload(
    conn: _Connection,
    respondent_id: Optional[int] = None,
) -> Dict[str, Any]:
    cursor = conn.cursor()

    criteria_rows = cursor.execute(
        "SELECT id, code, name FROM criteria ORDER BY id ASC"
    ).fetchall()
    provider_rows = cursor.execute(
        "SELECT id, code, name FROM providers ORDER BY id ASC"
    ).fetchall()

    criteria = [dict(r) for r in criteria_rows]
    providers = [dict(r) for r in provider_rows]

    if not criteria or not providers:
        return {
            "has_data": False,
            "mode": "individual" if respondent_id is not None else "aggregate",
            "db_path": str(DB_PATH),
            "criteria_count": len(criteria),
            "providers_count": len(providers),
            "message": "Data master kriteria atau alternatif belum tersedia.",
        }

    # ------------------------------------------------------------------
    # MODE INDIVIDUAL: Khusus 1 responden (respondent_id)
    # ------------------------------------------------------------------
    if respondent_id is not None:
        resp_row = cursor.execute(
            """
            SELECT id, name, identifier, program_study, semester, current_provider, source, created_at
            FROM respondents
            WHERE id = ?
            """,
            (respondent_id,),
        ).fetchone()

        if resp_row is None:
            raise HTTPException(
                status_code=404,
                detail=f"Responden dengan ID {respondent_id} tidak ditemukan di {DB_PATH}.",
            )

        respondent_info = dict(resp_row)

        # Tahap 3: Bobot W dari jawaban kepentingan responden ini
        imp_rows = cursor.execute(
            """
            SELECT criterion_id, value
            FROM importance_answers
            WHERE respondent_id = ?
            """,
            (respondent_id,),
        ).fetchall()

        raw_importance: Dict[int, float] = {c["id"]: 0.0 for c in criteria}
        for r in imp_rows:
            cid = int(r["criterion_id"])
            if cid in raw_importance and r["value"] is not None:
                val = float(r["value"])
                raw_importance[cid] = val if val > 0 else 0.0

        imp_total = sum(raw_importance.values())
        weights: Dict[int, float] = {}
        if imp_total > 0:
            for c in criteria:
                cid = c["id"]
                weights[cid] = raw_importance[cid] / imp_total
        else:
            equal_w = 1.0 / len(criteria)
            for c in criteria:
                weights[c["id"]] = equal_w

        # Tahap 4: Matriks Keputusan X dari jawaban penilaian responden ini
        rate_rows = cursor.execute(
            """
            SELECT provider_id, criterion_id, value
            FROM rating_answers
            WHERE respondent_id = ?
            """,
            (respondent_id,),
        ).fetchall()

        rating_lookup: Dict[tuple, float] = {}
        for r in rate_rows:
            val = float(r["value"]) if r["value"] is not None else 0.0
            rating_lookup[(int(r["provider_id"]), int(r["criterion_id"]))] = val if val > 0 else 0.0

        x_matrix: Dict[int, Dict[int, float]] = {}
        for p in providers:
            pid = p["id"]
            x_matrix[pid] = {}
            for c in criteria:
                cid = c["id"]
                x_matrix[pid][cid] = rating_lookup.get((pid, cid), 0.0)

        respondent_count_for_text = 1
        respondent_payload = respondent_info

    # ------------------------------------------------------------------
    # MODE AGREGAT: Rata-rata seluruh responden di database
    # ------------------------------------------------------------------
    else:
        total_respondents = cursor.execute(
            "SELECT COUNT(*) AS cnt FROM respondents"
        ).fetchone()["cnt"]

        if total_respondents == 0:
            return {
                "has_data": False,
                "mode": "aggregate",
                "total_respondents": 0,
                "message": "Belum ada data responden di database.",
            }

        raw_importance = {}
        imp_total = 0.0
        for c in criteria:
            cid = c["id"]
            row = cursor.execute(
                """
                SELECT AVG(CAST(value AS REAL)) AS avg_val
                FROM importance_answers
                WHERE criterion_id = ? AND value IS NOT NULL AND value > 0
                """,
                (cid,),
            ).fetchone()
            avg_val = float(row["avg_val"]) if row["avg_val"] is not None else 0.0
            raw_importance[cid] = avg_val
            imp_total += avg_val

        weights = {}
        if imp_total > 0:
            for c in criteria:
                cid = c["id"]
                weights[cid] = raw_importance[cid] / imp_total
        else:
            equal_w = 1.0 / len(criteria)
            for c in criteria:
                weights[c["id"]] = equal_w

        x_matrix = {}
        for p in providers:
            pid = p["id"]
            x_matrix[pid] = {}
            for c in criteria:
                cid = c["id"]
                row = cursor.execute(
                    """
                    SELECT AVG(CAST(value AS REAL)) AS avg_val
                    FROM rating_answers
                    WHERE provider_id = ? AND criterion_id = ? AND value IS NOT NULL AND value > 0
                    """,
                    (pid, cid),
                ).fetchone()
                avg_val = float(row["avg_val"]) if row["avg_val"] is not None else 0.0
                x_matrix[pid][cid] = avg_val

        respondent_count_for_text = total_respondents
        respondent_payload = None

    # ------------------------------------------------------------------
    # TAHAP 5: Normalisasi Matriks (R) - Semua Kriteria BENEFIT
    # ------------------------------------------------------------------
    max_c: Dict[int, float] = {}
    for c in criteria:
        cid = c["id"]
        col_vals = [x_matrix[p["id"]][cid] for p in providers]
        max_c[cid] = max(col_vals) if col_vals else 0.0

    r_matrix: Dict[int, Dict[int, float]] = {}
    for p in providers:
        pid = p["id"]
        r_matrix[pid] = {}
        for c in criteria:
            cid = c["id"]
            max_val = max_c[cid]
            r_matrix[pid][cid] = (x_matrix[pid][cid] / max_val) if max_val > 0 else 0.0

    # ------------------------------------------------------------------
    # TAHAP 6 & 7: Nilai Preferensi (V_i) & Perangkingan Descending
    # ------------------------------------------------------------------
    v_scores: Dict[int, float] = {}
    for p in providers:
        pid = p["id"]
        v_scores[pid] = sum(
            r_matrix[pid][c["id"]] * weights[c["id"]] for c in criteria
        )

    sorted_providers = sorted(
        providers,
        key=lambda item: v_scores[item["id"]],
        reverse=True,
    )

    ranking: List[Dict[str, Any]] = []
    for idx, p in enumerate(sorted_providers, start=1):
        pid = p["id"]
        ranking.append({
            "rank": idx,
            "provider_id": pid,
            "code": p["code"],
            "name": p["name"],
            "score": v_scores[pid],
        })

    recommended = ranking[0] if ranking else None
    conclusion = ""
    if recommended:
        if respondent_id is not None:
            conclusion = (
                f"{recommended['name']} direkomendasikan berdasarkan jawaban "
                f"{respondent_payload['name']} dengan nilai {recommended['score']:.4f}."
            )
        else:
            conclusion = (
                f"{recommended['name']} direkomendasikan berdasarkan persepsi "
                f"{respondent_count_for_text} mahasiswa dengan nilai {recommended['score']:.4f}."
            )

    return {
        "has_data": True,
        "mode": "individual" if respondent_id is not None else "aggregate",
        "respondent": respondent_payload,
        "total_respondents": respondent_count_for_text,
        "criteria": criteria,
        "providers": providers,
        "w_raw": {str(k): v for k, v in raw_importance.items()},
        "w_total": imp_total,
        "weights": {str(k): v for k, v in weights.items()},
        "x_matrix": {
            str(pid): {str(cid): val for cid, val in cols.items()}
            for pid, cols in x_matrix.items()
        },
        "max_c": {str(k): v for k, v in max_c.items()},
        "r_matrix": {
            str(pid): {str(cid): val for cid, val in cols.items()}
            for pid, cols in r_matrix.items()
        },
        "v_scores": {str(k): v for k, v in v_scores.items()},
        "ranking": ranking,
        "recommended": recommended,
        "conclusion": conclusion,
    }


# ----------------------------------------------------------------------
# ENDPOINT
# ----------------------------------------------------------------------
@app.get("/")
def health_check() -> Dict[str, str]:
    return {"status": "ok", "service": "SAW Calculation Microservice", "db_path": str(DB_PATH)}


@app.get("/api/saw/calculate")
def calculate_aggregate() -> Dict[str, Any]:
    conn = get_db_connection()
    try:
        return compute_saw_payload(conn, respondent_id=None)
    finally:
        conn.close()


@app.get("/api/saw/calculate/respondent/{respondent_id}")
def calculate_for_respondent(respondent_id: int) -> Dict[str, Any]:
    conn = get_db_connection()
    try:
        return compute_saw_payload(conn, respondent_id=respondent_id)
    finally:
        conn.close()