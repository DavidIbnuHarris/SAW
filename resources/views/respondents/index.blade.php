<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Responden') }}
            </h2>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('questionnaire.index') }}"
                   target="_blank"
                   class="bg-white hover:bg-pink-50 text-pink-700 border border-pink-200 font-semibold text-sm py-2 px-3.5 rounded-lg transition">
                    Buka Form (/kuesioner)
                </a>
                <form action="{{ route('respondents.sync') }}"
                      method="POST"
                      onsubmit="return confirm('Sinkronkan data Google Form? Data dari form website tidak akan dihapus.');">
                    @csrf
                    <button type="submit"
                            class="bg-pink-600 hover:bg-pink-700 text-white font-bold text-sm py-2 px-4 rounded-lg shadow transition">
                        Sinkronkan Google Form
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-xl whitespace-pre-line">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6">
                <p class="text-sm text-gray-600 mb-4">
                    Total Responden Tersimpan: <strong>{{ $respondents->total() }}</strong>
                </p>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600 border border-gray-100 rounded-lg">
                        <thead class="text-xs text-gray-700 uppercase bg-pink-50">
                            <tr>
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Nama / Identitas</th>
                                <th class="px-6 py-4">Sumber</th>
                                <th class="px-6 py-4">Waktu Masuk</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($respondents as $respondent)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-bold text-pink-600">{{ $respondent->id }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $respondent->name }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ ($respondent->source ?? 'web') === 'google_form' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                            {{ ($respondent->source ?? 'web') === 'google_form' ? 'Google Form' : 'Form Web' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $respondent->created_at ? $respondent->created_at->format('d M Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-3">
                                        <a href="{{ route('questionnaire.result', $respondent->id) }}"
                                           target="_blank"
                                           class="text-pink-600 hover:text-pink-800 font-semibold">
                                            Hasil SAW
                                        </a>
                                        <form action="{{ route('respondents.destroy', $respondent) }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('Hapus responden ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada data responden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $respondents->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>