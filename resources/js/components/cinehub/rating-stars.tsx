import { Star } from 'lucide-react';
import { cn } from '@/lib/utils';

type RatingStarsProps = {
    /** Score on a 0–10 scale. */
    rating: number;
    size?: number;
    className?: string;
};

/**
 * Display-only five-star rendering with half-star support via clip — DESIGN.md §9.6.
 * The incoming 0–10 score is mapped to five stars.
 */
export function RatingStars({
    rating,
    size = 16,
    className,
}: RatingStarsProps) {
    const value = Math.max(0, Math.min(5, rating / 2));

    return (
        <span
            className={cn('inline-flex items-center', className)}
            role="img"
            aria-label={`Rated ${rating.toFixed(1)} out of 10`}
        >
            {Array.from({ length: 5 }).map((_, index) => {
                const fill = Math.max(0, Math.min(1, value - index));

                return (
                    <span
                        key={index}
                        className="relative inline-block"
                        style={{ width: size, height: size }}
                    >
                        <Star
                            size={size}
                            className="absolute inset-0 text-[#3A3A4A]"
                            fill="currentColor"
                            strokeWidth={0}
                            aria-hidden
                        />
                        <span
                            className="absolute inset-0 overflow-hidden"
                            style={{ width: `${fill * 100}%` }}
                        >
                            <Star
                                size={size}
                                className="text-amber"
                                fill="currentColor"
                                strokeWidth={0}
                                aria-hidden
                            />
                        </span>
                    </span>
                );
            })}
        </span>
    );
}
