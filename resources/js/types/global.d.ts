import type { Auth } from '@/types/auth';
import type { Genre } from '@/types/cinehub';

declare module 'react' {
    // eslint-disable-next-line @typescript-eslint/no-unused-vars
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            navGenres: Genre[];
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
    }
}
