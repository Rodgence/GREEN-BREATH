import { router } from '@inertiajs/react';
import { Search } from 'lucide-react';
import { useState, type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, AdminPagination, EmptyState } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/admin-layout';
import type { Paginated } from '@/types/cms';

interface AuditRow {
    id: number;
    user: string;
    action: string;
    description: string;
    auditable: string | null;
    ip_address: string | null;
    created_at: string;
    changes: { old: Record<string, unknown> | null; new: Record<string, unknown> | null };
}

export default function AuditIndex({
    records,
    filters,
    actions,
    types,
}: {
    records: Paginated<AuditRow>;
    filters: Record<string, string | undefined>;
    actions: string[];
    types: { value: string; label: string }[];
}) {
    const [query, setQuery] = useState(filters.q ?? '');
    const [action, setAction] = useState(filters.action ?? '');
    const [type, setType] = useState(filters.auditable_type ?? '');
    const [from, setFrom] = useState(filters.from ?? '');
    const [to, setTo] = useState(filters.to ?? '');

    function apply(event?: FormEvent) {
        event?.preventDefault();
        router.get('/admin/audit', {
            q: query || undefined,
            action: action || undefined,
            auditable_type: type || undefined,
            from: from || undefined,
            to: to || undefined,
        }, { preserveState: true, preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Audit Logs"
                description="Every content, user, settings, donation and refund change is recorded with the responsible user and timestamp."
            />

            <AdminCard>
                <form onSubmit={apply} className="grid gap-2 border-b border-[#eef2ef] p-4 md:grid-cols-6">
                    <div className="relative md:col-span-2">
                        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                        <input value={query} onChange={(event) => setQuery(event.target.value)} placeholder="Search description or action" className="h-9 w-full rounded-lg border border-[#d8e2da] pl-9 pr-3 text-sm" aria-label="Search audit logs" />
                    </div>
                    <select value={action} onChange={(event) => setAction(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] bg-white px-2 text-sm" aria-label="Action">
                        <option value="">All actions</option>
                        {actions.map((item) => (
                            <option key={item} value={item}>{item}</option>
                        ))}
                    </select>
                    <select value={type} onChange={(event) => setType(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] bg-white px-2 text-sm" aria-label="Record type">
                        <option value="">All records</option>
                        {types.map((item) => (
                            <option key={item.value} value={item.value}>{item.label}</option>
                        ))}
                    </select>
                    <input type="date" value={from} onChange={(event) => setFrom(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] px-2 text-sm" aria-label="From date" />
                    <input type="date" value={to} onChange={(event) => setTo(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] px-2 text-sm" aria-label="To date" />
                    <div className="flex gap-2 md:col-span-6">
                        <Button type="submit" size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]">Filter</Button>
                        <Button type="button" size="sm" variant="ghost" onClick={() => router.get('/admin/audit')}>Clear</Button>
                    </div>
                </form>

                {records.data.length === 0 ? (
                    <EmptyState title="No audit records" description="Changes will be recorded automatically." />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[760px] text-left text-sm">
                            <thead className="bg-[#FAFBFA] text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    <th className="px-4 py-3 font-semibold">When</th>
                                    <th className="px-4 py-3 font-semibold">User</th>
                                    <th className="px-4 py-3 font-semibold">Action</th>
                                    <th className="px-4 py-3 font-semibold">Record</th>
                                    <th className="px-4 py-3 font-semibold">Changes</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {records.data.map((record) => (
                                    <tr key={record.id} className="align-top hover:bg-[#FAFCFA]">
                                        <td className="px-4 py-3 text-xs text-[#7A8E82]">{record.created_at}</td>
                                        <td className="px-4 py-3 text-[#3E5549]">{record.user}</td>
                                        <td className="px-4 py-3"><code className="rounded bg-[#F3F7F4] px-1.5 py-0.5 text-[11px] text-[#0B3D2E]">{record.action}</code></td>
                                        <td className="px-4 py-3 text-xs text-[#5B7065]">
                                            {record.auditable ?? '—'}
                                            <p className="text-[10px] text-[#9AA8A0]">{record.ip_address}</p>
                                        </td>
                                        <td className="px-4 py-3">
                                            <details>
                                                <summary className="cursor-pointer text-xs font-medium text-[#2F9E44]">View changes</summary>
                                                <pre className="mt-1 max-h-48 max-w-md overflow-auto rounded bg-[#0B3D2E] p-2 text-[10px] text-white/80">
{JSON.stringify(record.changes, null, 2)}
                                                </pre>
                                            </details>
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
