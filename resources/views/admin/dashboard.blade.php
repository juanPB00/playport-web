@extends('layouts.app')

@section('title', 'Dashboard Admin - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">Dashboard Admin</h1>
    <p class="mt-2 text-white/80">Selamat datang, {{ auth()->user()->name }}.</p>
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('admin.products.create') }}" class="btn btn-pink">+ Tambah Produk</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-light">Kelola Kategori</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-light">Kelola Pengguna</a>
        <a href="{{ route('admin.report') }}" class="btn btn-outline-light">Lihat Pelaporan</a>
    </div>
@endsection

@section('overlap')
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([['Total Produk', $stats['produk']], ['Produk Rilis', $stats['rilis']], ['Segera Hadir', $stats['segera']], ['Total Pengguna', $stats['pengguna']]] as [$label, $value])
            <div class="card p-6">
                <p class="text-sm font-medium text-brand/70">{{ $label }}</p>
                <p class="mt-1 text-4xl font-bold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="card mt-8 overflow-hidden">
        <h2 class="px-6 pt-6 text-xl font-bold">Produk Terbaru</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-brand text-white">
                    <tr><th class="px-6 py-3">Judul</th><th class="px-6 py-3">Kategori</th><th class="px-6 py-3">Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($recent as $p)
                        <tr class="border-t border-brand/10">
                            <td class="px-6 py-3 font-semibold">{{ $p->title }}</td>
                            <td class="px-6 py-3">{{ $p->category->name }}</td>
                            <td class="px-6 py-3"><span class="chip {{ $p->is_rilis ? 'chip-blue' : 'chip-pink' }}">{{ $p->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-6 text-center text-brand/70">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
