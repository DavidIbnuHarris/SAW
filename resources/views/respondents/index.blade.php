<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Responden') }}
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

                <a href="{{ route('respondents.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Tambah Responden</a>

                <table class="w-full mt-6 border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2 w-16 text-center">No</th>
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">Identifier (NIM/Info)</th>
                            <th class="border p-2">Tanggal Dibuat</th>
                            <th class="border p-2 w-48 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($respondents as $index => $respondent)
                        <tr>
                            <td class="border p-2 text-center">{{ $index + 1 }}</td>
                            <td class="border p-2">{{ $respondent->name }}</td>
                            <td class="border p-2">{{ $respondent->identifier ?? '-' }}</td>
                            <td class="border p-2 text-center">{{ $respondent->created_at->format('d M Y H:i') }}</td>
                            <td class="border p-2 text-center">
                                <a href="{{ route('respondents.edit', $respondent->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                                <form action="{{ route('respondents.destroy', $respondent->id) }}" method="POST" class="inline-block ml-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Hapus responden ini secara permanen beserta data kuesionernya?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="border p-2 text-center text-gray-500">Belum ada data responden.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>