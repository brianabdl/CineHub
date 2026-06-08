import { Head } from '@inertiajs/react';
import { MovieGrid } from '@/components/cinehub/movie-grid';
import { MovieRow } from '@/components/cinehub/movie-row';
import { PersonAvatar } from '@/components/cinehub/person-avatar';
import type {
    Collection,
    MovieCard,
    PersonCredits,
    Person,
} from '@/types/cinehub';

type PeopleShowProps = {
    person: { data: Person };
    knownFor: Collection<MovieCard>;
    credits: PersonCredits[];
};

const ROLE_LABELS: Record<string, string> = {
    actor: 'Acting',
    director: 'Directing',
    writer: 'Writing',
    producer: 'Producing',
};

function lifespan(person: Person): string | null {
    if (!person.birth_year) {
        return null;
    }

    return person.death_year
        ? `${person.birth_year} – ${person.death_year}`
        : `Born ${person.birth_year}`;
}

export default function PeopleShow({
    person,
    knownFor,
    credits,
}: PeopleShowProps) {
    const subject = person.data;
    const years = lifespan(subject);

    return (
        <>
            <Head title={subject.name} />

            <div className="space-y-12">
                <header className="flex flex-col items-start gap-6 sm:flex-row sm:items-center">
                    <PersonAvatar
                        name={subject.name}
                        src={subject.profile_url}
                        size={160}
                        shape="rounded"
                    />
                    <div className="space-y-2">
                        <h1 className="font-display text-5xl tracking-wide text-screen md:text-6xl">
                            {subject.name}
                        </h1>
                        <p className="tabular flex flex-wrap items-center gap-2 text-subtitle">
                            {subject.known_for_department && (
                                <span>{subject.known_for_department}</span>
                            )}
                            {subject.known_for_department && years && (
                                <span aria-hidden>•</span>
                            )}
                            {years && <span>{years}</span>}
                        </p>
                        {subject.biography && (
                            <p className="max-w-[70ch] pt-2 text-[15px] leading-relaxed text-screen/85">
                                {subject.biography}
                            </p>
                        )}
                    </div>
                </header>

                {knownFor.data.length > 0 && (
                    <MovieRow title="Known For" movies={knownFor.data} />
                )}

                {credits.map((group) => (
                    <section key={group.role} className="space-y-4">
                        <h2 className="font-display text-3xl tracking-wide text-screen">
                            {ROLE_LABELS[group.role] ?? group.role}
                        </h2>
                        <MovieGrid movies={group.movies} />
                    </section>
                ))}
            </div>
        </>
    );
}
