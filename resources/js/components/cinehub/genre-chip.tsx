import { Link } from '@inertiajs/react';
import { genreChipStyle } from '@/lib/genre-colors';
import { cn } from '@/lib/utils';
import { index as moviesIndex } from '@/routes/movies';
import type { Genre } from '@/types/cinehub';

type GenreChipProps = {
    genre: Genre;
    /** Render as a link to the filtered browse page. */
    asLink?: boolean;
    className?: string;
};

/** Pill-shaped genre tag — DESIGN.md §9.5. */
export function GenreChip({
    genre,
    asLink = false,
    className,
}: GenreChipProps) {
    const classes = cn(
        'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium',
        asLink && 'transition hover:brightness-125',
        className,
    );

    if (asLink) {
        return (
            <Link
                href={moviesIndex({ query: { genre: genre.slug } })}
                style={genreChipStyle(genre.color_key)}
                className={classes}
            >
                {genre.name}
            </Link>
        );
    }

    return (
        <span style={genreChipStyle(genre.color_key)} className={classes}>
            {genre.name}
        </span>
    );
}
