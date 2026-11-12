<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Kriteria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex items-center justify-between">
                    <a href="{{ route('criteria.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Tambah Kriteria</a>

                    <div class="text-sm font-medium px-3 py-2 rounded-md {{ abs($totalWeight - 1) < 0.0001 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-800' }}">
                        Total bobot: {{ rtrim(rtrim(number_format($totalWeight, 4), '0'), '.') ?: '0' }}
                        @if(abs($totalWeight - 1) < 0.0001)
                            (valid)
                        @else
                            (harus berjumlah 1)
                        @endif
                    </div>
                </div>

                <table class="w-full mt-6 border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Kode</th>
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">Bobot</th>
                            <th class="border p-2">Tipe</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($criteria as $criterion)
                        <tr>
                            <td class="border p-2 text-center">{{ $criterion->code }}</td>
                            <td class="border p-2">{{ $criterion->name }}</td>
                            <td class="border p-2 text-center">{{ $criterion->weight }}</td>
                            <td class="border p-2 text-center capitalize">{{ $criterion->type }}</td>
                            <td class="border p-2 text-center">
                                <a href="{{ route('criteria.edit', $criterion->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                                <form action="{{ route('criteria.destroy', $criterion->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline ml-2" onclick="return confirm('Hapus kriteria ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="border p-4 text-center text-gray-500">Belum ada kriteria.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>