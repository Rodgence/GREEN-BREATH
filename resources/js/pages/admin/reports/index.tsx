import { router } from '@inertiajs/react';
import { Download } from 'lucide-react';
import { useState, type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/admin-layout';
import { formatMoney, humanize } from '@/lib/format';

interface Breakdown {
    status?: string;
    provider?: string;
    total: number;
    amount?: number | string;
}

export default function ReportsIndex({
    range,
    financial,
    statusBreakdown,
    providerBreakdown,
    campaignBreakdown,
    monthly,
    projects,
    volunteers,
    partnerships,
    impact,
    content,
    exports,
}: {
    range: { from: string; to: string };
    financial: {
        confirmed_total: number;
        confirmed_count: number;
        average: number;
        pending_total: number;
        refunded_total: number;
        donors: number;
    };
    statusBreakdown: Breakdown[];
    providerBreakdown: Breakdown[];
    campaignBreakdown: { title: string; goal: number; raised: number; progress: number; donations_count: number; donations_total: number }[];
    monthly: { label: string; total: number; count: number }[];
    projects: Breakdown[];
    volunteers: Breakdown[];
    partnerships: Breakdown[];
    impact: { verified: number; unverified: number };
    content: { articles_published: number; articles_draft: number; contact_messages_new: number; volunteer_assignments: number };
    exports: Record<string, string>;
}) {
    const [from, setFrom] = useState(range.from);
    const [to, setTo] = useState(range.to);
    const max = Math.max(...monthly.map((item) => item.total), 1);

    function apply(event: FormEvent) {
        event.preventDefault();
        router.get('/admin/reports', { from, to }, { preserveState: true, preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Reports & Analytics"
                description="Financial and operational reporting. Financial figures derive from verified, confirmed records and account for refunds."
                actions={
                    <div className="flex flex-wrap gap-2">
                        <Button asChild variant="outline" size="sm">
                            <a href={exports.donations}><Download className="h-4 w-4" /> Financial CSV</a>
                        </Button>
                        <Button asChild variant="outline" size="sm">
                            <a href={exports.projects}><Download className="h-4 w-4" /> Projects CSV</a>
                        </Button>
                        <Button asChild variant="outline" size="sm">
                            <a href={exports.volunteers}><Download className="h-4 w-4" /> Volunteers CSV</a>
                        </Button>
                        <Button asChild variant="outline" size="sm">
                            <a href={exports.partnerships}><Download className="h-4 w-4" /> Partnerships CSV</a>
                        </Button>
                    </div>
                }
            />

            <AdminCard className="mb-5 p-4">
                <form onSubmit={apply} className="flex flex-wrap items-end gap-3">
                    <div>
                        <label htmlFor="report-from" className="text-xs font-medium text-[#5B7065]">From</label>
                        <input id="report-from" type="date" value={from} onChange={(event) => setFrom(event.target.value)} className="mt-1 block h-9 rounded-lg border border-[#d8e2da] px-2 text-sm" />
                    </div>
                    <div>
                        <label htmlFor="report-to" className="text-xs font-medium text-[#5B7065]">To</label>
                        <input id="report-to" type="date" value={to} onChange={(event) => setTo(event.target.value)} className="mt-1 block h-9 rounded-lg border border-[#d8e2da] px-2 text-sm" />
                    </div>
                    <Button type="submit" size="sm" className="h-9 bg-[#2F9E44] hover:bg-[#268a3a]">Apply range</Button>
                    <p className="text-xs text-[#7A8E82]">Verified data only for financial totals.</p>
                </form>
            </AdminCard>

            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {[
                    { label: 'Confirmed donations', value: formatMoney(financial.confirmed_total) },
                    { label: 'Confirmed payments', value: financial.confirmed_count.toLocaleString() },
                    { label: 'Average donation', value: formatMoney(financial.average) },
                    { label: 'Donors in range', value: financial.donors.toLocaleString() },
                    { label: 'Pending value', value: formatMoney(financial.pending_total) },
                    { label: 'Refunded value', value: formatMoney(financial.refunded_total) },
                    { label: 'Verified impact indicators', value: `${impact.verified} / ${impact.verified + impact.unverified}` },
                    { label: 'Published articles', value: content.articles_published.toLocaleString() },
                ].map((card) => (
                    <AdminCard key={card.label} className="p-4">
                        <p className="text-[11px] uppercase tracking-wide text-[#7A8E82]">{card.label}</p>
                        <p className="mt-1 font-serif text-xl font-bold text-[#0B3D2E]">{card.value}</p>
                    </AdminCard>
                ))}
            </div>

            <div className="mt-5 grid gap-5 xl:grid-cols-3">
                <AdminCard className="p-5 xl:col-span-2">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Monthly confirmed donations</h2>
                    <div className="mt-6 flex h-52 items-end gap-2 border-b border-[#eef2ef] pb-2">
                        {monthly.map((item) => (
                            <div key={item.label} className="flex flex-1 flex-col items-center gap-2">
                                <div className="flex w-full flex-1 items-end">
                                    <div className="w-full rounded-t bg-gradient-to-t from-[#0B3D2E] to-[#2F9E44]" style={{ height: `${Math.max(4, (item.total / max) * 100)}%` }} title={`${formatMoney(item.total)} · ${item.count} donations`} />
                                </div>
                                <span className="text-[10px] uppercase text-[#7A8E82]">{item.label}</span>
                            </div>
                        ))}
                    </div>
                </AdminCard>

                <AdminCard className="p-5">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Payment statuses</h2>
                    <ul className="mt-4 space-y-2 text-sm">
                        {statusBreakdown.map((row) => (
                            <li key={row.status} className="flex items-center justify-between gap-2 rounded-lg bg-[#FAFBFA] px-3 py-2">
                                <StatusBadge status={row.status} />
                                <span className="text-xs text-[#5B7065]">{row.total} · {formatMoney(Number(row.amount ?? 0))}</span>
                            </li>
                        ))}
                        {statusBreakdown.length === 0 && <li className="text-sm text-[#7A8E82]">No payments in range.</li>}
                    </ul>
                </AdminCard>
            </div>

            <div className="mt-5 grid gap-5 xl:grid-cols-2">
                <AdminCard className="p-5">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Campaign performance</h2>
                    <div className="mt-4 overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    <th className="py-2 font-semibold">Campaign</th>
                                    <th className="py-2 font-semibold">Confirmed in range</th>
                                    <th className="py-2 font-semibold">Progress</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {campaignBreakdown.map((campaign) => (
                                    <tr key={campaign.title}>
                                        <td className="py-2.5 pr-2 text-[#3E5549]">{campaign.title}</td>
                                        <td className="py-2.5 pr-2 text-xs">{formatMoney(campaign.donations_total)} <span className="text-[#7A8E82]">({campaign.donations_count})</span></td>
                                        <td className="py-2.5">
                                            <div className="flex items-center gap-2">
                                                <div className="h-1.5 w-16 overflow-hidden rounded-full bg-[#e6eee8]">
                                                    <div className="h-full bg-[#2F9E44]" style={{ width: `${campaign.progress}%` }} />
                                                </div>
                                                <span className="text-[11px] text-[#5B7065]">{campaign.progress}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </AdminCard>

                <AdminCard className="p-5">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Operational breakdown</h2>
                    <div className="mt-4 grid gap-4 sm:grid-cols-3">
                        {[
                            { title: 'Projects', rows: projects },
                            { title: 'Volunteers', rows: volunteers },
                            { title: 'Partnerships', rows: partnerships },
                        ].map((block) => (
                            <div key={block.title}>
                                <p className="text-[11px] font-semibold uppercase tracking-wide text-[#7A8E82]">{block.title}</p>
                                <ul className="mt-2 space-y-1 text-xs text-[#5B7065]">
                                    {block.rows.map((row) => (
                                        <li key={row.status} className="flex justify-between gap-2">
                                            <span>{humanize(row.status)}</span>
                                            <span className="font-semibold text-[#0B3D2E]">{row.total}</span>
                                        </li>
                                    ))}
                                    {block.rows.length === 0 && <li>No records</li>}
                                </ul>
                            </div>
                        ))}
                    </div>
                    <div className="mt-5 grid grid-cols-2 gap-2 border-t border-[#eef2ef] pt-4 text-xs text-[#5B7065]">
                        <p>Draft articles: <strong>{content.articles_draft}</strong></p>
                        <p>New messages: <strong>{content.contact_messages_new}</strong></p>
                        <p>Volunteer assignments: <strong>{content.volunteer_assignments}</strong></p>
                        <p>Pending indicators: <strong>{impact.unverified}</strong></p>
                    </div>
                </AdminCard>
            </div>

            <AdminCard className="mt-5 p-5">
                <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Payment providers</h2>
                <ul className="mt-3 grid gap-2 sm:grid-cols-3">
                    {providerBreakdown.map((row) => (
                        <li key={row.provider} className="rounded-lg border border-[#eef2ef] p-3 text-sm">
                            <p className="font-medium text-[#0B3D2E]">{humanize(row.provider)}</p>
                            <p className="text-xs text-[#5B7065]">{row.total} payments · {formatMoney(Number(row.amount ?? 0))}</p>
                        </li>
                    ))}
                </ul>
            </AdminCard>
        </AdminLayout>
    );
}
