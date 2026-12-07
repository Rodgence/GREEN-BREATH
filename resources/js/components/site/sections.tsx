import { Link, useForm } from '@inertiajs/react';
import {
    ArrowRight,
    CalendarDays,
    Download,
    GraduationCap,
    HeartPulse,
    Leaf,
    MapPin,
    Recycle,
    Sun,
    TreePine,
    TrendingUp,
    Users,
} from 'lucide-react';
import { type FormEvent, type ReactNode } from 'react';

import { pick, pickList, splitLines } from '@/lib/i18n';
import { formatMoney, formatNumber, humanize, statusTone } from '@/lib/format';
import type { Section, SectionSettings } from '@/types/cms';

const iconMap: Record<string, ReactNode> = {
    Leaf: <Leaf className="h-6 w-6" />,
    TreePine: <TreePine className="h-6 w-6" />,
    Sun: <Sun className="h-6 w-6" />,
    Recycle: <Recycle className="h-6 w-6" />,
    GraduationCap: <GraduationCap className="h-6 w-6" />,
    HeartPulse: <HeartPulse className="h-6 w-6" />,
    TrendingUp: <TrendingUp className="h-6 w-6" />,
};

const backgroundClasses: Record<string, string> = {
    none: 'bg-transparent',
    light: 'bg-[#F3F7F4]',
    muted: 'bg-[#F3EFE3]',
    dark: 'bg-[#0B3D2E] text-white',
    primary: 'bg-[#0B3D2E] text-white',
    accent: 'bg-[#E7F5E9]',
};

const paddingClasses: Record<string, string> = {
    sm: 'py-10',
    md: 'py-16',
    lg: 'py-24',
};

const containerClasses: Record<string, string> = {
    normal: 'mx-auto max-w-7xl px-4 lg:px-8',
    wide: 'mx-auto max-w-[90rem] px-4 lg:px-8',
    full: 'w-full',
};

export function SectionShell({ settings, children }: { settings?: SectionSettings; children: ReactNode }) {
    const background = settings?.background ?? 'none';
    const padding = settings?.padding ?? 'md';
    const container = settings?.container ?? 'normal';

    return (
        <section className={`${backgroundClasses[background]} ${paddingClasses[padding]}`}>
            <div className={containerClasses[container]}>{children}</div>
        </section>
    );
}

function Heading({ section, locale, align = 'left' }: { section: Section; locale: string; align?: 'left' | 'center' }) {
    const heading = pick(section.content.heading ?? section.content.title, locale);
    const intro = pick(section.content.intro ?? section.content.subtitle, locale);

    if (!heading && !intro) {
        return null;
    }

    const dark = ['primary', 'dark'].includes(section.settings?.background ?? '');

    return (
        <div className={`${align === 'center' ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl'} mb-10`}>
            {heading && (
                <h2 className={`font-serif text-3xl font-bold tracking-tight sm:text-4xl ${dark ? 'text-white' : 'text-[#0B3D2E]'}`}>{heading}</h2>
            )}
            {intro && (
                <p className={`mt-4 text-base leading-relaxed sm:text-lg ${dark ? 'text-white/75' : 'text-[#4B6358]'}`}>{intro}</p>
            )}
        </div>
    );
}

