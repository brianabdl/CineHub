import { Head, Link } from '@inertiajs/react';
import { FeaturedCard } from '@/components/cinehub/featured-card';
import { GenreChip } from '@/components/cinehub/genre-chip';
import { MovieRow } from '@/components/cinehub/movie-row';
import { index as moviesIndex } from '@/routes/movies';
import type {
    Collection,
    Genre,
    MovieCard,
    MovieDetail,
} from '@/types/cinehub';

type HomeProps = {
    featured: { data: MovieDetail } | null;
    trending: Collection<MovieCard>;
    topRated: Collection<MovieCard>;
    newReleases: Collection<MovieCard>;
    genres: Collection<Genre>;
};

export default function Home({
    featured,
    trending,
    topRated,
    newReleases,
    genres,
}: HomeProps) {
    return (
        <>
            <Head title="Home" />

            <div className="space-y-12">
                {featured && <FeaturedCard movie={featured.data} />}

                <MovieRow
                    title="Trending Now"
                    movies={trending.data}
                    seeAllHref={moviesIndex({ query: { sort: 'most_voted' } })}
                />
                <MovieRow
                    title="Top Rated"
                    movies={topRated.data}
                    seeAllHref={moviesIndex({ query: { sort: 'top_rated' } })}
                />
                <MovieRow
                    title="New This Week"
                    movies={newReleases.data}
                    seeAllHref={moviesIndex({ query: { sort: 'newest' } })}
                />

                <section className="space-y-4">
                    <h2 className="font-display text-3xl tracking-wide text-screen">
                        Browse by Genre
                    </h2>
                    <div className="flex flex-wrap gap-3">
                        {genres.data.map((genre) => (
                            <Link
                                key={genre.slug}
                                href={moviesIndex({
                                    query: { genre: genre.slug },
                                })}
                                className="group flex items-center gap-3 rounded-[12px] border border-reel-filmstrip bg-reel-charcoal px-4 py-3 transition hover:border-amber/40 hover:bg-reel-marquee"
                            >
                                <GenreChip genre={genre} />
                                {typeof genre.movies_count === 'number' && (
                                    <span className="tabular text-sm text-subtitle">
                                        {genre.movies_count}
                                    </span>
                                )}
                            </Link>
                        ))}
                    </div>
                </section>
            </div>
        </>
    );
}
