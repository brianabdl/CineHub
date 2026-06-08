/**
 * Display formatters for CineHub. See DESIGN.md §14.4.
 */

/** `134` → `2h 14min`. Returns null when there is nothing to show. */
export function formatRuntime(
    minutes: number | null | undefined,
): string | null {
    if (!minutes || minutes <= 0) {
        return null;
    }

    const hours = Math.floor(minutes / 60);
    const mins = minutes % 60;

    if (hours === 0) {
        return `${mins}min`;
    }

    if (mins === 0) {
        return `${hours}h`;
    }

    return `${hours}h ${mins}min`;
}

/** `12430` → `12,430`. */
export function formatVotes(votes: number | null | undefined): string {
    return new Intl.NumberFormat('en-US').format(votes ?? 0);
}

/** `8` → `8.0`, always one decimal place. */
export function formatRating(rating: number | null | undefined): string {
    return (rating ?? 0).toFixed(1);
}

/** Converts a 0–10 score to a 0–5 star count, preserving half steps. */
export function ratingToStars(rating: number): number {
    return Math.round((rating / 2) * 2) / 2;
}