function Hero({ section, locale }: { section: Section; locale: string }) {
    const image = section.content.image as string | undefined;
    const title = pick(section.content.title, locale);
    const subtitle = pick(section.content.subtitle, locale);
    const primaryLabel = pick(section.content.primary_label, locale);
    const secondaryLabel = pick(section.content.secondary_label, locale);
    const overlay = section.content.overlay !== false;

    return (
        <section className="relative isolate overflow-hidden bg-[#082B20] text-white">
            {image ? (
                <img src={image} alt="" className="absolute inset-0 h-full w-full object-cover" aria-hidden="true" />
            ) : (
                <div className="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,#2F9E44_0%,#0B3D2E_45%,#082B20_100%)]" />
            )}
            {overlay && <div className="absolute inset-0 bg-gradient-to-r from-[#052018]/90 via-[#082B20]/75 to-[#082B20]/35" />}

            <div className="relative mx-auto flex min-h-[520px] max-w-7xl flex-col justify-center px-4 py-24 lg:px-8">
                <div className="max-w-3xl">
                    <p className="mb-5 inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3 py-1 text-xs font-medium uppercase tracking-[0.16em] text-white/80 backdrop-blur">
                        <Leaf className="h-3.5 w-3.5 text-[#8FD14F]" />
                        GREEN BREATH
                    </p>
                    <h1 className="font-serif text-4xl font-bold leading-tight tracking-tight sm:text-5xl lg:text-6xl">{title}</h1>
                    {subtitle && <p className="mt-6 max-w-2xl text-lg leading-relaxed text-white/80">{subtitle}</p>}
                    <div className="mt-9 flex flex-wrap gap-3">
                        {primaryLabel && !!section.content.primary_url && (
                            <Link
                                href={String(section.content.primary_url)}
                                className="inline-flex h-12 items-center gap-2 rounded-full bg-[#8FD14F] px-6 text-sm font-semibold text-[#082B20] shadow-lg transition hover:bg-[#a3e06a]"
                            >
                                {primaryLabel} <ArrowRight className="h-4 w-4" />
                            </Link>
                        )}
                        {secondaryLabel && !!section.content.secondary_url && (
                            <Link
                                href={String(section.content.secondary_url)}
                                className="inline-flex h-12 items-center gap-2 rounded-full border border-white/35 px-6 text-sm font-semibold text-white transition hover:border-white hover:bg-white/10"
                            >
                                {secondaryLabel}
                            </Link>
                        )}
                    </div>
                </div>
            </div>
        </section>
    );
}

function RichTextBlock({ section, locale }: { section: Section; locale: string }) {
    const heading = pick(section.content.heading, locale);
    const body = pick(section.content.body, locale);
    const dark = ['primary', 'dark'].includes(section.settings?.background ?? '');

    return (
        <>
            {heading && (
                <h2 className={`font-serif text-3xl font-bold tracking-tight ${dark ? 'text-white' : 'text-[#0B3D2E]'} ${section.settings?.alignment === 'center' ? 'text-center' : ''}`}>
                    {heading}
                </h2>
            )}
            {body && (
                <div
                    className={`prose-site mt-5 max-w-4xl ${dark ? 'prose-invert text-white/80' : 'text-[#3E5549]'} ${section.settings?.alignment === 'center' ? 'mx-auto text-center' : ''}`}
                    dangerouslySetInnerHTML={{ __html: body }}
                />
            )}
        </>
    );
}

function TextImage({ section, locale }: { section: Section; locale: string }) {
    const image = section.content.image as string | undefined;
    const heading = pick(section.content.heading, locale);
    const body = pick(section.content.body, locale);
    const imageLeft = section.content.image_position === 'left';

    return (
        <div className={`grid items-center gap-10 lg:grid-cols-2 ${imageLeft ? 'lg:[&>div:first-child]:order-2' : ''}`}>
            <div>
                {heading && <h2 className="font-serif text-3xl font-bold tracking-tight text-[#0B3D2E]">{heading}</h2>}
                {body && <div className="prose-site mt-5 text-[#3E5549]" dangerouslySetInnerHTML={{ __html: body }} />}
            </div>
            <div>
                {image ? (
                    <img src={image} alt={heading} className="aspect-[4/3] w-full rounded-2xl object-cover shadow-xl" loading="lazy" />
                ) : (
                    <div className="aspect-[4/3] w-full rounded-2xl bg-gradient-to-br from-[#0B3D2E] to-[#2F9E44]" />
                )}
            </div>
        </div>
    );
}

function Stats({ section, locale }: { section: Section; locale: string }) {
    const items = splitLines(pickList(section.content.items, locale));

    return (
        <div>
            <Heading section={section} locale={locale} align={section.settings?.alignment ?? 'center'} />
            <dl className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {items.map(([value, label]) => (
                    <div key={(value ?? '') + (label ?? '')} className="rounded-2xl border border-white/15 bg-white/10 px-5 py-6 text-center backdrop-blur">
                        <dt className="text-xs font-medium uppercase tracking-[0.14em] text-white/60">{label}</dt>
                        <dd className="mt-2 font-serif text-4xl font-bold text-white">{value}</dd>
                    </div>
                ))}
            </dl>
        </div>
    );
}

