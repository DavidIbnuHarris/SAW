<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuesioner Pemilihan Provider Seluler (Metode SAW)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .step-panel { display: none; }
        .step-panel.active { display: block; animation: fadeUp .3s ease; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased bg-pink-50 min-h-screen pb-16">

@php
    $totalSteps = 3 + $providers->count();
    $totalQuestions = $criteria->count() + ($providers->count() * $criteria->count());
    $importanceLabels = [1 => 'Tidak Penting', 2 => 'Kurang Penting', 3 => 'Cukup Penting', 4 => 'Penting', 5 => 'Sangat Penting'];
    $ratingLabels = [1 => 'Sangat Buruk', 2 => 'Buruk', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik'];
    $stepTitles = array_merge(['Identitas', 'Kriteria'], $providers->pluck('name')->all(), ['Tinjau']);
@endphp

<div class="max-w-3xl mx-auto pt-6 sm:pt-10 px-4 sm:px-6">

    <!-- HEADER -->
    <header class="rounded-2xl bg-pink-700 text-white shadow-lg p-6 sm:p-8 border-b-4 border-pink-900">
        <p class="text-xs font-semibold tracking-[0.2em] uppercase text-pink-200">Penelitian Sistem Pendukung Keputusan</p>
        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold leading-tight">
            Kuesioner Pemilihan Provider Seluler
        </h1>
        <p class="mt-3 text-sm sm:text-base text-pink-100 leading-relaxed">
            Kuesioner ini mengukur preferensi dan penilaian pengguna terhadap provider seluler. Jawablah seluruh pernyataan sesuai pengalaman Anda. Rekomendasi provider ditampilkan setelah kuesioner dikirim, dihitung dengan metode Simple Additive Weighting (SAW).
        </p>
        <p class="mt-4 pt-4 border-t border-pink-500 text-xs sm:text-sm text-pink-200">
            Estimasi pengisian 5 menit &nbsp;|&nbsp; {{ $totalQuestions }} pernyataan &nbsp;|&nbsp; Data hanya digunakan untuk keperluan penelitian
        </p>
    </header>

    <!-- ERROR -->
    @if ($errors->any())
        <div class="mt-5 bg-white border-l-4 border-red-600 text-red-700 px-4 py-3 rounded-lg shadow-sm">
            <strong class="font-bold">Data belum valid. Periksa isian berikut:</strong>
            <ul class="list-disc list-inside text-sm mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="mt-5 bg-white border-l-4 border-red-600 text-red-700 px-4 py-3 rounded-lg shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- PROGRESS (sticky) -->
    <div class="sticky top-0 z-20 mt-5 -mx-4 sm:mx-0 px-4 sm:px-0 py-3 bg-pink-50/95 backdrop-blur">
        <div class="bg-white rounded-xl shadow-sm border border-pink-100 p-4">
            <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-gray-700">
                <span id="stepLabel">Langkah 1 dari {{ $totalSteps }}</span>
                <span><span id="answeredCount">0</span> dari {{ $totalQuestions }} pernyataan terjawab</span>
            </div>
            <div class="mt-2 h-2 w-full bg-pink-100 rounded-full overflow-hidden">
                <div id="progressBar" class="h-full w-0 bg-pink-600 rounded-full transition-all duration-300"></div>
            </div>
            <div class="mt-3 flex gap-1.5" id="stepper">
                @foreach ($stepTitles as $s => $title)
                    <div class="flex-1 min-w-0" data-seg="{{ $s }}">
                        <div data-seg-bar class="h-1 rounded bg-pink-100 transition"></div>
                        <p data-seg-text class="mt-1.5 text-[11px] font-semibold text-gray-400 truncate transition">
                            {{ str_pad($s + 1, 2, '0', STR_PAD_LEFT) }}<span class="hidden sm:inline"> {{ $title }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <form action="{{ route('questionnaire.store') }}" method="POST" id="wizardForm" class="mt-2" novalidate
          data-total-steps="{{ $totalSteps }}">
        @csrf

        <!-- LANGKAH 1: IDENTITAS -->
        <section class="step-panel active bg-white rounded-2xl shadow-sm border border-pink-100 p-6 sm:p-8 space-y-6" data-step="0">
            <div class="border-b border-pink-100 pb-4">
                <h2 class="text-xl font-extrabold text-gray-900">Identitas Responden</h2>
                <p class="text-sm text-gray-600 mt-1">Nama wajib diisi. Kolom lainnya bersifat opsional.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-gray-800 mb-1">
                        Nama Lengkap / Inisial <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full border-gray-300 focus:border-pink-600 focus:ring-pink-600 rounded-lg shadow-sm py-3"
                           placeholder="Contoh: Budi Santoso">
                    <p class="hidden text-xs text-red-600 mt-1" data-error-for="name">Nama wajib diisi.</p>
                </div>

                <div>
                    <label for="identifier" class="block text-sm font-semibold text-gray-800 mb-1">NIM / Identitas <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <input type="text" name="identifier" id="identifier" value="{{ old('identifier') }}"
                           class="w-full border-gray-300 focus:border-pink-600 focus:ring-pink-600 rounded-lg shadow-sm py-3"
                           placeholder="Contoh: 2255201001">
                </div>

                <div>
                    <label for="program_study" class="block text-sm font-semibold text-gray-800 mb-1">Program Studi <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <input type="text" name="program_study" id="program_study" value="{{ old('program_study') }}"
                           class="w-full border-gray-300 focus:border-pink-600 focus:ring-pink-600 rounded-lg shadow-sm py-3"
                           placeholder="Contoh: S1 Teknik Informatika">
                </div>

                <div>
                    <label for="semester" class="block text-sm font-semibold text-gray-800 mb-1">Semester / Status <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <select name="semester" id="semester"
                            class="w-full border-gray-300 focus:border-pink-600 focus:ring-pink-600 rounded-lg shadow-sm py-3">
                        <option value="">-- Pilih Semester / Status --</option>
                        @for ($s = 1; $s <= 8; $s++)
                            <option value="Semester {{ $s }}" {{ old('semester') == "Semester $s" ? 'selected' : '' }}>Semester {{ $s }}</option>
                        @endfor
                        <option value="Dosen / Umum" {{ old('semester') == 'Dosen / Umum' ? 'selected' : '' }}>Dosen / Umum</option>
                    </select>
                </div>

                <div>
                    <label for="current_provider" class="block text-sm font-semibold text-gray-800 mb-1">Provider Utama Saat Ini <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <select name="current_provider" id="current_provider"
                            class="w-full border-gray-300 focus:border-pink-600 focus:ring-pink-600 rounded-lg shadow-sm py-3">
                        <option value="">-- Pilih Provider Utama --</option>
                        @foreach ($providers as $provider)
                            <option value="{{ $provider->name }}" {{ old('current_provider') == $provider->name ? 'selected' : '' }}>{{ $provider->name }}</option>
                        @endforeach
                        <option value="Lainnya" {{ old('current_provider') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
            </div>
        </section>

        <!-- LANGKAH 2: BOBOT KRITERIA -->
        <section class="step-panel bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden" data-step="1">
            <div class="bg-pink-700 text-white p-6 sm:p-8">
                <h2 class="text-xl font-extrabold">Tingkat Kepentingan Kriteria</h2>
                <p class="text-sm text-pink-100 mt-1">
                    Tentukan seberapa penting setiap kriteria dalam keputusan Anda memilih provider seluler.
                </p>
                <div class="mt-4 grid grid-cols-5 gap-1 text-center text-[10px] sm:text-xs font-semibold text-pink-100">
                    @foreach ($importanceLabels as $v => $l)
                        <div class="border border-pink-500 rounded-md py-1.5 px-1"><span class="block text-base text-white">{{ $v }}</span>{{ $l }}</div>
                    @endforeach
                </div>
            </div>

            <div class="p-5 sm:p-8 space-y-4">
                @foreach ($criteria as $criterion)
                    <div class="question-card rounded-xl border border-gray-200 bg-gray-50 p-4 sm:p-5" data-group="importance-{{ $criterion->id }}">
                        <p class="text-xs font-bold uppercase tracking-wider text-pink-700">{{ $criterion->code }}</p>
                        <p class="font-semibold text-gray-900">{{ $criterion->name }}</p>
                        <div class="mt-3 grid grid-cols-5 gap-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="importance[{{ $criterion->id }}]"
                                           value="{{ $i }}"
                                           {{ (string) old("importance.{$criterion->id}") === (string) $i ? 'checked' : '' }}
                                           class="peer sr-only">
                                    <div class="flex flex-col items-center rounded-lg border-2 border-gray-200 bg-white py-2.5 transition
                                                hover:border-pink-400 peer-checked:border-pink-700 peer-checked:bg-pink-700 peer-checked:text-white peer-checked:shadow
                                                peer-focus-visible:ring-2 peer-focus-visible:ring-pink-500">
                                        <span class="text-lg font-extrabold leading-none">{{ $i }}</span>
                                        <span class="hidden sm:block mt-1 text-[10px] font-medium leading-tight text-center px-1">{{ $importanceLabels[$i] }}</span>
                                    </div>
                                </label>
                            @endfor
                        </div>
                        <p class="hidden text-xs text-red-600 mt-2" data-error-group="importance-{{ $criterion->id }}">Pilih salah satu nilai.</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- LANGKAH 3+: PENILAIAN PROVIDER -->
        @foreach ($providers as $index => $provider)
            <section class="step-panel bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden" data-step="{{ $index + 2 }}">
                <div class="bg-pink-700 text-white p-6 sm:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-pink-200">Provider {{ $index + 1 }} dari {{ $providers->count() }}</p>
                    <h2 class="text-2xl font-extrabold mt-1">{{ $provider->name }} <span class="text-pink-200 text-base font-semibold">({{ $provider->code }})</span></h2>
                    <p class="text-sm text-pink-100 mt-2">
                        Nilai kinerja {{ $provider->name }} pada setiap kriteria berdasarkan pengalaman pribadi Anda.
                    </p>
                    <div class="mt-4 border border-pink-500 rounded-lg p-3 text-xs leading-relaxed text-pink-100">
                        <strong class="text-white">Skala penilaian:</strong> 1 = Sangat Buruk, 2 = Buruk, 3 = Cukup, 4 = Baik, 5 = Sangat Baik.<br>
                        Pilih <strong class="text-white">0</strong> apabila Anda belum pernah menggunakan provider ini.
                    </div>
                </div>

                <div class="p-5 sm:p-8 space-y-4">
                    @foreach ($criteria as $criterion)
                        <div class="question-card rounded-xl border border-gray-200 bg-gray-50 p-4 sm:p-5" data-group="rating-{{ $provider->id }}-{{ $criterion->id }}">
                            <p class="text-xs font-bold uppercase tracking-wider text-pink-700">{{ $criterion->code }}</p>
                            <p class="font-semibold text-gray-900">{{ $criterion->name }}</p>

                            <div class="mt-3 grid grid-cols-5 gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio"
                                               name="rating[{{ $provider->id }}][{{ $criterion->id }}]"
                                               value="{{ $i }}"
                                               {{ (string) old("rating.{$provider->id}.{$criterion->id}") === (string) $i ? 'checked' : '' }}
                                               class="peer sr-only">
                                        <div class="flex flex-col items-center rounded-lg border-2 border-gray-200 bg-white py-2.5 transition
                                                    hover:border-pink-400 peer-checked:border-pink-700 peer-checked:bg-pink-700 peer-checked:text-white peer-checked:shadow
                                                    peer-focus-visible:ring-2 peer-focus-visible:ring-pink-500">
                                            <span class="text-lg font-extrabold leading-none">{{ $i }}</span>
                                            <span class="hidden sm:block mt-1 text-[10px] font-medium leading-tight text-center px-1">{{ $ratingLabels[$i] }}</span>
                                        </div>
                                    </label>
                                @endfor
                            </div>

                            <label class="cursor-pointer block mt-2">
                                <input type="radio"
                                       name="rating[{{ $provider->id }}][{{ $criterion->id }}]"
                                       value="0"
                                       {{ (string) old("rating.{$provider->id}.{$criterion->id}") === '0' ? 'checked' : '' }}
                                       class="peer sr-only">
                                <div class="text-center rounded-lg border-2 border-dashed border-gray-300 bg-white py-2 text-xs sm:text-sm font-semibold text-gray-600 transition
                                            hover:border-gray-500 peer-checked:border-solid peer-checked:border-gray-800 peer-checked:bg-gray-800 peer-checked:text-white
                                            peer-focus-visible:ring-2 peer-focus-visible:ring-gray-500">
                                    0 &mdash; Belum pernah menggunakan provider ini
                                </div>
                            </label>

                            <p class="hidden text-xs text-red-600 mt-2" data-error-group="rating-{{ $provider->id }}-{{ $criterion->id }}">Pilih salah satu nilai.</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <!-- LANGKAH AKHIR: TINJAU JAWABAN -->
        <section class="step-panel bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden" data-step="{{ $totalSteps - 1 }}">
            <div class="bg-pink-700 text-white p-6 sm:p-8">
                <h2 class="text-xl font-extrabold">Tinjau Jawaban Anda</h2>
                <p class="text-sm text-pink-100 mt-1">
                    Periksa seluruh jawaban sebelum mengirim. Pilih "Ubah" pada bagian yang perlu diperbaiki. Jawaban tidak dapat diubah setelah dikirim.
                </p>
                <p id="reviewSummary" class="mt-4 pt-4 border-t border-pink-500 text-sm font-semibold text-white"></p>
            </div>
            <div id="reviewBody" class="p-5 sm:p-8 space-y-8"></div>
        </section>

        <!-- NAVIGASI -->
        <div class="mt-6 flex items-center justify-between gap-3">
            <button type="button" id="btnPrev"
                    class="invisible px-5 py-3 rounded-lg bg-white border border-gray-300 text-gray-700 font-semibold shadow-sm hover:bg-gray-50 transition">
                Kembali
            </button>

            <button type="button" id="btnNext"
                    class="flex-1 sm:flex-none sm:min-w-[200px] px-6 py-3 rounded-lg bg-pink-700 hover:bg-pink-800 text-white font-bold shadow transition">
                Lanjut
            </button>

            <button type="submit" id="btnSubmit"
                    class="hidden flex-1 sm:flex-none sm:min-w-[260px] px-6 py-3 rounded-lg bg-pink-700 hover:bg-pink-800 text-white font-bold shadow transition">
                Kirim dan Lihat Hasil
            </button>
        </div>
        <p id="stepHint" class="hidden mt-3 text-center text-sm text-red-600 font-semibold">
            Lengkapi seluruh pernyataan pada langkah ini sebelum melanjutkan.
        </p>
    </form>
</div>

<script>
(function () {
    const form = document.getElementById('wizardForm');
    const total = parseInt(form.dataset.totalSteps, 10);
    const panels = Array.from(form.querySelectorAll('.step-panel'));
    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');
    const stepLabel = document.getElementById('stepLabel');
    const stepHint = document.getElementById('stepHint');
    const bar = document.getElementById('progressBar');
    const counter = document.getElementById('answeredCount');
    const totalQuestions = {{ $totalQuestions }};
    let current = 0;

    function groupAnswered(card) {
        return card.querySelector('input[type=radio]:checked') !== null;
    }

    function updateProgress() {
        const cards = Array.from(form.querySelectorAll('.question-card'));
        const answered = cards.filter(groupAnswered).length;
        counter.textContent = answered;
        bar.style.width = Math.round((answered / totalQuestions) * 100) + '%';
    }

    function updateStepper() {
        document.querySelectorAll('[data-seg]').forEach(function (seg) {
            const i = parseInt(seg.dataset.seg, 10);
            const b = seg.querySelector('[data-seg-bar]');
            const t = seg.querySelector('[data-seg-text]');
            b.className = 'h-1 rounded transition ' + (i <= current ? 'bg-pink-700' : 'bg-pink-100');
            t.className = 'mt-1.5 text-[11px] font-semibold truncate transition ' +
                (i === current ? 'text-pink-700' : (i < current ? 'text-gray-600' : 'text-gray-400'));
        });
    }

    function show(step) {
        current = step;
        panels.forEach(function (p, i) { p.classList.toggle('active', i === step); });
        btnPrev.classList.toggle('invisible', step === 0);
        btnNext.classList.toggle('hidden', step === total - 1);
        btnSubmit.classList.toggle('hidden', step !== total - 1);
        stepLabel.textContent = 'Langkah ' + (step + 1) + ' dari ' + total;
        stepHint.classList.add('hidden');
        btnNext.textContent = step === total - 2 ? 'Tinjau Jawaban' : 'Lanjut';
        if (step === total - 1) buildReview();
        updateStepper();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validateStep(step) {
        const panel = panels[step];
        let ok = true;
        let firstBad = null;

        if (step === 0) {
            const name = document.getElementById('name');
            const err = panel.querySelector('[data-error-for="name"]');
            if (!name.value.trim()) {
                ok = false; err.classList.remove('hidden');
                name.classList.add('border-red-500');
                firstBad = name;
            } else {
                err.classList.add('hidden');
                name.classList.remove('border-red-500');
            }
        }

        panel.querySelectorAll('.question-card').forEach(function (card) {
            const err = card.querySelector('[data-error-group]');
            if (groupAnswered(card)) {
                err.classList.add('hidden');
                card.classList.remove('border-red-400', 'bg-red-50');
            } else {
                ok = false;
                err.classList.remove('hidden');
                card.classList.add('border-red-400', 'bg-red-50');
                if (!firstBad) firstBad = card;
            }
        });

        if (!ok) {
            stepHint.classList.remove('hidden');
            if (firstBad) firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            stepHint.classList.add('hidden');
        }
        return ok;
    }

    const stepTitles = @json($stepTitles);
    const scaleImportance = @json($importanceLabels);
    const scaleRating = Object.assign({ 0: 'Belum pernah menggunakan' }, @json($ratingLabels));
    const identityFields = [
        ['name', 'Nama Lengkap / Inisial', true],
        ['identifier', 'NIM / Identitas', false],
        ['program_study', 'Program Studi', false],
        ['semester', 'Semester / Status', false],
        ['current_provider', 'Provider Utama Saat Ini', false]
    ];

    function el(tag, cls, text) {
        const n = document.createElement(tag);
        if (cls) n.className = cls;
        if (text !== undefined) n.textContent = text;
        return n;
    }

    function reviewSection(title, step) {
        const wrap = el('div');
        const head = el('div', 'flex items-center justify-between border-b-2 border-pink-100 pb-2');
        head.appendChild(el('h3', 'text-base font-extrabold text-gray-900', title));
        const edit = el('button', 'text-sm font-bold text-pink-700 hover:text-pink-900 underline underline-offset-2', 'Ubah');
        edit.type = 'button';
        edit.addEventListener('click', function () { show(step); });
        head.appendChild(edit);
        wrap.appendChild(head);
        return wrap;
    }

    function reviewRow(label, sub, value, missing) {
        const row = el('div', 'flex items-start justify-between gap-4 py-2.5 border-b border-gray-100 last:border-0');
        const left = el('div', 'min-w-0');
        if (sub) left.appendChild(el('p', 'text-[11px] font-bold uppercase tracking-wider text-pink-700', sub));
        left.appendChild(el('p', 'text-sm text-gray-800', label));
        row.appendChild(left);
        row.appendChild(el('p', 'text-sm font-bold text-right shrink-0 ' + (missing ? 'text-red-600' : 'text-gray-900'), value));
        return row;
    }

    function buildReview() {
        const body = document.getElementById('reviewBody');
        body.innerHTML = '';
        let answered = 0;
        let missingCount = 0;

        // Identitas
        const idSec = reviewSection(stepTitles[0], 0);
        identityFields.forEach(function (f) {
            const field = document.getElementById(f[0]);
            const val = field ? field.value.trim() : '';
            const missing = f[2] && !val;
            if (missing) missingCount++;
            idSec.appendChild(reviewRow(f[1], null, val || (f[2] ? 'Belum diisi' : '-'), missing));
        });
        body.appendChild(idSec);

        // Kriteria dan tiap provider
        for (let s = 1; s < total - 1; s++) {
            const panel = panels[s];
            const scale = s === 1 ? scaleImportance : scaleRating;
            const title = s === 1 ? 'Tingkat Kepentingan Kriteria' : 'Penilaian ' + stepTitles[s];
            const sec = reviewSection(title, s);
            panel.querySelectorAll('.question-card').forEach(function (card) {
                const ps = card.querySelectorAll('p');
                const checked = card.querySelector('input[type=radio]:checked');
                if (checked) {
                    answered++;
                    sec.appendChild(reviewRow(ps[1].textContent, ps[0].textContent, checked.value + ' - ' + scale[checked.value], false));
                } else {
                    missingCount++;
                    sec.appendChild(reviewRow(ps[1].textContent, ps[0].textContent, 'Belum dijawab', true));
                }
            });
            body.appendChild(sec);
        }

        const summary = document.getElementById('reviewSummary');
        summary.textContent = missingCount === 0
            ? 'Seluruh ' + totalQuestions + ' pernyataan telah dijawab. Kuesioner siap dikirim.'
            : answered + ' dari ' + totalQuestions + ' pernyataan terjawab. Masih ada ' + missingCount + ' isian yang belum lengkap.';
    }

    btnNext.addEventListener('click', function () {
        if (validateStep(current) && current < total - 1) show(current + 1);
    });
    btnPrev.addEventListener('click', function () {
        if (current > 0) show(current - 1);
    });

    form.addEventListener('submit', function (e) {
        for (let s = 0; s < total; s++) {
            if (!validateStep(s)) {
                e.preventDefault();
                show(s);
                validateStep(s);
                return;
            }
        }
    });

    form.addEventListener('change', function (e) {
        if (e.target.type === 'radio') {
            const card = e.target.closest('.question-card');
            if (card) {
                card.classList.remove('border-red-400', 'bg-red-50');
                const err = card.querySelector('[data-error-group]');
                if (err) err.classList.add('hidden');
            }
            updateProgress();
        }
    });

    form.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'submit') {
            e.preventDefault();
        }
    });

    updateProgress();
    show(0);
})();
</script>

</body>
</html>