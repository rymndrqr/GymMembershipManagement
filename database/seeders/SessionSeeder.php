<?php

namespace Database\Seeders;
use App\Models\Sessions;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sessions::factory()->count(20)->create();
    }
}
