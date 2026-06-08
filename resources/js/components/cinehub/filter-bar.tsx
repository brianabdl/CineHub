import { ArrowUpDown, SlidersHorizontal } from 'lucide-react';
import type { Genre, MovieFilters } from '@/types/cinehub';

type FilterPatch = Partial<Record<keyof MovieFilters, string | number | null>>;

type FilterBarProps = {
    genres: Genre[];
    filters: MovieFilters;
    onChange: (patch: FilterPatch) => void;
};

const SELECT_CLASSES =
    'h-9 rounded-[8px] border border-reel-filmstrip bg-reel-charcoal px-3 text-sm text-screen transition focus:border-amber focus:outline-none focus:ring-[3px] focus:ring-amber/10';

/** Sticky filters + sort bar for the browse page — DESIGN.md §10.2. */
export function FilterBar({ genres, filters, onChange }: FilterBarProps) {
    return (
        <div className="sticky top-16 z-30 -mx-4 border-b border-reel-filmstrip bg-reel-black/80 px-4 py-3 backdrop-blur-md">
            <div className="flex flex-wrap items-center gap-3">
                <span className="flex items-center gap-1.5 text-sm font-medium text-subtitle">
                    <SlidersHorizontal size={16} aria-hidden />
                    Filters
                </span>

                <label className="sr-only" htmlFor="filter-type">
                    Type
                </label>
                <select
                    id="filter-type"
                    className={SELECT_CLASSES}
                    value={filters.type ?? ''}
                    onChange={(event) =>
                        onChange({ type: event.target.value || null })
                    }
                >
                    <option value="">All types</option>
                    <option value="movie">Movies</option>
                    <option value="series">Series</option>
                </select>

                <label className="sr-only" htmlFor="filter-genre">
                    Genre
                </label>
                <select
                    id="filter-genre"
                    className={SELECT_CLASSES}
                    value={filters.genre ?? ''}
                    onChange={(event) =>
                        onChange({ genre: event.target.value || null })
                    }
                >
                    <option value="">All genres</option>
                    {genres.map((genre) => (
                        <option key={genre.slug} value={genre.slug}>
                            {genre.name}
                        </option>
                    ))}
                </select>

                <label className="sr-only" htmlFor="filter-rating">
                    Minimum rating
                </label>
                <select
                    id="filter-rating"
                    className={SELECT_CLASSES}
                    value={filters.min_rating ?? ''}
                    onChange={(event) =>
                        onChange({ min_rating: event.target.value || null })
                    }
                >
                    <option value="">Any rating</option>
                    <option value="7">7+</option>
                    <option value="8">8+</option>
                    <option value="9">9+</option>
                </select>

                <div className="ml-auto flex items-center gap-1.5">
                    <ArrowUpDown
                        size={16}
                        className="text-subtitle"
                        aria-hidden
                    />
                    <label className="sr-only" htmlFor="filter-sort">
                        Sort
                    </label>
                    <select
                        id="filter-sort"
                        className={SELECT_CLASSES}
                        value={filters.sort}
                        onChange={(event) =>
                            onChange({ sort: event.target.value })
                        }
                    >
                        <option value="top_rated">Top rated</option>
                        <option value="most_voted">Most voted</option>
                        <option value="newest">Newest</option>
                        <option value="oldest">Oldest</option>
                        <option value="title">Title (A–Z)</option>
                    </select>
                </div>
            </div>
        </div>
    );
}
