import { Link, router, useForm } from '@inertiajs/react';
import { BadgeCheck, Receipt, Undo2 } from 'lucide-react';
import { type FormEvent, useState } from 'react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';
import { formatMoney } from '@/lib/format';

interface Donation {
    id: number;
    reference: string;
    donor_name: string;
    donor_email: string | null;
    donor_phone: string | null;
    is_anonymous: boolean;
    amount: number;
    currency: string;
    frequency: string;
    status: string;
    provider: string;
    provider_reference: string | null;
    message: string | null;
    receipt_number: string | null;
    confirmed_at: string | null;
    created_at: string;
    verified_by: string | null;
    campaign: { title: string; url: string } | null;
    donor_url: string | null;
}

export default function DonationShow({
    donation,
    attempts,
    refunds,
    receipt,
    canConfirm,
    canRefund,
}: {
    donation: Donation;
    attempts: { provider: string; status: string; provider_reference: string | null; error: string | null; created_at: string }[];
    refunds: { amount: number; reason: string; status: string; created_at: string; approved_at: string | null }[];
    receipt: { number: string; issued_at: string; emailed_at: string | null } | null;
    canConfirm: boolean;
    canRefund: boolean;
}) {
    const [showRefund, setShowRefund] = useState(false);
    const refundForm = useForm({ amount: donation.amount, reason: '' });

    function submitRefund(event: FormEvent) {
        event.preventDefault();
        refundForm.post(`/admin/donations/${donation.id}/refund`, { preserveScroll: true, onSuccess: () => setShowRefund(false) });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title={`Donation ${donation.reference}`}
                description={`${formatMoney(donation.amount, donation.currency)} · ${donation.frequency === 'monthly' ? 'Monthly pledge' : 'One-time donation'}`}
                actions={
                    <>
                        <StatusBadge status={donation.status} />
                        {canConfirm && (
                            <Button type="button" size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]" onClick={() => router.post(`/admin/donations/${donation.id}/confirm`, {}, { preserveScroll: true })}>
                                <BadgeCheck className="h-4 w-4" /> Confirm payment
                            </Button>
                        )}
                        {canRefund && (
                            <Button type="button" size="sm" variant="outline" onClick={() => setShowRefund((open) => !open)}>
                                <Undo2 className="h-4 w-4" /> Refund
                            </Button>
                        )}
                        <Button asChild size="sm" variant="outline">
                            <Link href="/admin/donations">Back to transactions</Link>
                        </Button>
                    </>
                }
            />

            <div className="grid gap-5 xl:grid-cols-3">
                <AdminCard className="p-5 xl:col-span-2">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Transaction details</h2>
                    <dl className="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Donor</dt>
                            <dd className="mt-1 text-sm font-medium text-[#0B3D2E]">
                                {donation.donor_url ? <Link href={donation.donor_url} className="hover:underline">{donation.donor_name}</Link> : donation.donor_name}
                                {donation.is_anonymous && <span className="ml-2 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] uppercase text-slate-600">Anonymous</span>}
                            </dd>
                            <dd className="text-xs text-[#5B7065]">{donation.donor_email}</dd>
                            <dd className="text-xs text-[#5B7065]">{donation.donor_phone}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Campaign</dt>
                            <dd className="mt-1 text-sm text-[#3E5549]">
                                {donation.campaign ? <Link href={donation.campaign.url} className="hover:underline">{donation.campaign.title}</Link> : 'General donation'}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Provider</dt>
                            <dd className="mt-1 text-sm text-[#3E5549]">{donation.provider}</dd>
                            <dd className="font-mono text-[11px] text-[#7A8E82]">{donation.provider_reference ?? 'No provider reference'}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Received</dt>
                            <dd className="mt-1 text-sm text-[#3E5549]">{donation.created_at}</dd>
                            {donation.confirmed_at && <dd className="text-xs text-emerald-700">Confirmed {donation.confirmed_at}</dd>}
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Verified by</dt>
                            <dd className="mt-1 text-sm text-[#3E5549]">{donation.verified_by ?? 'Not yet verified'}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Receipt</dt>
                            <dd className="mt-1 font-mono text-sm text-[#0B3D2E]">{donation.receipt_number ?? 'Issued only after confirmation'}</dd>
                            {receipt?.emailed_at && <dd className="text-xs text-[#7A8E82]">Emailed {receipt.emailed_at}</dd>}
                        </div>
                    </dl>

                    {donation.message && (
                        <div className="mt-5 rounded-lg bg-[#F3F7F4] p-4 text-sm text-[#3E5549]">
                            <p className="text-xs uppercase tracking-wide text-[#7A8E82]">Donor message</p>
                            <p className="mt-1">{donation.message}</p>
                        </div>
                    )}

                    {showRefund && (
                        <form onSubmit={submitRefund} className="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4">
                            <h3 className="font-semibold text-rose-900">Record a refund</h3>
                            <p className="mt-1 text-xs text-rose-800">Refunds are auditable and reduce the linked campaign total. Full refunds change the donation status to refunded.</p>
                            <div className="mt-3 grid gap-3 sm:grid-cols-2">
                                <div>
                                    <Label className="text-rose-900">Amount</Label>
                                    <Input type="number" min={1} max={donation.amount} value={refundForm.data.amount} onChange={(event) => refundForm.setData('amount', Number(event.target.value))} className="mt-1" />
                                </div>
                                <div>
                                    <Label className="text-rose-900">Reason</Label>
                                    <Input value={refundForm.data.reason} onChange={(event) => refundForm.setData('reason', event.target.value)} required className="mt-1" />
                                </div>
                            </div>
                            <div className="mt-3 flex gap-2">
                                <Button type="submit" size="sm" variant="destructive" disabled={refundForm.processing}>Record refund</Button>
                                <Button type="button" size="sm" variant="ghost" onClick={() => setShowRefund(false)}>Cancel</Button>
                            </div>
                        </form>
                    )}
                </AdminCard>

                <div className="space-y-5">
                    <AdminCard className="p-5">
                        <div className="flex items-center gap-2">
                            <Receipt className="h-4 w-4 text-[#2F9E44]" />
                            <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Receipt</h2>
                        </div>
                        {donation.receipt_number ? (
                            <div className="mt-3 rounded-lg bg-[#F3F7F4] p-4 text-sm">
                                <p className="font-mono font-semibold text-[#0B3D2E]">{donation.receipt_number}</p>
                                <p className="mt-1 text-xs text-[#5B7065]">{receipt?.issued_at}</p>
                                <p className="text-xs text-[#5B7065]">{receipt?.emailed_at ? `Emailed ${receipt.emailed_at}` : 'Not yet emailed'}</p>
                            </div>
                        ) : (
                            <p className="mt-2 text-sm text-[#7A8E82]">A receipt is generated only when the payment is confirmed.</p>
                        )}
                    </AdminCard>

                    <AdminCard className="p-5">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Payment attempts</h2>
                        <ul className="mt-3 space-y-2 text-sm">
                            {attempts.map((attempt, index) => (
                                <li key={index} className="rounded-lg border border-[#eef2ef] p-3">
                                    <div className="flex items-center justify-between gap-2">
                                        <span className="font-medium text-[#0B3D2E]">{attempt.provider}</span>
                                        <StatusBadge status={attempt.status} />
                                    </div>
                                    <p className="mt-1 text-[11px] text-[#7A8E82]">{attempt.created_at}</p>
                                    {attempt.error && <p className="mt-1 text-xs text-rose-700">{attempt.error}</p>}
                                </li>
                            ))}
                            {attempts.length === 0 && <li className="text-sm text-[#7A8E82]">No payment attempts recorded.</li>}
                        </ul>
                    </AdminCard>

                    <AdminCard className="p-5">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Refunds</h2>
                        <ul className="mt-3 space-y-2 text-sm">
                            {refunds.map((refund, index) => (
                                <li key={index} className="rounded-lg border border-[#eef2ef] p-3">
                                    <p className="font-semibold text-[#0B3D2E]">{formatMoney(refund.amount, donation.currency)}</p>
                                    <p className="mt-1 text-xs text-[#5B7065]">{refund.reason}</p>
                                    <p className="text-[11px] text-[#7A8E82]">{refund.created_at} · {refund.status}</p>
                                </li>
                            ))}
                            {refunds.length === 0 && <li className="text-sm text-[#7A8E82]">No refunds recorded.</li>}
                        </ul>
                    </AdminCard>
                </div>
            </div>
        </AdminLayout>
    );
}
