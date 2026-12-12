<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Përdorues demo për ta provuar aplikacionin
        $demo = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $demo->books()->createMany([
            [
                'title' => 'Kronikë në gur',
                'author' => 'Ismail Kadare',
                'description' => 'Roman për qytetin e Gjirokastrës gjatë Luftës së Dytë Botërore.',
                'price' => 12.50,
            ],
            [
                'title' => 'Gjenerali i ushtrisë së vdekur',
                'author' => 'Ismail Kadare',
                'description' => 'Roman për një gjeneral italian që kthehet në Shqipëri.',
                'price' => 10.00,
            ],
        ]);

        // Përdorues dhe libra të rastësishëm (factory)
        $this->call(DemoSeeder::class);
    }
}
