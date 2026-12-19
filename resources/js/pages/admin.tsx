import { Head } from '@inertiajs/react';
import { index } from '@/routes/admin';

export default function Admin() {
    return (
        <>
            <Head title="Admin" />
        </>
    );
}

Admin.layout = {
    breadcrumbs: [
        {
            title: 'Admin',
            href: index(),
        },
    ],
};
