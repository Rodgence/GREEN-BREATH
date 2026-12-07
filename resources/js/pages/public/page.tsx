import { usePage } from '@inertiajs/react';

import PublicLayout from '@/layouts/public-layout';
import { PageSections } from '@/components/site/sections';
import type { CmsPage, SharedProps } from '@/types/cms';

export default function Page({ page, preview = false }: { page: CmsPage; preview?: boolean }) {
    const { props } = usePage<SharedProps>();

    return (
        <PublicLayout
            preview={preview}
            meta={{ title: page.meta_title ?? page.title, description: page.meta_description, image: page.og_image }}
        >
            <PageSections page={page} locale={props.locale} />
        </PublicLayout>
    );
}
