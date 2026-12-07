import { useForm } from '@inertiajs/react';
import { ArrowRight, CheckCircle2, HeartHandshake, MapPin, Users } from 'lucide-react';
import { type FormEvent } from 'react';

import PublicLayout from '@/layouts/public-layout';
import type { Meta } from '@/types/cms';

interface Opportunity {
    id: number;
    title: string;
    description: string;
    location: string | null;
    commitment: string | null;
    slots: number | null;
    project: string | null;
}

const activities = ['Tree planting', 'Nursery work', 'Community education', 'Waste collection', 'Monitoring and data', 'Photography and media', 'Administration'];

export default function Volunteer({ opportunities, meta }: { opportunities: Opportunity[]; meta: Meta }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        first_name: '',
        last_name: '',
        email: '',
        phone: '',
        location: '',
        skills: '',
        availability: '',
        preferred_activities: [] as string[],
        consent: false as boolean,
    });

    function toggleActivity(activity: string) {
        setData(
            'preferred_activities',
            data.preferred_activities.includes(activity)
                ? data.preferred_activities.filter((item) => item !== activity)
                : [...data.preferred_activities, activity],
        );
    }

    function submit(event: FormEvent) {
        event.preventDefault();
        post('/volunteer', {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    }

    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Get involved</p>
                    <h1 className="mt-3 max-w-3xl font-serif text-4xl font-bold sm:text-5xl">Volunteer with GREEN BREATH</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">
                        Join restoration days, school clubs, community nurseries and monitoring teams. No prior experience is needed - we provide training, tools and support.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-14 lg:px-8">
                <div className="grid gap-4 sm:grid-cols-3">
                    {[
                        { icon: HeartHandshake, title: 'Practical impact', text: 'Plant native trees, restore degraded sites and support community enterprises.' },
                        { icon: Users, title: 'Work with communities', text: 'Join local teams and learn from the people who know the land best.' },
                        { icon: CheckCircle2, title: 'Training provided', text: 'Receive orientation, safety guidance and practical field skills.' },
                    ].map((item) => (
                        <div key={item.title} className="rounded-2xl border border-[#e0e8e1] bg-white p-6">
                            <item.icon className="h-6 w-6 text-[#2F9E44]" />
                            <h2 className="mt-3 font-serif text-lg font-bold text-[#0B3D2E]">{item.title}</h2>
                            <p className="mt-2 text-sm leading-relaxed text-[#4B6358]">{item.text}</p>
                        </div>
                    ))}
                </div>
            </section>

            {opportunities.length > 0 && (
                <section className="bg-[#F3F7F4] px-4 py-14 lg:px-8">
                    <div className="mx-auto max-w-7xl">
                        <h2 className="font-serif text-3xl font-bold text-[#0B3D2E]">Current opportunities</h2>
                        <div className="mt-6 grid gap-4 md:grid-cols-3">
                            {opportunities.map((opportunity) => (
                                <div key={opportunity.id} className="rounded-2xl border border-[#e0e8e1] bg-white p-6">
                                    <h3 className="font-serif text-lg font-bold text-[#0B3D2E]">{opportunity.title}</h3>
                                    <p className="mt-2 text-sm leading-relaxed text-[#4B6358]">{opportunity.description}</p>
                                    <ul className="mt-4 space-y-1 text-xs text-[#5B7065]">
                                        {opportunity.location && (
                                            <li className="flex items-center gap-1">
                                                <MapPin className="h-3.5 w-3.5" /> {opportunity.location}
                                            </li>
                                        )}
                                        {opportunity.commitment && <li>Commitment: {opportunity.commitment}</li>}
                                        {opportunity.slots && <li>{opportunity.slots} places available</li>}
                                    </ul>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            <section className="mx-auto max-w-4xl px-4 py-14 lg:px-8">
                <div className="rounded-3xl border border-[#e0e8e1] bg-white p-6 shadow-sm sm:p-10">
                    <h2 className="font-serif text-3xl font-bold text-[#0B3D2E]">Volunteer application</h2>
                    <p className="mt-2 text-sm text-[#5B7065]">Fields marked * are required. Our volunteer coordinator will review your application and contact you.</p>

                    <form onSubmit={submit} className="mt-7 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label htmlFor="first-name" className="text-sm font-medium text-[#0B3D2E]">First name *</label>
                            <input id="first-name" required value={data.first_name} onChange={(event) => setData('first_name', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                            {errors.first_name && <p className="mt-1 text-xs text-rose-600">{errors.first_name}</p>}
                        </div>
                        <div>
                            <label htmlFor="last-name" className="text-sm font-medium text-[#0B3D2E]">Last name *</label>
                            <input id="last-name" required value={data.last_name} onChange={(event) => setData('last_name', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                            {errors.last_name && <p className="mt-1 text-xs text-rose-600">{errors.last_name}</p>}
                        </div>
                        <div>
                            <label htmlFor="volunteer-email" className="text-sm font-medium text-[#0B3D2E]">Email *</label>
                            <input id="volunteer-email" type="email" required value={data.email} onChange={(event) => setData('email', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                            {errors.email && <p className="mt-1 text-xs text-rose-600">{errors.email}</p>}
                        </div>
                        <div>
                            <label htmlFor="volunteer-phone" className="text-sm font-medium text-[#0B3D2E]">Phone *</label>
                            <input id="volunteer-phone" required value={data.phone} onChange={(event) => setData('phone', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                            {errors.phone && <p className="mt-1 text-xs text-rose-600">{errors.phone}</p>}
                        </div>
                        <div>
                            <label htmlFor="volunteer-location" className="text-sm font-medium text-[#0B3D2E]">Location *</label>
                            <input id="volunteer-location" required value={data.location} onChange={(event) => setData('location', event.target.value)} className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                            {errors.location && <p className="mt-1 text-xs text-rose-600">{errors.location}</p>}
                        </div>
                        <div>
                            <label htmlFor="volunteer-availability" className="text-sm font-medium text-[#0B3D2E]">Availability</label>
                            <input id="volunteer-availability" value={data.availability} onChange={(event) => setData('availability', event.target.value)} placeholder="e.g. Weekends" className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none" />
                        </div>
                        <div className="sm:col-span-2">
                            <label htmlFor="volunteer-skills" className="text-sm font-medium text-[#0B3D2E]">Skills and experience</label>
                            <textarea id="volunteer-skills" rows={3} value={data.skills} onChange={(event) => setData('skills', event.target.value)} className="mt-1 w-full rounded-lg border border-[#d8e2da] px-3 py-2 text-sm focus:border-[#2F9E44] focus:outline-none" />
                        </div>
                        <fieldset className="sm:col-span-2">
                            <legend className="text-sm font-medium text-[#0B3D2E]">Preferred activities</legend>
                            <div className="mt-2 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                {activities.map((activity) => (
                                    <label key={activity} className="flex items-center gap-2 rounded-lg border border-[#e0e8e1] px-3 py-2 text-sm text-[#3E5549]">
                                        <input type="checkbox" checked={data.preferred_activities.includes(activity)} onChange={() => toggleActivity(activity)} className="h-4 w-4 accent-[#2F9E44]" />
                                        {activity}
                                    </label>
                                ))}
                            </div>
                        </fieldset>
                        <label className="flex items-start gap-3 text-sm text-[#4B6358] sm:col-span-2">
                            <input type="checkbox" checked={data.consent} onChange={(event) => setData('consent', event.target.checked)} className="mt-1 h-4 w-4 accent-[#2F9E44]" required />
                            <span>I consent to GREEN BREATH storing my information for volunteer coordination and contacting me about opportunities. *</span>
                        </label>
                        {errors.consent && <p className="text-xs text-rose-600 sm:col-span-2">{errors.consent}</p>}
                        <div className="sm:col-span-2">
                            <button type="submit" disabled={processing} className="inline-flex h-11 items-center gap-2 rounded-full bg-[#2F9E44] px-6 text-sm font-semibold text-white transition hover:bg-[#268a3a] disabled:opacity-60">
                                Submit application <ArrowRight className="h-4 w-4" />
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </PublicLayout>
    );
}
