import { Link } from '@inertiajs/react';
import type { PropsWithChildren } from 'react';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { cn } from '@/lib/utils';
import { edit as editAppearance } from '@/routes/appearance';
import { edit } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem } from '@/types';

const navItems: NavItem[] = [
    { title: 'Profile', href: edit(), icon: null },
    { title: 'Security', href: editSecurity(), icon: null },
    { title: 'Appearance', href: editAppearance(), icon: null },
];

export default function SettingsLayout({ children }: PropsWithChildren) {
    const { isCurrentOrParentUrl } = useCurrentUrl();

    return (
        <div className="space-y-8">
            <header className="space-y-1">
                <h1 className="font-display text-5xl tracking-wide text-screen">
                    Settings
                </h1>
                <p className="text-subtitle">
                    Manage your profile and account preferences
                </p>
            </header>

            <div className="flex flex-col gap-1 border-b border-reel-filmstrip sm:flex-row">
                {navItems.map((item) => {
                    const active = isCurrentOrParentUrl(item.href);

                    return (
                        <Link
                            key={item.title}
                            href={item.href}
                            aria-current={active ? 'page' : undefined}
                            className={cn(
                                '-mb-px border-b-2 px-4 py-3 text-sm font-medium transition',
                                active
                                    ? 'border-amber text-amber'
                                    : 'border-transparent text-subtitle hover:text-screen',
                            )}
                        >
                            {item.title}
                        </Link>
                    );
                })}
            </div>

            <section className="max-w-2xl space-y-12">{children}</section>
        </div>
    );
}
