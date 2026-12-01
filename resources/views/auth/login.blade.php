@extends('layouts.app')

@section('title', 'Masuk - PlayPort')
@section('fill', '1')

@section('overlap')
    <div class="mx-auto max-w-md pt-6">
        <div class="card space-y-5 p-8">
            <div>
                <h1 class="text-3xl font-bold">Masuk</h1>
                <p class="mt-1 text-sm text-brand/70">Masuk untuk mengelola atau menjelajahi gim.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input" placeholder="nama@email.com">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" type="password" name="password" required class="input" placeholder="••••••••">
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-brand/80">
                    <input type="checkbox" name="remember" class="rounded border-brand/30"> Ingat saya
                </label>

                <button type="submit" class="btn btn-pink w-full">Masuk</button>
            </form>

            <p class="text-center text-sm text-brand/70">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-brand underline decoration-pink decoration-2 underline-offset-4">Daftar</a>
            </p>
        </div>
    </div>
@endsection
