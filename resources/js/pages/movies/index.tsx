import { Head, router } from '@inertiajs/react';
import { SearchX } from 'lucide-react';
import { useState } from 'react';
import type { FormEvent } from 'react';
import { Button } from '@/components/cinehub/button';
import { EmptyState } from '@/components/cinehub/empty-state';
import { FilterBar } from '@/components/cinehub/filter-bar';
import { MovieGrid } from '@/components/cinehub/movie-grid';
import { Pagination } from '@/components/cinehub/pagination';
import { SearchInput } from '@/components/cinehub/search-input';
import { formatVotes } from '@/lib/format';
import { index as moviesIndex } from '@/routes/movies';
import type {
    Genre,
    MovieCard,
    MovieFilters,
    Paginated,
} from '@/types/cinehub';

type MoviesIndexProps = {
    movies: Paginated<MovieCard>;
    genres: Genre[];
    filters: MovieFilters;
};

type FilterPatch = Partial<Record<keyof MovieFilters, string | number | null>>;

export default function MoviesIndex({
    movies,
    genres,
    filters,
}: MoviesIndexProps) {
    // Local search text seeds from the active query. We let Inertia remount the
    // page on navigation (no preserveState), so this re-initialises naturally
    // whenever the query changes — no syncing effect required.
    const [term, setTerm] = useState(filters.q ?? '');

    const applyFilters = (patch: FilterPatch) => {
        const next: Record<string, string | number> = {};
        const merged = { ...filters, ...patch };

        (Object.keys(merged) as (keyof MovieFilters)[]).forEach((key) => {
            const value = merged[key];

            if (
                value !== null &&
                value !== undefined &&
                value !== '' &&
                !(key === 'sort' && value === 'top_rated')
            ) {
                next[key] = value;
            }
        });

        router.get(
            moviesIndex({ query: next }).url,
            {},
            { preserveScroll: true, replace: true },
        );
    };

    const submitSearch = (event: FormEvent) => {
        event.preventDefault();
        applyFilters({ q: term || null });
    };

    const activeChips = [
        filters.q && { key: 'q' as const, label: `“${filters.q}”` },
        filters.genre && {
            key: 'genre' as const,
            label:
                genres.find((g) => g.slug === filters.genre)?.name ??
                filters.genre,
        },
        filters.type && {
            key: 'type' as const,
            label: filters.type === 'series' ? 'Series' : 'Movies',
        },
        filters.min_rating && {
            key: 'min_rating' as const,
            label: `${filters.min_rating}+ rating`,
        },
    ].filter(Boolean) as { key: keyof MovieFilters; label: string }[];

    const hasActiveFilters = activeChips.length > 0;

    return (
        <>
            <Head title="Browse" />

            <div className="space-y-6">
                <div className="space-y-2">
                    <h1 className="font-display text-4xl tracking-wide text-screen">
                        Browse
                    </h1>
                    <form onSubmit={submitSearch}>
                        <SearchInput
                            value={term}
                            onValueChange={setTerm}
                            onClear={() => applyFilters({ q: null })}
                            size="hero"
                            placeholder="Search films, people, and series"
                        />
                    </form>
                </div>

                <FilterBar
                    genres={genres}
                    filters={filters}
                    onChange={applyFilters}
                />

                <div className="flex flex-wrap items-center gap-3">
                    <p className="tabular text-sm text-subtitle">
                        {formatVotes(movies.meta.total)}{' '}
                        {movies.meta.total === 1 ? 'title' : 'titles'}
                    </p>
                    {activeChips.map((chip) => (
                        <button
                            key={chip.key}
                            type="button"
                            onClick={() => applyFilters({ [chip.key]: null })}
                            className="inline-flex items-center gap-1.5 rounded-full bg-reel-spotlight px-3 py-1 text-sm text-screen transition hover:bg-reel-marquee"
                        >
                            {chip.label}
                            <span aria-hidden className="text-subtitle">
                                ×
                            </span>
                        </button>
                    ))}
                    {hasActiveFilters && (
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={() =>
                                router.get(
                                    moviesIndex().url,
                                    {},
                                    { preserveScroll: true },
                                )
                            }
                        >
                            Clear all
                        </Button>
                    )}
                </div>

                {movies.data.length > 0 ? (
                    <>
                        <MovieGrid movies={movies.data} />
                        <Pagination links={movies.meta.links} />
                    </>
                ) : (
                    <EmptyState
                        icon={SearchX}
                        title="No results match your filters"
                        description="Try a different search or loosen a filter to see more titles."
                    >
                        <Button
                            variant="secondary"
                            onClick={() => router.get(moviesIndex().url)}
                        >
                            Clear filters
                        </Button>
                    </EmptyState>
                )}
            </div>
        </>
    );
}
