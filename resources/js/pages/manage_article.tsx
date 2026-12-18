import { Head } from '@inertiajs/react';
import { manage_article } from '@/routes';

export default function manageArticle() {
    return (
        <>
            <Head title="Manage Articles" />
        </>
    );
}

manageArticle.layout = {
    breadcrumbs: [
        {
            title: 'Manage Articles',
            href: manage_article(),
        },
    ],
};
