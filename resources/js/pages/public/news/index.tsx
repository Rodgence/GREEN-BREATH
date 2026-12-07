import { Link, router } from '@inertiajs/react';
import { CalendarDays, Clock, Search } from 'lucide-react';
import { useState } from 'react';

import Pagination from '@/components/site/pagination';
import PublicLayout from '@/layouts/public-layout';
import type { Meta, Paginated } from '@/types/cms';

interface Article {
    id: number;
    slug: string;
    title: string;
    excerpt: string;
    image: string | null;
    category: { name: string; slug: string } | null;
    published_at: string;
    reading_minutes: number;
    url: string;
}

export default function NewsIndex({
    articles,
    categories,
    filters,
    meta,
}: {
    articles: Paginated<Article>;
    categories: { slug: string; name: string }[];
    filters: { q?: string; category?: string };
    meta: Meta;
}) {
    const [query, setQuery] = useState(filters.q ?? '');
    const [category, setCategory] = useState(filters.category ?? '');

    function apply(event?: React.FormEvent) {
        event?.preventDefault();
        router.get('/news', { q: query || undefined, category: category || undefined }, { preserveState: true, preserveScroll: true });
    }

    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Newsroom</p>
                    <h1 className="mt-3 max-w-3xl font-serif text-4xl font-bold sm:text-5xl">News, articles and updates</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">
                        Stories from our restoration sites, community voices and organisational announcements.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-12 lg:px-8">
                <div className="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => {
                                setCategory('');
                                router.get('/news', { q: query || undefined }, { preserveState: true, preserveScroll: true });
                            }}
                            className={`rounded-full border px-4 py-1.5 text-sm font-medium transition ${category === '' ? 'border-[#0B3D2E] bg-[#0B3D2E] text-white' : 'border-[#d8e2da] bg-white text-[#0B3D2E]'}`}
                        >
                            All
                        </button>
                        {categories.map((item) => (
                            <button
                                key={item.slug}
                                type="button"
                                onClick={() => {
                                    setCategory(item.slug);
                                    router.get('/news', { q: query || undefined, category: item.slug }, { preserveState: true, preserveScroll: true });
                                }}
                                className={`rounded-full border px-4 py-1.5 text-sm font-medium transition ${category === item.slug ? 'border-[#0B3D2E] bg-[#0B3D2E] text-white' : 'border-[#d8e2da] bg-white text-[#0B3D2E]'}`}
                            >
                                {item.name}
                            </button>
                        ))}
                    </div>
                    <form onSubmit={apply} className="relative w-full md:w-72">
                        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                        <input
                            value={query}
                            onChange={(event) => setQuery(event.target.value)}
                            placeholder="Search articles"
                            aria-label="Search articles"
                            className="h-11 w-full rounded-lg border border-[#d8e2da] bg-white pl-9 pr-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                        />
                    </form>
                </div>

                {articles.data.length === 0 ? (
                    <div className="rounded-2xl border border-dashed border-[#cfdad2] bg-white p-12 text-center">
                        <p className="font-serif text-xl font-semibold text-[#0B3D2E]">No articles found</p>
                    </div>
                ) : (
                    <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {articles.data.map((article) => (
                            <Link key={article.id} href={article.url} className="group flex flex-col overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                                <div className="h-48 overflow-hidden">
                                    {article.image ? (
                                        <img src={article.image} alt="" className="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                                    ) : (
                                        <div className="h-full w-full bg-gradient-to-br from-[#0B3D2E] to-[#2F9E44]" />
                                    )}
                                </div>
                                <div className="flex flex-1 flex-col p-5">
                                    <p className="text-xs font-semibold uppercase tracking-[0.12em] text-[#2F9E44]">{article.category?.name ?? 'News'}</p>
                                    <h2 className="mt-2 font-serif text-xl font-bold leading-snug text-[#0B3D2E]">{article.title}</h2>
                                    <p className="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-[#4B6358]">{article.excerpt}</p>
                                    <div className="mt-4 flex items-center gap-4 text-xs text-[#5B7065]">
                                        <span className="flex items-center gap-1">
                                            <CalendarDays className="h-3.5 w-3.5" /> {article.published_at}
                                        </span>
                                        <span className="flex items-center gap-1">
                                            <Clock className="h-3.5 w-3.5" /> {article.reading_minutes} min read
                                        </span>
                                    </div>
                                </div>
                            </Link>
                        ))}
                    </div>
                )}

                <Pagination paginator={articles} />
            </section>
        </PublicLayout>
    );
}
