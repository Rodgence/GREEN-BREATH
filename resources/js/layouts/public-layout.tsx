import { Head, Link, router, useForm, usePage } from '@inertiajs/react';
import {
    ArrowRight,
    ChevronDown,
    Facebook,
    Globe2,
    Instagram,
    Leaf,
    Linkedin,
    Mail,
    MapPin,
    Menu,
    Phone,
    Twitter,
    X,
    Youtube,
} from 'lucide-react';
import { useState, type FormEvent, type ReactNode } from 'react';

import { pick, translatePath } from '@/lib/i18n';
import type { MenuLink, Meta, SharedProps } from '@/types/cms';

interface PublicLayoutProps {
    children: ReactNode;
    meta?: Meta;
    preview?: boolean;
}

function isExternal(href: string): boolean {
    return href.startsWith('http') || href.startsWith('mailto:') || href.startsWith('tel:');
}

function NavLink({ link, locale, mobile = false }: { link: MenuLink; locale: string; mobile?: boolean }) {
    const label = pick(link.label, locale);
    const children = link.children ?? [];

    if (children.length === 0) {
        return isExternal(link.href) ? (
            <a href={link.href} target={link.target || undefined} className="transition hover:text-[#2F9E44]">
                {label}
            </a>
        ) : (
            <Link href={link.href} className="transition hover:text-[#2F9E44]">
                {label}
            </Link>
        );
    }

    if (mobile) {
        return (
            <details className="border-b border-white/10 py-2">
                <summary className="flex cursor-pointer items-center justify-between py-2 text-base font-medium">
                    {label}
                    <ChevronDown className="h-4 w-4" />
                </summary>
                <div className="space-y-2 pb-2 pl-4">
                    {children.map((child) => (
                        <Link key={child.href + child.label} href={child.href} className="block py-1 text-sm text-white/80">
                            {pick(child.label, locale)}
                        </Link>
                    ))}
                </div>
            </details>
        );
    }

    return (
        <div className="group relative">
            <button type="button" className="flex items-center gap-1 py-2 transition hover:text-[#2F9E44]" aria-haspopup="true">
                {label}
                <ChevronDown className="h-4 w-4" />
            </button>
            <div className="invisible absolute left-0 top-full z-40 w-64 translate-y-2 rounded-xl border border-[#e2e8e4] bg-white p-2 opacity-0 shadow-xl transition-all group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                {children.map((child) => (
                    <Link
                        key={child.href + child.label}
                        href={child.href}
                        className="block rounded-lg px-3 py-2 text-sm text-[#14281F] transition hover:bg-[#F3F7F4] hover:text-[#0B3D2E]"
                    >
                        {pick(child.label, locale)}
                    </Link>
                ))}
            </div>
        </div>
    );
}

function SocialIcon({ network, href }: { network: string; href: string }) {
    const icons: Record<string, ReactNode> = {
        facebook: <Facebook className="h-4 w-4" />,
        x: <Twitter className="h-4 w-4" />,
        instagram: <Instagram className="h-4 w-4" />,
        linkedin: <Linkedin className="h-4 w-4" />,
        youtube: <Youtube className="h-4 w-4" />,
    };

    return (
        <a
            href={href}
            target="_blank"
            rel="noreferrer"
            aria-label={network}
            className="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 text-white/80 transition hover:border-[#8FD14F] hover:text-[#8FD14F]"
        >
            {icons[network] ?? <Globe2 className="h-4 w-4" />}
        </a>
    );
}

