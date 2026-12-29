<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminAccountController extends Controller
{
    public function edit()
    {
        $admin = Auth::guard('admin')->user();
        $allAdmins = Admin::with('outlet')->get();
        $outlets = Outlet::all();

        return view('admin.account.edit', compact('admin', 'allAdmins', 'outlets'));
    }

    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('admins', 'username')->ignore($admin->id),
            ],
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|min:6|confirmed',
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'current_password.required_with' => 'Masukkan password saat ini untuk mengubah password.',
        ]);

        $admin->name = $validated['name'];
        $admin->username = $validated['username'];

        if (!empty($validated['new_password'])) {
            if (!Hash::check($validated['current_password'], $admin->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->withInput();
            }
            $admin->password = Hash::make($validated['new_password']);
        }

        $admin->save();

        return redirect()->route('admin.account.edit')->with('success', 'Pengaturan akun profil Anda berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|unique:admins,username',
            'password' => 'required|string|min:6',
            'role' => 'required|in:super_admin,admin_outlet',
            'outlet_id' => 'nullable|required_if:role,admin_outlet|exists:outlets,id',
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah terdaftar.',
            'password.required' => 'Password awal wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'outlet_id.required_if' => 'Pilih cabang outlet untuk akun Admin Outlet.',
        ]);

        Admin::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'outlet_id' => $validated['role'] === 'admin_outlet' ? $validated['outlet_id'] : null,
        ]);

        return redirect()->route('admin.account.edit')->with('success', "Akun admin baru '{$validated['username']}' berhasil ditambahkan.");
    }

    public function updateMember(Request $request, Admin $admin)
    {
        $admin->load('outlet');

        $rules = [
            'name' => 'required|string|max:150',
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('admins', 'username')->ignore($admin->id),
            ],
            'new_password' => 'nullable|string|min:6|confirmed',
        ];

        if ($admin->outlet) {
            $rules['outlet_whatsapp'] = 'required|string|max:30';
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama admin wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'outlet_whatsapp.required' => 'Nomor WhatsApp outlet wajib diisi.',
            'outlet_whatsapp.max' => 'Nomor WhatsApp outlet maksimal 30 karakter.',
        ]);

        DB::transaction(function () use ($admin, $validated) {
            $admin->name = $validated['name'];
            $admin->username = $validated['username'];

            if (!empty($validated['new_password'])) {
                $admin->password = Hash::make($validated['new_password']);
            }

            $admin->save();

            if ($admin->outlet && isset($validated['outlet_whatsapp'])) {
                $admin->outlet->update([
                    'whatsapp' => trim($validated['outlet_whatsapp']),
                ]);
            }
        });

        $changes = [];
        if (!empty($validated['new_password'])) {
            $changes[] = 'kata sandi';
        }
        if ($admin->outlet && isset($validated['outlet_whatsapp'])) {
            $changes[] = 'No. WA outlet';
        }

        $detail = !empty($changes) ? ' (' . implode(' & ', $changes) . ')' : '';

        return redirect()
            ->route('admin.account.edit')
            ->with('success', "Akun '{$admin->username}'{$detail} berhasil diperbarui.");
    }

    public function destroy(Admin $admin)
    {
        $currentAdmin = Auth::guard('admin')->user();

        // Prevent self-deletion
        if ($currentAdmin && $currentAdmin->id === $admin->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan!');
        }

        $username = $admin->username;
        $admin->delete();

        return redirect()->route('admin.account.edit')->with('success', "Akun admin '{$username}' berhasil dihapus.");
    }
}
