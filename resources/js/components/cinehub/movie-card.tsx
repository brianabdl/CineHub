import { Link } from '@inertiajs/react';
import { Star } from 'lucide-react';
import { formatRating, formatRuntime } from '@/lib/format';
import { cn } from '@/lib/utils';
import { show as movieShow } from '@/routes/movies';
import type { MovieCard as MovieCardType } from '@/types/cinehub';
import { PosterArt } from './poster-art';

type MovieCardProps = {
    movie: MovieCardType;
    className?: string;
};

/** Poster-led movie card — DESIGN.md §9.3. */
export function MovieCard({ movie, className }: MovieCardProps) {
    const runtime = formatRuntime(movie.runtime_minutes);

    return (
        <Link
            href={movieShow(movie.slug)}
            className={cn(
                'group block overflow-hidden rounded-[12px] bg-reel-charcoal transition duration-200 ease-[var(--ease-standard)] hover:-translate-y-0.5 hover:shadow-elev-2',
                className,
            )}
        >
            <div className="relative aspect-[2/3] overflow-hidden bg-reel-marquee">
                <div className="h-full w-full transition-transform duration-200 ease-[var(--ease-standard)] group-hover:scale-[1.04]">
                    <PosterArt
                        title={movie.title}
                        hue={movie.backdrop_hue}
                        src={movie.poster_url}
                        alt={`${movie.title} (${movie.release_year}) poster`}
                        width={240}
                        height={360}
                    />
                </div>
                {movie.type === 'series' && (
                    <span className="absolute top-2 left-2 rounded-[4px] bg-reel-black/80 px-2 py-0.5 text-[11px] font-semibold tracking-wide text-screen uppercase backdrop-blur">
                        Series
                    </span>
                )}
            </div>
            <div className="p-3">
                <h4 className="line-clamp-2 font-semibold text-screen transition group-hover:text-amber">
                    {movie.title}
                </h4>
                <p className="tabular mt-1 flex items-center gap-1.5 text-xs text-subtitle">
                    <span>{movie.release_year}</span>
                    {runtime && (
                        <>
                            <span aria-hidden>•</span>
                            <span>{runtime}</span>
                        </>
                    )}
                    {movie.rating > 0 && (
                        <>
                            <span aria-hidden>•</span>
                            <span className="inline-flex items-center gap-0.5">
                                <Star
                                    size={12}
                                    className="text-amber"
                                    fill="currentColor"
                                    strokeWidth={0}
                                    aria-hidden
                                />
                                {formatRating(movie.rating)}
                            </span>
                        </>
                    )}
                </p>
            </div>
        </Link>
    );
}
