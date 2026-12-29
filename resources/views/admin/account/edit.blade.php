@extends('layouts.admin')

@section('title', 'Pengaturan Akun & Kelola Admin - NW Express Laundry')
@section('header_title', 'Pengaturan Akun Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- 1. Form Profil & Password Akun Saat Ini -->
    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-2xs">
        <div class="border-b border-slate-200 pb-4 mb-6">
            <h2 class="text-base font-black text-[#0B1F3A]">Profil Akun Saya</h2>
            <p class="text-xs text-slate-500">Perbarui nama administrator, username login, dan kata sandi akun Anda yang sedang aktif.</p>
        </div>

        <form method="POST" action="{{ route('admin.account.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">
                        Nama Administrator <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <!-- Username -->
                <div>
                    <label for="username" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">
                        Username Login <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="username" name="username" value="{{ old('username', $admin->username) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-[#0B1F3A] focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <!-- Password Change Section -->
            <div class="pt-4 border-t border-slate-200 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-black uppercase tracking-wider text-[#0B1F3A]">Ganti Kata Sandi</h3>
                    <span class="text-[11px] text-slate-400">Kosongkan jika tidak ingin mengubah password</span>
                </div>

                <div>
                    <label for="current_password" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                        Password Saat Ini
                    </label>
                    <input type="password" id="current_password" name="current_password" placeholder="Masukkan password saat ini" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_password" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                            Password Baru
                        </label>
                        <input type="password" id="new_password" name="new_password" placeholder="Minimal 6 karakter" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308]">
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Ulangi password baru" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308]">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A] text-xs font-black transition-all shadow-xs">
                    Simpan Perubahan Akun
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Kelola Akun Administrator (Super Admin & Admin Outlet) -->
    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-2xs space-y-6">
        <div class="border-b border-slate-200 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-black text-[#0B1F3A]">Daftar Akun Administrator</h2>
                <p class="text-xs text-slate-500">Kelola akses akun super_admin (akses penuh) dan admin_outlet.</p>
            </div>
            <button type="button"
                    onclick="document.getElementById('addAdminModal').classList.remove('hidden')"
                    class="px-4 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#123663] text-white text-xs font-bold flex items-center gap-1.5 transition-colors shadow-2xs">
                <svg class="w-4 h-4 text-[#EAB308]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Akun Admin</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-3.5">Nama</th>
                        <th class="p-3.5">Username</th>
                        <th class="p-3.5">Peran / Role</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($allAdmins as $adm)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-3.5 font-bold text-[#0B1F3A]">
                                {{ $adm->name }}
                                @if($adm->id === $admin->id)
                                    <span class="ml-2 text-[10px] font-black px-2 py-0.5 rounded-full bg-emerald-100 text-[#16A34A]">Akun Anda</span>
                                @endif
                            </td>
                            <td class="p-3.5 font-mono text-slate-600 font-bold">
                                {{ $adm->username }}
                            </td>
                            <td class="p-3.5">
                                @if($adm->isSuperAdmin())
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-100 text-amber-800">
                                        Super Admin
                                    </span>
                                @else
                                    <div class="space-y-0.5">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-blue-100 text-[#0284C7]">
                                            Admin Outlet
                                        </span>
                                        <span class="block text-[11px] text-slate-500 font-medium">
                                            {{ $adm->outlet?->name ?? 'Semua Outlet' }}
                                        </span>
                                        @if($adm->outlet)
                                            <span class="block text-[11px] font-mono text-[#16A34A] font-semibold">
                                                WA: {{ $adm->outlet->whatsapp }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="p-3.5 text-slate-500">
                                Aktif
                            </td>
                            <td class="p-3.5 text-center">
                                @if($adm->id === $admin->id)
                                    <span class="text-[11px] text-slate-400 italic">Sedang Digunakan</span>
                                @else
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                onclick="openEditAdminModal({{ Js::from([
                                                    'action' => route('admin.account.member.update', $adm),
                                                    'name' => $adm->name,
                                                    'username' => $adm->username,
                                                    'role' => $adm->isSuperAdmin() ? 'Super Admin' : 'Admin Outlet',
                                                    'hasOutlet' => (bool) $adm->outlet,
                                                    'outletName' => $adm->outlet?->name ?? '',
                                                    'outletWhatsapp' => $adm->outlet?->whatsapp ?? '',
                                                ]) }})"
                                                class="p-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors"
                                                title="Edit Password & No. WA Outlet">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('admin.account.destroy', $adm) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $adm->username }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg bg-slate-100 text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus Akun">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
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

</div>

