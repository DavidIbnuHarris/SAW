<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terima Kasih</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-pink-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl p-8 text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-green-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Terima Kasih!</h1>
        <p class="text-gray-600 mb-6">Jawaban kuesioner Anda telah berhasil direkam ke dalam sistem kami dan akan digunakan dalam perhitungan SPK.</p>
        
        <!-- Karena ini aktor luar (dosen), kita tidak memberikan link ke dashboard -->
        <p class="text-sm text-gray-400">Anda dapat menutup halaman ini.</p>
    </div>
</body>
</html>