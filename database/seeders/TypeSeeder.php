<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Type;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Type::create(['name' => 'Aventura']);
        Type::create(['name' => 'Relajación']);
        Type::create(['name' => 'Cultural']);
        Type::create(['name' => 'De lujo']);
        Type::create(['name' => 'Ecológica']);
    }
}
