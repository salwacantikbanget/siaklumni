<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAKLUMNI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow">
        <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">
            <span class="text-xl font-bold text-indigo-600">SIAKLUMNI</span>
            <div class="flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-gray-200 rounded">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Daftar Alumni</a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="bg-indigo-600 text-white">
        <div class="max-w-5xl mx-auto px-6 py-14">
            <h1 class="text-3xl font-bold mb-2">Sistem Informasi Alumni</h1>
            <p>Program Studi Pendidikan Ilmu Komputer</p>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8 text-center">
            <div class="p-4 bg-white shadow rounded">
                <p class="text-2xl font-bold">{{ $totalAlumni }}</p>
                <p class="text-sm text-gray-500">Alumni terdata</p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-2xl font-bold">{{ $bekerja }}</p>
                <p class="text-sm text-gray-500">Alumni terlacak bekerja</p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-2xl font-bold">{{ $perusahaan }}</p>
                <p class="text-sm text-gray-500">Perusahaan mitra</p>
            </div>
        </div>

        <section class="mb-8 p-6 bg-white shadow rounded">
            <h2 class="text-xl font-semibold mb-2">{{ $profil?->judul ?? 'Profil Program Studi' }}</h2>
            <p class="whitespace-pre-line">{{ $profil?->isi ?? 'Profil prodi belum diisi oleh admin.' }}</p>
        </section>

        <section>
            <h2 class="text-xl font-semibold mb-3">Pengumuman</h2>
            @forelse ($pengumuman as $p)
                <article class="mb-3 p-4 bg-white shadow rounded">
                    <h3 class="font-semibold">{{ $p->judul }}</h3>
                    <p class="text-xs text-gray-500 mb-2">{{ $p->created_at->format('d/m/Y') }}</p>
                    <p class="whitespace-pre-line">{{ $p->isi }}</p>
                </article>
            @empty
                <p class="text-gray-500">Belum ada pengumuman.</p>
            @endforelse
        </section>
    </main>

    <footer class="text-center text-sm text-gray-500 py-6">
        &copy; {{ date('Y') }} SIAKLUMNI
    </footer>
</body>
</html>