import { Link } from '@inertiajs/react';
import { show as personShow } from '@/routes/people';
import type { Credit } from '@/types/cinehub';
import { PersonAvatar } from './person-avatar';

/** Horizontal cast/crew card — DESIGN.md §9.3. */
export function PersonCard({ credit }: { credit: Credit }) {
    const subtitle = credit.character ?? credit.role;

    return (
        <Link
            href={personShow(credit.slug)}
            className="flex items-center gap-3 rounded-[8px] bg-reel-charcoal p-3 transition hover:bg-reel-marquee"
        >
            <PersonAvatar
                name={credit.name}
                src={credit.profile_url}
                size={56}
                shape="rounded"
            />
            <span className="min-w-0">
                <span className="block truncate font-semibold text-screen">
                    {credit.name}
                </span>
                <span className="block truncate text-sm text-subtitle capitalize">
                    {subtitle}
                </span>
            </span>
        </Link>
    );
}
