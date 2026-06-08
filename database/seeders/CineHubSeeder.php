<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use App\Models\Person;
use App\Models\Review;
use App\Models\User;
use App\Services\Tmdb;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CineHubSeeder extends Seeder
{
    /**
     * Genres — the eight colour-mapped genres from DESIGN.md §3.5 plus neutral fallbacks.
     *
     * @var list<array{name: string, slug: string, color_key: string|null}>
     */
    private array $genres = [
        ['name' => 'Action', 'slug' => 'action', 'color_key' => 'action'],
        ['name' => 'Comedy', 'slug' => 'comedy', 'color_key' => 'comedy'],
        ['name' => 'Drama', 'slug' => 'drama', 'color_key' => 'drama'],
        ['name' => 'Horror', 'slug' => 'horror', 'color_key' => 'horror'],
        ['name' => 'Sci-Fi', 'slug' => 'sci-fi', 'color_key' => 'sci-fi'],
        ['name' => 'Romance', 'slug' => 'romance', 'color_key' => 'romance'],
        ['name' => 'Documentary', 'slug' => 'documentary', 'color_key' => 'documentary'],
        ['name' => 'Animation', 'slug' => 'animation', 'color_key' => 'animation'],
        ['name' => 'Thriller', 'slug' => 'thriller', 'color_key' => null],
        ['name' => 'Crime', 'slug' => 'crime', 'color_key' => null],
        ['name' => 'Adventure', 'slug' => 'adventure', 'color_key' => null],
        ['name' => 'Fantasy', 'slug' => 'fantasy', 'color_key' => null],
    ];

    /**
     * Curated titles. Synopses are original placeholder copy (DESIGN.md §14.5 — no lorem).
     *
     * @var list<array{title: string, year: int, runtime: int, type: string, rating: float, votes: int, hue: int, featured: bool, director: string, genres: list<string>, synopsis: string}>
     */
    private array $movies = [
        ['title' => 'The Shawshank Redemption', 'year' => 1994, 'runtime' => 142, 'type' => 'movie', 'rating' => 9.3, 'votes' => 2_900_000, 'hue' => 36, 'featured' => true, 'director' => 'Frank Darabont', 'genres' => ['drama', 'crime'], 'synopsis' => 'Sentenced to life for a crime he did not commit, a quiet banker forges an unlikely friendship and a patient plan inside the walls of Shawshank prison.'],
        ['title' => 'The Godfather', 'year' => 1972, 'runtime' => 175, 'type' => 'movie', 'rating' => 9.2, 'votes' => 2_000_000, 'hue' => 40, 'featured' => true, 'director' => 'Francis Ford Coppola', 'genres' => ['crime', 'drama'], 'synopsis' => 'The ageing patriarch of a crime dynasty hands control to his reluctant youngest son, who is slowly pulled into a world he swore to avoid.'],
        ['title' => 'The Dark Knight', 'year' => 2008, 'runtime' => 152, 'type' => 'movie', 'rating' => 9.0, 'votes' => 2_800_000, 'hue' => 210, 'featured' => true, 'director' => 'Christopher Nolan', 'genres' => ['action', 'crime', 'drama'], 'synopsis' => 'A masked vigilante and a crusading district attorney push Gotham toward order, until an agent of pure chaos forces every line to be redrawn.'],
        ['title' => 'Pulp Fiction', 'year' => 1994, 'runtime' => 154, 'type' => 'movie', 'rating' => 8.9, 'votes' => 2_200_000, 'hue' => 350, 'featured' => false, 'director' => 'Quentin Tarantino', 'genres' => ['crime', 'drama'], 'synopsis' => 'Hitmen, a boxer, and a mob boss\'s wife collide across a handful of stories told gloriously out of order.'],
        ['title' => 'Inception', 'year' => 2010, 'runtime' => 148, 'type' => 'movie', 'rating' => 8.8, 'votes' => 2_500_000, 'hue' => 220, 'featured' => true, 'director' => 'Christopher Nolan', 'genres' => ['action', 'sci-fi', 'adventure'], 'synopsis' => 'A thief who steals secrets from dreams is offered a clean slate if he can plant an idea instead of stealing one.'],
        ['title' => 'Interstellar', 'year' => 2014, 'runtime' => 169, 'type' => 'movie', 'rating' => 8.7, 'votes' => 2_100_000, 'hue' => 200, 'featured' => false, 'director' => 'Christopher Nolan', 'genres' => ['sci-fi', 'drama', 'adventure'], 'synopsis' => 'With Earth running out of time, a former pilot leads a mission through a wormhole to find humanity a new home among the stars.'],
        ['title' => 'Parasite', 'year' => 2019, 'runtime' => 132, 'type' => 'movie', 'rating' => 8.5, 'votes' => 950_000, 'hue' => 95, 'featured' => false, 'director' => 'Bong Joon-ho', 'genres' => ['drama', 'thriller'], 'synopsis' => 'A struggling family schemes their way into the household of the wealthy Parks, where the arrangement curdles into something neither side can control.'],
        ['title' => 'The Matrix', 'year' => 1999, 'runtime' => 136, 'type' => 'movie', 'rating' => 8.7, 'votes' => 2_000_000, 'hue' => 140, 'featured' => false, 'director' => 'Lana Wachowski', 'genres' => ['action', 'sci-fi'], 'synopsis' => 'A burnt-out hacker discovers that his entire reality is a simulation, and that a war for the real world is waiting on the other side.'],
        ['title' => 'Spirited Away', 'year' => 2001, 'runtime' => 125, 'type' => 'movie', 'rating' => 8.6, 'votes' => 850_000, 'hue' => 25, 'featured' => false, 'director' => 'Hayao Miyazaki', 'genres' => ['animation', 'fantasy', 'adventure'], 'synopsis' => 'Trapped in a spirit world of bathhouses and gods, a young girl must work and outwit a witch to free her parents and find her way home.'],
        ['title' => 'Whiplash', 'year' => 2014, 'runtime' => 106, 'type' => 'movie', 'rating' => 8.5, 'votes' => 1_000_000, 'hue' => 30, 'featured' => false, 'director' => 'Damien Chazelle', 'genres' => ['drama'], 'synopsis' => 'A promising drummer and a ruthless conservatory teacher push each other to the brink in pursuit of greatness, whatever it costs.'],
        ['title' => 'Get Out', 'year' => 2017, 'runtime' => 104, 'type' => 'movie', 'rating' => 7.7, 'votes' => 700_000, 'hue' => 270, 'featured' => false, 'director' => 'Jordan Peele', 'genres' => ['horror', 'thriller'], 'synopsis' => 'A weekend meeting the parents turns into a waking nightmare as a young man realises the welcome is hiding something monstrous.'],
        ['title' => 'La La Land', 'year' => 2016, 'runtime' => 128, 'type' => 'movie', 'rating' => 8.0, 'votes' => 650_000, 'hue' => 320, 'featured' => false, 'director' => 'Damien Chazelle', 'genres' => ['romance', 'drama', 'comedy'], 'synopsis' => 'A jazz pianist and an aspiring actress fall in love in Los Angeles, where ambition and romance keep pulling in opposite directions.'],
        ['title' => 'Mad Max: Fury Road', 'year' => 2015, 'runtime' => 120, 'type' => 'movie', 'rating' => 8.1, 'votes' => 1_100_000, 'hue' => 18, 'featured' => false, 'director' => 'George Miller', 'genres' => ['action', 'adventure', 'sci-fi'], 'synopsis' => 'Across a scorched wasteland, a drifter and a rebel commander flee a tyrant in one relentless, roaring chase for freedom.'],
        ['title' => 'The Grand Budapest Hotel', 'year' => 2014, 'runtime' => 99, 'type' => 'movie', 'rating' => 8.1, 'votes' => 850_000, 'hue' => 300, 'featured' => false, 'director' => 'Wes Anderson', 'genres' => ['comedy', 'adventure', 'drama'], 'synopsis' => 'A legendary concierge and his loyal lobby boy become entangled in the theft of a priceless painting and a fight over a vast fortune.'],
        ['title' => 'Blade Runner 2049', 'year' => 2017, 'runtime' => 164, 'type' => 'movie', 'rating' => 8.0, 'votes' => 650_000, 'hue' => 185, 'featured' => false, 'director' => 'Denis Villeneuve', 'genres' => ['sci-fi', 'drama'], 'synopsis' => 'A new blade runner unearths a secret that could shatter what little order remains, and goes searching for a man long vanished.'],
        ['title' => 'Coco', 'year' => 2017, 'runtime' => 105, 'type' => 'movie', 'rating' => 8.4, 'votes' => 580_000, 'hue' => 32, 'featured' => false, 'director' => 'Lee Unkrich', 'genres' => ['animation', 'adventure', 'fantasy'], 'synopsis' => 'A boy who dreams of music crosses into the Land of the Dead, where a long-buried family secret waits to be set right.'],
        ['title' => 'Knives Out', 'year' => 2019, 'runtime' => 130, 'type' => 'movie', 'rating' => 7.9, 'votes' => 720_000, 'hue' => 8, 'featured' => false, 'director' => 'Rian Johnson', 'genres' => ['comedy', 'crime', 'drama'], 'synopsis' => 'When a celebrated novelist dies on his birthday, a peculiar detective sifts a houseful of suspects to untangle who really did it.'],
        ['title' => 'Dune', 'year' => 2021, 'runtime' => 155, 'type' => 'movie', 'rating' => 8.0, 'votes' => 850_000, 'hue' => 38, 'featured' => false, 'director' => 'Denis Villeneuve', 'genres' => ['sci-fi', 'adventure', 'drama'], 'synopsis' => 'A noble heir is thrust onto a deadly desert world whose most valuable resource will decide the fate of empires.'],
        ['title' => 'Breaking Bad', 'year' => 2008, 'runtime' => 49, 'type' => 'series', 'rating' => 9.5, 'votes' => 2_200_000, 'hue' => 130, 'featured' => true, 'director' => 'Vince Gilligan', 'genres' => ['crime', 'drama', 'thriller'], 'synopsis' => 'A mild-mannered chemistry teacher with a terminal diagnosis turns to cooking meth, and discovers a ruthlessness he never knew he had.'],
        ['title' => 'Planet Earth II', 'year' => 2016, 'runtime' => 50, 'type' => 'series', 'rating' => 9.5, 'votes' => 160_000, 'hue' => 160, 'featured' => false, 'director' => 'David Attenborough', 'genres' => ['documentary'], 'synopsis' => 'From snow-capped peaks to teeming cities, an intimate journey across the planet\'s wildest habitats and the lives that cling to them.'],
    ];

    /**
     * Original review copy reused across seeded titles (DESIGN.md §14.5 — no lorem).
     *
     * @var list<string>
     */
    private array $reviewBodies = [
        'Holds up on a rewatch. The pacing is deliberate, but every scene earns its place.',
        'Gorgeous to look at, and the score does a lot of the emotional lifting.',
        'The performances carry this one — I was hooked from the very first act.',
        'A little long in the middle, but the ending lands with real weight.',
        'Not for everyone, yet I have not stopped thinking about it since the credits.',
        'Smart, stylish, and surprisingly funny when it wants to be.',
        'The craft is undeniable, even when the story plays it a touch safe.',
        'One of those rare films that genuinely rewards your full attention.',
        'Tense from start to finish. I forgot to breathe in a couple of scenes.',
        'Visually stunning, emotionally a little cold, and still absolutely worth it.',
    ];

    public function run(Tmdb $tmdb): void
    {
        // Prefer real IMDb data when the dumps have been downloaded; otherwise
        // fall back to the curated catalogue so the app still seeds offline.
        $imdbDir = storage_path('app/imdb');
        if (File::exists($imdbDir.'/title.basics.tsv.gz') && File::exists($imdbDir.'/title.ratings.tsv.gz')) {
            $this->command?->call('cinehub:import-imdb', ['--dir' => $imdbDir]);

            return;
        }

        $genres = collect($this->genres)->mapWithKeys(
            fn (array $genre) => [$genre['slug'] => Genre::create($genre)]
        );

        /** @var \Illuminate\Support\Collection<string, Person> $directors */
        $directors = collect();

        // A shared pool of performers reused as cast across the catalogue.
        $actors = Person::factory(40)->state(['known_for_department' => 'Acting'])->create();

        $users = User::factory(8)->create();
        $users->push(User::firstOrCreate(
            ['email' => 'demo@cinehub.test'],
            ['name' => 'Demo Curator', 'password' => 'password']
        ));

        foreach ($this->movies as $data) {
            // Pull real artwork when TMDb is configured; otherwise the UI falls
            // back to the typographic poster placeholders (DESIGN.md §8.6).
            $images = $tmdb->fetchImages($data['title'], $data['year'], $data['type']);

            $movie = Movie::create([
                'title' => $data['title'],
                'slug' => Str::slug($data['title']).'-'.$data['year'],
                'type' => $data['type'],
                'release_year' => $data['year'],
                'runtime_minutes' => $data['runtime'],
                'synopsis' => $data['synopsis'],
                'rating' => $data['rating'],
                'votes' => $data['votes'],
                'is_featured' => $data['featured'],
                'backdrop_hue' => $data['hue'],
                'poster_path' => $images['poster_path'] ?? null,
                'backdrop_path' => $images['backdrop_path'] ?? null,
            ]);

            $movie->genres()->attach(
                collect($data['genres'])->map(fn (string $slug) => $genres[$slug]->id)->all()
            );

            $director = $directors->get($data['director']) ?? tap(
                Person::factory()->create([
                    'name' => $data['director'],
                    'slug' => Str::slug($data['director']),
                    'known_for_department' => 'Directing',
                ]),
                fn (Person $person) => $directors->put($data['director'], $person)
            );

            $movie->people()->attach($director->id, [
                'role' => 'director',
                'character' => null,
                'credit_order' => 0,
            ]);

            $cast = $actors->random(fake()->numberBetween(5, 8));
            foreach ($cast->values() as $order => $person) {
                $movie->people()->attach($person->id, [
                    'role' => 'actor',
                    'character' => fake()->firstName().' '.fake()->lastName(),
                    'credit_order' => $order + 1,
                ]);
            }

            $reviewers = $users->random(fake()->numberBetween(2, 5));
            foreach ($reviewers as $user) {
                Review::create([
                    'movie_id' => $movie->id,
                    'user_id' => $user->id,
                    'rating' => fake()->randomFloat(1, max(1, $data['rating'] - 2), min(10, $data['rating'] + 0.5)),
                    'body' => fake()->randomElement($this->reviewBodies),
                    'created_at' => fake()->dateTimeBetween('-1 year'),
                ]);
            }
        }
    }
}
