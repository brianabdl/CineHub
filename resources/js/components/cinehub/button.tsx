import { Slot } from '@radix-ui/react-slot';
import { cva } from 'class-variance-authority';
import type { VariantProps } from 'class-variance-authority';
import * as React from 'react';
import { cn } from '@/lib/utils';

/** CineHub button — DESIGN.md §9.1. */
const buttonVariants = cva(
    'inline-flex items-center justify-center gap-2 rounded-[8px] font-semibold whitespace-nowrap transition focus-visible:ring-2 focus-visible:ring-amber focus-visible:ring-offset-2 focus-visible:ring-offset-reel-black focus-visible:outline-none active:scale-[0.98] disabled:pointer-events-none disabled:opacity-40 [&_svg]:pointer-events-none [&_svg]:shrink-0',
    {
        variants: {
            variant: {
                primary:
                    'bg-amber text-reel-black hover:bg-amber-hover hover:shadow-elev-glow',
                secondary:
                    'border border-reel-filmstrip text-screen hover:bg-reel-marquee',
                ghost: 'text-subtitle hover:text-screen',
                destructive: 'bg-error text-screen hover:brightness-110',
            },
            size: {
                sm: 'px-3 py-2 text-[13px]',
                md: 'px-5 py-3 text-[15px]',
                lg: 'px-7 py-4 text-[17px]',
            },
        },
        defaultVariants: {
            variant: 'primary',
            size: 'md',
        },
    },
);

type ButtonProps = React.ComponentProps<'button'> &
    VariantProps<typeof buttonVariants> & {
        asChild?: boolean;
    };

export function Button({
    className,
    variant,
    size,
    asChild = false,
    ...props
}: ButtonProps) {
    const Comp = asChild ? Slot : 'button';

    return (
        <Comp
            className={cn(buttonVariants({ variant, size, className }))}
            {...props}
        />
    );
}

export { buttonVariants };
