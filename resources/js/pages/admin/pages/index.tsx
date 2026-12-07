import { Link, router } from '@inertiajs/react';
import { ExternalLink, Pencil, Plus, Trash2 } from 'lucide-react';

import { AdminCard, AdminPageHeader, EmptyState, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/admin-layout';

interface PageRow {
    id: number;
    title: string;
    slug: string;
    status: string;
    is_home: boolean;
    sections_count: number;
    updated_at: string;
    edit_url: string;
    view_url: string;
    delete_url: string | null;
}

export default function PagesIndex({ pages, createUrl, canCreate }: { pages: PageRow[]; createUrl: string; canCreate: boolean }) {
    return (
        <AdminLayout>
            <AdminPageHeader
                title="Pages & Page Builder"
                description="Build and publish every public page using approved, database-driven sections. No source code changes are required for routine edits."
                actions={
                    canCreate ? (
                        <Button asChild size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]">
                            <Link href={createUrl}>
                                <Plus className="h-4 w-4" /> New page
                            </Link>
                        </Button>
                    ) : null
                }
            />

            <AdminCard>
                {pages.length === 0 ? (
                    <EmptyState title="No pages yet" description="Create your first page and add sections in the builder." />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[720px] text-left text-sm">
                            <thead className="bg-[#FAFBFA] text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    <th className="px-5 py-3 font-semibold">Page</th>
                                    <th className="px-5 py-3 font-semibold">URL</th>
                                    <th className="px-5 py-3 font-semibold">Sections</th>
                                    <th className="px-5 py-3 font-semibold">Status</th>
                                    <th className="px-5 py-3 font-semibold">Updated</th>
                                    <th className="px-5 py-3 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {pages.map((page) => (
                                    <tr key={page.id} className="hover:bg-[#FAFCFA]">
                                        <td className="px-5 py-3">
                                            <Link href={page.edit_url} className="font-medium text-[#0B3D2E] hover:underline">
                                                {page.title}
                                            </Link>
                                            {page.is_home && <span className="ml-2 rounded bg-[#E7F5E9] px-1.5 py-0.5 text-[10px] font-semibold uppercase text-[#2F9E44]">Home</span>}
                                        </td>
                                        <td className="px-5 py-3 font-mono text-xs text-[#5B7065]">/{page.slug === 'home' ? '' : 'p/' + page.slug}</td>
                                        <td className="px-5 py-3 text-[#3E5549]">{page.sections_count}</td>
                                        <td className="px-5 py-3">
                                            <StatusBadge status={page.status} />
                                        </td>
                                        <td className="px-5 py-3 text-xs text-[#7A8E82]">{page.updated_at}</td>
                                        <td className="px-5 py-3">
                                            <div className="flex items-center justify-end gap-1">
                                                <Button asChild size="sm" variant="ghost" className="h-8 px-2 text-xs">
                                                    <Link href={page.edit_url}>
                                                        <Pencil className="h-3.5 w-3.5" /> Build
                                                    </Link>
                                                </Button>
                                                <Button asChild size="icon" variant="ghost" className="h-8 w-8" aria-label="View page">
                                                    <a href={page.view_url} target="_blank" rel="noreferrer">
                                                        <ExternalLink className="h-4 w-4" />
                                                    </a>
                                                </Button>
                                                {page.delete_url && (
                                                    <Button
                                                        type="button"
                                                        size="icon"
                                                        variant="ghost"
                                                        className="h-8 w-8 text-rose-600"
                                                        aria-label="Delete page"
                                                        onClick={() => {
                                                            if (window.confirm(`Delete the page "${page.title}"?`)) {
                                                                router.delete(page.delete_url as string, { preserveScroll: true });
                                                            }
                                                        }}
                                                    >
                                                        <Trash2 className="h-4 w-4" />
                                                    </Button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </AdminCard>
        </AdminLayout>
    );
}
