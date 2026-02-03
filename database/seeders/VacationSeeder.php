<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Vacation;
use App\Models\Photo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use App\Models\Type;

class VacationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('es_ES');
        
        $typeIds = Type::pluck('id')->all();

        foreach(range(1, 120) as $i) {

            $position = array_rand($typeIds);
            $idtype = $typeIds[$position];

            $imageUrl = 'https://picsum.photos/seed/' . Str::random(10) . '/800/600';

            $imagePath = 'images/' . Str::random(10) . '.jpg';

            $vacation = Vacation::create([
                'title'             => $faker->sentence(3),
                'description'       => $faker->paragraph(3),
                'price'             => $faker->numberBetween(80, 350),
                'country'           => $faker->country(),
                'idtype'            => $idtype,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            Photo::create([
                'idvacation' => $vacation->id,
                'path'       => $imagePath,
            ]);
        }
    }
}
