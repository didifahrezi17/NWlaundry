<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Outlet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * ============================================================================
 * DAFTAR AKUN LOGIN ADMINISTRATOR NW EXPRESS LAUNDRY (PRODUKSI)
 * ============================================================================
 * 
 * 1. SUPER ADMIN (Akses Penuh Seluruh Menu & Cabang):
 *    - Username : admin
 *    - Password : password123 (atau admin123)
 *    - Role     : super_admin
 * 
 * 2. ADMIN OUTLET 1 — SRIKANDI:
 *    - Username : admin_srikandi
 *    - Password : password123
 *    - Role     : admin_outlet (Cabang Srikandi)
 * 
 * 3. ADMIN OUTLET 2 — RAMBUTAN:
 *    - Username : admin_rambutan
 *    - Password : password123
 *    - Role     : admin_outlet (Cabang Rambutan)
 * 
 * 4. ADMIN OUTLET 3 — KAPAU SARI:
 *    - Username : admin_kapau
 *    - Password : password123
 *    - Role     : admin_outlet (Cabang Kapau Sari)
 * 
 * 5. ADMIN OUTLET 4 — TENGKU BEY:
 *    - Username : admin_tengkubey
 *    - Password : password123
 *    - Role     : admin_outlet (Cabang Tengku Bey)
 * 
 * 6. ADMIN OUTLET 5 — MELATI SUKAJADI:
 *    - Username : admin_sukajadi
 *    - Password : password123
 *    - Role     : admin_outlet (Cabang Melati Sukajadi)
 * 
 * 7. ADMIN OUTLET 6 — MELATI INDAH:
 *    - Username : admin_melatiindah
 *    - Password : password123
 *    - Role     : admin_outlet (Cabang Melati Indah)
 * ============================================================================
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Admin::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Akun Super Admin
        Admin::create([
            'id' => 1,
            'name' => 'Administrator NW Express',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'super_admin',
            'outlet_id' => null,
        ]);

        // Daftar 6 Admin Cabang Outlet di Pekanbaru
        $outletAdmins = [
            [
                'name' => 'Admin Cabang Srikandi',
                'username' => 'admin_srikandi',
                'password' => Hash::make('password123'),
                'role' => 'admin_outlet',
                'slug' => 'nw-express-laundry-srikandi',
            ],
            [
                'name' => 'Admin Cabang Rambutan',
                'username' => 'admin_rambutan',
                'password' => Hash::make('password123'),
                'role' => 'admin_outlet',
                'slug' => 'nw-express-laundry-rambutan',
            ],
            [
                'name' => 'Admin Cabang Kapau Sari',
                'username' => 'admin_kapau',
                'password' => Hash::make('password123'),
                'role' => 'admin_outlet',
                'slug' => 'nw-express-laundry-kapau-sari',
            ],
            [
                'name' => 'Admin Cabang Tengku Bey',
                'username' => 'admin_tengkubey',
                'password' => Hash::make('password123'),
                'role' => 'admin_outlet',
                'slug' => 'nw-express-laundry-tengku-bey',
            ],
            [
                'name' => 'Admin Cabang Melati Sukajadi',
                'username' => 'admin_sukajadi',
                'password' => Hash::make('password123'),
                'role' => 'admin_outlet',
                'slug' => 'nw-express-laundry-melati-sukajadi',
            ],
            [
                'name' => 'Admin Cabang Melati Indah',
                'username' => 'admin_melatiindah',
                'password' => Hash::make('password123'),
                'role' => 'admin_outlet',
                'slug' => 'nw-express-laundry-melati-indah',
            ],
        ];

        foreach ($outletAdmins as $admData) {
            $outlet = Outlet::where('slug', $admData['slug'])->first();
            Admin::create([
                'name' => $admData['name'],
                'username' => $admData['username'],
                'password' => $admData['password'],
                'role' => $admData['role'],
                'outlet_id' => $outlet?->id,
            ]);
        }
    }
}
