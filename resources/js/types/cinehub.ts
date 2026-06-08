export type MovieType = 'movie' | 'series';

export type Genre = {
    name: string;
    slug: string;
    color_key: string | null;
    movies_count?: number;
};

export type MovieCard = {
    slug: string;
    title: string;
    type: MovieType;
    release_year: number | null;
    runtime_minutes: number | null;
    rating: number;
    votes: number;
    backdrop_hue: number;
    poster_url: string | null;
    genres?: Genre[];
};

export type Credit = {
    name: string;
    slug: string;
    profile_url: string | null;
    role: 'actor' | 'director' | 'writer' | 'producer';
    character: string | null;
    credit_order: number;
};

export type Review = {
    id: number;
    rating: number;
    body: string;
    author: string | null;
    created_at: string | null;
    created_at_label: string | null;
};

export type MovieDetail = MovieCard & {
    original_title: string | null;
    synopsis: string | null;
    language: string;
    backdrop_url: string | null;
    cast: Credit[];
    crew: Credit[];
    reviews: Review[];
    in_watchlist?: boolean;
};

export type MyReview = {
    id: number;
    rating: number;
    body: string;
    created_at: string | null;
    created_at_label: string | null;
    movie: {
        slug: string;
        title: string;
        release_year: number | null;
    };
};

export type Person = {
    name: string;
    slug: string;
    birth_year: number | null;
    death_year: number | null;
    known_for_department: string | null;
    biography: string | null;
    profile_url: string | null;
};

export type PersonCredits = {
    role: string;
    movies: MovieCard[];
};

export type MovieFilters = {
    q: string;
    genre: string | null;
    type: MovieType | null;
    year_min: number | null;
    year_max: number | null;
    min_rating: number | null;
    sort: string;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

/**
 * Shape produced by an Eloquent resource collection over a paginator.
 * Note: the page-link array lives at `meta.links`; the top-level `links`
 * is the first/last/prev/next object.
 */
export type Paginated<T> = {
    data: T[];
    links: {
        first: string | null;
        last: string | null;
        prev: string | null;
        next: string | null;
    };
    meta: {
        current_page: number;
        last_page: number;
        from: number | null;
        to: number | null;
        total: number;
        per_page: number;
        links: PaginationLink[];
    };
};

/** Shape produced by an Eloquent resource collection without pagination. */
export type Collection<T> = {
    data: T[];
};
