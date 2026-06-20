<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat 15 event dummy otomatis
        Event::factory(15)->create();

        // (Opsional) Buat 10 user biasa
        User::factory(10)->create();
    }
}
