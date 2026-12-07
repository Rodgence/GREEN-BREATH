import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight, Inbox } from 'lucide-react';
import type { ReactNode } from 'react';

import { humanize, statusTone } from '@/lib/format';
import type { Paginated } from '@/types/cms';

export function AdminPageHeader({ title, description, actions }: { title: string; description?: string | null; actions?: ReactNode }) {
    return (
        <div className="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">{title}</h2>
                {description && <p className="mt-1 max-w-3xl text-sm text-[#5B7065]">{description}</p>}
            </div>
            {actions && <div className="flex flex-wrap gap-2">{actions}</div>}
        </div>
    );
}

export function AdminCard({ children, className = '' }: { children: ReactNode; className?: string }) {
    return <div className={`rounded-2xl border border-[#e3e8e3] bg-white shadow-sm ${className}`}>{children}</div>;
}

export function StatusBadge({ status }: { status?: string | null }) {
    if (!status) {
        return null;
    }

    return (
        <span className={`inline-flex rounded-full border px-2 py-0.5 text-[11px] font-semibold ${statusTone[status] ?? 'border-slate-200 bg-slate-100 text-slate-700'}`}>
            {humanize(status)}
        </span>
    );
}

export function AdminPagination({ paginator }: { paginator: Paginated<unknown> }) {
    if (paginator.last_page <= 1) {
        return null;
    }

    return (
        <div className="flex flex-wrap items-center justify-between gap-3 border-t border-[#eef2ef] px-4 py-3 text-sm">
            <p className="text-[#5B7065]">
                Showing {paginator.from ?? 0}–{paginator.to ?? 0} of {paginator.total}
            </p>
            <div className="flex gap-2">
                {paginator.prev_page_url && (
                    <Link href={paginator.prev_page_url} className="inline-flex h-8 items-center gap-1 rounded-lg border border-[#d8e2da] bg-white px-2.5 text-xs font-medium text-[#0B3D2E]">
                        <ChevronLeft className="h-3.5 w-3.5" /> Previous
                    </Link>
                )}
                <span className="inline-flex h-8 items-center rounded-lg bg-[#F3F7F4] px-3 text-xs font-medium text-[#0B3D2E]">
                    Page {paginator.current_page} of {paginator.last_page}
                </span>
                {paginator.next_page_url && (
                    <Link href={paginator.next_page_url} className="inline-flex h-8 items-center gap-1 rounded-lg border border-[#d8e2da] bg-white px-2.5 text-xs font-medium text-[#0B3D2E]">
                        Next <ChevronRight className="h-3.5 w-3.5" />
                    </Link>
                )}
            </div>
        </div>
    );
}

export function EmptyState({ title, description }: { title: string; description?: string }) {
    return (
        <div className="flex flex-col items-center justify-center px-6 py-14 text-center">
            <Inbox className="h-8 w-8 text-[#9AA8A0]" />
            <p className="mt-3 font-serif text-lg font-semibold text-[#0B3D2E]">{title}</p>
            {description && <p className="mt-1 max-w-md text-sm text-[#5B7065]">{description}</p>}
        </div>
    );
}
