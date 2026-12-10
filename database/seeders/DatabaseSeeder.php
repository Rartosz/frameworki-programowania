<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Uruchamiane przez: php artisan db:seed (albo migrate:fresh --seed).
     */
    public function run(): void
    {
        $this->call(OfferSeeder::class);
    }
}
