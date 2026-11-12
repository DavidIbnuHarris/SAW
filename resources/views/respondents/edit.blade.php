<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Responden') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('respondents.update', $respondent->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Responden</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $respondent->name) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                    </div>

                    <div class="mb-4">
                        <label for="identifier" class="block text-sm font-medium text-gray-700">Identifier (Misal: NIM / Angkatan)</label>
                        <input type="text" name="identifier" id="identifier" value="{{ old('identifier', $respondent->identifier) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        <small class="text-gray-500">Opsional, untuk pelacakan identitas mahasiswa.</small>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Perbarui</button>
                        <a href="{{ route('respondents.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 ml-2">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>