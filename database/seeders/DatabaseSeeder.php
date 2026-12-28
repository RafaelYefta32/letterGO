<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            ['id' => 1, 'nama' => 'Admin'],
            ['id' => 2, 'nama' => 'Manager Operasional'],
            ['id' => 3, 'nama' => 'Kepala Program Studi'],
            ['id' => 4, 'nama' => 'Mahasiswa'],
        ];

        foreach ($roles as $role) {
            DB::table('role_user')->updateOrInsert(
                ['id' => $role['id']],
                ['nama' => $role['nama']]
            );
        }
    }
}
