import { Head, Link, usePage } from '@inertiajs/react';
import { Bookmark, Film, Star } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/cinehub/button';
import { EmptyState } from '@/components/cinehub/empty-state';
import { MovieGrid } from '@/components/cinehub/movie-grid';
import { PersonAvatar } from '@/components/cinehub/person-avatar';
import { RatingStars } from '@/components/cinehub/rating-stars';
import { formatRating } from '@/lib/format';
import { cn } from '@/lib/utils';
import { index as moviesIndex, show as movieShow } from '@/routes/movies';
import type { Auth } from '@/types';
import type { Collection, MovieCard, MyReview } from '@/types/cinehub';

type AccountProps = {
    watchlist: Collection<MovieCard>;
    reviews: Collection<MyReview>;
    stats: { watchlist: number; reviews: number };
};

type Tab = 'watchlist' | 'reviews';

export default function Account({ watchlist, reviews, stats }: AccountProps) {
    const { auth } = usePage<{ auth: Auth }>().props;
    const [tab, setTab] = useState<Tab>('watchlist');

    const memberSince = auth.user.created_at
        ? new Date(auth.user.created_at).getFullYear()
        : null;

    const tabs: { key: Tab; label: string; count: number }[] = [
        { key: 'watchlist', label: 'Watchlist', count: stats.watchlist },
        { key: 'reviews', label: 'My Reviews', count: stats.reviews },
    ];

    return (
        <>
            <Head title="My CineHub" />

            <div className="space-y-10">
                <header className="flex flex-col items-start gap-6 sm:flex-row sm:items-center">
                    <PersonAvatar name={auth.user.name} size={96} shape="rounded" />
                    <div className="space-y-1">
                        <h1 className="font-display text-5xl tracking-wide text-screen">{auth.user.name}</h1>
                        <p className="text-subtitle tabular">
                            {memberSince ? `Member since ${memberSince}` : 'Welcome to CineHub'}
                            {' · '}
                            {stats.watchlist} saved · {stats.reviews} reviews
                        </p>
                    </div>
                </header>

                <div className="flex gap-1 border-b border-reel-filmstrip" role="tablist">
                    {tabs.map((item) => (
                        <button
                            key={item.key}
                            type="button"
                            role="tab"
                            aria-selected={tab === item.key}
                            onClick={() => setTab(item.key)}
                            className={cn(
                                '-mb-px border-b-2 px-4 py-3 text-sm font-medium transition',
                                tab === item.key
                                    ? 'border-amber text-amber'
                                    : 'border-transparent text-subtitle hover:text-screen',
                            )}
                        >
                            {item.label}
                            <span className="ml-1.5 text-faded tabular">{item.count}</span>
                        </button>
                    ))}
                </div>

                {tab === 'watchlist' &&
                    (watchlist.data.length > 0 ? (
                        <MovieGrid movies={watchlist.data} />
                    ) : (
                        <EmptyState
                            icon={Bookmark}
                            title="Your watchlist is empty"
                            description="Save films and series you want to watch and they'll show up here."
                        >
                            <Button variant="secondary" asChild>
                                <Link href={moviesIndex()}>Browse titles</Link>
                            </Button>
                        </EmptyState>
                    ))}

                {tab === 'reviews' &&
                    (reviews.data.length > 0 ? (
                        <div className="space-y-4">
                            {reviews.data.map((review) => (
                                <article key={review.id} className="rounded-[12px] bg-reel-charcoal p-5">
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <Link
                                            href={movieShow(review.movie.slug)}
                                            className="font-semibold text-screen transition hover:text-amber"
                                        >
                                            {review.movie.title}{' '}
                                            <span className="text-subtitle tabular">({review.movie.release_year})</span>
                                        </Link>
                                        <span className="flex items-center gap-2 text-xs text-subtitle">
                                            <RatingStars rating={review.rating} size={13} />
                                            <span className="tabular">{formatRating(review.rating)}</span>
                                            {review.created_at_label && (
                                                <>
                                                    <span aria-hidden>•</span>
                                                    <time dateTime={review.created_at ?? undefined}>
                                                        {review.created_at_label}
                                                    </time>
                                                </>
                                            )}
                                        </span>
                                    </div>
                                    <p className="mt-3 text-[15px] leading-relaxed text-screen/90">{review.body}</p>
                                </article>
                            ))}
                        </div>
                    ) : (
                        <EmptyState
                            icon={Star}
                            title="No reviews yet"
                            description="Rate the films you've seen to build your review history."
                        >
                            <Button variant="secondary" asChild>
                                <Link href={moviesIndex()}>
                                    <Film size={18} aria-hidden />
                                    Find something to review
                                </Link>
                            </Button>
                        </EmptyState>
                    ))}
            </div>
        </>
    );
}
