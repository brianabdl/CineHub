import { Link, router, usePage } from '@inertiajs/react';
import { ChevronDown, Clapperboard, Menu, X } from 'lucide-react';
import { useState } from 'react';
import type { FormEvent, ReactNode } from 'react';
import { PersonAvatar } from '@/components/cinehub/person-avatar';
import { SearchInput } from '@/components/cinehub/search-input';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { cn } from '@/lib/utils';
import { dashboard, login, logout, register } from '@/routes';
import { index as moviesIndex } from '@/routes/movies';
import { edit as profileEdit } from '@/routes/profile';
import type { Auth } from '@/types';
import type { Genre } from '@/types/cinehub';

const NAV_LINKS = [
    { label: 'Home', href: '/' },
    { label: 'Movies', href: moviesIndex().url },
];

function Logo() {
    return (
        <Link href="/" className="flex items-center gap-2">
            <span className="flex size-8 items-center justify-center rounded-[8px] bg-amber text-reel-black">
                <Clapperboard size={18} aria-hidden />
            </span>
            <span className="font-display text-2xl leading-none tracking-wide text-screen">
                Cine<span className="text-amber">Hub</span>
            </span>
        </Link>
    );
}

function NavSearch({ onSubmitted }: { onSubmitted?: () => void }) {
    const [term, setTerm] = useState('');

    const submit = (event: FormEvent) => {
        event.preventDefault();
        router.get(moviesIndex({ query: { q: term || undefined } }).url);
        onSubmitted?.();
    };

    return (
        <form onSubmit={submit} className="w-full">
            <SearchInput
                value={term}
                onValueChange={setTerm}
                placeholder="Search films, people, and series"
            />
        </form>
    );
}

function GenresMenu({ genres }: { genres: Genre[] }) {
    if (genres.length === 0) {
        return null;
    }

    return (
        <DropdownMenu>
            <DropdownMenuTrigger className="flex items-center gap-1 rounded-[8px] px-3 py-2 text-sm font-medium text-subtitle transition outline-none hover:text-screen focus-visible:ring-2 focus-visible:ring-amber data-[state=open]:text-amber">
                Genres
                <ChevronDown size={14} aria-hidden />
            </DropdownMenuTrigger>
            <DropdownMenuContent
                align="start"
                className="grid max-h-[70vh] w-[28rem] grid-cols-2 gap-0.5 overflow-y-auto"
            >
                {genres.map((genre) => (
                    <DropdownMenuItem key={genre.slug} asChild>
                        <Link
                            href={moviesIndex({ query: { genre: genre.slug } })}
                        >
                            {genre.name}
                        </Link>
                    </DropdownMenuItem>
                ))}
            </DropdownMenuContent>
        </DropdownMenu>
    );
}

