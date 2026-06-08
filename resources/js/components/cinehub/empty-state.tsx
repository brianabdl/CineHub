import type { LucideIcon } from 'lucide-react';
import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

type EmptyStateProps = {
    icon: LucideIcon;
    title: string;
    description?: string;
    children?: ReactNode;
    /** Error variant tints the icon red — DESIGN.md §12.4. */
    variant?: 'empty' | 'error';
};

/** Empty / error state column — DESIGN.md §12.3–§12.4. */
export function EmptyState({
    icon: Icon,
    title,
    description,
    children,
    variant = 'empty',
}: EmptyStateProps) {
    return (
        <div className="mx-auto flex max-w-[360px] flex-col items-center px-4 py-16 text-center">
            <Icon
                size={48}
                strokeWidth={1.5}
                className={cn(
                    variant === 'error' ? 'text-error' : 'text-subtitle',
                )}
                aria-hidden
            />
            <h3 className="mt-4 text-xl font-semibold text-screen">{title}</h3>
            {description && <p className="mt-2 text-subtitle">{description}</p>}
            {children && <div className="mt-6">{children}</div>}
        </div>
    );
}
