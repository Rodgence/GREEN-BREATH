import { usePage } from '@inertiajs/react';

import PublicLayout from '@/layouts/public-layout';
import { PageSections } from '@/components/site/sections';
import type { CmsPage, SharedProps } from '@/types/cms';

export default function Home({ page }: { page: CmsPage }) {
    const { props } = usePage<SharedProps>();

    return (
        <PublicLayout meta={{ title: page.meta_title ?? undefined, description: page.meta_description, image: page.og_image }}>
            <PageSections page={page} locale={props.locale} />
        </PublicLayout>
    );
}
