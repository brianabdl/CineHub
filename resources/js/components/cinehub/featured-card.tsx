import { Link } from '@inertiajs/react';
import { Info } from 'lucide-react';
import { formatRuntime } from '@/lib/format';
import { show as movieShow } from '@/routes/movies';
import type { MovieDetail } from '@/types/cinehub';
import { Button } from './button';
import { GenreChip } from './genre-chip';
import { PosterArt } from './poster-art';
import { RatingBadge } from './rating-badge';

/** Full-width hero featured card — DESIGN.md §9.3 and §10.1. */
export function FeaturedCard({ movie }: { movie: MovieDetail }) {
    const runtime = formatRuntime(movie.runtime_minutes);

    return (
        <section className="relative overflow-hidden rounded-[16px] bg-reel-charcoal">
            <div className="aspect-[16/9] max-h-[60vh] w-full">
                <PosterArt
                    title={movie.title}
                    hue={movie.backdrop_hue}
                    src={movie.backdrop_url}
                    alt={`${movie.title} backdrop`}
                    width={1280}
                    height={720}
                    showTitle={false}
                />
            </div>

            <div className="scrim-bottom absolute inset-0" aria-hidden />

            <div className="absolute inset-x-0 bottom-0 max-w-2xl space-y-4 p-6 md:p-10">
                {movie.genres && movie.genres.length > 0 && (
                    <div className="flex flex-wrap gap-2">
                        {movie.genres.map((genre) => (
                            <GenreChip key={genre.slug} genre={genre} />
                        ))}
                    </div>
                )}

                <h1 className="font-display text-5xl leading-none tracking-wide text-screen md:text-6xl">
                    {movie.title}
                </h1>

                <div className="tabular flex flex-wrap items-center gap-3 text-sm text-subtitle">
                    <RatingBadge rating={movie.rating} size="lg" />
                    <span>{movie.release_year}</span>
                    {runtime && (
                        <>
                            <span aria-hidden>•</span>
                            <span>{runtime}</span>
                        </>
                    )}
                    <span aria-hidden>•</span>
                    <span className="capitalize">{movie.type}</span>
                </div>

                {movie.synopsis && (
                    <p className="line-clamp-3 max-w-xl text-[17px] leading-relaxed text-screen/85">
                        {movie.synopsis}
                    </p>
                )}

                <div className="pt-1">
                    <Button asChild>
                        <Link href={movieShow(movie.slug)}>
                            <Info size={18} aria-hidden />
                            View details
                        </Link>
                    </Button>
                </div>
            </div>
        </section>
    );
}
