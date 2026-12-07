import { router } from '@inertiajs/react';
import { Search, SlidersHorizontal } from 'lucide-react';
import { useState } from 'react';

import Pagination from '@/components/site/pagination';
import { ProjectCard } from '@/components/site/sections';
import PublicLayout from '@/layouts/public-layout';
import type { Meta, Paginated } from '@/types/cms';

interface Filters {
    q?: string;
    programme?: string;
    status?: string;
    location?: string;
}

export default function ProjectsIndex({
    projects,
    programmes,
    filters,
    statuses,
    meta,
}: {
    projects: Paginated<any>;
    programmes: { slug: string; title: string }[];
    filters: Filters;
    statuses: string[];
    meta: Meta;
}) {
    const [query, setQuery] = useState(filters.q ?? '');
    const [programme, setProgramme] = useState(filters.programme ?? '');
    const [status, setStatus] = useState(filters.status ?? '');

    function apply(event?: React.FormEvent) {
        event?.preventDefault();
        router.get('/projects', { q: query || undefined, programme: programme || undefined, status: status || undefined }, { preserveState: true, preserveScroll: true });
    }

    function clear() {
        setQuery('');
        setProgramme('');
        setStatus('');
        router.get('/projects', {}, { preserveState: true, preserveScroll: true });
    }

    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Where we work</p>
                    <h1 className="mt-3 max-w-3xl font-serif text-4xl font-bold sm:text-5xl">Environmental projects</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">
                        Search restoration sites, community enterprises and environmental projects across Tanzania.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-12 lg:px-8">
                <form onSubmit={apply} className="mb-8 rounded-2xl border border-[#e0e8e1] bg-white p-4 shadow-sm sm:p-5">
                    <div className="grid gap-3 md:grid-cols-4">
                        <div className="relative md:col-span-2">
                            <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                            <input
                                value={query}
                                onChange={(event) => setQuery(event.target.value)}
                                placeholder="Search project, code or location"
                                className="h-11 w-full rounded-lg border border-[#d8e2da] pl-9 pr-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                                aria-label="Search projects"
                            />
                        </div>
                        <select
                            value={programme}
                            onChange={(event) => setProgramme(event.target.value)}
                            className="h-11 rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                            aria-label="Filter by programme"
                        >
                            <option value="">All programmes</option>
                            {programmes.map((item) => (
                                <option key={item.slug} value={item.slug}>
                                    {item.title}
                                </option>
                            ))}
                        </select>
                        <select
                            value={status}
                            onChange={(event) => setStatus(event.target.value)}
                            className="h-11 rounded-lg border border-[#d8e2da] px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                            aria-label="Filter by status"
                        >
                            <option value="">All statuses</option>
                            {statuses
                                .filter((item) => item !== 'archived')
                                .map((item) => (
                                    <option key={item} value={item}>
                                        {item.charAt(0).toUpperCase() + item.slice(1)}
                                    </option>
                                ))}
                        </select>
                    </div>
                    <div className="mt-3 flex flex-wrap items-center gap-3">
                        <button type="submit" className="inline-flex h-10 items-center gap-2 rounded-full bg-[#2F9E44] px-5 text-sm font-semibold text-white">
                            <SlidersHorizontal className="h-4 w-4" /> Apply filters
                        </button>
                        <button type="button" onClick={clear} className="text-sm font-medium text-[#5B7065] hover:text-[#0B3D2E]">
                            Clear
                        </button>
                        <span className="ml-auto text-xs text-[#5B7065]">{projects.total} projects found</span>
                    </div>
                </form>

                {projects.data.length === 0 ? (
                    <div className="rounded-2xl border border-dashed border-[#cfdad2] bg-white p-12 text-center">
                        <p className="font-serif text-xl font-semibold text-[#0B3D2E]">No projects match your filters</p>
                        <button type="button" onClick={clear} className="mt-3 text-sm font-semibold text-[#2F9E44]">
                            Clear filters
                        </button>
                    </div>
                ) : (
                    <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {projects.data.map((project) => (
                            <ProjectCard key={project.id} project={project} />
                        ))}
                    </div>
                )}

                <Pagination paginator={projects} />
            </section>
        </PublicLayout>
    );
}
