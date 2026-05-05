<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'         => 'Admin PPDB',
            'email'        => 'admin@sman1palembang.sch.id',
            'password'     => Hash::make('admin123'),
            'role'         => 'admin',
            'no_hp'        => '081234567890',
            'asal_sekolah' => '-',
        ]);
    }
}