@extends('layouts.app')
@section('title', 'Admin — Manajemen Akun')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-white">Manajemen Akun</h1>
                <p class="text-zinc-500 text-sm mt-1">{{ $users->count() }} akun terdaftar</p>
            </div>
            <button onclick="document.getElementById('modal-tambah').classList.remove('hidden')"
                    class="bg-brand-500 hover:bg-brand-600 text-white font-semibold px-4 py-2.5 rounded-xl transition text-sm flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Akun
            </button>
        </div>

        {{-- Table --}}
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="text-left text-zinc-500 font-medium px-6 py-4 text-xs uppercase tracking-wide">Nama</th>
                        <th class="text-left text-zinc-500 font-medium px-4 py-4 text-xs uppercase tracking-wide">Email</th>
                        <th class="text-left text-zinc-500 font-medium px-4 py-4 text-xs uppercase tracking-wide">Role</th>
                        <th class="text-left text-zinc-500 font-medium px-4 py-4 text-xs uppercase tracking-wide hidden sm:table-cell">Dibuat</th>
                        <th class="text-right text-zinc-500 font-medium px-6 py-4 text-xs uppercase tracking-wide">Aksi</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/50">
                    @foreach($users as $user)
                        <tr class="hover:bg-zinc-800/30 transition group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-zinc-800 flex items-center justify-center text-xs font-bold text-zinc-400 flex-shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <span class="text-white font-medium">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-zinc-400">{{ $user->email }}</td>
                            <td class="px-4 py-4">
                            <span class="text-xs font-medium px-2.5 py-1 rounded-lg
                                {{ $user->role === 'admin'
                                    ? 'bg-amber-900/40 text-amber-400 border border-amber-800/50'
                                    : 'bg-blue-900/40 text-blue-400 border border-blue-800/50' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                            </td>
                            <td class="px-4 py-4 text-zinc-600 text-xs hidden sm:table-cell">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        onclick='openEditModal({{ json_encode(["id" => $user->id, "name" => $user->name, "email" => $user->email, "role" => $user->role]) }})'
                                        class="text-zinc-500 hover:text-white bg-zinc-800 hover:bg-zinc-700 px-3 py-1.5 rounded-lg transition text-xs font-medium cursor-pointer">
                                        Edit
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-500/60 hover:text-red-400 bg-zinc-800 hover:bg-red-900/30 px-3 py-1.5 rounded-lg transition text-xs font-medium cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-zinc-700 text-xs px-3 py-1.5">Saya</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH --}}
    <div id="modal-tambah" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="document.getElementById('modal-tambah').classList.add('hidden')"></div>
        <div class="relative w-full max-w-md bg-zinc-900 border border-zinc-700 rounded-2xl p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-white">Tambah Akun Baru</h2>
                <button onclick="document.getElementById('modal-tambah').classList.add('hidden')" class="text-zinc-500 hover:text-white cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama bisnis / orang"
                           class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-brand-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1.5">Role</label>
                    <select name="role" class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-brand-500 transition cursor-pointer">
                        <option value="member">Member</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1.5">Email</label>
                    <input type="email" name="email" required placeholder="email@domain.com"
                           class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-brand-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1.5">Password</label>
                    <input type="password" name="password" required placeholder="Min. 6 karakter"
                           class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-brand-500 transition">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                            class="flex-1 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-medium py-3 rounded-xl transition text-sm cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-brand-500 hover:bg-brand-600 text-white font-semibold py-3 rounded-xl transition text-sm cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div id="modal-edit" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="document.getElementById('modal-edit').classList.add('hidden')"></div>
        <div class="relative w-full max-w-md bg-zinc-900 border border-zinc-700 rounded-2xl p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-white">Edit Akun</h2>
                <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-zinc-500 hover:text-white cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="form-edit" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="edit-name" name="name" required
                           class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-brand-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1.5">Email</label>
                    <input type="email" id="edit-email" name="email" required
                           class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-brand-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1.5">Role</label>
                    <select id="edit-role" name="role" class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-brand-500 transition cursor-pointer">
                        <option value="member">Member</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')"
                            class="flex-1 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-medium py-3 rounded-xl transition text-sm cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-brand-500 hover:bg-brand-600 text-white font-semibold py-3 rounded-xl transition text-sm cursor-pointer">
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openEditModal(user) {
                document.getElementById('form-edit').action = '/admin/users/' + user.id;
                document.getElementById('edit-name').value  = user.name;
                document.getElementById('edit-email').value = user.email;
                document.getElementById('edit-role').value  = user.role;
                document.getElementById('modal-edit').classList.remove('hidden');
            }
        </script>
    @endpush

@endsection
