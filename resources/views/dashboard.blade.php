<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin SPK') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Grid Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Card Provider -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Alternatif</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalProviders }} <span class="text-lg font-normal text-gray-600">Provider</span></div>
                </div>

                <!-- Card Kriteria -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Kriteria</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalCriteria }} <span class="text-lg font-normal text-gray-600">Atribut</span></div>
                </div>

                <!-- Card Responden -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Responden</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalRespondents }} <span class="text-lg font-normal text-gray-600">Mahasiswa</span></div>
                </div>

                <!-- Card Rekomendasi -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Rekomendasi Saat Ini</div>
                    <div class="mt-2 text-xl font-bold text-gray-900">
                        @if($bestProvider)
                            {{ $bestProvider->provider->name }}
                        @else
                            <span class="text-gray-400 italic text-base">Belum dihitung</span>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Welcome Message / Instruksi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">Selamat Datang di Sistem Pendukung Keputusan (Metode SAW)</h3>
                <p class="text-gray-600 mb-4">
                    Sistem ini dirancang untuk menentukan provider seluler terbaik berdasarkan kuesioner mahasiswa. 
                    Anda dapat mengelola data master melalui menu navigasi di atas.
                </p>
                
                <div class="bg-blue-50 border border-blue-200 text-blue-800 p-4 rounded-md text-sm">
                    <strong>Link Kuesioner Publik:</strong> Bagikan tautan di bawah ini kepada responden (mahasiswa) agar mereka dapat mengisi penilaian.
                    <div class="mt-2 flex items-center">
                        <input type="text" readonly value="{{ route('questionnaire.importance') }}" class="w-full md:w-1/2 p-2 border border-blue-300 rounded-l-md bg-white text-gray-700" id="linkKuesioner">
                        <a href="{{ route('questionnaire.importance') }}" target="_blank" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Buka Link</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>