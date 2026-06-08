import { Search, X } from 'lucide-react';
import * as React from 'react';
import { cn } from '@/lib/utils';

type SearchInputProps = Omit<React.ComponentProps<'input'>, 'size'> & {
    value: string;
    onValueChange: (value: string) => void;
    onClear?: () => void;
    /** `hero` renders the taller 56px search field — DESIGN.md §9.2. */
    size?: 'md' | 'hero';
};

/** Search field with inline icon and clear affordance — DESIGN.md §9.2. */
export function SearchInput({
    value,
    onValueChange,
    onClear,
    size = 'md',
    className,
    ...props
}: SearchInputProps) {
    return (
        <div className="relative w-full">
            <Search
                size={size === 'hero' ? 20 : 18}
                strokeWidth={1.75}
                className="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-subtitle"
                aria-hidden
            />
            <input
                type="search"
                value={value}
                onChange={(event) => onValueChange(event.target.value)}
                className={cn(
                    'w-full rounded-[8px] border border-reel-filmstrip bg-reel-charcoal pr-10 pl-11 text-screen placeholder:text-faded',
                    'transition focus:border-amber focus:ring-[3px] focus:ring-amber/10 focus:outline-none',
                    '[&::-webkit-search-cancel-button]:appearance-none',
                    size === 'hero' ? 'h-14 text-[17px]' : 'h-11 text-[15px]',
                    className,
                )}
                {...props}
            />
            {value && (
                <button
                    type="button"
                    onClick={() => {
                        onValueChange('');
                        onClear?.();
                    }}
                    aria-label="Clear search"
                    className="absolute top-1/2 right-2 flex size-7 -translate-y-1/2 items-center justify-center rounded-full text-subtitle transition hover:bg-reel-marquee hover:text-screen"
                >
                    <X size={16} aria-hidden />
                </button>
            )}
        </div>
    );
}
