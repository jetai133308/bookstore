<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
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

        $users = collect([$demo])->merge(User::factory(5)->create());

        $items = $this->fetchBooks();

        if (count($items) === 0) {
            // Rezervë: nëse API nuk përgjigjet, përdorim factory
            foreach ($users as $user) {
                Book::factory(3)->for($user)->create();
            }

            return;
        }

        foreach ($items as $i => $item) {
            $year = $item['first_publish_year'] ?? null;

            $users[$i % $users->count()]->books()->create([
                'title' => Str::limit($item['title'], 250, ''),
                'author' => Str::limit($item['author_name'][0] ?? 'I panjohur', 250, ''),
                'description' => 'Libër i botuar'
                    .($year ? " për herë të parë në {$year}" : '')
                    .'. Të dhënat vijnë nga Open Library.',
                'price' => fake()->randomFloat(2, 5, 60),
            ]);
        }
    }

    private function fetchBooks(): array
    {
        try {
            $response = Http::withUserAgent('BookStore school project')
                ->timeout(15)
                ->get('https://openlibrary.org/search.json', [
                    'q' => 'subject:fiction',
                    'limit' => 30,
                    'page' => random_int(1, 10),
                    'fields' => 'title,author_name,first_publish_year',
                ]);

            return $response->successful()
                ? collect($response->json('docs') ?? [])->filter(fn ($d) => isset($d['title']))->values()->all()
                : [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}
