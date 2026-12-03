<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Dashboard SPK SAW') }}
            </h2>
            <a href="{{ route('questionnaire.index') }}"
               target="_blank"
               class="inline-flex items-center justify-center bg-pink-600 hover:bg-pink-700 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow transition">
                Buka Form Kuesioner User (/kuesioner)
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Banner & Shortcut Form -->
            <div class="bg-gradient-to-r from-pink-600 to-pink-500 rounded-3xl p-8 shadow-lg text-white flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold mb-2">
                        Selamat Datang, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-pink-100 text-sm sm:text-base max-w-2xl">
                        Kriteria dan alternatif yang Anda kelola otomatis membentuk form kuesioner user. Setiap responden yang mengisi form web langsung mendapatkan hasil perhitungan SAW individual.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('questionnaire.index') }}"
                       target="_blank"
                       class="bg-white text-pink-700 hover:bg-pink-50 font-bold py-3 px-5 rounded-2xl shadow transition text-sm">
                        Cek Form Kuesioner
                    </a>
                    <a href="{{ route('calculations.index') }}"
                       class="bg-pink-800/60 hover:bg-pink-800 text-white font-semibold py-3 px-5 rounded-2xl border border-white/25 transition text-sm">
                        Rekap Agregat SAW
                    </a>
                </div>
            </div>

            <!-- Grid Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Responden</p>
                    <h3 class="text-4xl font-black text-gray-800 mt-2">{{ $totalRespondents ?? 0 }}</h3>
                    <p class="text-xs text-gray-500 mt-3">
                        Web: <strong>{{ $webRespondents ?? 0 }}</strong> • Google Form: <strong>{{ $formRespondents ?? 0 }}</strong>
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Data Alternatif</p>
                    <h3 class="text-4xl font-black text-gray-800 mt-2">{{ $totalProviders ?? 0 }}</h3>
                    <div class="mt-3 text-sm">
                        <a href="{{ route('providers.index') }}" class="text-pink-600 hover:text-pink-800 font-semibold">
                            Kelola Alternatif &rarr;
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Data Kriteria</p>
                    <h3 class="text-4xl font-black text-gray-800 mt-2">{{ $totalCriteria ?? 0 }}</h3>
                    <div class="mt-3 text-sm">
                        <a href="{{ route('criteria.index') }}" class="text-pink-600 hover:text-pink-800 font-semibold">
                            Kelola Kriteria &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Shortcut Akses Cepat -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Shortcut Pengelolaan & Pengujian</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('questionnaire.index') }}"
                       class="p-4 rounded-2xl bg-pink-50/70 hover:bg-pink-100/70 border border-pink-100 transition block">
                        <h4 class="font-bold text-pink-800">1. Form Kuesioner User</h4>
                        <p class="text-xs text-gray-600 mt-1">Buka form dinamis untuk diisi responden/dosen dan lihat hasil instan.</p>
                    </a>

                    <a href="{{ route('respondents.index') }}"
                       class="p-4 rounded-2xl bg-gray-50 hover:bg-pink-50/60 border border-gray-100 transition block">
                        <h4 class="font-bold text-gray-800">2. Daftar Responden & Sinkron</h4>
                        <p class="text-xs text-gray-500 mt-1">Kelola responden, cek hasil per responden, atau sinkronkan Google Form.</p>
                    </a>

                    <a href="{{ route('criteria.index') }}"
                       class="p-4 rounded-2xl bg-gray-50 hover:bg-pink-50/60 border border-gray-100 transition block">
                        <h4 class="font-bold text-gray-800">3. Ubah Kriteria & Alternatif</h4>
                        <p class="text-xs text-gray-500 mt-1">Edit master data; form user otomatis mengikuti perubahan.</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>