function ProgrammeCards({ section, locale }: { section: Section; locale: string }) {
    const programmes = (section.data.programmes ?? []) as any[];

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {programmes.map((programme) => (
                    <Link
                        key={programme.id}
                        href={programme.url}
                        className="group overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                    >
                        <div className="relative h-44 overflow-hidden">
                            {programme.image ? (
                                <img src={programme.image} alt="" className="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                            ) : (
                                <div className="h-full w-full bg-gradient-to-br from-[#0B3D2E] to-[#2F9E44]" />
                            )}
                            <span className="absolute left-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/95 text-[#0B3D2E] shadow">
                                {iconMap[programme.icon as string] ?? <Leaf className="h-5 w-5" />}
                            </span>
                        </div>
                        <div className="p-5">
                            <p className="text-xs font-semibold uppercase tracking-[0.12em] text-[#2F9E44]">Programme</p>
                            <h3 className="mt-2 font-serif text-xl font-bold text-[#0B3D2E]">{programme.title}</h3>
                            <p className="mt-2 line-clamp-3 text-sm leading-relaxed text-[#4B6358]">{programme.tagline || programme.description}</p>
                            <span className="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-[#2F9E44]">
                                Learn more <ArrowRight className="h-4 w-4" />
                            </span>
                        </div>
                    </Link>
                ))}
            </div>
        </>
    );
}

export function ProjectCard({ project }: { project: any }) {
    return (
        <Link href={project.url} className="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
            <div className="relative h-48 overflow-hidden">
                {project.image ? (
                    <img src={project.image} alt="" className="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                ) : (
                    <div className="h-full w-full bg-gradient-to-br from-[#14532D] to-[#84CC16]" />
                )}
                <span className={`absolute left-4 top-4 rounded-full border px-2.5 py-0.5 text-xs font-semibold ${statusTone[project.status] ?? 'bg-slate-100 text-slate-700'}`}>
                    {humanize(project.status)}
                </span>
            </div>
            <div className="flex flex-1 flex-col p-5">
                {project.programme && <p className="text-xs font-semibold uppercase tracking-[0.12em] text-[#2F9E44]">{project.programme.title}</p>}
                <h3 className="mt-1 font-serif text-xl font-bold text-[#0B3D2E]">{project.title}</h3>
                {project.location && (
                    <p className="mt-2 flex items-center gap-1 text-xs text-[#5B7065]">
                        <MapPin className="h-3.5 w-3.5" /> {project.location}
                    </p>
                )}
                <p className="mt-3 line-clamp-3 text-sm leading-relaxed text-[#4B6358]">{project.summary}</p>
                <div className="mt-auto pt-5">
                    <div className="flex items-center justify-between text-xs text-[#5B7065]">
                        <span>{formatNumber(project.beneficiaries)} beneficiaries</span>
                        <span>{project.progress}% funded</span>
                    </div>
                    <div className="mt-2 h-1.5 overflow-hidden rounded-full bg-[#e6eee8]">
                        <div className="h-full rounded-full bg-[#2F9E44]" style={{ width: `${project.progress}%` }} />
                    </div>
                </div>
            </div>
        </Link>
    );
}

function ProjectCards({ section, locale }: { section: Section; locale: string }) {
    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {((section.data.projects ?? []) as any[]).map((project) => (
                    <ProjectCard key={project.id} project={project} />
                ))}
            </div>
            <div className="mt-8">
                <Link href="/projects" className="inline-flex items-center gap-2 text-sm font-semibold text-[#0B3D2E] hover:text-[#2F9E44]">
                    View all projects <ArrowRight className="h-4 w-4" />
                </Link>
            </div>
        </>
    );
}

