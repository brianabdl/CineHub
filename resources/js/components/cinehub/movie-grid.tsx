import type { MovieCard as MovieCardType } from '@/types/cinehub';
import { MovieCard } from './movie-card';
import { MovieCardSkeleton } from './movie-card-skeleton';

type MovieGridProps = {
    movies: MovieCardType[];
    /** Render shimmer placeholders instead of cards. */
    loading?: boolean;
    skeletonCount?: number;
};

/** Responsive poster grid — column counts per DESIGN.md §6.3. */
export function MovieGrid({
    movies,
    loading = false,
    skeletonCount = 12,
}: MovieGridProps) {
    const gridClasses =
        'grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 md:grid-cols-4 lg:grid-cols-5 lg:gap-5 xl:grid-cols-6 xl:gap-6';

    if (loading) {
        return (
            <div className={gridClasses}>
                {Array.from({ length: skeletonCount }).map((_, index) => (
                    <MovieCardSkeleton key={index} />
                ))}
            </div>
        );
    }

    return (
        <div className={gridClasses}>
            {movies.map((movie) => (
                <MovieCard key={movie.slug} movie={movie} />
            ))}
        </div>
    );
}
