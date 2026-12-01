@extends('layouts.app')

@section('title', 'Profil Saya - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">Profil Saya</h1>
    <p class="mt-2 text-white/80">Kelola data akunmu.</p>
@endsection

@section('overlap')
    <form method="POST" action="{{ route('profile.update') }}" class="card mx-auto max-w-2xl space-y-5 p-8">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-3">
            <span class="text-sm text-brand/70">Peran:</span>
            <span class="chip {{ $user->isAdmin() ? 'chip-pink' : 'chip-soft' }}">{{ $user->isAdmin() ? 'Admin' : 'User' }}</span>
        </div>

        <div>
            <label for="name" class="label">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="input" required>
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="input" required>
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <hr class="border-brand/10">
        <h2 class="font-bold">Ganti Password <span class="text-sm font-normal text-brand/60">(kosongkan jika tidak diganti)</span></h2>

        <div>
            <label for="current_password" class="label">Password saat ini</label>
            <input id="current_password" name="current_password" type="password" class="input">
            @error('current_password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="label">Password baru</label>
                <input id="password" name="password" type="password" class="input">
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">Konfirmasi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input">
            </div>
        </div>

        <button type="submit" class="btn btn-pink">Simpan Perubahan</button>
    </form>
@endsection
