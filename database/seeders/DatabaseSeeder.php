<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name'     => 'Khellaf',
            'username' => 'khellaf',
            'email'    => 'khellaf@amor-stock.com',
            'password' => 'khellaf',
        ]);
    }
}
