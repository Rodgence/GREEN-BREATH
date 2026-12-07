import { Download, FileText, Search } from 'lucide-react';
import { useState } from 'react';
import { router } from '@inertiajs/react';

import Pagination from '@/components/site/pagination';
import PublicLayout from '@/layouts/public-layout';
import { humanize } from '@/lib/format';
import type { Meta, Paginated } from '@/types/cms';

interface Publication {
    id: number;
    slug: string;
    title: string;
    description: string;
    cover_image: string | null;
    type: string;
    published_at: string;
    file_url: string;
    is_downloadable: boolean;
    downloads: number;
}

export default function PublicationsIndex({
    publications,
    filters,
    types,
    meta,
}: {
    publications: Paginated<Publication>;
    filters: { q?: string; type?: string };
    types: Record<string, string>;
    meta: Meta;
}) {
    const [query, setQuery] = useState(filters.q ?? '');
    const [type, setType] = useState(filters.type ?? '');

    function apply(event?: React.FormEvent) {
        event?.preventDefault();
        router.get('/publications', { q: query || undefined, type: type || undefined }, { preserveState: true, preserveScroll: true });
    }

    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Knowledge</p>
                    <h1 className="mt-3 font-serif text-4xl font-bold sm:text-5xl">Publications and reports</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">Annual reports, research, policy briefs and practical guides from our restoration work.</p>
                </div>
            </section>

            <section className="mx-auto max-w-5xl px-4 py-12 lg:px-8">
                <form onSubmit={apply} className="mb-8 flex flex-col gap-3 sm:flex-row">
                    <div className="relative flex-1">
                        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                        <input
                            value={query}
                            onChange={(event) => setQuery(event.target.value)}
                            placeholder="Search publications"
                            aria-label="Search publications"
                            className="h-11 w-full rounded-lg border border-[#d8e2da] bg-white pl-9 pr-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                        />
                    </div>
                    <select
                        value={type}
                        onChange={(event) => {
                            setType(event.target.value);
                            router.get('/publications', { q: query || undefined, type: event.target.value || undefined }, { preserveState: true, preserveScroll: true });
                        }}
                        aria-label="Filter by publication type"
                        className="h-11 rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                    >
                        <option value="">All types</option>
                        {Object.entries(types).map(([key, label]) => (
                            <option key={key} value={key}>
                                {label}
                            </option>
                        ))}
                    </select>
                    <button type="submit" className="h-11 rounded-full bg-[#2F9E44] px-6 text-sm font-semibold text-white">
                        Search
                    </button>
                </form>

                <div className="space-y-4">
                    {publications.data.map((publication) => (
                        <div key={publication.id} className="flex flex-col gap-4 rounded-2xl border border-[#e0e8e1] bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                            <div className="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#F3F7F4] text-[#0B3D2E]">
                                {publication.cover_image ? (
                                    <img src={publication.cover_image} alt="" className="h-full w-full object-cover" loading="lazy" />
                                ) : (
                                    <FileText className="h-8 w-8" />
                                )}
                            </div>
                            <div className="min-w-0 flex-1">
                                <p className="text-xs font-semibold uppercase tracking-[0.12em] text-[#2F9E44]">
                                    {humanize(publication.type)} · {publication.published_at}
                                </p>
                                <h2 className="mt-1 font-serif text-xl font-bold text-[#0B3D2E]">{publication.title}</h2>
                                <p className="mt-1 text-sm text-[#4B6358]">{publication.description}</p>
                            </div>
                            <a
                                href={publication.file_url}
                                className="inline-flex h-10 shrink-0 items-center gap-2 rounded-full bg-[#0B3D2E] px-4 text-sm font-semibold text-white transition hover:bg-[#14532D]"
                            >
                                <Download className="h-4 w-4" /> Download
                            </a>
                        </div>
                    ))}
                </div>

                {publications.data.length === 0 && (
                    <div className="rounded-2xl border border-dashed border-[#cfdad2] bg-white p-12 text-center">
                        <p className="font-serif text-xl font-semibold text-[#0B3D2E]">No publications found</p>
                    </div>
                )}

                <Pagination paginator={publications} />
            </section>
        </PublicLayout>
    );
}
