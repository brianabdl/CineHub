import { Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import type { MovieCard as MovieCardType } from '@/types/cinehub';
import { MovieCard } from './movie-card';

type MovieRowProps = {
    title: string;
    movies: MovieCardType[];
    /** Optional "view all" destination shown beside the heading. */
    seeAllHref?: InertiaLinkProps['href'];
};

/**
 * Horizontal, snap-scrolling row of movie cards — the homepage carousel
 * pattern from DESIGN.md §6.3 and §10.1.
 */
export function MovieRow({ title, movies, seeAllHref }: MovieRowProps) {
    if (movies.length === 0) {
        return null;
    }

    return (
        <section className="space-y-4">
            <div className="flex items-end justify-between gap-4">
                <h2 className="font-display text-3xl tracking-wide text-screen">
                    {title}
                </h2>
                {seeAllHref && (
                    <Link
                        href={seeAllHref}
                        className="inline-flex items-center gap-1 text-sm font-medium text-subtitle transition hover:text-amber"
                    >
                        View all
                        <ChevronRight size={16} aria-hidden />
                    </Link>
                )}
            </div>

            <div className="no-scrollbar -mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2">
                {movies.map((movie) => (
                    <div
                        key={movie.slug}
                        className="w-[150px] shrink-0 snap-start sm:w-[170px]"
                    >
                        <MovieCard movie={movie} />
                    </div>
                ))}
            </div>
        </section>
    );
}
