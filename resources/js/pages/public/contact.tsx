import { usePage } from '@inertiajs/react';
import { Clock, Mail, MapPin, Phone } from 'lucide-react';

import { ContactForm } from '@/components/site/sections';
import PublicLayout from '@/layouts/public-layout';
import type { CmsPage, Meta, SharedProps } from '@/types/cms';

export default function Contact({ page, meta }: { page: CmsPage | null; meta: Meta }) {
    const { props } = usePage<SharedProps>();
    const { settings } = props;
    const title = page?.title || 'Contact Us';

    return (
        <PublicLayout meta={{ ...meta, title }}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Get in touch</p>
                    <h1 className="mt-3 font-serif text-4xl font-bold sm:text-5xl">{title}</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">
                        {page?.subtitle ||
                            'Talk to our team about community restoration, partnerships, volunteering, donations or media enquiries.'}
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-14 lg:px-8">
                <div className="grid gap-10 lg:grid-cols-5">
                    <div className="space-y-4 lg:col-span-2">
                        <div className="rounded-2xl border border-[#e0e8e1] bg-white p-6">
                            <h2 className="font-serif text-xl font-bold text-[#0B3D2E]">Office</h2>
                            <p className="mt-2 text-sm leading-relaxed text-[#4B6358]">
                                GREEN BREATH is based in Mbezi Juu, Kinondoni, Dar es Salaam. Visits are by appointment.
                            </p>
                            <ul className="mt-5 space-y-4 text-sm">
                                <li className="flex gap-3">
                                    <MapPin className="mt-0.5 h-5 w-5 shrink-0 text-[#2F9E44]" />
                                    <span className="text-[#3E5549]">{settings.address || 'Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania'}</span>
                                </li>
                                <li className="flex gap-3">
                                    <Mail className="mt-0.5 h-5 w-5 shrink-0 text-[#2F9E44]" />
                                    <a href={`mailto:${settings.email}`} className="text-[#3E5549] hover:text-[#2F9E44]">
                                        {settings.email}
                                    </a>
                                </li>
                                {settings.phone && (
                                    <li className="flex gap-3">
                                        <Phone className="mt-0.5 h-5 w-5 shrink-0 text-[#2F9E44]" />
                                        <a href={`tel:${settings.phone}`} className="text-[#3E5549] hover:text-[#2F9E44]">
                                            {settings.phone}
                                        </a>
                                    </li>
                                )}
                                <li className="flex gap-3">
                                    <Clock className="mt-0.5 h-5 w-5 shrink-0 text-[#2F9E44]" />
                                    <span className="text-[#3E5549]">{settings.office_hours || 'Monday to Friday, 08:00 - 17:00 EAT'}</span>
                                </li>
                            </ul>
                            <p className="mt-5 border-t border-[#eef2ef] pt-4 text-xs text-[#5B7065]">
                                Registered NGO {settings.registration || '00NGO/R/10323'}
                            </p>
                        </div>

                        {settings.map_embed && (
                            <div className="overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white">
                                <iframe
                                    src={settings.map_embed}
                                    title="GREEN BREATH office location"
                                    className="h-64 w-full"
                                    loading="lazy"
                                    referrerPolicy="no-referrer-when-downgrade"
                                />
                            </div>
                        )}
                    </div>

                    <div className="rounded-2xl border border-[#e0e8e1] bg-white p-6 shadow-sm lg:col-span-3 lg:p-8">
                        <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Send us a message</h2>
                        <p className="mt-2 text-sm text-[#5B7065]">
                            Complete the form and our team will respond during office hours. For urgent safeguarding or environmental incidents, call the office directly.
                        </p>
                        <div className="mt-6">
                            <ContactForm />
                        </div>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
