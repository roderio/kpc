import { Head } from "@inertiajs/react";
import { PlaceholderPattern } from "@/components/ui/placeholder-pattern";
import { manage_article } from "@/routes";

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
            title: "Manage Articles",
            href: manage_article(),
        },
    ],
};
