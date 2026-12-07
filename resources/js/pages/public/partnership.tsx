import { useForm } from '@inertiajs/react';
import { ArrowRight, Building2, Handshake, Leaf, Users } from 'lucide-react';
import { type FormEvent } from 'react';

import PublicLayout from '@/layouts/public-layout';
import type { Meta } from '@/types/cms';

export default function Partnership({ types, meta }: { types: Record<string, string>; meta: Meta }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        organisation_name: '',
        contact_name: '',
        email: '',
        phone: '',
        type: 'corporate',
        message: '',
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        post('/partnership', {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    }

    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Collaborate</p>
                    <h1 className="mt-3 max-w-3xl font-serif text-4xl font-bold sm:text-5xl">Partner with GREEN BREATH</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">
                        Bring resources, expertise and shared purpose to landscape restoration, green enterprise and community resilience in Tanzania.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-14 lg:px-8">
                <div className="grid gap-4 sm:grid-cols-3">
                    {[
                        { icon: Building2, title: 'Corporate partnerships', text: 'CSR programmes, employee volunteering, site sponsorship and green supply chains.' },
                        { icon: Handshake, title: 'Development partners', text: 'Co-financing, programme delivery, research and policy engagement.' },
                        { icon: Users, title: 'Community organisations', text: 'Local delivery, nurseries, waste recovery and environmental education.' },
                    ].map((item) => (
                        <div key={item.title} className="rounded-2xl border border-[#e0e8e1] bg-white p-6">
                            <item.icon className="h-6 w-6 text-[#2F9E44]" />
                            <h2 className="mt-3 font-serif text-lg font-bold text-[#0B3D2E]">{item.title}</h2>
                            <p className="mt-2 text-sm leading-relaxed text-[#4B6358]">{item.text}</p>
                        </div>
                    ))}
                </div>
            </section>

            <section className="bg-[#F3F7F4] px-4 py-14 lg:px-8">
                <div className="mx-auto grid max-w-7xl gap-10 lg:grid-cols-2">
                    <div>
                        <p className="text-xs font-semibold uppercase tracking-[0.16em] text-[#2F9E44]">What partnership looks like</p>
                        <h2 className="mt-3 font-serif text-3xl font-bold text-[#0B3D2E]">Practical, accountable collaboration</h2>
                        <ul className="mt-6 space-y-4 text-sm leading-relaxed text-[#3E5549]">
                            {[
                                'A clear scope, budget and agreed results framework.',
                                'Joint site selection and community consultation.',
                                'Regular field updates, verified indicators and financial reporting.',
                                'Public recognition where appropriate and agreed.',
                                'A handover and maintenance plan so results last.',
                            ].map((item) => (
                                <li key={item} className="flex gap-3 rounded-xl border border-[#e0e8e1] bg-white p-4">
                                    <Leaf className="mt-0.5 h-4 w-4 shrink-0 text-[#2F9E44]" />
                                    {item}
                                </li>
                            ))}
                        </ul>
                        <p className="mt-6 text-sm text-[#5B7065]">
                            We welcome conversations at any stage - from an initial idea to a fully designed multi-year programme.
                        </p>
                    </div>

                    <div className="rounded-3xl border border-[#e0e8e1] bg-white p-6 shadow-sm sm:p-8">
                        <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Partnership enquiry</h2>
                        <p className="mt-2 text-sm text-[#5B7065]">Tell us about your organisation and what you would like to explore.</p>

                        <form onSubmit={submit} className="mt-6 grid gap-4 sm:grid-cols-2">
                            <div className="sm:col-span-2">
                                <label htmlFor="organisation" className="text-sm font-medium text-[#0B3D2E]">Organisation *</label>
                                <input id="organisation" required value={data.organisation_name} onChange={(event) => setData('organisation_name', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                {errors.organisation_name && <p className="mt-1 text-xs text-rose-600">{errors.organisation_name}</p>}
                            </div>
                            <div>
                                <label htmlFor="contact-name" className="text-sm font-medium text-[#0B3D2E]">Contact name *</label>
                                <input id="contact-name" required value={data.contact_name} onChange={(event) => setData('contact_name', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                {errors.contact_name && <p className="mt-1 text-xs text-rose-600">{errors.contact_name}</p>}
                            </div>
                            <div>
                                <label htmlFor="partnership-email" className="text-sm font-medium text-[#0B3D2E]">Email *</label>
                                <input id="partnership-email" type="email" required value={data.email} onChange={(event) => setData('email', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                {errors.email && <p className="mt-1 text-xs text-rose-600">{errors.email}</p>}
                            </div>
                            <div>
                                <label htmlFor="partnership-phone" className="text-sm font-medium text-[#0B3D2E]">Phone</label>
                                <input id="partnership-phone" value={data.phone} onChange={(event) => setData('phone', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                            </div>
                            <div>
                                <label htmlFor="partnership-type" className="text-sm font-medium text-[#0B3D2E]">Partnership type *</label>
                                <select id="partnership-type" value={data.type} onChange={(event) => setData('type', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none">
                                    {Object.entries(types).map(([key, label]) => (
                                        <option key={key} value={key}>
                                            {label}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="sm:col-span-2">
                                <label htmlFor="partnership-message" className="text-sm font-medium text-[#0B3D2E]">What would you like to explore? *</label>
                                <textarea id="partnership-message" required rows={5} value={data.message} onChange={(event) => setData('message', event.target.value)} className="mt-1 w-full rounded-lg border border-[#d8e2da] px-3 py-2 text-sm focus:border-[#2F9E44] focus:outline-none" />
                                {errors.message && <p className="mt-1 text-xs text-rose-600">{errors.message}</p>}
                            </div>
                            <div className="sm:col-span-2">
                                <button type="submit" disabled={processing} className="inline-flex h-11 items-center gap-2 rounded-full bg-[#2F9E44] px-6 text-sm font-semibold text-white transition hover:bg-[#268a3a] disabled:opacity-60">
                                    Send enquiry <ArrowRight className="h-4 w-4" />
                                </button>
                                <p className="mt-3 text-xs text-[#5B7065]">Our team will review your enquiry and respond within five working days.</p>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
