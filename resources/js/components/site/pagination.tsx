import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';

import type { Paginated } from '@/types/cms';

export default function Pagination<T>({ paginator }: { paginator: Paginated<T> }) {
    if (paginator.last_page <= 1) {
        return null;
    }

    return (
        <nav className="mt-10 flex flex-wrap items-center justify-center gap-2" aria-label="Pagination">
            {paginator.prev_page_url ? (
                <Link href={paginator.prev_page_url} className="flex h-9 items-center gap-1 rounded-lg border border-[#d8e2da] bg-white px-3 text-sm font-medium text-[#0B3D2E] hover:border-[#2F9E44]">
                    <ChevronLeft className="h-4 w-4" /> Previous
                </Link>
            ) : (
                <span className="flex h-9 items-center gap-1 rounded-lg border border-[#eef2ef] px-3 text-sm text-[#9AA8A0]">
                    <ChevronLeft className="h-4 w-4" /> Previous
                </span>
            )}

            <div className="flex items-center gap-1">
                {paginator.links
                    .filter((link) => !link.label.includes('Previous') && !link.label.includes('Next'))
                    .map((link, index) =>
                        link.url ? (
                            <Link
                                key={`${link.label}-${index}`}
                                href={link.url}
                                className={`flex h-9 min-w-9 items-center justify-center rounded-lg border px-2 text-sm font-medium ${
                                    link.active ? 'border-[#0B3D2E] bg-[#0B3D2E] text-white' : 'border-[#d8e2da] bg-white text-[#0B3D2E] hover:border-[#2F9E44]'
                                }`}
                                aria-current={link.active ? 'page' : undefined}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ) : (
                            <span key={`${link.label}-${index}`} className="px-2 text-sm text-[#9AA8A0]">
                                …
                            </span>
                        ),
                    )}
            </div>

            {paginator.next_page_url ? (
                <Link href={paginator.next_page_url} className="flex h-9 items-center gap-1 rounded-lg border border-[#d8e2da] bg-white px-3 text-sm font-medium text-[#0B3D2E] hover:border-[#2F9E44]">
                    Next <ChevronRight className="h-4 w-4" />
                </Link>
            ) : (
                <span className="flex h-9 items-center gap-1 rounded-lg border border-[#eef2ef] px-3 text-sm text-[#9AA8A0]">
                    Next <ChevronRight className="h-4 w-4" />
                </span>
            )}
        </nav>
    );
}