function DonationAppeal({ section, locale }: { section: Section; locale: string }) {
    const campaign = section.data.campaign as any;
    const heading = pick(section.content.heading, locale);
    const body = pick(section.content.body, locale);
    const label = pick(section.content.primary_label, locale);

    return (
        <div className="overflow-hidden rounded-3xl border border-[#dbe7de] bg-white shadow-lg lg:grid lg:grid-cols-2">
            <div className="relative min-h-[280px]">
                {campaign?.image ? (
                    <img src={campaign.image} alt="" className="h-full w-full object-cover" loading="lazy" />
                ) : (
                    <div className="h-full w-full bg-gradient-to-br from-[#0B3D2E] via-[#17603f] to-[#2F9E44]" />
                )}
            </div>
            <div className="p-8 lg:p-10">
                <p className="text-xs font-semibold uppercase tracking-[0.16em] text-[#2F9E44]">Donation appeal</p>
                <h2 className="mt-3 font-serif text-3xl font-bold text-[#0B3D2E]">{heading}</h2>
                {body && <p className="mt-4 text-sm leading-relaxed text-[#4B6358]">{body}</p>}
                {campaign && (
                    <div className="mt-6">
                        <div className="flex items-center justify-between text-sm font-medium text-[#0B3D2E]">
                            <span>{formatMoney(campaign.raised_amount, campaign.currency)} raised</span>
                            <span>{campaign.progress}%</span>
                        </div>
                        <div className="mt-2 h-2 overflow-hidden rounded-full bg-[#e6eee8]">
                            <div className="h-full rounded-full bg-[#2F9E44]" style={{ width: `${campaign.progress}%` }} />
                        </div>
                        <p className="mt-2 text-xs text-[#5B7065]">Goal: {formatMoney(campaign.goal_amount, campaign.currency)}</p>
                    </div>
                )}
                <Link
                    href={campaign?.url ?? '/donate'}
                    className="mt-7 inline-flex h-11 items-center gap-2 rounded-full bg-[#2F9E44] px-6 text-sm font-semibold text-white transition hover:bg-[#268a3a]"
                >
                    {label || 'Donate now'} <ArrowRight className="h-4 w-4" />
                </Link>
            </div>
        </div>
    );
}

function Testimonials({ section, locale }: { section: Section; locale: string }) {
    const items = splitLines(pickList(section.content.items, locale));

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid gap-6 md:grid-cols-3">
                {items.map(([name, role, quote]) => (
                    <figure key={name + quote} className="flex h-full flex-col rounded-2xl border border-[#e0e8e1] bg-white p-6 shadow-sm">
                        <blockquote className="flex-1 text-sm leading-relaxed text-[#3E5549]">“{quote}”</blockquote>
                        <figcaption className="mt-5 border-t border-[#eef2ef] pt-4">
                            <p className="font-semibold text-[#0B3D2E]">{name}</p>
                            <p className="text-xs text-[#5B7065]">{role}</p>
                        </figcaption>
                    </figure>
                ))}
            </div>
        </>
    );
}

function Team({ section, locale }: { section: Section; locale: string }) {
    const team = (section.data.team ?? []) as any[];

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {team.map((member) => (
                    <div key={member.id} className="rounded-2xl border border-[#e0e8e1] bg-white p-6 text-center shadow-sm">
                        {member.photo ? (
                            <img src={member.photo} alt={member.name} className="mx-auto h-24 w-24 rounded-full object-cover" loading="lazy" />
                        ) : (
                            <div className="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-[#E7F5E9] font-serif text-2xl font-bold text-[#0B3D2E]">
                                {member.name
                                    .split(' ')
                                    .map((part: string) => part[0])
                                    .slice(0, 2)
                                    .join('')}
                            </div>
                        )}
                        <h3 className="mt-4 font-serif text-lg font-bold text-[#0B3D2E]">{member.name}</h3>
                        <p className="text-sm font-medium text-[#2F9E44]">{member.role}</p>
                        {member.bio && <p className="mt-2 line-clamp-4 text-xs leading-relaxed text-[#5B7065]">{member.bio}</p>}
                    </div>
                ))}
            </div>
        </>
    );
}

