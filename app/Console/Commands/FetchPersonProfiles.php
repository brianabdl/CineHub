<?php

namespace App\Console\Commands;

use App\Models\Person;
use App\Services\Tmdb;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('cinehub:fetch-profiles {--force : Re-fetch people who already have a profile photo}')]
#[Description('Backfill cast/crew profile photos from TMDb')]
class FetchPersonProfiles extends Command
{
    public function handle(Tmdb $tmdb): int
    {
        if (! $tmdb->isConfigured()) {
            $this->components->error('No TMDb credentials found. Set TMDB_API_TOKEN (or TMDB_API_KEY) in your .env.');

            return self::FAILURE;
        }

        $query = Person::query()
            ->when(! $this->option('force'), fn ($q) => $q->whereNull('profile_path'));

        $people = $query->get();

        if ($people->isEmpty()) {
            $this->components->info('Everyone already has a profile photo. Use --force to re-fetch.');

            return self::SUCCESS;
        }

        $matched = 0;
        $missed = 0;

        $this->withProgressBar($people, function (Person $person) use ($tmdb, &$matched, &$missed) {
            $profile = $tmdb->fetchProfile($person->name, $person->nconst);

            if ($profile === null || blank($profile['profile_path'])) {
                $missed++;

                return;
            }

            $person->update(['profile_path' => $profile['profile_path']]);

            $matched++;
        });

        $this->newLine(2);
        $this->components->info("Profile photos updated for {$matched} person/people; {$missed} had no TMDb match.");

        return self::SUCCESS;
    }
}
