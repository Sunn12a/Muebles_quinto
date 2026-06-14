<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ❌ Aquí estaba el bloque de "User::factory()" que causaba el error.
        // Lo dejamos limpio y llamamos a tu seeder maestro:

        $this->call([
            MueblesQuintoSeeder::class,
        ]);
    }
}