function Partners({ section, locale }: { section: Section; locale: string }) {
    const partners = (section.data.partners ?? []) as any[];

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                {partners.map((partner) => (
                    <div key={partner.id} className="flex min-h-[96px] flex-col items-center justify-center rounded-xl border border-[#e0e8e1] bg-white p-4 text-center">
                        {partner.logo ? (
                            <img src={partner.logo} alt={partner.name} className="max-h-12 max-w-full object-contain" loading="lazy" />
                        ) : (
                            <>
                                <span className="flex h-9 w-9 items-center justify-center rounded-full bg-[#E7F5E9] text-[#0B3D2E]">
                                    <Users className="h-4 w-4" />
                                </span>
                                <p className="mt-2 text-xs font-semibold leading-tight text-[#0B3D2E]">{partner.name}</p>
                                <p className="text-[10px] uppercase tracking-wide text-[#7A8E82]">{partner.category}</p>
                            </>
                        )}
                    </div>
                ))}
            </div>
        </>
    );
}

function Faq({ section, locale }: { section: Section; locale: string }) {
    const items = splitLines(pickList(section.content.items, locale));

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="mx-auto max-w-3xl divide-y divide-[#e3eae5] rounded-2xl border border-[#e0e8e1] bg-white px-6">
                {items.map(([question, answer]) => (
                    <details key={question} className="group py-4">
                        <summary className="flex cursor-pointer items-center justify-between gap-4 font-semibold text-[#0B3D2E]">
                            {question}
                            <span className="text-[#2F9E44] transition group-open:rotate-45 text-xl leading-none">+</span>
                        </summary>
                        <p className="mt-3 text-sm leading-relaxed text-[#4B6358]">{answer}</p>
                    </details>
                ))}
            </div>
        </>
    );
}

function Downloads({ section, locale }: { section: Section; locale: string }) {
    const publications = (section.data.publications ?? []) as any[];

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid gap-4 md:grid-cols-2">
                {publications.map((publication) => (
                    <a
                        key={publication.id}
                        href={publication.file_url}
                        className="flex items-center gap-4 rounded-xl border border-[#e0e8e1] bg-white p-4 transition hover:border-[#2F9E44]"
                    >
                        <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#E7F5E9] text-[#0B3D2E]">
                            <Download className="h-5 w-5" />
                        </span>
                        <span className="min-w-0">
                            <span className="block truncate font-semibold text-[#0B3D2E]">{publication.title}</span>
                            <span className="block text-xs text-[#5B7065]">
                                {humanize(publication.type)} · {publication.published_at}
                            </span>
                        </span>
                    </a>
                ))}
            </div>
        </>
    );
}

function Cta({ section, locale }: { section: Section; locale: string }) {
    const heading = pick(section.content.heading, locale);
    const body = pick(section.content.body, locale);
    const label = pick(section.content.primary_label, locale);

    return (
        <div className="mx-auto max-w-3xl text-center">
            <h2 className="font-serif text-3xl font-bold tracking-tight text-white sm:text-4xl">{heading}</h2>
            {body && <p className="mt-4 text-base leading-relaxed text-white/75">{body}</p>}
            {label && !!section.content.primary_url && (
                <Link
                    href={String(section.content.primary_url)}
                    className="mt-7 inline-flex h-12 items-center gap-2 rounded-full bg-[#8FD14F] px-6 text-sm font-semibold text-[#082B20] transition hover:bg-[#a3e06a]"
                >
                    {label} <ArrowRight className="h-4 w-4" />
                </Link>
            )}
        </div>
    );
}

function Gallery({ section, locale }: { section: Section; locale: string }) {
    const album = section.data.album as any;
    const images = (album?.images ?? []) as any[];

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid grid-cols-2 gap-3 md:grid-cols-3">
                {images.map((image) => (
                    <figure key={image.id} className="group relative overflow-hidden rounded-xl">
                        <img
                            src={image.url}
                            alt={image.alt || image.caption || ''}
                            className="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy"
                        />
                        {image.caption && (
                            <figcaption className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-3 text-xs text-white opacity-0 transition group-hover:opacity-100">
                                {image.caption}
                            </figcaption>
                        )}
                    </figure>
                ))}
            </div>
            {album?.slug && (
                <div className="mt-6">
                    <Link href={`/gallery/${album.slug}`} className="text-sm font-semibold text-[#0B3D2E] hover:text-[#2F9E44]">
                        View full album
                    </Link>
                </div>
            )}
        </>
    );
}

