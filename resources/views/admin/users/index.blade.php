@extends('layouts.admin')

@section('title', 'Pengguna')
@section('content')
    <h1 class="text-3xl font-extrabold">Manajemen pengguna</h1>
    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row">
        <label class="sr-only" for="q">Cari pengguna</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Cari nama atau email" class="flex-1 rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-900">
        <button class="rounded-xl bg-teal-700 px-5 py-2.5 font-bold text-white" type="submit">Cari</button>
    </form>
    <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <table class="w-full min-w-[54rem] text-left text-sm">
            <thead><tr class="border-b border-slate-200 dark:border-slate-700"><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">Favorit</th><th class="p-3">Peran</th><th class="p-3">Aksi</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b border-slate-100 dark:border-slate-800">
                        <td class="p-3">{{ $user->name }} @if ($user->is(auth()->user()))<span class="text-xs text-slate-500">(Anda)</span>@endif</td><td class="p-3">{{ $user->email }}</td><td class="p-3">{{ $user->favorites_count }}</td>
                        <td class="p-3"><form id="role-{{ $user->id }}" method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT')<label class="sr-only" for="role-select-{{ $user->id }}">Peran {{ $user->name }}</label><select id="role-select-{{ $user->id }}" name="role" @disabled($user->is(auth()->user())) class="rounded-lg border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"><option value="user" @selected($user->role === 'user')>Pengguna</option><option value="admin" @selected($user->role === 'admin')>Admin</option></select></form></td>
                        <td class="p-3"><div class="flex gap-3">@unless ($user->is(auth()->user()))<button form="role-{{ $user->id }}" class="font-semibold text-teal-700 dark:text-teal-300" type="submit">Simpan peran</button><form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun pengguna ini?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700 dark:text-rose-300" type="submit">Hapus</button></form>@else<span class="text-slate-500">Akun Anda dilindungi</span>@endunless</div></td>
                    </tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="5">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $users->links() }}</div>
    </div>
@endsection
