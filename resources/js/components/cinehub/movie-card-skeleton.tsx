/** Movie card loading skeleton with shimmer — DESIGN.md §12.1. */
export function MovieCardSkeleton() {
    return (
        <div
            className="overflow-hidden rounded-[12px] bg-reel-charcoal"
            aria-hidden
        >
            <div className="shimmer aspect-[2/3]" />
            <div className="space-y-2 p-3">
                <div className="shimmer h-4 w-[70%] rounded-[4px]" />
                <div className="shimmer h-3 w-[40%] rounded-[4px]" />
            </div>
        </div>
    );
}
