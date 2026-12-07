import { Link } from '@inertiajs/react';
import { ArrowRight, BadgeCheck, MapPin } from 'lucide-react';

import ProgrammeIcon from '@/components/site/icons';
import { ProjectCard } from '@/components/site/sections';
import PublicLayout from '@/layouts/public-layout';
import type { Meta } from '@/types/cms';

interface Programme {
    id: number;
    slug: string;
    title: string;
    tagline: string;
    description: string;
    objectives: string[];
    activities: string[];
    outcomes: string[];
    icon: string | null;
    image: string | null;
    url: string;
}

interface Indicator {
    name: string;
    unit: string | null;
    achieved: number;
    target: number | null;
    verified: boolean;
}

export default function ProgrammeShow({
    programme,
    projects,
    indicators,
    meta,
}: {
    programme: Programme;
    projects: any[];
    indicators: Indicator[];
    meta: Meta;
}) {
    return (
        <PublicLayout meta={meta}>
            <section className="relative isolate overflow-hidden bg-[#082B20] text-white">
                {programme.image && <img src={programme.image} alt="" className="absolute inset-0 h-full w-full object-cover" />}
                <div className="absolute inset-0 bg-gradient-to-r from-[#052018]/95 via-[#082B20]/80 to-[#082B20]/30" />
                <div className="relative mx-auto max-w-7xl px-4 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <span className="flex h-12 w-12 items-center justify-center rounded-full bg-[#8FD14F] text-[#082B20]">
                            <ProgrammeIcon name={programme.icon} />
                        </span>
                        <p className="mt-6 text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Programme</p>
                        <h1 className="mt-2 font-serif text-4xl font-bold sm:text-5xl">{programme.title}</h1>
                        <p className="mt-4 text-lg text-white/80">{programme.tagline}</p>
                        <div className="mt-7 flex flex-wrap gap-3">
                            <Link href="/donate" className="inline-flex h-11 items-center gap-2 rounded-full bg-[#8FD14F] px-6 text-sm font-semibold text-[#082B20]">
                                Support this programme <ArrowRight className="h-4 w-4" />
                            </Link>
                            <Link href="/projects" className="inline-flex h-11 items-center gap-2 rounded-full border border-white/30 px-6 text-sm font-semibold text-white">
                                Related projects
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-16 lg:px-8">
                <div className="grid gap-10 lg:grid-cols-3">
                    <div className="lg:col-span-2">
                        <div className="prose-site max-w-none text-[#3E5549]" dangerouslySetInnerHTML={{ __html: programme.description }} />
                    </div>
                    <aside className="rounded-2xl border border-[#e0e8e1] bg-[#F3F7F4] p-6">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Verified impact</h2>
                        {indicators.length === 0 ? (
                            <p className="mt-2 text-sm text-[#5B7065]">Impact indicators will be published as field verification is completed.</p>
                        ) : (
                            <ul className="mt-4 space-y-4">
                                {indicators.map((indicator) => (
                                    <li key={indicator.name}>
                                        <div className="flex items-start justify-between gap-2 text-sm">
                                            <span className="font-medium text-[#0B3D2E]">{indicator.name}</span>
                                            {indicator.verified && <BadgeCheck className="h-4 w-4 shrink-0 text-[#2F9E44]" aria-label="Verified" />}
                                        </div>
                                        <p className="mt-1 text-xs text-[#5B7065]">
                                            {indicator.achieved.toLocaleString()} {indicator.unit}
                                            {indicator.target ? ` of ${indicator.target.toLocaleString()} target` : ''}
                                        </p>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </aside>
                </div>
            </section>

            <section className="bg-[#F3F7F4] px-4 py-16 lg:px-8">
                <div className="mx-auto grid max-w-7xl gap-8 md:grid-cols-3">
                    {[
                        { title: 'Objectives', items: programme.objectives },
                        { title: 'Activities', items: programme.activities },
                        { title: 'Expected outcomes', items: programme.outcomes },
                    ].map((block) => (
                        <div key={block.title} className="rounded-2xl border border-[#e0e8e1] bg-white p-6">
                            <h2 className="font-serif text-xl font-bold text-[#0B3D2E]">{block.title}</h2>
                            <ul className="mt-4 space-y-3">
                                {block.items.map((item) => (
                                    <li key={item} className="flex gap-2 text-sm leading-relaxed text-[#4B6358]">
                                        <span className="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2F9E44]" />
                                        {item}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    ))}
                </div>
            </section>

            {projects.length > 0 && (
                <section className="mx-auto max-w-7xl px-4 py-16 lg:px-8">
                    <div className="mb-8 flex items-end justify-between gap-4">
                        <div>
                            <p className="text-xs font-semibold uppercase tracking-[0.16em] text-[#2F9E44]">On the ground</p>
                            <h2 className="mt-2 font-serif text-3xl font-bold text-[#0B3D2E]">Related projects</h2>
                        </div>
                        <Link href="/projects" className="hidden text-sm font-semibold text-[#2F9E44] sm:inline-flex sm:items-center sm:gap-1">
                            All projects <ArrowRight className="h-4 w-4" />
                        </Link>
                    </div>
                    <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {projects.map((project) => (
                            <ProjectCard key={project.id} project={project} />
                        ))}
                    </div>
                </section>
            )}

            <section className="px-4 pb-20 lg:px-8">
                <div className="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 rounded-3xl bg-[#0B3D2E] px-8 py-10 text-white md:flex-row md:items-center">
                    <div>
                        <p className="flex items-center gap-2 text-xs uppercase tracking-[0.16em] text-[#8FD14F]">
                            <MapPin className="h-3.5 w-3.5" /> Tanzania
                        </p>
                        <h2 className="mt-2 font-serif text-2xl font-bold">Restore land. Renew livelihoods.</h2>
                        <p className="mt-2 max-w-xl text-sm text-white/70">Your donation funds native seedlings, site stabilisation, community training and long-term care.</p>
                    </div>
                    <Link href="/donate" className="inline-flex h-11 shrink-0 items-center gap-2 rounded-full bg-[#8FD14F] px-6 text-sm font-semibold text-[#082B20]">
                        Donate now <ArrowRight className="h-4 w-4" />
                    </Link>
                </div>
            </section>
        </PublicLayout>
    );
}
