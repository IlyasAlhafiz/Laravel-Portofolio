<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::Create(
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'jenjang' => 'guru',
                'kelas' => 'admin',
                'password' => Hash::make('admin123'),
                'is_admin' => 1,
            ]
        );
        User::Create(
            [
                'name' => 'yas',
                'email' => 'yas@gmail.com',
                'jenjang' => 'SMK',
                'kelas' => '3',
                'password' => Hash::make('12345678'),
                'is_admin' => 0,
            ]
        );
        for ($i = 1; $i <= 28; $i++) {
            User::create([
                'name' => "user$i",
                'email' => "user$i@gmail.com",
                'jenjang' => 'SMA',
                'kelas' => rand(1, 3),
                'password' => Hash::make('password123'),
                'is_admin' => 0,
            ]);
        }
    }
}
