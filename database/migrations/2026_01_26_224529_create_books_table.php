<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Kronikë në gur',
            'author' => 'Ismail Kadare',
            'description' => 'Roman për qytetin e Gjirokastrës gjatë Luftës së Dytë Botërore.',
            'price' => 12.50,
        ]);

        Book::create([
            'title' => 'Gjenerali i ushtrisë së vdekur',
            'author' => 'Ismail Kadare',
            'description' => 'Roman për një gjeneral italian që kthehet në Shqipëri për të gjetur eshtrat e ushtarëve të rënë.',
            'price' => 10.00,
        ]);

        Book::create([
            'title' => 'Pallati i ëndrrave',
            'author' => 'Ismail Kadare',
            'description' => 'Roman për një institucion misterioz që mbledh dhe interpreton ëndrrat e qytetarëve.',
            'price' => 11.00,
        ]);
    }
}
