<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role; 

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. CIPTAKAN ROLE DULU
        // Karena user butuh role_id, maka tabel roles harus diisi duluan
        $adminRole = Role::create([
            'name' => 'Admin',
            'description' => 'Administrator adalah profesional yang bertanggung jawab penuh untuk mengelola, memelihara, dan memastikan sebuah situs web (website) atau aplikasi web dapat beroperasi dengan lancar, aman, dan dapat diakses oleh pengguna.'
        ]);

        $stafRole = Role::create([
            'name' => 'Staf',
            'description' => 'Staf adalah sekelompok orang atau individu dalam suatu organisasi atau perusahaan yang bertugas membantu pimpinan dalam mengelola kegiatan operasional harian, administrasi, dan fungsi-fungsi pendukung lainnya.'
        ]);

        // 2. CIPTAKAN USER (Gunakan ID dari Role yang baru dibuat)
        User::create([
            'name'      => 'I Putu Ari Pramana Putra',
            'email'     => 'aripramana123@gmail.com',
            'telephone' => '081234567890',  
            'status'    => 'aktif',         
            'role_id'   => $adminRole->id,  // Nempel ke ID role Admin
            'password'  => Hash::make('password123'),
        ]);

        User::create([
            'name'      => 'I Kadek Adi Reynathan',
            'email'     => 'reynathan321@gmail.com',
            'telephone' => '089876543210',  
            'status'    => 'aktif',         
            'role_id'   => $stafRole->id,   // Nempel ke ID role Staf
            'password'  => Hash::make('password321'),
        ]);
    }
}