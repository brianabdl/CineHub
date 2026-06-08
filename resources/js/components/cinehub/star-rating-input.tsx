import { Star } from 'lucide-react';
import { useState } from 'react';
import { cn } from '@/lib/utils';

type StarRatingInputProps = {
    /** Current value on a 0–10 scale. */
    value: number;
    onChange: (value: number) => void;
    size?: number;
};

/**
 * Interactive five-star input with half-star precision — DESIGN.md §9.6.
 * Emits a 0–10 score (each star is worth 2 points).
 */
export function StarRatingInput({
    value,
    onChange,
    size = 28,
}: StarRatingInputProps) {
    const [hover, setHover] = useState<number | null>(null);
    const active = hover ?? value;

    return (
        <div className="flex items-center gap-3">
            <div
                className="flex"
                role="radiogroup"
                aria-label="Your rating"
                onMouseLeave={() => setHover(null)}
            >
                {Array.from({ length: 5 }).map((_, index) => {
                    const base = index * 2;
                    const fill = Math.max(0, Math.min(1, (active - base) / 2));

                    return (
                        <span
                            key={index}
                            className="relative"
                            style={{ width: size, height: size }}
                        >
                            <Star
                                size={size}
                                className="absolute inset-0 text-reel-filmstrip"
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
                                    className={cn(
                                        hover !== null
                                            ? 'text-amber-hover'
                                            : 'text-amber',
                                    )}
                                    fill="currentColor"
                                    strokeWidth={0}
                                    aria-hidden
                                />
                            </span>

                            {/* Two hit zones per star for half-step selection. */}
                            <button
                                type="button"
                                aria-label={`${base + 1} out of 10`}
                                className="absolute inset-y-0 left-0 w-1/2 cursor-pointer"
                                onMouseEnter={() => setHover(base + 1)}
                                onClick={() => onChange(base + 1)}
                            />
                            <button
                                type="button"
                                aria-label={`${base + 2} out of 10`}
                                className="absolute inset-y-0 right-0 w-1/2 cursor-pointer"
                                onMouseEnter={() => setHover(base + 2)}
                                onClick={() => onChange(base + 2)}
                            />
                        </span>
                    );
                })}
            </div>
            <span className="tabular text-sm text-subtitle">
                {active > 0 ? `${active.toFixed(1)} / 10` : 'Tap to rate'}
            </span>
        </div>
    );
}
