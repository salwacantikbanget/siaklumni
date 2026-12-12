<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    User::create([
        'name' => 'Admin Prodi',
        'email' => 'admin@siaklumni.test',
        'password' => Hash::make('password'),
        'role' => 'admin',
    ]);

    User::create([
        'name' => 'Kaprodi',
        'email' => 'kaprodi@siaklumni.test',
        'password' => Hash::make('password'),
        'role' => 'kaprodi',
    ]);
}
}
