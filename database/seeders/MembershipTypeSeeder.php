<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MembershipType;

class MembershipTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MembershipType::create([
            'name' => 'Harian',
            'price' => 5000,
            'duration_days' => 1,
        ]);

        MembershipType::create([
            'name' => 'Bulanan',
            'price' => 50000,
            'duration_days' => 30,
        ]);
    }
}
