<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PlayPort')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @php
        $hasBuild = file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json'));
    @endphp
    @if ($hasBuild)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Cadangan: dipakai selama belum menjalankan "npm run dev" atau "npm run build". --}}
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">{!! preg_replace('/^@(import|source).*$/m', '', file_get_contents(resource_path('css/app.css'))) !!}</style>
    @endif
</head>
<body class="bg-white font-sans text-brand antialiased">

@php
    $authUser = auth()->user();

    if ($authUser && $authUser->isAdmin()) {
        $navLinks = [
            ['Dashboard', 'admin.dashboard', ['admin.dashboard']],
            ['Kelola Produk', 'admin.products.index', ['admin.products.*']],
            ['Kategori', 'admin.categories.index', ['admin.categories.*']],
            ['Pengguna', 'admin.users.index', ['admin.users.*']],
            ['Pelaporan', 'admin.report', ['admin.report']],
        ];
    } else {
        $navLinks = [
            ['Beranda', 'home', ['home']],
            ['Katalog', 'catalog', ['catalog', 'product.show']],
        ];
        if ($authUser) {
            $navLinks[] = ['Favorit', 'favorites.index', ['favorites.index']];
        }
        $navLinks[] = ['Tentang', 'about', ['about']];
    }
@endphp

<div class="flex min-h-screen flex-col">

    <div class="bg-linear-to-b from-brand from-55% to-white text-white print:bg-none print:text-brand {{ $__env->hasSection('fill') ? 'flex-1' : '' }}">

        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-5 print:hidden">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="inline-block h-8 w-8 rounded-lg bg-pink"></span>
                <span class="text-xl font-bold">PlayPort</span>
            </a>

            <div class="flex flex-wrap items-center gap-6">
                @foreach ($navLinks as [$label, $route, $active])
                    <a href="{{ route($route) }}"
                       class="text-sm font-medium {{ request()->routeIs(...$active) ? 'text-white' : 'text-white/70 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('profile.edit') }}" class="chip chip-pink" title="Profil saya">
                        {{ $authUser->isAdmin() ? 'Admin' : $authUser->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-pink">Daftar</a>
                @endauth
            </div>
        </nav>

        @if (session('success'))
            <div class="mx-auto max-w-7xl px-6 print:hidden">
                <div class="rounded-xl bg-pink px-4 py-3 text-sm font-semibold text-brand">{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="mx-auto max-w-7xl px-6 print:hidden">
                <div class="rounded-xl bg-white px-4 py-3 text-sm font-semibold text-brand ring-2 ring-pink">{{ session('error') }}</div>
            </div>
        @endif

        @hasSection('header')
            <div class="mx-auto max-w-7xl px-6 pb-10 pt-8">
                @yield('header')
            </div>
        @endif

        @hasSection('overlap')
            <div class="mx-auto max-w-7xl px-6 pb-16">
                @yield('overlap')
            </div>
        @endif
    </div>

    @hasSection('content')
        <main class="mx-auto w-full max-w-7xl px-6 py-12">
            @yield('content')
        </main>
    @endif

    <footer class="border-t border-brand/10 bg-white py-7 text-center text-sm text-brand/70 print:hidden">
        © {{ date('Y') }} PlayPort · Proyek ASAS PPLG
    </footer>
</div>

@stack('scripts')
</body>
</html>
