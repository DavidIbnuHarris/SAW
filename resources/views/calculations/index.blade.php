<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Hasil Perhitungan SAW') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Tahap 1: Matriks Keputusan (X) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">1. Matriks Keputusan (X)</h3>
                <p class="text-sm text-gray-600 mb-4">Diperoleh dari rata-rata rating kuesioner penilaian provider.</p>
                
                <div class="overflow-x-auto">
                    <table class="w-full mt-2 border-collapse border border-gray-300 text-sm">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 p-2">Alternatif / Kriteria</th>
                                @foreach($criteria as $criterion)
                                    <th class="border border-gray-300 p-2">{{ $criterion->code }} ({{ $criterion->type }})</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($providers as $provider)
                            <tr>
                                <td class="border border-gray-300 p-2 font-medium">{{ $provider->code }} - {{ $provider->name }}</td>
                                @foreach($criteria as $criterion)
                                    <td class="border border-gray-300 p-2 text-center">
                                        {{ number_format($matrixX[$provider->id][$criterion->id] ?? 0, 4, ',', '.') }}
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tahap 2: Matriks Normalisasi (R) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">2. Matriks Normalisasi (R)</h3>
                <p class="text-sm text-gray-600 mb-4">Rumus Benefit: Nilai / Nilai Max. Rumus Cost: Nilai Min / Nilai.</p>
                
                <div class="overflow-x-auto">
                    <table class="w-full mt-2 border-collapse border border-gray-300 text-sm">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 p-2">Alternatif / Kriteria</th>
                                @foreach($criteria as $criterion)
                                    <th class="border border-gray-300 p-2">{{ $criterion->code }}<br><span class="text-xs text-blue-600">Bobot: {{ number_format($criterion->weight, 4, ',', '.') }}</span></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($providers as $provider)
                            <tr>
                                <td class="border border-gray-300 p-2 font-medium">{{ $provider->code }} - {{ $provider->name }}</td>
                                @foreach($criteria as $criterion)
                                    <td class="border border-gray-300 p-2 text-center">
                                        {{ number_format($matrixR[$provider->id][$criterion->id] ?? 0, 4, ',', '.') }}
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tahap 3 & 4: Nilai Preferensi (V) & Ranking Akhir -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">3. Hasil Akhir & Perangkingan (V)</h3>
                <p class="text-sm text-gray-600 mb-4">Diurutkan berdasarkan skor akhir tertinggi (V_i = Σ w_j * r_ij).</p>
                
                <div class="overflow-x-auto">
                    <table class="w-full mt-2 border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 p-2 w-20 text-center">Peringkat</th>
                                <th class="border border-gray-300 p-2 text-left">Nama Provider</th>
                                <th class="border border-gray-300 p-2 text-center">Skor Akhir (V)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($results as $result)
                                <tr class="{{ $result->rank == 1 ? 'bg-green-50 font-bold text-green-900' : '' }}">
                                    <td class="border border-gray-300 p-2 text-center">
                                        @if($result->rank == 1)
                                            <span class="inline-block bg-green-500 text-white px-2 py-1 rounded text-sm">#1</span>
                                        @else
                                            {{ $result->rank }}
                                        @endif
                                    </td>
                                    <td class="border border-gray-300 p-2">
                                        {{ $result->provider->code }} - {{ $result->provider->name }}
                                        @if($result->rank == 1)
                                            <span class="ml-2 text-xs text-green-600">(Rekomendasi Terbaik)</span>
                                        @endif
                                    </td>
                                    <td class="border border-gray-300 p-2 text-center">
                                        {{ number_format($result->score, 4, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="border border-gray-300 p-2 text-center text-gray-500">Belum ada data perhitungan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>