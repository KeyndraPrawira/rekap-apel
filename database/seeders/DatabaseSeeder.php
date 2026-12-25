<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@lapas.tasik',
            'password' => bcrypt('adminlapastasik'),
            'role' => 'admin',
        ]);

        Pegawai::create([
            'nip' => '1234567890',
            'nama' => 'Keyndra Ardhi Prawira, S.Tr.Kom',
            'jabatan' => '',
            
        ]);

         Pegawai::create([
            'nip' => '1234567893',
            'nama' => 'Nadia Sabila Nurhaliza, S.I.Pol',
            'jabatan' => 'Admin MBG',
            
        ]);

         Pegawai::create([
            'nip' => '1234567892',
            'nama' => 'Ariella Rosa, S.H',
            'jabatan' => 'Admin Kopdes',
            
        ]);

         Pegawai::create([
            'nip' => '19028192892',
            'nama' => 'Melyta, S.Par',
            'jabatan' => 'Admin',
            
        ]);
    }
}