function LatestNews({ section, locale }: { section: Section; locale: string }) {
    const articles = (section.data.articles ?? []) as any[];

    return (
        <>
            <Heading section={section} locale={locale} />
            <div className="grid gap-6 md:grid-cols-3">
                {articles.map((article) => (
                    <Link
                        key={article.id}
                        href={article.url}
                        className="group overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                    >
                        <div className="h-44 overflow-hidden">
                            {article.image ? (
                                <img src={article.image} alt="" className="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                            ) : (
                                <div className="h-full w-full bg-gradient-to-br from-[#0B3D2E] to-[#2F9E44]" />
                            )}
                        </div>
                        <div className="p-5">
                            <p className="text-xs font-semibold uppercase tracking-[0.12em] text-[#2F9E44]">{article.category?.name ?? 'News'}</p>
                            <h3 className="mt-2 font-serif text-xl font-bold text-[#0B3D2E]">{article.title}</h3>
                            <p className="mt-2 line-clamp-3 text-sm leading-relaxed text-[#4B6358]">{article.excerpt}</p>
                            <p className="mt-4 flex items-center gap-1 text-xs text-[#5B7065]">
                                <CalendarDays className="h-3.5 w-3.5" /> {article.published_at}
                            </p>
                        </div>
                    </Link>
                ))}
            </div>
        </>
    );
}

function Video({ section, locale }: { section: Section; locale: string }) {
    const raw = String(section.content.video_url ?? '');
    const embed = raw.includes('youtube.com/watch?v=')
        ? raw.replace('watch?v=', 'embed/')
        : raw.includes('youtu.be/')
          ? `https://www.youtube.com/embed/${raw.split('youtu.be/')[1]}`
          : raw;

    return (
        <>
            <Heading section={section} locale={locale} />
            {embed && (
                <div className="aspect-video overflow-hidden rounded-2xl bg-black shadow-xl">
                    <iframe src={embed} title={pick(section.content.heading, locale) || 'Video'} className="h-full w-full" allowFullScreen />
                </div>
            )}
            {section.content.caption && <p className="mt-3 text-center text-sm text-[#5B7065]">{pick(section.content.caption, locale)}</p>}
        </>
    );
}

