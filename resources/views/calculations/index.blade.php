<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Hasil Perhitungan SAW') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(!is_null($apiError))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded-lg">
                    <strong>Informasi:</strong> {{ $apiError }}
                </div>
            @elseif(is_null($results))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded-lg">
                    <strong>Peringatan:</strong> Belum ada data responden atau data alternatif/kriteria belum lengkap.
                </div>
            @else
                <!-- TAHAP 7: REKOMENDASI & KESIMPULAN DINAMIS -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border-l-4 border-pink-600 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Rekomendasi Utama (Tahap 7)</h3>
                    <p class="text-gray-700 text-base">
                        {{ $results['conclusion'] }}
                    </p>
                </div>

                <!-- TAHAP 3: BOBOT KEPENTINGAN (W) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Tahap 3: Bobot Kepentingan Kriteria (W)</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 border border-gray-200">
                            <thead class="text-xs text-gray-700 uppercase bg-pink-50">
                                <tr>
                                    <th class="px-6 py-3 border-b">Kriteria</th>
                                    <th class="px-6 py-3 border-b">Tipe</th>
                                    <th class="px-6 py-3 border-b">Rata-rata Kuesioner A</th>
                                    <th class="px-6 py-3 border-b">Bobot (W)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results['criteria'] as $criterion)
                                    @php $cid = (string) $criterion['id']; @endphp
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $criterion['code'] }} - {{ $criterion['name'] }}</td>
                                        <td class="px-6 py-4">Benefit</td>
                                        <td class="px-6 py-4">{{ number_format($results['w_averages'][$cid] ?? 0, 4) }}</td>
                                        <td class="px-6 py-4 font-semibold text-pink-600">{{ number_format($results['weights'][$cid] ?? 0, 4) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="bg-gray-50 font-bold text-gray-800">
                                    <td class="px-6 py-3" colspan="2">Total</td>
                                    <td class="px-6 py-3">{{ number_format($results['w_total'] ?? 0, 4) }}</td>
                                    <td class="px-6 py-3">{{ number_format(array_sum($results['weights'] ?? []), 4) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAHAP 4: MATRIKS KEPUTUSAN (X) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Tahap 4: Matriks Keputusan (X)</h3>
                    <p class="text-xs text-gray-500 mb-4">Rata-rata penilaian Kuesioner B per alternatif dan kriteria.</p>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 border border-gray-200">
                            <thead class="text-xs text-gray-700 uppercase bg-pink-50">
                                <tr>
                                    <th class="px-6 py-3 border-b">Alternatif</th>
                                    @foreach($results['criteria'] as $criterion)
                                        <th class="px-6 py-3 border-b">{{ $criterion['code'] }} - {{ $criterion['name'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results['providers'] as $provider)
                                    @php $pid = (string) $provider['id']; @endphp
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $provider['code'] }} - {{ $provider['name'] }}</td>
                                        @foreach($results['criteria'] as $criterion)
                                            @php $cid = (string) $criterion['id']; @endphp
                                            <td class="px-6 py-4">{{ number_format($results['x_matrix'][$pid][$cid] ?? 0, 4) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                                <tr class="bg-gray-50 font-semibold text-gray-800">
                                    <td class="px-6 py-3">Max (Benefit)</td>
                                    @foreach($results['criteria'] as $criterion)
                                        @php $cid = (string) $criterion['id']; @endphp
                                        <td class="px-6 py-3">{{ number_format($results['max_c'][$cid] ?? 0, 4) }}</td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAHAP 5: NORMALISASI MATRIKS (R) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Tahap 5: Matriks Normalisasi (R)</h3>
                    <p class="text-xs text-gray-500 mb-4">Rumus Benefit: r_ij = x_ij / max(x_ij).</p>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 border border-gray-200">
                            <thead class="text-xs text-gray-700 uppercase bg-pink-50">
                                <tr>
                                    <th class="px-6 py-3 border-b">Alternatif</th>
                                    @foreach($results['criteria'] as $criterion)
                                        <th class="px-6 py-3 border-b">{{ $criterion['code'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results['providers'] as $provider)
                                    @php $pid = (string) $provider['id']; @endphp
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $provider['code'] }} - {{ $provider['name'] }}</td>
                                        @foreach($results['criteria'] as $criterion)
                                            @php $cid = (string) $criterion['id']; @endphp
                                            <td class="px-6 py-4">{{ number_format($results['r_matrix'][$pid][$cid] ?? 0, 4) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAHAP 6 & 7: NILAI PREFERENSI (V) & PERANGKINGAN -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Tahap 6 & 7: Nilai Preferensi (V) dan Ranking</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 border border-gray-200">
                            <thead class="text-xs text-gray-700 uppercase bg-pink-50">
                                <tr>
                                    <th class="px-6 py-3 border-b text-center">Rank</th>
                                    <th class="px-6 py-3 border-b">Alternatif</th>
                                    <th class="px-6 py-3 border-b">Nilai Preferensi (V)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results['ranking'] as $row)
                                    <tr class="border-b {{ $loop->first ? 'bg-pink-50/70 font-bold text-gray-900' : 'hover:bg-gray-50' }}">
                                        <td class="px-6 py-4 text-center">{{ $row['rank'] }}</td>
                                        <td class="px-6 py-4">{{ $row['code'] }} - {{ $row['name'] }}</td>
                                        <td class="px-6 py-4 text-pink-600">{{ number_format($row['score'], 4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>