@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Pengguna</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Daftar Pengguna</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Kelola daftar pengguna yang dapat mengakses sistem inventaris.</p>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Data Pengguna</h2>
                <p class="text-sm text-slate-500">Informasi akun pengguna yang terdaftar.</p>
            </div>
            <div>
                <a href="{{ route('pengguna.create') }}" class="rounded bg-emerald-600 px-4 py-2 text-white font-semibold">Tambah Pengguna</a>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3 text-right">Dibuat</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $user->nama }}</td>
                            <td class="px-4 py-4">{{ $user->username }}</td>
                            <td class="px-4 py-4">{{ $user->role }}</td>
                            <td class="px-4 py-4 text-right text-slate-500">{{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('Y-m-d') : '-' }}</td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('pengguna.edit', $user->id_user) }}" class="btn-edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 012.828 0l.172.172a2 2 0 010 2.828L12 15H9v-3z"/></svg>
                                    Edit
                                </a>
                                <form id="delete-user-{{ $user->id_user }}"
                                      action="{{ route('pengguna.destroy', $user->id_user) }}"
                                      method="POST" style="display:inline-block; margin-left:6px">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-delete"
                                            onclick="confirmDelete('delete-user-{{ $user->id_user }}', '{{ addslashes($user->nama) }} ({{ addslashes($user->username) }})')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection