import { Link } from '@inertiajs/react';
import { Mail, Phone } from 'lucide-react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import AdminLayout from '@/layouts/admin-layout';
import { formatMoney } from '@/lib/format';

export default function DonorShow({
    donor,
    donations,
    total_given,
}: {
    donor: {
        id: number;
        name: string;
        email: string | null;
        phone: string | null;
        type: string;
        organisation_name: string | null;
        country: string;
        created_at: string;
    };
    donations: { reference: string; amount: number; currency: string; status: string; campaign: string | null; created_at: string; url: string }[];
    total_given: number;
}) {
    return (
        <AdminLayout>
            <AdminPageHeader
                title={donor.name}
                description={`${donor.type} donor since ${donor.created_at}`}
                actions={
                    <Link href="/admin/donors" className="text-sm font-medium text-[#2F9E44] hover:underline">
                        Back to donors
                    </Link>
                }
            />

            <div className="grid gap-5 lg:grid-cols-3">
                <AdminCard className="p-5">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Donor profile</h2>
                    <dl className="mt-4 space-y-3 text-sm">
                        <div className="flex items-center gap-2 text-[#3E5549]">
                            <Mail className="h-4 w-4 text-[#2F9E44]" /> {donor.email ?? 'No email'}
                        </div>
                        <div className="flex items-center gap-2 text-[#3E5549]">
                            <Phone className="h-4 w-4 text-[#2F9E44]" /> {donor.phone ?? 'No phone'}
                        </div>
                        <div className="border-t border-[#eef2ef] pt-3">
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Organisation</dt>
                            <dd className="mt-1 text-[#3E5549]">{donor.organisation_name ?? '—'}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Country</dt>
                            <dd className="mt-1 text-[#3E5549]">{donor.country}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Total confirmed giving</dt>
                            <dd className="mt-1 font-serif text-xl font-bold text-[#0B3D2E]">{formatMoney(total_given)}</dd>
                        </div>
                    </dl>
                </AdminCard>

                <AdminCard className="lg:col-span-2">
                    <div className="border-b border-[#eef2ef] p-5">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Donation history</h2>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[560px] text-left text-sm">
                            <thead className="bg-[#FAFBFA] text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    <th className="px-5 py-2.5 font-semibold">Reference</th>
                                    <th className="px-5 py-2.5 font-semibold">Campaign</th>
                                    <th className="px-5 py-2.5 font-semibold">Amount</th>
                                    <th className="px-5 py-2.5 font-semibold">Status</th>
                                    <th className="px-5 py-2.5 font-semibold">Date</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {donations.map((donation) => (
                                    <tr key={donation.reference} className="hover:bg-[#FAFCFA]">
                                        <td className="px-5 py-3">
                                            <Link href={donation.url} className="font-mono text-xs font-semibold text-[#0B3D2E] hover:underline">
                                                {donation.reference}
                                            </Link>
                                        </td>
                                        <td className="px-5 py-3 text-[#5B7065]">{donation.campaign ?? 'General'}</td>
                                        <td className="px-5 py-3 font-semibold text-[#0B3D2E]">{formatMoney(donation.amount, donation.currency)}</td>
                                        <td className="px-5 py-3"><StatusBadge status={donation.status} /></td>
                                        <td className="px-5 py-3 text-xs text-[#7A8E82]">{donation.created_at}</td>
                                    </tr>
                                ))}
                                {donations.length === 0 && (
                                    <tr>
                                        <td colSpan={5} className="px-5 py-10 text-center text-sm text-[#7A8E82]">No donations recorded.</td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </AdminCard>
            </div>
        </AdminLayout>
    );
}
