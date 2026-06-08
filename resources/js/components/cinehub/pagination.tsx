import { Link } from '@inertiajs/react';
import { cn } from '@/lib/utils';
import type { PaginationLink } from '@/types/cinehub';

/** Classic numbered pagination — DESIGN.md §9.9. */
export function Pagination({ links }: { links: PaginationLink[] }) {
    // Laravel includes Previous/Next as the first and last links.
    if (links.length <= 3) {
        return null;
    }

    return (
        <nav
            className="flex flex-wrap items-center justify-center gap-2"
            aria-label="Pagination"
        >
            {links.map((link, index) => {
                const base =
                    'inline-flex h-9 min-w-9 items-center justify-center rounded-[8px] px-3 text-sm transition';

                if (!link.url) {
                    return (
                        <span
                            key={index}
                            className={cn(
                                base,
                                'cursor-not-allowed text-faded',
                            )}
                            dangerouslySetInnerHTML={{ __html: link.label }}
                        />
                    );
                }

                return (
                    <Link
                        key={index}
                        href={link.url}
                        preserveScroll
                        className={cn(
                            base,
                            link.active
                                ? 'bg-amber font-semibold text-reel-black'
                                : 'bg-reel-charcoal text-subtitle hover:bg-reel-marquee hover:text-screen',
                        )}
                        dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                );
            })}
        </nav>
    );
}
