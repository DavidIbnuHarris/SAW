<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Rekomendasi Provider (Metode SAW)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-pink-50 min-h-screen pb-16">

@php
    $formUrl = \Illuminate\Support\Facades\Route::has('questionnaire.index') ? route('questionnaire.index') : url('/');
@endphp

<div class="max-w-4xl mx-auto pt-6 sm:pt-10 px-4 sm:px-6 space-y-6">

    <!-- HEADER -->
    <header class="rounded-2xl bg-pink-700 text-white shadow-lg p-6 sm:p-8 border-b-4 border-pink-900">
        <p class="text-xs font-semibold tracking-[0.2em] uppercase text-pink-200">Hasil Perhitungan Metode SAW</p>
        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold">Hasil Rekomendasi Provider Seluler</h1>
        <p class="mt-2 text-sm sm:text-base text-pink-100">
            Responden: <strong class="text-white">{{ $respondent->name }}</strong>. Rekomendasi di bawah ini dihitung dari jawaban yang telah Anda kirim.
        </p>
    </header>

    @if ($apiError || !$results)
        <div class="bg-white border-l-4 border-red-600 text-red-700 px-5 py-4 rounded-lg shadow-sm">
            <strong class="font-bold">Hasil perhitungan tidak dapat ditampilkan.</strong>
            <p class="text-sm mt-1">{{ $apiError ?? 'Hasil perhitungan belum tersedia.' }}</p>
            <div class="mt-3 flex gap-2">
                <a href="{{ url()->current() }}" class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700">Muat Ulang</a>
                <a href="{{ $formUrl }}" class="px-4 py-2 rounded-lg bg-white border border-red-300 text-red-700 text-sm font-semibold">Kembali ke Kuesioner</a>
            </div>
        </div>
    @else
        @php
            $ranking = $results['ranking'];
            $recommended = $results['recommended'];
            $criteria = $results['criteria'];
            $providers = $results['providers'];
            $maxScore = collect($ranking)->max('score') ?: 1;
        @endphp

        <!-- REKOMENDASI UTAMA -->
        <section class="rounded-2xl bg-white shadow-md border-2 border-pink-700 p-6 sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-pink-700">Provider yang Direkomendasikan</p>
            <div class="mt-3 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">{{ $recommended['name'] }}</h2>
                    <p class="text-sm text-gray-500 font-semibold mt-1">Kode {{ $recommended['code'] }}</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Nilai Preferensi</p>
                    <p class="text-3xl font-extrabold text-pink-700">{{ number_format($recommended['score'], 4) }}</p>
                </div>
            </div>
            <p class="mt-4 pt-4 border-t border-pink-100 text-sm sm:text-base text-gray-700 leading-relaxed">{{ $results['conclusion'] }}</p>
        </section>

        <!-- PERINGKAT -->
        <section class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 sm:p-8">
            <h3 class="text-lg font-extrabold text-gray-900">Peringkat Provider</h3>
            <p class="text-xs text-gray-500 mt-1">Diurutkan dari nilai preferensi tertinggi.</p>
            <div class="mt-5 space-y-4">
                @foreach ($ranking as $row)
                    @php $pct = $maxScore > 0 ? ($row['score'] / $maxScore) * 100 : 0; @endphp
                    <div class="flex items-center gap-4">
                        <span class="w-8 text-2xl font-extrabold {{ $row['rank'] === 1 ? 'text-pink-700' : 'text-gray-300' }}">{{ $row['rank'] }}</span>
                        <div class="flex-1">
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-bold text-gray-900">
                                    {{ $row['name'] }}
                                    <span class="text-xs text-gray-400 font-medium">{{ $row['code'] }}</span>
                                </span>
                                <span class="font-extrabold text-gray-900">{{ number_format($row['score'], 4) }}</span>
                            </div>
                            <div class="mt-1.5 h-2.5 w-full bg-pink-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full {{ $row['rank'] === 1 ? 'bg-pink-700' : 'bg-pink-300' }}"
                                     style="width: {{ number_format($pct, 2, '.', '') }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- BOBOT KRITERIA -->
        <section class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 sm:p-8">
            <h3 class="text-lg font-extrabold text-gray-900">Bobot Kriteria</h3>
            <p class="text-xs text-gray-500 mt-1">Bobot dihitung dari nilai kepentingan yang Anda isi, lalu dinormalisasi sehingga totalnya sama dengan 1.</p>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase text-gray-500 border-b-2 border-pink-100">
                            <th class="py-2 pr-3">Kode</th>
                            <th class="py-2 pr-3">Kriteria</th>
                            <th class="py-2 pr-3 text-center">Nilai (1-5)</th>
                            <th class="py-2 text-right">Bobot (W)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($criteria as $c)
                            <tr class="border-b border-gray-100">
                                <td class="py-2 pr-3 font-bold text-pink-700">{{ $c['code'] }}</td>
                                <td class="py-2 pr-3">{{ $c['name'] }}</td>
                                <td class="py-2 pr-3 text-center">{{ rtrim(rtrim(number_format($results['w_raw'][(string) $c['id']] ?? 0, 2), '0'), '.') ?: '0' }}</td>
                                <td class="py-2 text-right font-semibold">{{ number_format($results['weights'][(string) $c['id']] ?? 0, 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- JAWABAN ANDA -->
        @php
            $impLabels = [1 => 'Tidak Penting', 2 => 'Kurang Penting', 3 => 'Cukup Penting', 4 => 'Penting', 5 => 'Sangat Penting'];
            $rateLabels = [0 => 'Belum pernah menggunakan', 1 => 'Sangat Buruk', 2 => 'Buruk', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik'];
        @endphp
        <details class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 sm:p-8">
            <summary class="cursor-pointer text-lg font-extrabold text-gray-900">Lihat Jawaban Anda</summary>

            <div class="mt-5 space-y-8">
                <div>
                    <h4 class="font-bold text-gray-900 border-b-2 border-pink-100 pb-2">Identitas Responden</h4>
                    <dl class="mt-2 text-sm divide-y divide-gray-100">
                        @foreach ([
                            'Nama' => $respondent->name,
                            'NIM / Identitas' => $respondent->identifier,
                            'Program Studi' => $respondent->program_study,
                            'Semester / Status' => $respondent->semester,
                            'Provider Utama Saat Ini' => $respondent->current_provider,
                        ] as $label => $value)
                            <div class="flex justify-between gap-4 py-2">
                                <dt class="text-gray-600">{{ $label }}</dt>
                                <dd class="font-semibold text-gray-900 text-right">{{ $value ?: '-' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div>
                    <h4 class="font-bold text-gray-900 border-b-2 border-pink-100 pb-2">Tingkat Kepentingan Kriteria</h4>
                    <div class="mt-2 divide-y divide-gray-100 text-sm">
                        @foreach ($criteria as $c)
                            @php $imp = (int) round($results['w_raw'][(string) $c['id']] ?? 0); @endphp
                            <div class="flex justify-between gap-4 py-2.5">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-pink-700">{{ $c['code'] }}</p>
                                    <p class="text-gray-800">{{ $c['name'] }}</p>
                                </div>
                                <p class="font-bold text-gray-900 text-right shrink-0">{{ $imp }} - {{ $impLabels[$imp] ?? '-' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-gray-900 border-b-2 border-pink-100 pb-2">Penilaian Provider</h4>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full text-sm border border-pink-100">
                            <thead class="bg-pink-50 text-xs uppercase text-pink-800">
                                <tr>
                                    <th class="py-2 px-3 text-left">Kriteria</th>
                                    @foreach ($providers as $p)
                                        <th class="py-2 px-3 text-center">{{ $p['name'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($criteria as $c)
                                    <tr class="border-t border-pink-50">
                                        <td class="py-2 px-3">
                                            <span class="block text-[11px] font-bold uppercase tracking-wider text-pink-700">{{ $c['code'] }}</span>
                                            {{ $c['name'] }}
                                        </td>
                                        @foreach ($providers as $p)
                                            @php $val = (int) round($results['x_matrix'][(string) $p['id']][(string) $c['id']] ?? 0); @endphp
                                            <td class="py-2 px-3 text-center">
                                                @if ($val === 0)
                                                    <span class="text-gray-400 font-semibold">0</span>
                                                    <span class="block text-[10px] text-gray-400 leading-tight">Belum pernah</span>
                                                @else
                                                    <span class="font-bold text-gray-900">{{ $val }}</span>
                                                    <span class="block text-[10px] text-gray-500 leading-tight">{{ $rateLabels[$val] }}</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </details>

        <!-- DETAIL PERHITUNGAN -->
        <details class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 sm:p-8">
            <summary class="cursor-pointer text-lg font-extrabold text-gray-900">Detail Perhitungan (Matriks X dan R)</summary>

            <div class="mt-5 space-y-6">
                <div>
                    <h4 class="font-bold text-gray-900">Matriks Keputusan (X)</h4>
                    <p class="text-xs text-gray-500">Nilai 0 menandakan provider belum pernah digunakan dan dihitung sebagai nol.</p>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full text-sm border border-pink-100">
                            <thead class="bg-pink-50 text-xs uppercase text-pink-800">
                                <tr>
                                    <th class="py-2 px-3 text-left">Provider</th>
                                    @foreach ($criteria as $c)
                                        <th class="py-2 px-3 text-center">{{ $c['code'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($providers as $p)
                                    <tr class="border-t border-pink-50">
                                        <td class="py-2 px-3 font-semibold">{{ $p['name'] }}</td>
                                        @foreach ($criteria as $c)
                                            <td class="py-2 px-3 text-center">{{ rtrim(rtrim(number_format($results['x_matrix'][(string) $p['id']][(string) $c['id']] ?? 0, 2), '0'), '.') ?: '0' }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-gray-900">Matriks Ternormalisasi (R)</h4>
                    <p class="text-xs text-gray-500">Seluruh kriteria bersifat benefit. R = X dibagi nilai maksimum pada kolom yang sama.</p>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full text-sm border border-pink-100">
                            <thead class="bg-pink-50 text-xs uppercase text-pink-800">
                                <tr>
                                    <th class="py-2 px-3 text-left">Provider</th>
                                    @foreach ($criteria as $c)
                                        <th class="py-2 px-3 text-center">{{ $c['code'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($providers as $p)
                                    <tr class="border-t border-pink-50">
                                        <td class="py-2 px-3 font-semibold">{{ $p['name'] }}</td>
                                        @foreach ($criteria as $c)
                                            <td class="py-2 px-3 text-center">{{ number_format($results['r_matrix'][(string) $p['id']][(string) $c['id']] ?? 0, 4) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <p class="text-xs text-gray-500">Nilai preferensi: V<sub>i</sub> = &Sigma; (W<sub>j</sub> &times; R<sub>ij</sub>). Provider dengan nilai V tertinggi ditetapkan sebagai rekomendasi.</p>
            </div>
        </details>
    @endif

    <div class="text-center">
        <a href="{{ $formUrl }}" class="inline-block px-6 py-3 rounded-lg bg-white border border-gray-300 text-gray-700 font-semibold shadow-sm hover:bg-gray-50 transition">
            Isi Kuesioner Kembali
        </a>
    </div>
</div>

</body>
</html>