import { Head, Link, router, usePage } from '@inertiajs/react';
import { Bookmark, BookmarkCheck, Clock, Globe, Share2 } from 'lucide-react';
import { toast } from 'sonner';
import { Button } from '@/components/cinehub/button';
import { GenreChip } from '@/components/cinehub/genre-chip';
import { MovieCard } from '@/components/cinehub/movie-card';
import { PersonCard } from '@/components/cinehub/person-card';
import { PosterArt } from '@/components/cinehub/poster-art';
import { RatingBadge } from '@/components/cinehub/rating-badge';
import { ReviewCard } from '@/components/cinehub/review-card';
import { ReviewForm } from '@/components/cinehub/review-form';
import { formatRuntime, formatVotes } from '@/lib/format';
import { login } from '@/routes';
import { toggle as toggleWatchlist } from '@/routes/watchlist';
import type { Auth } from '@/types';
import type {
    Collection,
    MovieCard as MovieCardType,
    MovieDetail,
} from '@/types/cinehub';

type MovieShowProps = {
    movie: { data: MovieDetail };
    related: Collection<MovieCardType>;
    hasReviewed: boolean;
};

export default function MovieShow({
    movie,
    related,
    hasReviewed,
}: MovieShowProps) {
    const film = movie.data;
    const { auth } = usePage<{ auth: Auth }>().props;
    const runtime = formatRuntime(film.runtime_minutes);
    const directors = film.crew.filter((credit) => credit.role === 'director');

    const onWatchlist = () => {
        router.post(
            toggleWatchlist(film.slug).url,
            {},
            { preserveScroll: true },
        );
    };

    const onShare = async () => {
        try {
            await navigator.clipboard.writeText(window.location.href);
            toast.success('Link copied to clipboard');
        } catch {
            toast.error('Could not copy the link');
        }
    };

    return (
        <>
            <Head title={film.title} />

            {/* Backdrop hero — full-bleed within the layout container. */}
            <section className="relative -mx-4 -mt-16 md:-mx-8">
                <div className="aspect-[16/9] max-h-[70vh] w-full">
                    <PosterArt
                        title={film.title}
                        hue={film.backdrop_hue}
                        src={film.backdrop_url ?? film.poster_url}
                        alt={`${film.title} backdrop`}
                        width={1280}
                        height={720}
                        showTitle={false}
                    />
                </div>
                <div className="scrim-bottom absolute inset-0" aria-hidden />

                <div className="absolute inset-x-0 bottom-0">
                    <div className="mx-auto max-w-[1280px] space-y-4 px-4 pb-8 md:px-8">
                        {film.genres && film.genres.length > 0 && (
                            <div className="flex flex-wrap gap-2">
                                {film.genres.map((genre) => (
                                    <GenreChip
                                        key={genre.slug}
                                        genre={genre}
                                        asLink
                                    />
                                ))}
                            </div>
                        )}

                        <div>
                            <h1 className="font-display text-5xl leading-none tracking-wide text-screen md:text-7xl">
                                {film.title}
                            </h1>
                            {film.original_title &&
                                film.original_title !== film.title && (
                                    <p className="mt-1 text-sm text-subtitle italic">
                                        {film.original_title}
                                    </p>
                                )}
                        </div>

                        <div className="tabular flex flex-wrap items-center gap-3 text-sm text-subtitle">
                            <RatingBadge rating={film.rating} size="lg" />
                            <span>{formatVotes(film.votes)} votes</span>
                            <span aria-hidden>•</span>
                            <span>{film.release_year}</span>
                            {runtime && (
                                <>
                                    <span aria-hidden>•</span>
                                    <span>{runtime}</span>
                                </>
                            )}
                            <span aria-hidden>•</span>
                            <span className="capitalize">{film.type}</span>
                        </div>

                        <div className="flex flex-wrap gap-3 pt-1">
                            {auth.user ? (
                                <Button
                                    variant={
                                        film.in_watchlist
                                            ? 'secondary'
                                            : 'primary'
                                    }
                                    onClick={onWatchlist}
                                >
                                    {film.in_watchlist ? (
                                        <>
                                            <BookmarkCheck
                                                size={18}
                                                aria-hidden
                                            />
                                            In watchlist
                                        </>
                                    ) : (
                                        <>
                                            <Bookmark size={18} aria-hidden />
                                            Add to watchlist
                                        </>
                                    )}
                                </Button>
                            ) : (
                                <Button variant="primary" asChild>
                                    <Link href={login()}>
                                        <Bookmark size={18} aria-hidden />
                                        Sign in to save
                                    </Link>
                                </Button>
                            )}
                            <Button variant="secondary" onClick={onShare}>
                                <Share2 size={18} aria-hidden />
                                Share
                            </Button>
                        </div>
                    </div>
                </div>
            </section>

            <div className="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-3">
                <div className="space-y-10 lg:col-span-2">
                    {film.synopsis && (
                        <section className="space-y-3">
                            <h2 className="text-2xl font-bold text-screen">
                                Synopsis
                            </h2>
                            <p className="max-w-[75ch] text-[17px] leading-relaxed text-screen/90">
                                {film.synopsis}
                            </p>
                        </section>
                    )}

                    {film.cast.length > 0 && (
                        <section className="space-y-4">
                            <h2 className="text-2xl font-bold text-screen">
                                Cast
                            </h2>
                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                {film.cast.map((credit) => (
                                    <PersonCard
                                        key={`${credit.slug}-${credit.credit_order}`}
                                        credit={credit}
                                    />
                                ))}
                            </div>
                        </section>
                    )}

                    {film.crew.length > 0 && (
                        <section className="space-y-4">
                            <h2 className="text-2xl font-bold text-screen">
                                Crew
                            </h2>
                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                {film.crew.map((credit) => (
                                    <PersonCard
                                        key={`${credit.slug}-${credit.role}`}
                                        credit={credit}
                                    />
                                ))}
                            </div>
                        </section>
                    )}

                    <section className="space-y-4">
                        <h2 className="text-2xl font-bold text-screen">
                            Reviews{' '}
                            <span className="tabular text-subtitle">
                                ({film.reviews.length})
                            </span>
                        </h2>

                        {auth.user ? (
                            hasReviewed ? (
                                <p className="rounded-[12px] bg-reel-charcoal p-5 text-subtitle">
                                    You have already reviewed this title. Thanks
                                    for sharing your take.
                                </p>
                            ) : (
                                <ReviewForm movieSlug={film.slug} />
                            )
                        ) : (
                            <p className="rounded-[12px] bg-reel-charcoal p-5 text-subtitle">
                                <Link
                                    href={login()}
                                    className="font-medium text-amber hover:underline"
                                >
                                    Sign in
                                </Link>{' '}
                                to write a review.
                            </p>
                        )}

                        <div className="space-y-4">
                            {film.reviews.map((review) => (
                                <ReviewCard key={review.id} review={review} />
                            ))}
                        </div>
                    </section>
                </div>

                <aside className="space-y-8">
                    <section className="rounded-[12px] bg-reel-charcoal p-5">
                        <h2 className="text-lg font-semibold text-screen">
                            Quick facts
                        </h2>
                        <dl className="mt-4 space-y-3 text-sm">
                            <div className="flex items-center justify-between gap-4">
                                <dt className="text-subtitle">Type</dt>
                                <dd className="text-screen capitalize">
                                    {film.type}
                                </dd>
                            </div>
                            <div className="flex items-center justify-between gap-4">
                                <dt className="text-subtitle">Release year</dt>
                                <dd className="tabular text-screen">
                                    {film.release_year}
                                </dd>
                            </div>
                            {runtime && (
                                <div className="flex items-center justify-between gap-4">
                                    <dt className="flex items-center gap-1.5 text-subtitle">
                                        <Clock size={14} aria-hidden /> Runtime
                                    </dt>
                                    <dd className="text-screen">{runtime}</dd>
                                </div>
                            )}
                            <div className="flex items-center justify-between gap-4">
                                <dt className="flex items-center gap-1.5 text-subtitle">
                                    <Globe size={14} aria-hidden /> Language
                                </dt>
                                <dd className="text-screen uppercase">
                                    {film.language}
                                </dd>
                            </div>
                            {directors.length > 0 && (
                                <div className="flex items-start justify-between gap-4">
                                    <dt className="text-subtitle">
                                        {directors.length > 1
                                            ? 'Directors'
                                            : 'Director'}
                                    </dt>
                                    <dd className="text-right text-screen">
                                        {directors
                                            .map((d) => d.name)
                                            .join(', ')}
                                    </dd>
                                </div>
                            )}
                        </dl>
                    </section>

                    {related.data.length > 0 && (
                        <section className="space-y-4">
                            <h2 className="text-lg font-semibold text-screen">
                                More like this
                            </h2>
                            <div className="grid grid-cols-2 gap-3">
                                {related.data.slice(0, 4).map((item) => (
                                    <MovieCard key={item.slug} movie={item} />
                                ))}
                            </div>
                        </section>
                    )}
                </aside>
            </div>
        </>
    );
}
