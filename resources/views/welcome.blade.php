<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPK Pemilihan Provider Seluler — Metode SAW</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-pink-50 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="bg-white/90 backdrop-blur border-b border-pink-100 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-pink-700 text-white font-extrabold text-sm shadow-sm">
                    SAW
                </span>
                <span class="font-extrabold text-gray-900 tracking-tight text-base sm:text-lg">
                    SPK Provider Seluler
                </span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('questionnaire.index') }}"
                   class="hidden sm:inline-block px-3.5 py-2 text-sm font-semibold text-pink-700 hover:text-pink-900 transition">
                    Isi Kuesioner
                </a>

                @if (Route::has('login'))
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-pink-50 border border-gray-200 transition">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-xl text-sm font-bold bg-pink-700 hover:bg-pink-800 text-white shadow-sm transition">
                            Daftar Akun
                        </a>
                    @endif
                @endif
            </nav>
        </div>
    </header>

    <!-- HERO CONTENT -->
    <main class="flex-1 flex items-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            <div class="lg:col-span-7 space-y-6">
                <span class="inline-block bg-pink-100 text-pink-800 text-xs font-bold uppercase tracking-[0.18em] px-3.5 py-1.5 rounded-full">
                    Simple Additive Weighting (SAW)
                </span>

                <h1 class="text-3xl sm:text-5xl font-black text-gray-900 leading-tight">
                    Rekomendasi Provider Seluler Terbaik Sesuai Kebutuhan Anda
                </h1>

                <p class="text-base sm:text-lg text-gray-600 leading-relaxed">
                    Sistem pendukung keputusan berbasis metode <strong>SAW</strong> untuk membantu menentukan alternatif provider seluler terbaik berdasarkan bobot kepentingan kriteria dan penilaian kinerja masing-masing provider.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('questionnaire.index') }}"
                       class="inline-flex items-center justify-center px-6 py-4 rounded-2xl bg-pink-700 hover:bg-pink-800 text-white font-bold text-base shadow-lg transition">
                        Isi Kuesioner Sekarang
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center px-6 py-4 rounded-2xl bg-white hover:bg-pink-50 text-pink-800 font-bold text-base border-2 border-pink-700 transition">
                        Masuk ke Akun
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl shadow-xl border border-pink-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-pink-700 to-pink-500 p-6 text-white">
                        <p class="text-xs font-bold uppercase tracking-widest text-pink-100">Alur Penggunaan</p>
                        <h2 class="text-xl font-extrabold mt-1">Cepat, Terstruktur &amp; Transparan</h2>
                    </div>
                    <div class="p-6 space-y-4 text-sm text-gray-700">
                        <div class="flex items-start gap-3">
                            <span class="h-7 w-7 rounded-full bg-pink-100 text-pink-700 font-extrabold flex items-center justify-center shrink-0">1</span>
                            <div>
                                <p class="font-bold text-gray-900">Tentukan Kepentingan Kriteria</p>
                                <p class="text-gray-500 text-xs mt-0.5">Beri nilai skala 1–5 pada tiap kriteria penilaian.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="h-7 w-7 rounded-full bg-pink-100 text-pink-700 font-extrabold flex items-center justify-center shrink-0">2</span>
                            <div>
                                <p class="font-bold text-gray-900">Nilai Kinerja Alternatif Provider</p>
                                <p class="text-gray-500 text-xs mt-0.5">Evaluasi setiap alternatif provider berdasarkan kriteria yang ada.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="h-7 w-7 rounded-full bg-pink-100 text-pink-700 font-extrabold flex items-center justify-center shrink-0">3</span>
                            <div>
                                <p class="font-bold text-gray-900">Lihat Peringkat &amp; Rekomendasi</p>
                                <p class="text-gray-500 text-xs mt-0.5">Nilai preferensi (V) dihitung otomatis dan diurutkan dari tertinggi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-5 text-center text-xs text-gray-500 border-t border-pink-100 bg-white/60">
        Sistem Pendukung Keputusan Pemilihan Provider Seluler — Metode SAW
    </footer>

</body>
</html>