@extends('layouts.app')

@section('title', 'Tentang - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">Tentang PlayPort</h1>
    <p class="mt-2 max-w-2xl text-white/80">Etalase digital untuk gim 3D karya studio kami.</p>
@endsection

@section('overlap')
    <div class="grid gap-6 md:grid-cols-2">
        <div class="card space-y-3 p-7">
            <h2 class="text-xl font-bold">Apa itu PlayPort?</h2>
            <p class="text-sm leading-relaxed text-brand/80">
                PlayPort adalah website pusat rilis untuk memasarkan gim buatan kami. Pengunjung dapat melihat katalog,
                membaca detail, memberi ulasan, menyimpan favorit, lalu memainkan gim lewat tautan itch.io.
            </p>
        </div>

        <div class="card space-y-3 p-7">
            <h2 class="text-xl font-bold">Peran Pengguna</h2>
            <ul class="list-disc space-y-1 pl-5 text-sm text-brand/80">
                <li><strong>Pengunjung / User:</strong> melihat katalog, mencari gim, menyimpan favorit, dan menulis ulasan.</li>
                <li><strong>Admin:</strong> mengelola produk, kategori, pengguna, dan melihat laporan.</li>
            </ul>
        </div>

        <div class="card space-y-3 p-7 md:col-span-2">
            <h2 class="text-xl font-bold">Proyek ASAS PPLG</h2>
            <p class="text-sm leading-relaxed text-brand/80">
                Dibuat dengan Laravel, Blade, Tailwind CSS, dan PostgreSQL sebagai bagian dari Proyek ASAS Ganjil PPLG.
            </p>
        </div>
    </div>
@endsection
