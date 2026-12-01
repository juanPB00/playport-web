@extends('layouts.app')

@section('title', 'Kelola Pengguna - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">Kelola Pengguna</h1>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="input">
        <button type="submit" class="btn btn-pink">Cari</button>
    </form>
@endsection

@section('overlap')
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-brand text-white">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Terdaftar</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-t border-brand/10">
                            <td class="px-4 py-3 font-semibold">{{ $user->name }} @if ($user->id === auth()->id()) <span class="chip chip-soft ml-1">Kamu</span> @endif</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                @if ($user->id === auth()->id())
                                    <span class="chip chip-pink">{{ $user->role }}</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="role" class="input w-28 py-2">
                                            <option value="user" @selected($user->role === 'user')>user</option>
                                            <option value="admin" @selected($user->role === 'admin')>admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline">Simpan</button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($user->id !== auth()->id())
                                    <div class="flex justify-end">
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Hapus pengguna &quot;{{ addslashes($user->name) }}&quot;?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">{{ $users->links() }}</div>
@endsection
