<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'id'       => (string) Str::uuid(),
            'name'     => 'Administrator',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('Admin123'),
        ]);
    }
}