function NewsletterForm() {
    const { props } = usePage<SharedProps>();
    const { data, setData, post, processing, reset, errors } = useForm({ email: '', name: '' });

    function submit(event: FormEvent) {
        event.preventDefault();
        post('/newsletter', {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    }

    return (
        <form onSubmit={submit} className="mt-4 space-y-3">
            <label htmlFor="newsletter-email" className="sr-only">
                Email address
            </label>
            <div className="flex flex-col gap-2 sm:flex-row">
                <input
                    id="newsletter-email"
                    type="email"
                    required
                    value={data.email}
                    onChange={(event) => setData('email', event.target.value)}
                    placeholder="you@example.org"
                    className="h-11 flex-1 rounded-lg border border-white/20 bg-white/10 px-3 text-sm text-white placeholder:text-white/50 focus:border-[#8FD14F] focus:outline-none"
                />
                <button
                    type="submit"
                    disabled={processing}
                    className="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-[#8FD14F] px-4 text-sm font-semibold text-[#0B3D2E] transition hover:bg-[#a3e06a] disabled:opacity-60"
                >
                    Subscribe <ArrowRight className="h-4 w-4" />
                </button>
            </div>
            {errors.email && <p className="text-xs text-rose-200">{errors.email}</p>}
            <p className="text-xs text-white/45">We send occasional updates. You can unsubscribe at any time.</p>
            {props.settings.newsletter_enabled === false && <p className="text-xs text-amber-200">Newsletter signup is currently disabled.</p>}
        </form>
    );
}

export default function PublicLayout({ children, meta, preview = false }: PublicLayoutProps) {
    const { props, url } = usePage<SharedProps>();
    const { settings, menus, locale, locales, flash, auth } = props;
    const [mobileOpen, setMobileOpen] = useState(false);

    const title = meta?.title ?? settings.default_seo_title ?? settings.name;
    const description = meta?.description ?? settings.default_seo_description ?? settings.tagline ?? '';
    const canonical = typeof window !== 'undefined' ? window.location.origin + url.split('?')[0] : url;
    const enHref = translatePath(url.split('#')[0], 'en');
    const swHref = translatePath(url.split('#')[0], 'sw');

    function switchLocale(code: string) {
        router.post(`/locale/${code}`, {}, { preserveScroll: true, preserveState: false });
    }

    return (
        <div className="min-h-screen bg-[#FBFCFA] font-sans text-[#14281F] antialiased">
            <Head title={title}>
                <meta name="description" content={description} />
                {meta?.image && <meta property="og:image" content={meta.image} />}
                <meta property="og:title" content={title} />
                <meta property="og:description" content={description} />
                <meta property="og:type" content={meta?.type ?? 'website'} />
                <meta name="twitter:card" content="summary_large_image" />
                <link rel="canonical" href={canonical} />
                <link rel="alternate" hrefLang="en" href={enHref} />
                <link rel="alternate" hrefLang="sw" href={swHref} />
                <link rel="alternate" hrefLang="x-default" href={enHref} />
                {settings.favicon && <link rel="icon" href={settings.favicon} />}
                {meta?.published_at && <meta property="article:published_time" content={meta.published_at} />}
            </Head>

            {preview && (
                <div className="bg-amber-400 px-4 py-2 text-center text-sm font-semibold text-amber-950">
                    Preview mode - this page is not public yet.
                </div>
            )}

            <a
                href="#main-content"
                className="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-[#0B3D2E] focus:px-4 focus:py-2 focus:text-white"
            >
                Skip to main content
            </a>

            <div className="bg-[#082B20] px-4 py-2 text-[11px] tracking-wide text-white/70">
                <div className="mx-auto flex max-w-7xl flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <p className="flex items-center gap-2">
                        <MapPin className="h-3 w-3 text-[#8FD14F]" />
                        {settings.address || 'Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania'}
                        <span className="hidden text-white/35 sm:inline">|</span>
                        <span className="hidden sm:inline">Registered NGO {settings.registration || '00NGO/R/10323'}</span>
                    </p>
                    <div className="flex items-center gap-3">
                        <a href={`mailto:${settings.email}`} className="flex items-center gap-1 hover:text-white">
                            <Mail className="h-3 w-3 text-[#8FD14F]" /> {settings.email}
                        </a>
                        <span className="flex items-center gap-1" aria-label="Language">
                            <Globe2 className="h-3 w-3 text-[#8FD14F]" />
                            {Object.entries(locales).map(([code]) => (
                                <button
                                    key={code}
                                    type="button"
                                    onClick={() => switchLocale(code)}
                                    className={`rounded px-1.5 py-0.5 transition ${locale === code ? 'bg-[#8FD14F] font-semibold text-[#082B20]' : 'text-white/60 hover:text-white'}`}
                                    aria-current={locale === code ? 'true' : undefined}
                                >
                                    {code.toUpperCase()}
                                </button>
                            ))}
                        </span>
                    </div>
                </div>
            </div>

            <header className="sticky top-0 z-30 border-b border-[#e4eae5] bg-white/95 backdrop-blur">
                <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 lg:px-8">
                    <Link href="/" className="flex items-center gap-3" aria-label={`${settings.name} home`}>
                        <span className="flex h-11 w-11 items-center justify-center overflow-hidden rounded-full bg-[#0B3D2E] text-[#8FD14F]">
                            {settings.logo ? <img src={settings.logo} alt="" className="h-full w-full object-cover" /> : <Leaf className="h-6 w-6" />}
                        </span>
                        <span className="leading-tight">
                            <span className="block font-serif text-lg font-bold tracking-tight text-[#0B3D2E] sm:text-xl">{settings.name}</span>
                            <span className="hidden text-[10px] uppercase tracking-[0.18em] text-[#5B7065] sm:block">
                                {settings.tagline || 'Restoring the Land. Renewing Livelihoods.'}
                            </span>
                        </span>
                    </Link>

                    <nav className="hidden items-center gap-6 text-sm font-medium text-[#14281F] xl:flex" aria-label="Main navigation">
                        {menus.main.map((link) => (
                            <NavLink key={link.label + link.href} link={link} locale={locale} />
                        ))}
                    </nav>

                    <div className="flex items-center gap-2">
                        <Link
                            href="/donate"
                            className="hidden h-10 items-center gap-2 rounded-full bg-[#2F9E44] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#268a3a] sm:inline-flex"
                        >
                            Donate <ArrowRight className="h-4 w-4" />
                        </Link>
                        <button
                            type="button"
                            className="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe6e1] text-[#0B3D2E] xl:hidden"
                            onClick={() => setMobileOpen((open) => !open)}
                            aria-expanded={mobileOpen}
                            aria-label="Toggle menu"
                        >
                            {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
                        </button>
                    </div>
                </div>

                {mobileOpen && (
                    <div className="border-t border-[#e4eae5] bg-[#0B3D2E] px-4 py-4 text-white xl:hidden">
                        <nav className="space-y-1" aria-label="Mobile navigation">
                            {menus.main.map((link) => (
                                <NavLink key={link.label + link.href} link={link} locale={locale} mobile />
                            ))}
                            <Link href="/donate" className="mt-3 flex h-11 items-center justify-center gap-2 rounded-lg bg-[#8FD14F] px-4 font-semibold text-[#0B3D2E]">
                                Donate <ArrowRight className="h-4 w-4" />
                            </Link>
                        </nav>
                    </div>
                )}
            </header>

            {flash?.success && (
                <div role="status" className="border-b border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm font-medium text-emerald-900">
                    {flash.success}
                </div>
            )}
            {flash?.error && (
                <div role="alert" className="border-b border-rose-200 bg-rose-50 px-4 py-3 text-center text-sm font-medium text-rose-900">
                    {flash.error}
                </div>
            )}

            <main id="main-content">{children}</main>

            <footer className="mt-20 bg-[#082B20] text-white/75">
                <div className="mx-auto grid max-w-7xl gap-10 px-4 py-14 lg:grid-cols-4 lg:px-8">
                    <div className="lg:col-span-1">
                        <div className="flex items-center gap-3">
                            <span className="flex h-11 w-11 items-center justify-center rounded-full bg-[#8FD14F] text-[#082B20]">
                                <Leaf className="h-6 w-6" />
                            </span>
                            <div>
                                <p className="font-serif text-lg font-bold text-white">{settings.name}</p>
                                <p className="text-[10px] uppercase tracking-[0.2em] text-[#8FD14F]">{settings.tagline}</p>
                            </div>
                        </div>
                        <p className="mt-4 text-sm leading-relaxed text-white/60">
                            {settings.footer_about ||
                                'Restoring degraded and overlooked landscapes in Tanzania while renewing the livelihoods of the communities that depend on them.'}
                        </p>
                        <div className="mt-5 flex gap-2">
                            {Object.entries(settings.social ?? {})
                                .filter(([, href]) => !!href)
                                .map(([network, href]) => (
                                    <SocialIcon key={network} network={network} href={href as string} />
                                ))}
                        </div>
                    </div>

                    <div>
                        <h2 className="font-serif text-base font-semibold text-white">Explore</h2>
                        <ul className="mt-4 space-y-2 text-sm">
                            {menus.footer.map((link) => (
                                <li key={link.href + link.label}>
                                    {isExternal(link.href) ? (
                                        <a href={link.href} className="transition hover:text-[#8FD14F]">
                                            {pick(link.label, locale)}
                                        </a>
                                    ) : (
                                        <Link href={link.href} className="transition hover:text-[#8FD14F]">
                                            {pick(link.label, locale)}
                                        </Link>
                                    )}
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div>
                        <h2 className="font-serif text-base font-semibold text-white">Contact</h2>
                        <ul className="mt-4 space-y-3 text-sm">
                            <li className="flex gap-3">
                                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-[#8FD14F]" />
                                <span>{settings.address}</span>
                            </li>
                            <li className="flex gap-3">
                                <Mail className="mt-0.5 h-4 w-4 shrink-0 text-[#8FD14F]" />
                                <a href={`mailto:${settings.email}`} className="hover:text-[#8FD14F]">
                                    {settings.email}
                                </a>
                            </li>
                            {settings.phone && (
                                <li className="flex gap-3">
                                    <Phone className="mt-0.5 h-4 w-4 shrink-0 text-[#8FD14F]" />
                                    <a href={`tel:${settings.phone}`} className="hover:text-[#8FD14F]">
                                        {settings.phone}
                                    </a>
                                </li>
                            )}
                            <li className="text-xs text-white/45">Registered NGO {settings.registration}</li>
                        </ul>
                    </div>

                    <div>
                        <h2 className="font-serif text-base font-semibold text-white">Newsletter</h2>
                        <p className="mt-3 text-sm text-white/60">Field updates, community stories and verified impact, a few times a year.</p>
                        {settings.newsletter_enabled !== false ? <NewsletterForm /> : <p className="mt-3 text-xs text-white/40">Newsletter signup is currently disabled.</p>}
                    </div>
                </div>

                <div className="border-t border-white/10 px-4 py-5">
                    <div className="mx-auto flex max-w-7xl flex-col gap-3 text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                        <p>{settings.copyright || `© ${new Date().getFullYear()} ${settings.name}. All rights reserved.`}</p>
                        <div className="flex flex-wrap gap-4">
                            {menus.legal.map((link) => (
                                <Link key={link.href + link.label} href={link.href} className="transition hover:text-white">
                                    {pick(link.label, locale)}
                                </Link>
                            ))}
                        </div>
                        <div className="flex gap-4">
                            <Link href="/sitemap.xml" className="transition hover:text-white">
                                Sitemap
                            </Link>
                            {auth.user ? (
                                <Link href="/admin" className="transition hover:text-white">
                                    Administration
                                </Link>
                            ) : (
                                <Link href="/login" className="transition hover:text-white">
                                    Staff login
                                </Link>
                            )}
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    );
}
