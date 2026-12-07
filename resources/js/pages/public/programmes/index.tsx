import { Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';

import ProgrammeIcon from '@/components/site/icons';
import PublicLayout from '@/layouts/public-layout';
import type { Meta } from '@/types/cms';

interface Programme {
    id: number;
    slug: string;
    title: string;
    tagline: string;
    description: string;
    icon: string | null;
    image: string | null;
    url: string;
    projects_count: number;
}

export default function ProgrammesIndex({ programmes, meta }: { programmes: Programme[]; meta: Meta }) {
    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">What we do</p>
                    <h1 className="mt-3 max-w-3xl font-serif text-4xl font-bold sm:text-5xl">Environmental programmes</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">
                        Six connected programme areas that turn degraded land into restored landscapes and stronger local economies.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-16 lg:px-8">
                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    {programmes.map((programme) => (
                        <Link
                            key={programme.id}
                            href={programme.url}
                            className="group flex flex-col overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                        >
                            <div className="relative h-48 overflow-hidden">
                                {programme.image ? (
                                    <img src={programme.image} alt="" className="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                                ) : (
                                    <div className="h-full w-full bg-gradient-to-br from-[#0B3D2E] to-[#2F9E44]" />
                                )}
                                <span className="absolute left-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/95 text-[#0B3D2E] shadow">
                                    <ProgrammeIcon name={programme.icon} className="h-5 w-5" />
                                </span>
                            </div>
                            <div className="flex flex-1 flex-col p-6">
                                <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">{programme.title}</h2>
                                <p className="mt-2 text-sm font-medium text-[#2F9E44]">{programme.tagline}</p>
                                <p className="mt-3 line-clamp-4 flex-1 text-sm leading-relaxed text-[#4B6358]">{programme.description}</p>
                                <div className="mt-5 flex items-center justify-between text-xs text-[#5B7065]">
                                    <span>{programme.projects_count} {programme.projects_count === 1 ? 'project' : 'projects'}</span>
                                    <span className="inline-flex items-center gap-1 font-semibold text-[#2F9E44]">
                                        Explore <ArrowRight className="h-3.5 w-3.5" />
                                    </span>
                                </div>
                            </div>
                        </Link>
                    ))}
                </div>
            </section>
        </PublicLayout>
    );
}
