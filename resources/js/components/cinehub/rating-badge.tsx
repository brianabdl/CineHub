import { Star } from 'lucide-react';
import { formatRating } from '@/lib/format';
import { cn } from '@/lib/utils';

type RatingBadgeProps = {
    rating: number;
    size?: 'sm' | 'lg';
    className?: string;
};

/** IMDb-style amber rating badge — DESIGN.md §9.5. */
export function RatingBadge({
    rating,
    size = 'sm',
    className,
}: RatingBadgeProps) {
    return (
        <span
            className={cn(
                'tabular inline-flex items-center gap-1 rounded-[4px] bg-amber font-semibold text-reel-black',
                size === 'sm' ? 'px-2 py-0.5 text-xs' : 'px-3 py-1 text-base',
                className,
            )}
        >
            <Star
                size={size === 'sm' ? 12 : 16}
                fill="currentColor"
                strokeWidth={0}
                aria-hidden
            />
            {formatRating(rating)}
        </span>
    );
}
