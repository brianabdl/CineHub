import { Clapperboard } from 'lucide-react';
import { useState } from 'react';
import type { CSSProperties } from 'react';
import { cn } from '@/lib/utils';

type PosterArtProps = {
    title: string;
    hue: number;
    /** Real image URL (TMDb). When absent — or it fails to load — the gradient placeholder is shown. */
    src?: string | null;
    alt?: string;
    /** Intrinsic size hints to avoid layout shift (CLS) — DESIGN.md §15.13. */
    width?: number;
    height?: number;
    /** Show the title under the icon on the placeholder — DESIGN.md §8.5. */
    showTitle?: boolean;
    className?: string;
};

/**
 * Renders a real poster/backdrop image when one is available, otherwise a
 * typographic placeholder. IMDb datasets ship no artwork, so the visual system
 * must stand on its own (DESIGN.md §8.6); a per-title hue keeps it varied.
 */
export function PosterArt({
    title,
    hue,
    src,
    alt,
    width,
    height,
    showTitle = true,
    className,
}: PosterArtProps) {
    const [failed, setFailed] = useState(false);

    if (src && !failed) {
        return (
            <img
                src={src}
                alt={alt ?? title}
                width={width}
                height={height}
                loading="lazy"
                onError={() => setFailed(true)}
                className={cn('h-full w-full object-cover', className)}
            />
        );
    }

    const style: CSSProperties = {
        backgroundImage: `radial-gradient(circle at 30% 20%, hsl(${hue} 45% 24%) 0%, transparent 55%), linear-gradient(160deg, hsl(${hue} 38% 18%) 0%, hsl(${(hue + 40) % 360} 42% 9%) 100%)`,
    };

    return (
        <div
            style={style}
            className={cn(
                'flex h-full w-full flex-col items-center justify-center gap-3 p-4 text-center',
                className,
            )}
        >
            <Clapperboard
                className="text-subtitle/70"
                size={40}
                strokeWidth={1.5}
                aria-hidden
            />
            {showTitle && (
                <span className="line-clamp-2 font-display text-xl leading-none tracking-wide text-subtitle">
                    {title}
                </span>
            )}
        </div>
    );
}
