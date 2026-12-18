export type article = {
    id: number;
    title: string;
    status: 'draft' | 'pending' | 'published';
    author: string;
    views: number;
    published_at: string | null;
};
