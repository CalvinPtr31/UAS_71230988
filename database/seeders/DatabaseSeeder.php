<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

    User::create(['name' => 'Admin Lab', 'email' => 'admin@lab.test', 'password' => Hash::make('password'), 'peran' => 'admin']);
    User::create(['name' => 'Anggota Satu', 'email' => 'anggota1@lab.test', 'password' => Hash::make('password'), 'peran' => 'anggota']);
    User::create(['name' => 'Anggota Dua', 'email' => 'anggota2@lab.test', 'password' => Hash::make('password'), 'peran' => 'anggota']);

    $this->call(PeralatanSeeder::class);
    }
}
