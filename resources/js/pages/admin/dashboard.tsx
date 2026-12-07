import { Link, usePage } from '@inertiajs/react';
import {
    ArrowUpRight,
    CalendarClock,
    CheckSquare,
    HandCoins,
    Newspaper,
    Target,
    Users,
} from 'lucide-react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import AdminLayout from '@/layouts/admin-layout';
import { formatMoney } from '@/lib/format';
import type { SharedProps } from '@/types/cms';

interface DashboardProps {
    stats: {
        confirmed_total: number;
        confirmed_month: number;
        pending_donations: number;
        active_projects: number;
        active_campaigns: number;
        volunteers_pending: number;
        partnerships_new: number;
        messages_new: number;
        articles_published: number;
    };
    recentDonations: {
        reference: string;
        donor: string;
        amount: number;
        currency: string;
        status: string;
        campaign?: string | null;
        created_at: string;
        url: string;
    }[];
    monthlyDonations: { label: string; total: number }[];
    pendingTasks: { label: string; count: number; url: string }[];
    topCampaigns: { title: string; raised: number; goal: number; progress: number }[];
}

export default function Dashboard({ stats, recentDonations, monthlyDonations, pendingTasks, topCampaigns }: DashboardProps) {
    const { props } = usePage<SharedProps>();
    const max = Math.max(...monthlyDonations.map((item) => item.total), 1);

    const cards = [
        { label: 'Confirmed donations (all time)', value: formatMoney(stats.confirmed_total), icon: HandCoins, tone: 'text-emerald-600' },
        { label: 'Confirmed this month', value: formatMoney(stats.confirmed_month), icon: CalendarClock, tone: 'text-[#2F9E44]' },
        { label: 'Pending reconciliation', value: String(stats.pending_donations), icon: CheckSquare, tone: 'text-amber-600' },
        { label: 'Active projects', value: String(stats.active_projects), icon: Target, tone: 'text-[#0B3D2E]' },
    ];

    return (
        <AdminLayout>
            <AdminPageHeader
                title={`Welcome, ${props.auth.user?.name?.split(' ')[0] ?? 'team'}`}
                description="Operational overview of content, projects, donations and pending tasks."
                actions={
                    <span className="rounded-full border border-[#d8e2da] bg-white px-3 py-1 text-xs text-[#5B7065]">
                        {new Date().toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}
                    </span>
                }
            />

            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {cards.map((card) => (
                    <AdminCard key={card.label} className="p-5">
                        <div className="flex items-start justify-between">
                            <p className="text-xs font-medium uppercase tracking-wide text-[#7A8E82]">{card.label}</p>
                            <card.icon className={`h-5 w-5 ${card.tone}`} />
                        </div>
                        <p className="mt-3 font-serif text-2xl font-bold text-[#0B3D2E]">{card.value}</p>
                    </AdminCard>
                ))}
            </div>

            <div className="mt-5 grid gap-5 xl:grid-cols-3">
                <AdminCard className="p-5 xl:col-span-2">
                    <div className="flex items-center justify-between">
                        <h3 className="font-serif text-lg font-bold text-[#0B3D2E]">Confirmed donations, last six months</h3>
                        <Link href="/admin/reports" className="text-xs font-semibold text-[#2F9E44] hover:underline">
                            View reports
                        </Link>
                    </div>
                    <div className="mt-6 flex h-48 items-end gap-2 border-b border-[#eef2ef] pb-2">
                        {monthlyDonations.map((item) => (
                            <div key={item.label} className="flex flex-1 flex-col items-center gap-2">
                                <div className="flex w-full flex-1 items-end">
                                    <div
                                        className="w-full rounded-t bg-gradient-to-t from-[#0B3D2E] to-[#2F9E44]"
                                        style={{ height: `${Math.max(4, (item.total / max) * 100)}%` }}
                                        title={formatMoney(item.total)}
                                    />
                                </div>
                                <span className="text-[10px] uppercase tracking-wide text-[#7A8E82]">{item.label}</span>
                            </div>
                        ))}
                    </div>
                    <div className="mt-4 grid gap-3 sm:grid-cols-4">
                        {[
                            ['Active campaigns', stats.active_campaigns],
                            ['Volunteer applicants', stats.volunteers_pending],
                            ['New partnerships', stats.partnerships_new],
                            ['New messages', stats.messages_new],
                        ].map(([label, value]) => (
                            <div key={String(label)} className="rounded-lg bg-[#FAFBFA] px-3 py-2">
                                <p className="text-[11px] text-[#7A8E82]">{label}</p>
                                <p className="font-semibold text-[#0B3D2E]">{value}</p>
                            </div>
                        ))}
                    </div>
                </AdminCard>

                <AdminCard className="p-5">
                    <h3 className="font-serif text-lg font-bold text-[#0B3D2E]">Pending tasks</h3>
                    <ul className="mt-4 space-y-2">
                        {pendingTasks.map((task) => (
                            <li key={task.label}>
                                <Link href={task.url} className="flex items-center justify-between gap-3 rounded-lg border border-[#eef2ef] px-3 py-2.5 text-sm transition hover:border-[#2F9E44] hover:bg-[#FAFCFA]">
                                    <span className="text-[#3E5549]">{task.label}</span>
                                    <span className={`flex h-6 min-w-6 items-center justify-center rounded-full px-1.5 text-xs font-bold ${task.count > 0 ? 'bg-amber-100 text-amber-800' : 'bg-[#F3F7F4] text-[#7A8E82]'}`}>
                                        {task.count}
                                    </span>
                                </Link>
                            </li>
                        ))}
                    </ul>
                </AdminCard>
            </div>

            <div className="mt-5 grid gap-5 xl:grid-cols-3">
                <AdminCard className="xl:col-span-2">
                    <div className="flex items-center justify-between border-b border-[#eef2ef] p-5">
                        <h3 className="font-serif text-lg font-bold text-[#0B3D2E]">Recent donations</h3>
                        <Link href="/admin/donations" className="inline-flex items-center gap-1 text-xs font-semibold text-[#2F9E44] hover:underline">
                            All donations <ArrowUpRight className="h-3.5 w-3.5" />
                        </Link>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[600px] text-left text-sm">
                            <thead className="bg-[#FAFBFA] text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    <th className="px-5 py-2.5 font-semibold">Donor</th>
                                    <th className="px-5 py-2.5 font-semibold">Campaign</th>
                                    <th className="px-5 py-2.5 font-semibold">Amount</th>
                                    <th className="px-5 py-2.5 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {recentDonations.map((donation) => (
                                    <tr key={donation.reference} className="hover:bg-[#FAFCFA]">
                                        <td className="px-5 py-3">
                                            <Link href={donation.url} className="font-medium text-[#0B3D2E] hover:underline">
                                                {donation.donor}
                                            </Link>
                                            <p className="text-[11px] text-[#7A8E82]">{donation.created_at}</p>
                                        </td>
                                        <td className="px-5 py-3 text-[#5B7065]">{donation.campaign ?? 'General'}</td>
                                        <td className="px-5 py-3 font-semibold text-[#0B3D2E]">{formatMoney(donation.amount, donation.currency)}</td>
                                        <td className="px-5 py-3">
                                            <StatusBadge status={donation.status} />
                                        </td>
                                    </tr>
                                ))}
                                {recentDonations.length === 0 && (
                                    <tr>
                                        <td colSpan={4} className="px-5 py-10 text-center text-sm text-[#7A8E82]">
                                            No donations yet.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </AdminCard>

                <AdminCard className="p-5">
                    <h3 className="font-serif text-lg font-bold text-[#0B3D2E]">Top campaigns</h3>
                    <ul className="mt-4 space-y-4">
                        {topCampaigns.map((campaign) => (
                            <li key={campaign.title}>
                                <div className="flex items-center justify-between gap-2 text-sm">
                                    <span className="line-clamp-1 font-medium text-[#3E5549]">{campaign.title}</span>
                                    <span className="text-xs font-semibold text-[#2F9E44]">{campaign.progress}%</span>
                                </div>
                                <div className="mt-1.5 h-1.5 overflow-hidden rounded-full bg-[#e6eee8]">
                                    <div className="h-full rounded-full bg-[#2F9E44]" style={{ width: `${campaign.progress}%` }} />
                                </div>
                                <p className="mt-1 text-[11px] text-[#7A8E82]">
                                    {formatMoney(campaign.raised)} of {formatMoney(campaign.goal)}
                                </p>
                            </li>
                        ))}
                        {topCampaigns.length === 0 && <li className="text-sm text-[#7A8E82]">No campaigns yet.</li>}
                    </ul>
                    <div className="mt-5 flex items-center gap-2 rounded-lg bg-[#F3F7F4] px-3 py-2 text-xs text-[#5B7065]">
                        <Newspaper className="h-4 w-4 text-[#2F9E44]" />
                        {stats.articles_published} published articles
                    </div>
                    <div className="mt-2 flex items-center gap-2 rounded-lg bg-[#F3F7F4] px-3 py-2 text-xs text-[#5B7065]">
                        <Users className="h-4 w-4 text-[#2F9E44]" />
                        {stats.volunteers_pending} volunteer applications pending
                    </div>
                </AdminCard>
            </div>
        </AdminLayout>
    );
}
