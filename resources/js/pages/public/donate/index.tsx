import { Link, useForm } from '@inertiajs/react';
import { CheckCircle2, Heart, Lock, MapPin, ShieldCheck } from 'lucide-react';
import { type FormEvent, useState } from 'react';

import PublicLayout from '@/layouts/public-layout';
import { formatMoney } from '@/lib/format';
import type { Meta } from '@/types/cms';

interface Campaign {
    id: number;
    slug: string;
    title: string;
    summary: string;
    description: string;
    image: string | null;
    goal_amount: number;
    raised_amount: number;
    currency: string;
    progress: number;
    presets: number[];
    ends_at: string | null;
    project: { title: string; slug: string } | null;
    url: string;
}

interface Provider {
    key: string;
    label: string;
}

export default function DonateIndex({
    campaigns,
    selectedCampaign,
    providers,
    meta,
}: {
    campaigns: Campaign[];
    selectedCampaign?: Campaign;
    providers: Provider[];
    meta: Meta;
}) {
    const first = selectedCampaign ?? campaigns[0] ?? null;
    const [activeCampaign, setActiveCampaign] = useState<Campaign | null>(first);
    const presets = activeCampaign?.presets?.length ? activeCampaign.presets : [5000, 10000, 25000, 50000, 100000];

    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        organisation_name: '',
        donor_type: 'individual',
        amount: presets[1] ?? 25000,
        frequency: 'once',
        campaign_id: (first?.id ?? '') as number | '',
        message: '',
        provider: providers[0]?.key ?? 'manual',
        is_anonymous: false as boolean,
        terms: false as boolean,
    });

    function chooseCampaign(campaign: Campaign) {
        setActiveCampaign(campaign);
        setData('campaign_id', campaign.id);
        setData('amount', campaign.presets?.[1] ?? 25000);
    }

    function submit(event: FormEvent) {
        event.preventDefault();
        post('/donate');
    }

    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-16 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Support our work</p>
                    <h1 className="mt-3 max-w-3xl font-serif text-4xl font-bold sm:text-5xl">Donate to restore land and renew livelihoods</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">
                        Every donation is receipted. Funds support native seedlings, site stabilisation, community training and long-term care.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-12 lg:px-8">
                <div className="grid gap-8 lg:grid-cols-5">
                    <div className="space-y-6 lg:col-span-3">
                        {campaigns.length > 1 && !selectedCampaign && (
                            <div>
                                <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Choose a campaign</h2>
                                <div className="mt-4 grid gap-3 sm:grid-cols-2">
                                    {campaigns.map((campaign) => (
                                        <button
                                            key={campaign.id}
                                            type="button"
                                            onClick={() => chooseCampaign(campaign)}
                                            className={`rounded-2xl border p-4 text-left transition ${
                                                activeCampaign?.id === campaign.id ? 'border-[#2F9E44] bg-[#F3F7F4] ring-1 ring-[#2F9E44]' : 'border-[#e0e8e1] bg-white hover:border-[#b9cdbf]'
                                            }`}
                                        >
                                            <p className="font-serif text-lg font-bold text-[#0B3D2E]">{campaign.title}</p>
                                            <p className="mt-1 line-clamp-2 text-xs text-[#5B7065]">{campaign.summary}</p>
                                            <div className="mt-3 flex items-center justify-between text-xs">
                                                <span className="font-semibold text-[#2F9E44]">{campaign.progress}% funded</span>
                                                <span className="text-[#7A8E82]">{formatMoney(campaign.goal_amount, campaign.currency)} goal</span>
                                            </div>
                                        </button>
                                    ))}
                                    <button
                                        type="button"
                                        onClick={() => {
                                            setActiveCampaign(null);
                                            setData('campaign_id', '');
                                        }}
                                        className={`rounded-2xl border p-4 text-left transition ${
                                            activeCampaign === null ? 'border-[#2F9E44] bg-[#F3F7F4] ring-1 ring-[#2F9E44]' : 'border-[#e0e8e1] bg-white hover:border-[#b9cdbf]'
                                        }`}
                                    >
                                        <p className="font-serif text-lg font-bold text-[#0B3D2E]">General donation</p>
                                        <p className="mt-1 text-xs text-[#5B7065]">Let GREEN BREATH direct your gift where it is most needed.</p>
                                    </button>
                                </div>
                            </div>
                        )}

                        {activeCampaign && (
                            <div className="overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white shadow-sm">
                                {activeCampaign.image && <img src={activeCampaign.image} alt="" className="h-64 w-full object-cover" />}
                                <div className="p-6">
                                    <p className="text-xs font-semibold uppercase tracking-[0.14em] text-[#2F9E44]">Active campaign</p>
                                    <h2 className="mt-2 font-serif text-3xl font-bold text-[#0B3D2E]">{activeCampaign.title}</h2>
                                    <p className="mt-3 text-sm leading-relaxed text-[#4B6358]">{activeCampaign.summary}</p>
                                    <div className="prose-site mt-4 text-sm text-[#4B6358]" dangerouslySetInnerHTML={{ __html: activeCampaign.description }} />
                                    <div className="mt-6 rounded-xl bg-[#F3F7F4] p-4">
                                        <div className="flex items-center justify-between text-sm font-semibold text-[#0B3D2E]">
                                            <span>{formatMoney(activeCampaign.raised_amount, activeCampaign.currency)} raised</span>
                                            <span>{activeCampaign.progress}%</span>
                                        </div>
                                        <div className="mt-2 h-2 overflow-hidden rounded-full bg-[#dbe7de]">
                                            <div className="h-full rounded-full bg-[#2F9E44]" style={{ width: `${activeCampaign.progress}%` }} />
                                        </div>
                                        <div className="mt-2 flex justify-between text-xs text-[#5B7065]">
                                            <span>Goal {formatMoney(activeCampaign.goal_amount, activeCampaign.currency)}</span>
                                            {activeCampaign.ends_at && <span>Ends {activeCampaign.ends_at}</span>}
                                        </div>
                                    </div>
                                    {activeCampaign.project && (
                                        <Link href={`/projects/${activeCampaign.project.slug}`} className="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#0B3D2E] hover:text-[#2F9E44]">
                                            <MapPin className="h-4 w-4" /> View related project
                                        </Link>
                                    )}
                                </div>
                            </div>
                        )}

                        <div className="grid gap-4 sm:grid-cols-3">
                            {[
                                { icon: ShieldCheck, title: 'Secure payments', text: 'Payments are processed by approved providers. We never store card details or mobile money PINs.' },
                                { icon: CheckCircle2, title: 'Receipted', text: 'A receipt is issued once your payment is verified, and emailed to you.' },
                                { icon: Heart, title: 'Verified impact', text: 'Donations support reported, monitored restoration work.' },
                            ].map((item) => (
                                <div key={item.title} className="rounded-2xl border border-[#e0e8e1] bg-white p-5">
                                    <item.icon className="h-5 w-5 text-[#2F9E44]" />
                                    <h3 className="mt-2 text-sm font-semibold text-[#0B3D2E]">{item.title}</h3>
                                    <p className="mt-1 text-xs leading-relaxed text-[#5B7065]">{item.text}</p>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="lg:col-span-2">
                        <form onSubmit={submit} className="sticky top-24 rounded-3xl border border-[#e0e8e1] bg-white p-6 shadow-lg">
                            <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Make a donation</h2>
                            {activeCampaign && <p className="mt-1 text-sm text-[#5B7065]">Supporting: {activeCampaign.title}</p>}

                            <fieldset className="mt-5">
                                <legend className="text-sm font-medium text-[#0B3D2E]">Frequency</legend>
                                <div className="mt-2 grid grid-cols-2 gap-2">
                                    {[
                                        { value: 'once', label: 'One-time' },
                                        { value: 'monthly', label: 'Monthly' },
                                    ].map((option) => (
                                        <button
                                            key={option.value}
                                            type="button"
                                            onClick={() => setData('frequency', option.value)}
                                            className={`h-10 rounded-lg border text-sm font-medium transition ${
                                                data.frequency === option.value ? 'border-[#0B3D2E] bg-[#0B3D2E] text-white' : 'border-[#d8e2da] bg-white text-[#0B3D2E]'
                                            }`}
                                        >
                                            {option.label}
                                        </button>
                                    ))}
                                </div>
                                {data.frequency === 'monthly' && <p className="mt-2 text-xs text-[#5B7065]">Monthly pledges are activated only where the selected payment provider supports recurring billing.</p>}
                            </fieldset>

                            <fieldset className="mt-5">
                                <legend className="text-sm font-medium text-[#0B3D2E]">Amount (TZS)</legend>
                                <div className="mt-2 grid grid-cols-3 gap-2">
                                    {presets.map((preset) => (
                                        <button
                                            key={preset}
                                            type="button"
                                            onClick={() => setData('amount', preset)}
                                            className={`h-10 rounded-lg border text-sm font-medium transition ${
                                                Number(data.amount) === preset ? 'border-[#2F9E44] bg-[#F3F7F4] text-[#0B3D2E] ring-1 ring-[#2F9E44]' : 'border-[#d8e2da] bg-white text-[#0B3D2E]'
                                            }`}
                                        >
                                            {preset.toLocaleString()}
                                        </button>
                                    ))}
                                </div>
                                <label htmlFor="custom-amount" className="mt-3 block text-xs font-medium text-[#5B7065]">
                                    Or enter a custom amount
                                </label>
                                <input
                                    id="custom-amount"
                                    type="number"
                                    min={1000}
                                    value={data.amount}
                                    onChange={(event) => setData('amount', Number(event.target.value))}
                                    className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                                />
                                {errors.amount && <p className="mt-1 text-xs text-rose-600">{errors.amount}</p>}
                            </fieldset>

                            <div className="mt-5 grid gap-3">
                                <div>
                                    <label htmlFor="donor-type" className="text-sm font-medium text-[#0B3D2E]">Donor type</label>
                                    <select
                                        id="donor-type"
                                        value={data.donor_type}
                                        onChange={(event) => setData('donor_type', event.target.value)}
                                        className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                                    >
                                        <option value="individual">Individual</option>
                                        <option value="organisation">Organisation</option>
                                    </select>
                                </div>
                                {data.donor_type === 'organisation' && (
                                    <div>
                                        <label htmlFor="organisation-name" className="text-sm font-medium text-[#0B3D2E]">Organisation name</label>
                                        <input id="organisation-name" value={data.organisation_name} onChange={(event) => setData('organisation_name', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                        {errors.organisation_name && <p className="mt-1 text-xs text-rose-600">{errors.organisation_name}</p>}
                                    </div>
                                )}
                                <div>
                                    <label htmlFor="donor-name" className="text-sm font-medium text-[#0B3D2E]">Full name *</label>
                                    <input id="donor-name" required value={data.name} onChange={(event) => setData('name', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                    {errors.name && <p className="mt-1 text-xs text-rose-600">{errors.name}</p>}
                                </div>
                                <div>
                                    <label htmlFor="donor-email" className="text-sm font-medium text-[#0B3D2E]">Email *</label>
                                    <input id="donor-email" type="email" required value={data.email} onChange={(event) => setData('email', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                    {errors.email && <p className="mt-1 text-xs text-rose-600">{errors.email}</p>}
                                </div>
                                <div>
                                    <label htmlFor="donor-phone" className="text-sm font-medium text-[#0B3D2E]">Phone</label>
                                    <input id="donor-phone" value={data.phone} onChange={(event) => setData('phone', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                </div>
                                <div>
                                    <label htmlFor="donor-provider" className="text-sm font-medium text-[#0B3D2E]">Payment method</label>
                                    <select
                                        id="donor-provider"
                                        value={data.provider}
                                        onChange={(event) => setData('provider', event.target.value)}
                                        className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                                    >
                                        {providers.map((provider) => (
                                            <option key={provider.key} value={provider.key}>
                                                {provider.label}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                                <div>
                                    <label htmlFor="donor-message" className="text-sm font-medium text-[#0B3D2E]">Message (optional)</label>
                                    <textarea id="donor-message" rows={2} value={data.message} onChange={(event) => setData('message', event.target.value)} className="mt-1 w-full rounded-lg border border-[#d8e2da] px-3 py-2 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                </div>
                                <label className="flex items-center gap-2 text-sm text-[#4B6358]">
                                    <input type="checkbox" checked={data.is_anonymous} onChange={(event) => setData('is_anonymous', event.target.checked)} className="h-4 w-4 accent-[#2F9E44]" />
                                    Give anonymously
                                </label>
                                <label className="flex items-start gap-2 text-sm text-[#4B6358]">
                                    <input type="checkbox" checked={data.terms} onChange={(event) => setData('terms', event.target.checked)} className="mt-1 h-4 w-4 accent-[#2F9E44]" required />
                                    <span>
                                        I agree to the <Link href="/p/donation-refund-policy" className="text-[#2F9E44] underline">donation and refund policy</Link> and{' '}
                                        <Link href="/p/privacy-policy" className="text-[#2F9E44] underline">privacy policy</Link>. *
                                    </span>
                                </label>
                                {errors.terms && <p className="text-xs text-rose-600">{errors.terms}</p>}
                            </div>

                            <div className="mt-5 rounded-xl bg-[#F3F7F4] p-4">
                                <div className="flex items-center justify-between text-sm">
                                    <span className="text-[#5B7065]">Your donation</span>
                                    <span className="font-serif text-xl font-bold text-[#0B3D2E]">{formatMoney(data.amount, 'TZS')}</span>
                                </div>
                                <p className="mt-1 text-xs text-[#7A8E82]">{data.frequency === 'monthly' ? 'Monthly pledge' : 'One-time donation'}</p>
                            </div>

                            <button type="submit" disabled={processing} className="mt-4 inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#2F9E44] px-6 text-sm font-semibold text-white transition hover:bg-[#268a3a] disabled:opacity-60">
                                <Lock className="h-4 w-4" /> Donate {formatMoney(data.amount, 'TZS')}
                            </button>
                            <p className="mt-3 text-center text-[11px] leading-relaxed text-[#7A8E82]">
                                You will receive payment instructions on the next page. Receipts are issued only after payment verification.
                            </p>
                        </form>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
