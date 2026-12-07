import { Link, usePage } from '@inertiajs/react';
import { ArrowLeft, Leaf, Mail, ShieldCheck } from 'lucide-react';

import type { SharedProps } from '@/types/cms';

interface AuthLayoutProps {
    children: React.ReactNode;
    name?: string;
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({ children, title, description }: AuthLayoutProps) {
    const { settings } = usePage<SharedProps>().props;
    const brandName = settings?.name || 'GREEN BREATH';
    const tagline = settings?.tagline || 'Restoring the Land. Renewing Livelihoods.';
    const year = new Date().getFullYear();

    return (
        <div className="auth-brand min-h-svh bg-white text-[#14281F]">
            <div className="grid min-h-svh lg:grid-cols-2">
                <aside className="relative hidden overflow-hidden bg-[#082B20] p-10 text-white lg:flex lg:flex-col">
                    <img
                        src="/storage/gallery/hero.jpg"
                        alt=""
                        aria-hidden="true"
                        className="absolute inset-0 h-full w-full object-cover opacity-40"
                        onError={(event) => {
                            event.currentTarget.style.display = 'none';
                        }}
                    />
                    <div className="absolute inset-0 bg-gradient-to-br from-[#052018]/95 via-[#082B20]/90 to-[#0B3D2E]/70" />
                    <div className="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#8FD14F]/10 blur-2xl" />
                    <div className="absolute -bottom-24 -left-16 h-80 w-80 rounded-full bg-[#2F9E44]/15 blur-3xl" />

                    <Link href={route('home')} className="relative z-10 flex items-center gap-3">
                        <span className="flex h-12 w-12 items-center justify-center overflow-hidden rounded-full bg-[#8FD14F] text-[#082B20]">
                            {settings?.logo ? (
                                <img src={settings.logo} alt="" className="h-full w-full object-cover" />
                            ) : (
                                <Leaf className="h-6 w-6" />
                            )}
                        </span>
                        <span>
                            <span className="block font-serif text-xl font-bold tracking-tight">{brandName}</span>
                            <span className="block text-[10px] uppercase tracking-[0.2em] text-[#8FD14F]">Administration CMS</span>
                        </span>
                    </Link>

                    <div className="relative z-10 mt-auto max-w-md pb-4">
                        <p className="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-white/80">
                            <ShieldCheck className="h-3.5 w-3.5 text-[#8FD14F]" />
                            Authorised staff only
                        </p>
                        <p className="font-serif text-3xl font-bold leading-tight">{tagline}</p>
                        <p className="mt-4 text-sm leading-relaxed text-white/65">
                            Manage pages, programmes, projects, donations, volunteers and partnerships from one secure workspace.
                        </p>
                        <div className="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-white/50">
                            <span>{settings?.address || 'Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania'}</span>
                            <a href={`mailto:${settings?.email || 'director@greenbreath.org'}`} className="inline-flex items-center gap-1.5 hover:text-white">
                                <Mail className="h-3.5 w-3.5 text-[#8FD14F]" />
                                {settings?.email || 'director@greenbreath.org'}
                            </a>
                        </div>
                        <p className="mt-3 text-[10px] uppercase tracking-[0.16em] text-white/35">Registered NGO {settings?.registration || '00NGO/R/10323'}</p>
                    </div>
                </aside>

                <main className="flex min-h-svh flex-col">
                    <div className="flex items-center justify-between px-6 py-5 lg:px-10">
                        <Link href={route('home')} className="flex items-center gap-2.5 lg:invisible">
                            <span className="flex h-9 w-9 items-center justify-center rounded-full bg-[#0B3D2E] text-[#8FD14F]">
                                <Leaf className="h-5 w-5" />
                            </span>
                            <span className="font-serif text-base font-bold text-[#0B3D2E]">{brandName}</span>
                        </Link>
                        <Link href={route('home')} className="hidden items-center gap-1.5 text-sm font-medium text-[#5B7065] transition hover:text-[#0B3D2E] sm:flex">
                            <ArrowLeft className="h-4 w-4" /> Back to website
                        </Link>
                    </div>

                    <div className="flex flex-1 items-center justify-center px-6 pb-12 pt-4 lg:px-10">
                        <div className="w-full max-w-md">
                            <div className="mb-8">
                                <p className="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#2F9E44]">GREEN BREATH Administration</p>
                                <h1 className="mt-2 font-serif text-3xl font-bold tracking-tight text-[#0B3D2E]">{title}</h1>
                                <p className="mt-2 max-w-sm text-sm leading-relaxed text-[#5B7065]">{description}</p>
                            </div>

                            {children}

                            <div className="mt-10 border-t border-[#e6ede8] pt-5 text-xs text-[#7A8E82]">
                                <p>
                                    © {year} {brandName}. All rights reserved.
                                </p>
                                <p className="mt-1">
                                    Need access? Contact{' '}
                                    <a href="mailto:director@greenbreath.org" className="font-medium text-[#2F9E44] hover:underline">
                                        director@greenbreath.org
                                    </a>
                                    .
                                </p>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
}