export default function CineHubLayout({ children }: { children: ReactNode }) {
    const { auth, navGenres } = usePage<{
        auth: Auth;
        navGenres: Genre[];
    }>().props;
    const { isCurrentUrl } = useCurrentUrl();
    const [mobileOpen, setMobileOpen] = useState(false);
    const [mobileGenresOpen, setMobileGenresOpen] = useState(false);
    const genres = navGenres ?? [];

    return (
        <div className="dark flex min-h-screen flex-col bg-reel-black font-sans text-screen">
            <header className="fixed inset-x-0 top-0 z-40 border-b border-reel-filmstrip bg-reel-black/80 backdrop-blur-md">
                <div className="mx-auto flex h-16 max-w-[1280px] items-center gap-4 px-4 md:px-8">
                    <button
                        type="button"
                        className="-ml-2 flex size-10 items-center justify-center rounded-full text-screen transition hover:bg-reel-marquee lg:hidden"
                        aria-label="Toggle menu"
                        aria-expanded={mobileOpen}
                        onClick={() => setMobileOpen((open) => !open)}
                    >
                        {mobileOpen ? (
                            <X size={20} aria-hidden />
                        ) : (
                            <Menu size={20} aria-hidden />
                        )}
                    </button>

                    <Logo />

                    <nav className="ml-4 hidden items-center gap-1 lg:flex">
                        {NAV_LINKS.map((link) => {
                            const active = isCurrentUrl(link.href);

                            return (
                                <Link
                                    key={link.href}
                                    href={link.href}
                                    aria-current={active ? 'page' : undefined}
                                    className={cn(
                                        'rounded-[8px] px-3 py-2 text-sm font-medium transition',
                                        active
                                            ? 'text-amber'
                                            : 'text-subtitle hover:text-screen',
                                    )}
                                >
                                    {link.label}
                                </Link>
                            );
                        })}

                        <GenresMenu genres={genres} />
                    </nav>

                    <div className="ml-auto hidden w-full max-w-xs md:block">
                        <NavSearch />
                    </div>

                    <div className="ml-auto flex items-center gap-2 md:ml-0">
                        {auth.user ? (
                            <DropdownMenu>
                                <DropdownMenuTrigger className="rounded-full outline-none focus-visible:ring-2 focus-visible:ring-amber">
                                    <PersonAvatar
                                        name={auth.user.name}
                                        size={36}
                                    />
                                </DropdownMenuTrigger>
                                <DropdownMenuContent
                                    align="end"
                                    className="w-56"
                                >
                                    <DropdownMenuLabel className="truncate">
                                        {auth.user.name}
                                    </DropdownMenuLabel>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuItem asChild>
                                        <Link href={dashboard()}>
                                            My CineHub
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem asChild>
                                        <Link href={profileEdit()}>
                                            Settings
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuItem asChild>
                                        <Link
                                            href={logout()}
                                            as="button"
                                            className="w-full text-left"
                                        >
                                            Log out
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        ) : (
                            <>
                                <Link
                                    href={login()}
                                    className="hidden rounded-[8px] px-4 py-2 text-sm font-medium text-subtitle transition hover:text-screen sm:inline-flex"
                                >
                                    Sign in
                                </Link>
                                <Link
                                    href={register()}
                                    className="inline-flex items-center rounded-[8px] bg-amber px-4 py-2 text-sm font-semibold text-reel-black transition hover:bg-amber-hover"
                                >
                                    Sign up
                                </Link>
                            </>
                        )}
                    </div>
                </div>

                {mobileOpen && (
                    <div className="border-t border-reel-filmstrip px-4 py-4 lg:hidden">
                        <NavSearch onSubmitted={() => setMobileOpen(false)} />
                        <nav className="mt-3 flex flex-col">
                            {NAV_LINKS.map((link) => (
                                <Link
                                    key={link.href}
                                    href={link.href}
                                    onClick={() => setMobileOpen(false)}
                                    className={cn(
                                        'rounded-[8px] px-3 py-2 text-sm font-medium transition',
                                        isCurrentUrl(link.href)
                                            ? 'text-amber'
                                            : 'text-subtitle hover:text-screen',
                                    )}
                                >
                                    {link.label}
                                </Link>
                            ))}

                            {genres.length > 0 && (
                                <>
                                    <button
                                        type="button"
                                        className="flex items-center justify-between rounded-[8px] px-3 py-2 text-sm font-medium text-subtitle transition hover:text-screen"
                                        aria-expanded={mobileGenresOpen}
                                        onClick={() =>
                                            setMobileGenresOpen(
                                                (open) => !open,
                                            )
                                        }
                                    >
                                        Genres
                                        <ChevronDown
                                            size={16}
                                            aria-hidden
                                            className={cn(
                                                'transition-transform',
                                                mobileGenresOpen &&
                                                    'rotate-180',
                                            )}
                                        />
                                    </button>

                                    {mobileGenresOpen && (
                                        <div className="grid grid-cols-2 gap-0.5 pl-3">
                                            {genres.map((genre) => (
                                                <Link
                                                    key={genre.slug}
                                                    href={moviesIndex({
                                                        query: {
                                                            genre: genre.slug,
                                                        },
                                                    })}
                                                    onClick={() =>
                                                        setMobileOpen(false)
                                                    }
                                                    className="rounded-[8px] px-3 py-2 text-sm text-subtitle transition hover:text-screen"
                                                >
                                                    {genre.name}
                                                </Link>
                                            ))}
                                        </div>
                                    )}
                                </>
                            )}
                        </nav>
                    </div>
                )}
            </header>

            <main className="mx-auto w-full max-w-[1280px] flex-1 px-4 pt-16 pb-16 md:px-8">
                {children}
            </main>

            <footer className="border-t border-reel-filmstrip">
                <div className="mx-auto flex max-w-[1280px] flex-col items-center gap-2 px-4 py-10 text-center text-sm text-subtitle md:px-8">
                    <Logo />
                    <p className="mt-2">Every film. Every story. One hub.</p>
                    <p className="text-faded">
                        CineHub — a Pemrograman Web Lanjut project. Built with
                        Laravel, Inertia &amp; React.
                    </p>
                </div>
            </footer>
        </div>
    );
}
