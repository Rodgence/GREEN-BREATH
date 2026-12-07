import { Link, router } from '@inertiajs/react';
import { Download, Search } from 'lucide-react';
import { useState, type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, AdminPagination, EmptyState, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/admin-layout';
import { formatMoney } from '@/lib/format';
import type { Paginated } from '@/types/cms';

interface DonationRow {
    id: number;
    reference: string;
    donor: string;
    email: string | null;
    amount: number;
    currency: string;
    status: string;
    provider: string;
    frequency: string;
    campaign: string | null;
    created_at: string;
    show_url: string;
}

export default function DonationsIndex({
    records,
    filters,
    campaigns,
    statuses,
    summary,
    canExport,
}: {
    records: Paginated<DonationRow>;
    filters: Record<string, string | undefined>;
    campaigns: { value: number; label: string }[];
    statuses: string[];
    summary: { confirmed: number; pending: number; refunded: number };
    canExport: boolean;
}) {
    const [query, setQuery] = useState(filters.q ?? '');
    const [status, setStatus] = useState(filters.status ?? '');
    const [campaign, setCampaign] = useState(filters.campaign_id ?? '');
    const [from, setFrom] = useState(filters.from ?? '');
    const [to, setTo] = useState(filters.to ?? '');

    function params() {
        return {
            q: query || undefined,
            status: status || undefined,
            campaign_id: campaign || undefined,
            from: from || undefined,
            to: to || undefined,
        };
    }

    function apply(event?: FormEvent) {
        event?.preventDefault();
        router.get('/admin/donations', params(), { preserveState: true, preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Donations & Transactions"
                description="Review payments, reconcile manual transfers, issue refunds and export financial records. Financial totals derive only from confirmed payments."
                actions={
                    canExport ? (
                        <Button asChild variant="outline" size="sm">
                            <a href={`/admin/donations/export?${new URLSearchParams(Object.entries(params()).filter(([, value]) => !!value) as [string, string][]).toString()}`}>
                                <Download className="h-4 w-4" /> Export CSV
                            </a>
                        </Button>
                    ) : null
                }
            />

            <div className="mb-4 grid gap-3 sm:grid-cols-3">
                {[
                    { label: 'Confirmed', value: summary.confirmed, tone: 'text-emerald-700' },
                    { label: 'Pending reconciliation', value: summary.pending, tone: 'text-amber-700' },
                    { label: 'Refunded', value: summary.refunded, tone: 'text-violet-700' },
                ].map((item) => (
                    <AdminCard key={item.label} className="p-4">
                        <p className="text-[11px] uppercase tracking-wide text-[#7A8E82]">{item.label}</p>
                        <p className={`mt-1 font-serif text-xl font-bold ${item.tone}`}>{formatMoney(item.value)}</p>
                    </AdminCard>
                ))}
            </div>

            <AdminCard>
                <form onSubmit={apply} className="grid gap-2 border-b border-[#eef2ef] p-4 md:grid-cols-6">
                    <div className="relative md:col-span-2">
                        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                        <input value={query} onChange={(event) => setQuery(event.target.value)} placeholder="Reference, donor, email or phone" className="h-9 w-full rounded-lg border border-[#d8e2da] pl-9 pr-3 text-sm" aria-label="Search donations" />
                    </div>
                    <select value={status} onChange={(event) => setStatus(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] bg-white px-2 text-sm" aria-label="Status">
                        <option value="">All statuses</option>
                        {statuses.map((item) => (
                            <option key={item} value={item}>{item}</option>
                        ))}
                    </select>
                    <select value={campaign} onChange={(event) => setCampaign(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] bg-white px-2 text-sm" aria-label="Campaign">
                        <option value="">All campaigns</option>
                        {campaigns.map((item) => (
                            <option key={item.value} value={item.value}>{item.label}</option>
                        ))}
                    </select>
                    <input type="date" value={from} onChange={(event) => setFrom(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] px-2 text-sm" aria-label="From date" />
                    <input type="date" value={to} onChange={(event) => setTo(event.target.value)} className="h-9 rounded-lg border border-[#d8e2da] px-2 text-sm" aria-label="To date" />
                    <div className="flex gap-2 md:col-span-6">
                        <Button type="submit" size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]">Apply filters</Button>
                        <Button type="button" size="sm" variant="ghost" onClick={() => router.get('/admin/donations')}>Clear</Button>
                    </div>
                </form>

                {records.data.length === 0 ? (
                    <EmptyState title="No donations found" description="Adjust filters or wait for new donations." />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[820px] text-left text-sm">
                            <thead className="bg-[#FAFBFA] text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    <th className="px-4 py-3 font-semibold">Reference</th>
                                    <th className="px-4 py-3 font-semibold">Donor</th>
                                    <th className="px-4 py-3 font-semibold">Campaign</th>
                                    <th className="px-4 py-3 font-semibold">Amount</th>
                                    <th className="px-4 py-3 font-semibold">Status</th>
                                    <th className="px-4 py-3 font-semibold">Provider</th>
                                    <th className="px-4 py-3 font-semibold">Date</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {records.data.map((donation) => (
                                    <tr key={donation.id} className="hover:bg-[#FAFCFA]">
                                        <td className="px-4 py-3">
                                            <Link href={donation.show_url} className="font-mono text-xs font-semibold text-[#0B3D2E] hover:underline">
                                                {donation.reference}
                                            </Link>
                                        </td>
                                        <td className="px-4 py-3">
                                            <p className="font-medium text-[#0B3D2E]">{donation.donor}</p>
                                            <p className="text-[11px] text-[#7A8E82]">{donation.email}</p>
                                        </td>
                                        <td className="px-4 py-3 text-[#5B7065]">{donation.campaign ?? 'General'}</td>
                                        <td className="px-4 py-3 font-semibold text-[#0B3D2E]">{formatMoney(donation.amount, donation.currency)}</td>
                                        <td className="px-4 py-3"><StatusBadge status={donation.status} /></td>
                                        <td className="px-4 py-3 text-xs text-[#5B7065]">{donation.provider}</td>
                                        <td className="px-4 py-3 text-xs text-[#7A8E82]">{donation.created_at}</td>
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
