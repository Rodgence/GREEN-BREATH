import { Link } from '@inertiajs/react';
import { BadgeCheck, CalendarDays, MapPin, Target, Users } from 'lucide-react';

import PublicLayout from '@/layouts/public-layout';
import { formatMoney, formatNumber, humanize, statusTone } from '@/lib/format';
import type { Meta } from '@/types/cms';

interface Project {
    id: number;
    code: string;
    slug: string;
    title: string;
    summary: string;
    description: string;
    objectives: string[];
    location: string;
    district: string;
    region: string;
    status: string;
    start_date: string;
    end_date: string;
    beneficiaries: number;
    beneficiary_description: string;
    budget: number | null;
    currency: string;
    image: string | null;
    gallery: string[];
    video_url: string | null;
    programme: { title: string; slug: string } | null;
    progress: number;
    raised: number;
}

interface Milestone {
    title: string;
    description: string;
    due_date: string;
    completed: boolean;
    status: string;
}

interface Indicator {
    name: string;
    unit: string | null;
    achieved: number;
    target: number | null;
    verified: boolean;
}

export default function ProjectShow({
    project,
    milestones,
    updates,
    indicators,
    campaigns,
    meta,
}: {
    project: Project;
    milestones: Milestone[];
    updates: { title: string; body: string; image: string | null; published_at: string }[];
    indicators: Indicator[];
    campaigns: any[];
    meta: Meta;
}) {
    return (
        <PublicLayout meta={meta}>
            <section className="relative isolate overflow-hidden bg-[#082B20] text-white">
                {project.image && <img src={project.image} alt="" className="absolute inset-0 h-full w-full object-cover" />}
                <div className="absolute inset-0 bg-gradient-to-r from-[#052018]/95 via-[#082B20]/80 to-[#082B20]/35" />
                <div className="relative mx-auto max-w-7xl px-4 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <div className="flex flex-wrap items-center gap-2 text-xs">
                            <span className={`rounded-full border px-2.5 py-0.5 font-semibold ${statusTone[project.status] ?? ''}`}>{humanize(project.status)}</span>
                            <span className="rounded-full border border-white/25 bg-white/10 px-2.5 py-0.5 font-mono text-white/80">{project.code}</span>
                            {project.programme && (
                                <Link href={`/programmes/${project.programme.slug}`} className="rounded-full border border-white/25 px-2.5 py-0.5 text-white/80 hover:text-white">
                                    {project.programme.title}
                                </Link>
                            )}
                        </div>
                        <h1 className="mt-4 font-serif text-4xl font-bold sm:text-5xl">{project.title}</h1>
                        <p className="mt-4 text-lg text-white/80">{project.summary}</p>
                        <div className="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-white/70">
                            {project.location && (
                                <span className="flex items-center gap-1.5">
                                    <MapPin className="h-4 w-4 text-[#8FD14F]" /> {project.location}
                                    {project.region ? `, ${project.region}` : ''}
                                </span>
                            )}
                            <span className="flex items-center gap-1.5">
                                <CalendarDays className="h-4 w-4 text-[#8FD14F]" /> {project.start_date} - {project.end_date ?? 'ongoing'}
                            </span>
                            <span className="flex items-center gap-1.5">
                                <Users className="h-4 w-4 text-[#8FD14F]" /> {formatNumber(project.beneficiaries)} beneficiaries
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <div className="mx-auto grid max-w-7xl gap-10 px-4 py-14 lg:grid-cols-3 lg:px-8">
                <div className="space-y-12 lg:col-span-2">
                    <section>
                        <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">About this project</h2>
                        <div className="prose-site mt-4 text-[#3E5549]" dangerouslySetInnerHTML={{ __html: project.description }} />
                    </section>

                    {project.objectives.length > 0 && (
                        <section>
                            <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Objectives</h2>
                            <ul className="mt-4 space-y-3">
                                {project.objectives.map((objective) => (
                                    <li key={objective} className="flex gap-3 rounded-xl border border-[#e0e8e1] bg-white p-4 text-sm text-[#3E5549]">
                                        <Target className="mt-0.5 h-4 w-4 shrink-0 text-[#2F9E44]" />
                                        {objective}
                                    </li>
                                ))}
                            </ul>
                        </section>
                    )}

                    {milestones.length > 0 && (
                        <section>
                            <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Milestones</h2>
                            <ol className="mt-5 space-y-4 border-l border-[#d9e4dc] pl-6">
                                {milestones.map((milestone) => (
                                    <li key={milestone.title} className="relative">
                                        <span className={`absolute -left-[31px] top-1 flex h-3 w-3 rounded-full border-2 border-white ${milestone.completed ? 'bg-[#2F9E44]' : 'bg-[#c3d0c6]'}`} />
                                        <div className="flex flex-wrap items-center gap-2">
                                            <h3 className="font-semibold text-[#0B3D2E]">{milestone.title}</h3>
                                            <span className={`rounded-full border px-2 py-0.5 text-[10px] font-semibold uppercase ${statusTone[milestone.status] ?? ''}`}>{humanize(milestone.status)}</span>
                                        </div>
                                        <p className="mt-1 text-xs text-[#5B7065]">{milestone.due_date}</p>
                                        {milestone.description && <p className="mt-1 text-sm text-[#4B6358]">{milestone.description}</p>}
                                    </li>
                                ))}
                            </ol>
                        </section>
                    )}

                    {updates.length > 0 && (
                        <section>
                            <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Progress updates</h2>
                            <div className="mt-5 space-y-5">
                                {updates.map((update) => (
                                    <article key={update.title} className="overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white">
                                        {update.image && <img src={update.image} alt="" className="h-52 w-full object-cover" loading="lazy" />}
                                        <div className="p-5">
                                            <p className="text-xs text-[#5B7065]">{update.published_at}</p>
                                            <h3 className="mt-1 font-serif text-xl font-bold text-[#0B3D2E]">{update.title}</h3>
                                            <div className="prose-site mt-3 text-sm text-[#4B6358]" dangerouslySetInnerHTML={{ __html: update.body }} />
                                        </div>
                                    </article>
                                ))}
                            </div>
                        </section>
                    )}

                    {project.gallery.length > 1 && (
                        <section>
                            <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Project gallery</h2>
                            <div className="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3">
                                {project.gallery.map((image, index) => (
                                    <img key={image + index} src={image} alt="" className="aspect-[4/3] w-full rounded-xl object-cover" loading="lazy" />
                                ))}
                            </div>
                        </section>
                    )}
                </div>

                <aside className="space-y-6">
                    <div className="rounded-2xl border border-[#e0e8e1] bg-white p-6 shadow-sm">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Project facts</h2>
                        <dl className="mt-4 space-y-3 text-sm">
                            <div className="flex justify-between gap-4">
                                <dt className="text-[#5B7065]">Status</dt>
                                <dd className="font-semibold text-[#0B3D2E]">{humanize(project.status)}</dd>
                            </div>
                            <div className="flex justify-between gap-4">
                                <dt className="text-[#5B7065]">Location</dt>
                                <dd className="text-right font-medium text-[#0B3D2E]">{[project.district, project.region].filter(Boolean).join(', ') || project.location}</dd>
                            </div>
                            <div className="flex justify-between gap-4">
                                <dt className="text-[#5B7065]">Beneficiaries</dt>
                                <dd className="font-semibold text-[#0B3D2E]">{formatNumber(project.beneficiaries)}</dd>
                            </div>
                            {project.budget && (
                                <div className="flex justify-between gap-4">
                                    <dt className="text-[#5B7065]">Budget</dt>
                                    <dd className="font-semibold text-[#0B3D2E]">{formatMoney(project.budget, project.currency)}</dd>
                                </div>
                            )}
                        </dl>
                        {project.beneficiary_description && (
                            <p className="mt-4 border-t border-[#eef2ef] pt-4 text-xs leading-relaxed text-[#5B7065]">{project.beneficiary_description}</p>
                        )}
                    </div>

                    {indicators.length > 0 && (
                        <div className="rounded-2xl border border-[#e0e8e1] bg-[#F3F7F4] p-6">
                            <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Impact indicators</h2>
                            <ul className="mt-4 space-y-4">
                                {indicators.map((indicator) => (
                                    <li key={indicator.name}>
                                        <div className="flex items-start justify-between gap-2">
                                            <p className="text-sm font-medium text-[#0B3D2E]">{indicator.name}</p>
                                            {indicator.verified ? (
                                                <BadgeCheck className="h-4 w-4 shrink-0 text-[#2F9E44]" aria-label="Verified" />
                                            ) : (
                                                <span className="text-[10px] uppercase tracking-wide text-amber-700">Pending</span>
                                            )}
                                        </div>
                                        <p className="mt-1 text-xs text-[#5B7065]">
                                            {indicator.achieved.toLocaleString()} {indicator.unit}
                                            {indicator.target ? ` of ${indicator.target.toLocaleString()}` : ''}
                                        </p>
                                    </li>
                                ))}
                            </ul>
                            <p className="mt-4 border-t border-[#dbe7de] pt-3 text-[11px] text-[#7A8E82]">Verified indicators are supported by field monitoring evidence.</p>
                        </div>
                    )}

                    {project.progress > 0 && (
                        <div className="rounded-2xl border border-[#e0e8e1] bg-white p-6">
                            <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Funding progress</h2>
                            <div className="mt-4 flex items-center justify-between text-sm font-semibold text-[#0B3D2E]">
                                <span>{formatMoney(project.raised, project.currency)}</span>
                                <span>{project.progress}%</span>
                            </div>
                            <div className="mt-2 h-2 overflow-hidden rounded-full bg-[#e6eee8]">
                                <div className="h-full rounded-full bg-[#2F9E44]" style={{ width: `${project.progress}%` }} />
                            </div>
                        </div>
                    )}

                    {campaigns.length > 0 && (
                        <div className="space-y-3">
                            {campaigns.map((campaign) => (
                                <Link key={campaign.id} href={campaign.url} className="block rounded-2xl bg-[#0B3D2E] p-6 text-white transition hover:bg-[#14532D]">
                                    <p className="text-xs uppercase tracking-[0.14em] text-[#8FD14F]">Support this project</p>
                                    <p className="mt-2 font-serif text-lg font-bold">{campaign.title}</p>
                                    <p className="mt-2 text-sm text-white/70">{campaign.progress}% of {formatMoney(campaign.goal_amount, campaign.currency)} raised</p>
                                </Link>
                            ))}
                        </div>
                    )}
                </aside>
            </div>
        </PublicLayout>
    );
}
