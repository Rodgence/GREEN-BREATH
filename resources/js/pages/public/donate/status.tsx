import { Link } from '@inertiajs/react';
import { CheckCircle2, Clock, XCircle } from 'lucide-react';

import PublicLayout from '@/layouts/public-layout';
import { formatMoney } from '@/lib/format';
import type { Meta } from '@/types/cms';

interface DonationStatus {
    reference: string;
    status: string;
    amount: number;
    currency: string;
    frequency: string;
    donor_name: string;
    email: string | null;
    campaign: { title: string; url: string } | null;
    receipt_number: string | null;
    confirmed_at: string | null;
    created_at: string | null;
    provider: string;
    instructions: string | null;
    error: string | null;
}

const states: Record<string, { icon: typeof CheckCircle2; tone: string; title: string; text: string }> = {
    confirmed: {
        icon: CheckCircle2,
        tone: 'text-emerald-600 bg-emerald-50 border-emerald-200',
        title: 'Thank you - your donation is confirmed',
        text: 'Your payment has been verified. A receipt has been issued and emailed to you.',
    },
    pending: {
        icon: Clock,
        tone: 'text-amber-700 bg-amber-50 border-amber-200',
        title: 'Your donation is awaiting payment',
        text: 'Follow the payment instructions below. Your receipt will be issued once payment is confirmed.',
    },
    failed: {
        icon: XCircle,
        tone: 'text-rose-700 bg-rose-50 border-rose-200',
        title: 'The payment did not complete',
        text: 'No receipt has been issued. You can try again or contact us for help.',
    },
};

export default function DonationStatusPage({ donation, meta }: { donation: DonationStatus; meta: Meta }) {
    const state = states[donation.status] ?? {
        icon: Clock,
        tone: 'text-slate-700 bg-slate-50 border-slate-200',
        title: 'Donation status',
        text: 'Contact us if you need help with this donation.',
    };
    const Icon = state.icon;

    return (
        <PublicLayout meta={meta}>
            <section className="mx-auto max-w-3xl px-4 py-16 lg:px-8">
                <div className={`rounded-3xl border p-8 ${state.tone}`}>
                    <Icon className="h-10 w-10" />
                    <h1 className="mt-4 font-serif text-3xl font-bold">{state.title}</h1>
                    <p className="mt-2 text-sm leading-relaxed">{state.text}</p>
                </div>

                <div className="mt-6 rounded-2xl border border-[#e0e8e1] bg-white p-6 shadow-sm">
                    <dl className="grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Reference</dt>
                            <dd className="mt-1 font-mono text-sm font-semibold text-[#0B3D2E]">{donation.reference}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Amount</dt>
                            <dd className="mt-1 font-serif text-xl font-bold text-[#0B3D2E]">{formatMoney(donation.amount, donation.currency)}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Frequency</dt>
                            <dd className="mt-1 text-sm text-[#3E5549]">{donation.frequency === 'monthly' ? 'Monthly pledge' : 'One-time'}</dd>
                        </div>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Donor</dt>
                            <dd className="mt-1 text-sm text-[#3E5549]">{donation.donor_name}</dd>
                        </div>
                        {donation.campaign && (
                            <div>
                                <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Campaign</dt>
                                <dd className="mt-1 text-sm text-[#3E5549]">
                                    <Link href={donation.campaign.url} className="text-[#2F9E44] underline">
                                        {donation.campaign.title}
                                    </Link>
                                </dd>
                            </div>
                        )}
                        {donation.receipt_number && (
                            <div>
                                <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Receipt number</dt>
                                <dd className="mt-1 font-mono text-sm font-semibold text-[#0B3D2E]">{donation.receipt_number}</dd>
                            </div>
                        )}
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Submitted</dt>
                            <dd className="mt-1 text-sm text-[#3E5549]">{donation.created_at}</dd>
                        </div>
                        {donation.confirmed_at && (
                            <div>
                                <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Confirmed</dt>
                                <dd className="mt-1 text-sm text-[#3E5549]">{donation.confirmed_at}</dd>
                            </div>
                        )}
                    </dl>

                    {donation.instructions && (
                        <div className="mt-6 rounded-xl bg-[#F3F7F4] p-4">
                            <h2 className="text-sm font-semibold text-[#0B3D2E]">Payment instructions</h2>
                            <p className="mt-2 text-sm leading-relaxed text-[#3E5549]">{donation.instructions}</p>
                        </div>
                    )}

                    {donation.error && (
                        <div className="mt-6 rounded-xl bg-rose-50 p-4 text-sm text-rose-800">
                            <p>{donation.error}</p>
                        </div>
                    )}

                    <p className="mt-6 text-xs leading-relaxed text-[#7A8E82]">
                        Keep your reference for any payment enquiry. Contact <a href="mailto:director@greenbreath.org" className="underline">director@greenbreath.org</a> if you need assistance.
                    </p>
                </div>

                <div className="mt-6 flex flex-wrap gap-3">
                    <Link href="/donate" className="inline-flex h-11 items-center rounded-full bg-[#2F9E44] px-5 text-sm font-semibold text-white">
                        Make another donation
                    </Link>
                    <Link href="/" className="inline-flex h-11 items-center rounded-full border border-[#d8e2da] bg-white px-5 text-sm font-semibold text-[#0B3D2E]">
                        Return home
                    </Link>
                </div>
            </section>
        </PublicLayout>
    );
}
