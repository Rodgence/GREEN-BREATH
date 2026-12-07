import { Link } from '@inertiajs/react';
import { ArrowLeft, CalendarDays, Clock } from 'lucide-react';

import PublicLayout from '@/layouts/public-layout';
import type { Meta } from '@/types/cms';

interface Article {
    id: number;
    slug: string;
    title: string;
    excerpt: string;
    body: string;
    image: string | null;
    video_url: string | null;
    tags: string[];
    category: { name: string; slug: string } | null;
    author: string;
    published_at: string;
    reading_minutes: number;
}

export default function NewsShow({ article, related, meta }: { article: Article; related: any[]; meta: Meta }) {
    return (
        <PublicLayout meta={meta}>
            <article>
                <header className="bg-[#0B3D2E] px-4 py-16 text-white lg:px-8">
                    <div className="mx-auto max-w-4xl">
                        <Link href="/news" className="inline-flex items-center gap-2 text-sm text-white/70 hover:text-white">
                            <ArrowLeft className="h-4 w-4" /> All news
                        </Link>
                        {article.category && <p className="mt-6 text-xs font-semibold uppercase tracking-[0.18em] text-[#8FD14F]">{article.category.name}</p>}
                        <h1 className="mt-3 font-serif text-4xl font-bold leading-tight sm:text-5xl">{article.title}</h1>
                        {article.excerpt && <p className="mt-5 text-lg leading-relaxed text-white/75">{article.excerpt}</p>}
                        <div className="mt-6 flex flex-wrap items-center gap-5 text-sm text-white/60">
                            <span>{article.author}</span>
                            <span className="flex items-center gap-1">
                                <CalendarDays className="h-4 w-4" /> {article.published_at}
                            </span>
                            <span className="flex items-center gap-1">
                                <Clock className="h-4 w-4" /> {article.reading_minutes} min read
                            </span>
                        </div>
                    </div>
                </header>

                <div className="mx-auto max-w-4xl px-4 py-12 lg:px-8">
                    {article.image && <img src={article.image} alt="" className="mb-10 aspect-[16/9] w-full rounded-2xl object-cover shadow-lg" />}
                    <div className="prose-site mx-auto max-w-3xl text-[#3E5549]" dangerouslySetInnerHTML={{ __html: article.body }} />

                    {article.tags.length > 0 && (
                        <div className="mt-10 flex flex-wrap gap-2 border-t border-[#e6ede8] pt-6">
                            {article.tags.map((tag) => (
                                <span key={tag} className="rounded-full bg-[#F3F7F4] px-3 py-1 text-xs font-medium text-[#0B3D2E]">
                                    #{tag}
                                </span>
                            ))}
                        </div>
                    )}
                </div>
            </article>

            {related.length > 0 && (
                <section className="bg-[#F3F7F4] px-4 py-16 lg:px-8">
                    <div className="mx-auto max-w-7xl">
                        <h2 className="font-serif text-2xl font-bold text-[#0B3D2E]">Related articles</h2>
                        <div className="mt-6 grid gap-6 md:grid-cols-3">
                            {related.map((item) => (
                                <Link key={item.id} href={item.url} className="overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white transition hover:-translate-y-1 hover:shadow-lg">
                                    <div className="h-40 overflow-hidden">
                                        {item.image ? (
                                            <img src={item.image} alt="" className="h-full w-full object-cover" loading="lazy" />
                                        ) : (
                                            <div className="h-full w-full bg-gradient-to-br from-[#0B3D2E] to-[#2F9E44]" />
                                        )}
                                    </div>
                                    <div className="p-5">
                                        <p className="text-xs font-semibold uppercase tracking-[0.12em] text-[#2F9E44]">{item.category?.name ?? 'News'}</p>
                                        <h3 className="mt-2 font-serif text-lg font-bold text-[#0B3D2E]">{item.title}</h3>
                                        <p className="mt-2 text-xs text-[#5B7065]">{item.published_at}</p>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                </section>
            )}
        </PublicLayout>
    );
}
