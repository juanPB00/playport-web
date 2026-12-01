@extends('layouts.app')

@section('title', 'Pelaporan - PlayPort')

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-4xl font-bold print:text-brand">Pelaporan</h1>
        <button type="button" onclick="window.print()" class="btn btn-pink print:hidden">Cetak / Ekspor PDF</button>
    </div>
    <p class="mt-2 hidden text-sm print:block">Dicetak pada {{ now()->format('d M Y H:i') }}</p>
@endsection

@section('overlap')
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([['Total Produk', $stats['produk']], ['Total Kategori', $stats['kategori']], ['Total Pengguna', $stats['pengguna']], ['Produk Terbaru', $stats['terbaru']]] as [$label, $value])
            <div class="card p-6">
                <p class="text-sm font-medium text-brand/70">{{ $label }}</p>
                <p class="mt-1 text-3xl font-bold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="card mt-8 space-y-5 p-7">
        <h2 class="text-xl font-bold">Rekap Produk per Kategori</h2>
        @forelse ($categories as $category)
            <div class="flex items-center gap-4">
                <span class="w-32 shrink-0 text-sm font-medium text-brand/80">{{ $category->name }}</span>
                <div class="h-4 flex-1 rounded-full bg-brand/10">
                    <div class="h-4 rounded-full bg-pink" style="width: {{ ($category->products_count / $max) * 100 }}%"></div>
                </div>
                <span class="w-16 shrink-0 text-right text-sm font-semibold">{{ $category->products_count }} gim</span>
            </div>
        @empty
            <p class="text-brand/70">Belum ada kategori.</p>
        @endforelse
    </section>

    <section class="card mt-8 overflow-hidden">
        <h2 class="px-6 pt-6 text-xl font-bold">Daftar Produk</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-brand text-white print:bg-white print:text-brand">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Judul</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Ditambahkan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $i => $p)
                        <tr class="border-t border-brand/10">
                            <td class="px-6 py-3">{{ $i + 1 }}</td>
                            <td class="px-6 py-3 font-semibold">{{ $p->title }}</td>
                            <td class="px-6 py-3">{{ $p->category->name }}</td>
                            <td class="px-6 py-3">{{ $p->status_label }}</td>
                            <td class="px-6 py-3">{{ $p->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-6 text-center text-brand/70">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