<!-- Modal Tambah Admin -->
<div id="addAdminModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200 mb-4">
            <h3 class="text-sm font-black text-[#0B1F3A]">Tambah Akun Admin Baru</h3>
            <button type="button" onclick="document.getElementById('addAdminModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">✕</button>
        </div>

        <form method="POST" action="{{ route('admin.account.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Nama Administrator <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Cth: Admin Outlet Srikandi" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Username Login <span class="text-rose-500">*</span></label>
                <input type="text" name="username" required placeholder="Cth: admin_srikandi" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Password Awal <span class="text-rose-500">*</span></label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <div x-data="{ role: 'super_admin' }" class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Peran / Hak Akses <span class="text-rose-500">*</span></label>
                    <select name="role" x-model="role" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                        <option value="super_admin">Super Admin (Akses Penuh Semua Menu)</option>
                        <option value="admin_outlet">Admin Outlet (Hanya Kelola Pesanan Cabang)</option>
                    </select>
                </div>

                <div x-show="role === 'admin_outlet'" x-cloak>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Tugaskan ke Cabang Outlet <span class="text-rose-500">*</span></label>
                    <select name="outlet_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                        <option value="">-- Pilih Cabang Outlet --</option>
                        @foreach ($outlets as $out)
                            <option value="{{ $out->id }}">{{ $out->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('addAdminModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A] text-xs font-black">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Akun Admin Outlet (Kata Sandi & No. WA Outlet) -->
<div id="editAdminModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200 mb-4">
            <div>
                <h3 class="text-sm font-black text-[#0B1F3A]">Edit Akun Admin</h3>
                <p id="editAdminSubtitle" class="text-[11px] text-slate-500 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeEditAdminModal()" class="text-slate-400 hover:text-slate-700">✕</button>
        </div>

        <form id="editAdminForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_admin_name" class="block text-xs font-bold text-[#0B1F3A] mb-1">Nama Administrator <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_admin_name" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308]">
            </div>

            <div>
                <label for="edit_admin_username" class="block text-xs font-bold text-[#0B1F3A] mb-1">Username Login <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_admin_username" name="username" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-[#EAB308]">
            </div>

            <div id="editAdminOutletWaGroup" class="hidden pt-3 border-t border-slate-200 space-y-1.5">
                <label for="edit_outlet_whatsapp" class="block text-xs font-bold text-[#0B1F3A]">
                    No. WhatsApp Outlet (<span id="editAdminOutletNameLabel" class="text-[#0284C7]"></span>) <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="edit_outlet_whatsapp" name="outlet_whatsapp" maxlength="30" placeholder="Contoh: 0852-7413-2311" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-mono font-bold text-[#16A34A] focus:ring-2 focus:ring-[#EAB308]">
                <p class="text-[11px] text-slate-500">
                    Perubahan nomor WA ini otomatis memperbarui nomor WA pada menu Cabang Outlet dan halaman Outlet website.
                </p>
            </div>

            <div class="pt-3 border-t border-slate-200 space-y-3">
                <div>
                    <span class="block text-xs font-black text-[#0B1F3A]">Ganti Kata Sandi</span>
                    <span class="text-[11px] text-slate-400">Kosongkan jika tidak ingin mengubah kata sandi akun ini.</span>
                </div>

                <div>
                    <label for="edit_new_password" class="block text-xs font-bold text-[#0B1F3A] mb-1">Kata Sandi Baru</label>
                    <input type="password" id="edit_new_password" name="new_password" minlength="6" placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308]">
                </div>

                <div>
                    <label for="edit_new_password_confirmation" class="block text-xs font-bold text-[#0B1F3A] mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="edit_new_password_confirmation" name="new_password_confirmation" minlength="6" placeholder="Ulangi kata sandi baru" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#EAB308]">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditAdminModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A] text-xs font-black">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditAdminModal(data) {
        const modal = document.getElementById('editAdminModal');
        const form = document.getElementById('editAdminForm');
        const subtitle = document.getElementById('editAdminSubtitle');
        const waGroup = document.getElementById('editAdminOutletWaGroup');
        const waInput = document.getElementById('edit_outlet_whatsapp');
        const outletLabel = document.getElementById('editAdminOutletNameLabel');

        form.action = data.action;
        document.getElementById('edit_admin_name').value = data.name || '';
        document.getElementById('edit_admin_username').value = data.username || '';
        document.getElementById('edit_new_password').value = '';
        document.getElementById('edit_new_password_confirmation').value = '';

        subtitle.textContent = data.hasOutlet
            ? `${data.role} · ${data.outletName}`
            : data.role;

        if (data.hasOutlet) {
            waGroup.classList.remove('hidden');
            outletLabel.textContent = data.outletName;
            waInput.value = data.outletWhatsapp || '';
            waInput.required = true;
        } else {
            waGroup.classList.add('hidden');
            waInput.value = '';
            waInput.required = false;
        }

        modal.classList.remove('hidden');
    }

    function closeEditAdminModal() {
        document.getElementById('editAdminModal').classList.add('hidden');
    }
</script>
@endpush
