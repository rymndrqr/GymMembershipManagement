<?php

namespace Database\Seeders;
use App\Models\Members;
use app\Models\Sessions;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        Members::factory()->count(20)->create();
    }
}
