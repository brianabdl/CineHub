import { useState } from 'react';
import type { CSSProperties } from 'react';
import { cn } from '@/lib/utils';

type PersonAvatarProps = {
    name: string;
    size?: number;
    /** Real profile photo URL (TMDb). When absent — or it fails to load — the initials placeholder is shown. */
    src?: string | null;
    /** `full` for circle (default), `lg` for rounded square cast rows — DESIGN.md §8.3. */
    shape?: 'full' | 'rounded';
    className?: string;
};

function initials(name: string): string {
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase() ?? '')
        .join('');
}

/** Deterministic hue from the name so avatars stay stable between renders. */
function hueFor(name: string): number {
    let hash = 0;

    for (let i = 0; i < name.length; i++) {
        hash = name.charCodeAt(i) + ((hash << 5) - hash);
    }

    return Math.abs(hash) % 360;
}

/**
 * Renders a real TMDb profile photo when one is available, otherwise an
 * initials-based placeholder (IMDb datasets ship no person imagery).
 */
export function PersonAvatar({
    name,
    size = 56,
    src,
    shape = 'full',
    className,
}: PersonAvatarProps) {
    const [failed, setFailed] = useState(false);
    const radius = shape === 'full' ? 'rounded-full' : 'rounded-[12px]';

    if (src && !failed) {
        return (
            <img
                src={src}
                alt={name}
                width={size}
                height={size}
                loading="lazy"
                onError={() => setFailed(true)}
                className={cn('shrink-0 object-cover', radius, className)}
                style={{ width: size, height: size }}
            />
        );
    }

    const hue = hueFor(name);
    const style: CSSProperties = {
        width: size,
        height: size,
        backgroundImage: `linear-gradient(150deg, hsl(${hue} 35% 30%), hsl(${(hue + 40) % 360} 38% 16%))`,
        fontSize: size * 0.38,
    };

    return (
        <span
            style={style}
            className={cn(
                'inline-flex shrink-0 items-center justify-center font-semibold text-screen/90',
                radius,
                className,
            )}
            aria-hidden
        >
            {initials(name)}
        </span>
    );
}
