<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Penilaian Provider</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white shadow sm:rounded-lg p-6 mb-6 border-t-4 border-blue-600">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Penilaian Alternatif Provider</h1>
            <p class="text-gray-600">Berikan penilaian Anda terhadap masing-masing provider seluler berdasarkan kriteria yang ada. (1 = Sangat Buruk, 5 = Sangat Baik).</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-md shadow-sm border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-md shadow-sm border border-red-200">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('questionnaire.store_rating') }}" method="POST" class="space-y-8">
            @csrf
            
            @foreach($providers as $provider)
                <div class="bg-white shadow-md sm:rounded-xl overflow-hidden">
                    <div class="bg-blue-50 px-6 py-4 border-b border-blue-100">
                        <h2 class="text-xl font-bold text-blue-800">{{ $provider->name }}</h2>
                        @if($provider->description)
                            <p class="text-sm text-blue-600 mt-1">{{ $provider->description }}</p>
                        @endif
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-6">
                            @foreach($criteria as $criterion)
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b pb-4 last:border-0 last:pb-0">
                                    <label class="block text-base font-medium text-gray-800 mb-3 sm:mb-0 sm:w-1/2">
                                        {{ $criterion->name }}
                                    </label>
                                    <div class="flex gap-3 sm:gap-4 items-center sm:w-1/2 sm:justify-end">
                                        <span class="text-xs text-gray-500 hidden sm:inline">Buruk</span>
                                        @for($i = 1; $i <= 5; $i++)
                                            <label class="flex flex-col items-center cursor-pointer">
                                                <input type="radio" name="answers[{{ $provider->id }}][{{ $criterion->id }}]" value="{{ $i }}" class="w-6 h-6 text-blue-600 border-gray-300 focus:ring-blue-500" required>
                                                <span class="mt-1 text-xs sm:text-sm font-medium text-gray-600">{{ $i }}</span>
                                            </label>
                                        @endfor
                                        <span class="text-xs text-gray-500 hidden sm:inline">Baik</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="flex justify-end pt-4 pb-10">
                <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-lg shadow-md hover:bg-blue-700 transition-colors w-full sm:w-auto">
                    Kirim Semua Penilaian
                </button>
            </div>
        </form>

    </div>
</body>
</html>