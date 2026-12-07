import { router } from '@inertiajs/react';
import { Download, Search, Trash2 } from 'lucide-react';
import { useState, type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, AdminPagination, EmptyState } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/admin-layout';
import type { Paginated } from '@/types/cms';

interface Subscriber {
    id: number;
    email: string;
    name: string | null;
    locale: string;
    is_active: boolean;
    subscribed_at: string | null;
    unsubscribed_at: string | null;
}

export default function SubscribersIndex({
    records,
    filters,
    counts,
    canExport,
}: {
    records: Paginated<Subscriber>;
    filters: { q?: string; status?: string };
    counts: { active: number; total: number };
    canExport: boolean;
}) {
    const [query, setQuery] = useState(filters.q ?? '');
    const [status, setStatus] = useState(filters.status ?? '');

    function apply(event?: FormEvent) {
        event?.preventDefault();
        router.get('/admin/subscribers', { q: query || undefined, status: status || undefined }, { preserveState: true, preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Newsletter Subscribers"
                description="Manage subscribers collected from the public website."
                actions={
                    canExport ? (
                        <Button asChild variant="outline" size="sm">
                            <a href="/admin/subscribers/export">
                                <Download className="h-4 w-4" /> Export CSV
                            </a>
                        </Button>
                    ) : null
                }
            />

            <div className="mb-4 grid gap-3 sm:grid-cols-2">
                <AdminCard className="p-4">
                    <p className="text-[11px] uppercase tracking-wide text-[#7A8E82]">Active subscribers</p>
                    <p className="mt-1 font-serif text-2xl font-bold text-[#0B3D2E]">{counts.active}</p>
                </AdminCard>
                <AdminCard className="p-4">
                    <p className="text-[11px] uppercase tracking-wide text-[#7A8E82]">Total records</p>
                    <p className="mt-1 font-serif text-2xl font-bold text-[#0B3D2E]">{counts.total}</p>
                </AdminCard>
            </div>

            <AdminCard>
                <form onSubmit={apply} className="flex flex-col gap-2 border-b border-[#eef2ef] p-4 sm:flex-row">
                    <div className="relative flex-1">
                        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                        <input value={query} onChange={(event) => setQuery(event.target.value)} placeholder="Search email or name" className="h-9 w-full rounded-lg border border-[#d8e2da] pl-9 pr-3 text-sm" aria-label="Search subscribers" />
                    </div>
                    <select value={status} onChange={(event) => setStatus(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] bg-white px-2 text-sm" aria-label="Status">
                        <option value="">All</option>
                        <option value="active">Active</option>
                        <option value="inactive">Unsubscribed</option>
                    </select>
                    <Button type="submit" size="sm" variant="outline" className="h-9">Filter</Button>
                </form>

                {records.data.length === 0 ? (
                    <EmptyState title="No subscribers" description="Subscriptions from the public website will appear here." />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[620px] text-left text-sm">
                            <thead className="bg-[#FAFBFA] text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    <th className="px-4 py-3 font-semibold">Email</th>
                                    <th className="px-4 py-3 font-semibold">Name</th>
                                    <th className="px-4 py-3 font-semibold">Language</th>
                                    <th className="px-4 py-3 font-semibold">Status</th>
                                    <th className="px-4 py-3 font-semibold">Subscribed</th>
                                    <th className="px-4 py-3 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {records.data.map((subscriber) => (
                                    <tr key={subscriber.id} className="hover:bg-[#FAFCFA]">
                                        <td className="px-4 py-3 font-medium text-[#0B3D2E]">{subscriber.email}</td>
                                        <td className="px-4 py-3 text-[#5B7065]">{subscriber.name ?? '—'}</td>
                                        <td className="px-4 py-3 text-[#5B7065]">{subscriber.locale}</td>
                                        <td className="px-4 py-3">
                                            <span className={`rounded-full px-2 py-0.5 text-[11px] font-semibold ${subscriber.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'}`}>
                                                {subscriber.is_active ? 'Active' : 'Unsubscribed'}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3 text-xs text-[#7A8E82]">{subscriber.subscribed_at}</td>
                                        <td className="px-4 py-3">
                                            <div className="flex justify-end gap-1">
                                                <Button type="button" size="sm" variant="ghost" className="h-8 px-2 text-xs" onClick={() => router.post(`/admin/subscribers/${subscriber.id}/toggle`, {}, { preserveScroll: true })}>
                                                    {subscriber.is_active ? 'Deactivate' : 'Reactivate'}
                                                </Button>
                                                <Button
                                                    type="button"
                                                    size="icon"
                                                    variant="ghost"
                                                    className="h-8 w-8 text-rose-600"
                                                    aria-label="Delete subscriber"
                                                    onClick={() => {
                                                        if (window.confirm('Delete this subscriber record?')) {
                                                            router.delete(`/admin/subscribers/${subscriber.id}`, { preserveScroll: true });
                                                        }
                                                    }}
                                                >
                                                    <Trash2 className="h-4 w-4" />
                                                </Button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                <AdminPagination paginator={records} />
            </AdminCard>
        </AdminLayout>
    );
}
