<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\MejaSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\PesananSeeder;
use Database\Seeders\PesananMenuSeeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            MejaSeeder::class,
            MenuSeeder::class,
            PesananSeeder::class,
            PesananMenuSeeder::class,
            UserSeeder::class,
        ]);
    }
}