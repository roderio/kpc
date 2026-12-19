import { Head } from '@inertiajs/react';
import { admin } from '@/routes';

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
            href: admin(),
        },
    ],
};
