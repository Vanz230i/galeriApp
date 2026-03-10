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
        User::updateOrCreate([
            'Email' => 'admin@gallery.com',
        ], [
            'Username' => 'admin',
            'Password' => Hash::make('admin9'),
            'Role' => 'admin',
            'NamaLengkap' => 'Administrator Gallery',
            'Alamat' => '-',
        ]);
    }
}
