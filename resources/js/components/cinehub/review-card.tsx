import { useState } from 'react';
import { formatRating } from '@/lib/format';
import type { Review } from '@/types/cinehub';
import { PersonAvatar } from './person-avatar';
import { RatingStars } from './rating-stars';

/** Community review card with collapse/expand — DESIGN.md §9.3. */
export function ReviewCard({ review }: { review: Review }) {
    const [expanded, setExpanded] = useState(false);
    const author = review.author ?? 'Anonymous';
    const isLong = review.body.length > 280;

    return (
        <article className="rounded-[12px] bg-reel-charcoal p-5">
            <header className="flex items-center gap-3">
                <PersonAvatar name={author} size={32} />
                <span>
                    <span className="block font-semibold text-screen">
                        {author}
                    </span>
                    <span className="flex items-center gap-2 text-xs text-subtitle">
                        <RatingStars rating={review.rating} size={13} />
                        <span className="tabular">
                            {formatRating(review.rating)}
                        </span>
                        {review.created_at_label && (
                            <>
                                <span aria-hidden>•</span>
                                <time dateTime={review.created_at ?? undefined}>
                                    {review.created_at_label}
                                </time>
                            </>
                        )}
                    </span>
                </span>
            </header>

            <p
                className={
                    'mt-3 text-[15px] leading-relaxed text-screen/90 ' +
                    (!expanded && isLong ? 'line-clamp-6' : '')
                }
            >
                {review.body}
            </p>

            {isLong && (
                <button
                    type="button"
                    onClick={() => setExpanded((value) => !value)}
                    className="mt-2 text-sm font-medium text-subtitle transition hover:text-screen"
                >
                    {expanded ? 'Show less' : 'Read more'}
                </button>
            )}
        </article>
    );
}
