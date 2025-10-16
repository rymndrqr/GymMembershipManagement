<?php

namespace Database\Seeders;
use App\Models\Trainers;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TrainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trainers = Trainers::factory()->count(10)->create();
    }
}
