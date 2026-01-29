<?php

namespace Database\Seeders;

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
        $this->call(LevelSeeder::class);
        User::create([
            'username' => 'admin',
            'password' => bcrypt('admin123'),
            'nama_admin' => 'Administrator',
            'id_level' => 1
        ]);
    }
}
