import { usePage } from '@inertiajs/react';

import AppLogoIcon from '@/components/app-logo-icon';
import { cn } from '@/lib/utils';

export default function AppLogo({ className }: { className?: string }) {
    const { name } = usePage().props;

    return (
        <AppLogoIcon
            alt={String(name)}
            className={cn(
                'size-49 shrink-0 object-contain group-data-[collapsible=icon]:size-8',
                className,
            )}
        />
    );
}
