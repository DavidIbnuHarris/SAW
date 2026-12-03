<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Responden - SPK Pemilihan Provider Seluler (SAW)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-pink-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-xl bg-white rounded-3xl shadow-xl border border-pink-100 overflow-hidden">
        <div class="bg-pink-700 text-white p-6 sm:p-8 border-b-4 border-pink-900 flex items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-pink-200">Portal Pengguna</p>
                <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold">Halo, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-pink-100">
                    @if ($latestRespondent)
                        Pilih menu di bawah untuk mengisi ulang kuesioner SAW atau melihat jawaban Anda sebelumnya.
                    @else
                        Silakan klik tombol di bawah untuk mulai mengisi kuesioner SAW.
                    @endif
                </p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="text-xs font-semibold bg-pink-800/70 hover:bg-pink-900 text-pink-100 px-3 py-1.5 rounded-lg border border-pink-500/40 transition">
                    Keluar
                </button>
            </form>
        </div>

        <div class="p-6 sm:p-8 space-y-4">
            @if (session('info'))
                <div class="bg-pink-50 border-l-4 border-pink-600 text-pink-900 px-4 py-3 rounded-xl text-sm">
                    {{ session('info') }}
                </div>
            @endif

            <!-- TOMBOL 1: ISI KUESIONER -->
            <a href="{{ route('questionnaire.index') }}"
               class="w-full flex items-center justify-center gap-2 bg-pink-700 hover:bg-pink-800 text-white font-bold py-4 px-6 rounded-2xl shadow-md transition text-base">
                <span>{{ $latestRespondent ? 'Isi Ulang Kuesioner' : 'Isi Kuesioner' }}</span>
            </a>

            <!-- TOMBOL 2: LIHAT JAWABAN SEBELUMNYA (Hanya muncul jika $latestRespondent ada) -->
            @if ($latestRespondent)
                <a href="{{ route('questionnaire.result', $latestRespondent->id) }}"
                   class="w-full flex items-center justify-center gap-2 bg-white hover:bg-pink-50 text-pink-800 font-bold py-4 px-6 rounded-2xl border-2 border-pink-700 transition text-base">
                    <span>Lihat Jawaban Sebelumnya</span>
                </a>
            @endif
        </div>
    </div>

</body>
</html>
