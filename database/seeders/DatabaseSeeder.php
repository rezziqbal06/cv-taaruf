<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@cvtaaruf.local'],
            [
                'name' => 'Admin Taaruf',
                'password' => Hash::make('bismillah123'),
            ]
        );

        $this->call(TaarufSeeder::class);
    }
}
