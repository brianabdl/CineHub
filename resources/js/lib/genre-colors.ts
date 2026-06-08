import type { CSSProperties } from 'react';

/**
 * Subtle, low-saturation genre chip colours. See DESIGN.md §3.5.
 * Keyed by the genre's `color_key`; anything unmapped falls back to a neutral chip.
 */
const GENRE_COLORS: Record<string, { bg: string; text: string }> = {
    action: { bg: 'rgba(255,77,109,0.15)', text: '#FF6B85' },
    comedy: { bg: 'rgba(251,191,36,0.15)', text: '#FCD34D' },
    drama: { bg: 'rgba(96,165,250,0.15)', text: '#93C5FD' },
    horror: { bg: 'rgba(168,85,247,0.15)', text: '#C084FC' },
    'sci-fi': { bg: 'rgba(52,211,153,0.15)', text: '#6EE7B7' },
    romance: { bg: 'rgba(244,114,182,0.15)', text: '#F9A8D4' },
    documentary: { bg: 'rgba(148,163,184,0.15)', text: '#CBD5E1' },
    animation: { bg: 'rgba(251,146,60,0.15)', text: '#FDBA74' },
};

const NEUTRAL = { bg: '#15151F', text: '#A0A0B0' };

export function genreChipStyle(
    colorKey: string | null | undefined,
): CSSProperties {
    const color = (colorKey && GENRE_COLORS[colorKey]) || NEUTRAL;

    return { backgroundColor: color.bg, color: color.text };
}