export function ContactForm({ compact = false }: { compact?: boolean }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        phone: '',
        subject: '',
        category: 'general',
        message: '',
        website: '',
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        post('/contact', {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    }

    return (
        <form onSubmit={submit} className={`grid gap-4 ${compact ? '' : 'md:grid-cols-2'}`} id="contact-form" noValidate>
            <div>
                <label htmlFor="contact-name" className="text-sm font-medium text-[#0B3D2E]">Full name *</label>
                <input
                    id="contact-name"
                    required
                    value={data.name}
                    onChange={(event) => setData('name', event.target.value)}
                    className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                />
                {errors.name && <p className="mt-1 text-xs text-rose-600">{errors.name}</p>}
            </div>
            <div>
                <label htmlFor="contact-email" className="text-sm font-medium text-[#0B3D2E]">Email address *</label>
                <input
                    id="contact-email"
                    type="email"
                    required
                    value={data.email}
                    onChange={(event) => setData('email', event.target.value)}
                    className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                />
                {errors.email && <p className="mt-1 text-xs text-rose-600">{errors.email}</p>}
            </div>
            <div>
                <label htmlFor="contact-phone" className="text-sm font-medium text-[#0B3D2E]">Phone</label>
                <input
                    id="contact-phone"
                    value={data.phone}
                    onChange={(event) => setData('phone', event.target.value)}
                    className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                />
            </div>
            <div>
                <label htmlFor="contact-category" className="text-sm font-medium text-[#0B3D2E]">Category</label>
                <select
                    id="contact-category"
                    value={data.category}
                    onChange={(event) => setData('category', event.target.value)}
                    className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                >
                    <option value="general">General enquiry</option>
                    <option value="restoration">Community restoration</option>
                    <option value="partnership">Partnership</option>
                    <option value="volunteer">Volunteer</option>
                    <option value="donation">Donation or payment</option>
                    <option value="media">Media</option>
                    <option value="complaint">Complaint</option>
                </select>
            </div>
            <div className={compact ? '' : 'md:col-span-2'}>
                <label htmlFor="contact-subject" className="text-sm font-medium text-[#0B3D2E]">Subject *</label>
                <input
                    id="contact-subject"
                    required
                    value={data.subject}
                    onChange={(event) => setData('subject', event.target.value)}
                    className="mt-1 h-11 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                />
                {errors.subject && <p className="mt-1 text-xs text-rose-600">{errors.subject}</p>}
            </div>
            <div className={compact ? '' : 'md:col-span-2'}>
                <label htmlFor="contact-message" className="text-sm font-medium text-[#0B3D2E]">Message *</label>
                <textarea
                    id="contact-message"
                    required
                    rows={5}
                    value={data.message}
                    onChange={(event) => setData('message', event.target.value)}
                    className="mt-1 w-full rounded-lg border border-[#d8e2da] bg-white px-3 py-2 text-sm focus:border-[#2F9E44] focus:outline-none"
                />
                {errors.message && <p className="mt-1 text-xs text-rose-600">{errors.message}</p>}
            </div>
            <div className="hidden" aria-hidden="true">
                <label htmlFor="contact-website">Website</label>
                <input id="contact-website" tabIndex={-1} autoComplete="off" value={data.website} onChange={(event) => setData('website', event.target.value)} />
            </div>
            <div className={compact ? '' : 'md:col-span-2'}>
                <button
                    type="submit"
                    disabled={processing}
                    className="inline-flex h-11 items-center gap-2 rounded-full bg-[#2F9E44] px-6 text-sm font-semibold text-white transition hover:bg-[#268a3a] disabled:opacity-60"
                >
                    Send message <ArrowRight className="h-4 w-4" />
                </button>
                <p className="mt-3 text-xs text-[#5B7065]">By submitting this form you agree to our privacy policy.</p>
            </div>
        </form>
    );
}

function ContactFormSection({ section, locale }: { section: Section; locale: string }) {
    return (
        <div className="grid gap-10 lg:grid-cols-2">
            <div>
                <Heading section={section} locale={locale} />
                <p className="text-sm text-[#5B7065]">
                    Fields marked * are required. For urgent safeguarding or environmental incidents, contact the office directly.
                </p>
            </div>
            <ContactForm compact />
        </div>
    );
}

const renderers: Record<string, (props: { section: Section; locale: string }) => ReactNode> = {
    hero: Hero,
    rich_text: RichTextBlock,
    text_image: TextImage,
    stats: Stats,
    programme_cards: ProgrammeCards,
    project_cards: ProjectCards,
    donation_appeal: DonationAppeal,
    testimonials: Testimonials,
    team: Team,
    partners: Partners,
    faq: Faq,
    downloads: Downloads,
    contact_form: ContactFormSection,
    cta: Cta,
    gallery: Gallery,
    latest_news: LatestNews,
    video: Video,
};

export function SectionRenderer({ section, locale }: { section: Section; locale: string }) {
    if (section.type === 'project_cards' && ((section.data.projects ?? []) as unknown[]).length === 0) {
        return null;
    }

    if (section.type === 'hero') {
        return <Hero section={section} locale={locale} />;
    }

    const Renderer = renderers[section.type];

    if (!Renderer) {
        return null;
    }

    return (
        <SectionShell settings={section.settings}>
            <Renderer section={section} locale={locale} />
        </SectionShell>
    );
}

export function PageSections({ page, locale }: { page: { sections: Section[]; body?: string | null }; locale: string }) {
    if (page.sections.length > 0) {
        return (
            <>
                {page.sections.map((section) => (
                    <SectionRenderer key={section.id} section={section} locale={locale} />
                ))}
            </>
        );
    }

    if (page.body) {
        return (
            <SectionShell settings={{ padding: 'md' }}>
                <div className="prose-site mx-auto max-w-4xl text-[#3E5549]" dangerouslySetInnerHTML={{ __html: page.body }} />
            </SectionShell>
        );
    }

    return null;
}
