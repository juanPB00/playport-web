@extends('layouts.app')

@section('title', 'Daftar - PlayPort')
@section('fill', '1')

@section('overlap')
    <div class="mx-auto max-w-md pt-6">
        <div class="card space-y-5 p-8">
            <div>
                <h1 class="text-3xl font-bold">Buat Akun</h1>
                <p class="mt-1 text-sm text-brand/70">Daftar sebagai pengunjung PlayPort.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="label">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="input" placeholder="Nama lengkap">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input" placeholder="nama@email.com">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" type="password" name="password" required class="input" placeholder="Minimal 8 karakter">
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="label">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="input" placeholder="Ulangi password">
                </div>

                <button type="submit" class="btn btn-pink w-full">Daftar</button>
            </form>

            <p class="text-center text-sm text-brand/70">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-brand underline decoration-pink decoration-2 underline-offset-4">Masuk</a>
            </p>
        </div>
    </div>
@endsection
