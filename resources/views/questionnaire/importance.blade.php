<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Tingkat Kepentingan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white shadow sm:rounded-lg p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Kuesioner Tingkat Kepentingan Kriteria</h1>
            <p class="text-gray-600">Silakan isi data diri dan nilai seberapa penting kriteria berikut dalam memilih provider seluler (1 = Sangat Tidak Penting, 5 = Sangat Penting).</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('questionnaire.store_importance') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Data Diri -->
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Data Diri</h2>
                
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                </div>

                <div>
                    <label for="identifier" class="block text-sm font-medium text-gray-700">NIM (Opsional)</label>
                    <input type="text" name="identifier" id="identifier" value="{{ old('identifier') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                </div>
            </div>

            <!-- Pertanyaan Kriteria -->
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Penilaian Kriteria</h2>
                
                @foreach($criteria as $criterion)
                    <div class="mb-6 last:mb-0">
                        <label class="block text-base font-medium text-gray-800 mb-2">{{ $loop->iteration }}. Seberapa penting <strong>{{ $criterion->name }}</strong> bagi Anda?</label>
                        <div class="flex gap-4 items-center">
                            <span class="text-sm text-gray-500">Tidak Penting</span>
                            @for($i = 1; $i <= 5; $i++)
                                <label class="flex flex-col items-center cursor-pointer">
                                    <input type="radio" name="answers[{{ $criterion->id }}]" value="{{ $i }}" class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500" required>
                                    <span class="mt-1 text-sm">{{ $i }}</span>
                                </label>
                            @endfor
                            <span class="text-sm text-gray-500">Sangat Penting</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 w-full sm:w-auto">
                    Kirim & Lanjut ke Penilaian Provider
                </button>
            </div>
        </form>

    </div>
</body>
</html>