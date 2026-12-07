import { Link, router, usePage } from '@inertiajs/react';
import {
    BarChart3,
    BookOpen,
    Building2,
    FileText,
    HandCoins,
    HeartHandshake,
    Images,
    LayoutDashboard,
    Leaf,
    LogOut,
    Mail,
    MapPin,
    Menu as MenuIcon,
    Newspaper,
    ScrollText,
    Send,
    Settings,
    ShieldCheck,
    Target,
    TrendingUp,
    UserRound,
    Users,
    X,
    type LucideIcon,
} from 'lucide-react';
import { useState, type ReactNode } from 'react';

import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types/cms';

const icons: Record<string, LucideIcon> = {
    LayoutDashboard,
    FileText,
    Menu: MenuIcon,
    Leaf,
    MapPin,
    TrendingUp,
    Target,
    HandCoins,
    Users,
    HeartHandshake,
    Building2,
    Newspaper,
    Images,
    BookOpen,
    Mail,
    Send,
    UserRound,
    BarChart3,
    ShieldCheck,
    ScrollText,
    Settings,
};

export default function AdminLayout({ children }: { children: ReactNode }) {
    const { props } = usePage<SharedProps>();
    const { auth, adminNav = [], flash, settings } = props;
    const [open, setOpen] = useState(false);
    const current = [...adminNav].reverse().find((item) => item.active);

    function logout() {
        router.post('/logout');
    }

    const sidebar = (
        <div className="flex h-full flex-col bg-[#082B20] text-white">
            <div className="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                <span className="flex h-10 w-10 items-center justify-center rounded-full bg-[#8FD14F] text-[#082B20]">
                    <Leaf className="h-5 w-5" />
                </span>
                <div className="min-w-0">
                    <p className="truncate font-serif text-base font-bold">{settings?.name || 'GREEN BREATH'}</p>
                    <p className="text-[10px] uppercase tracking-[0.18em] text-[#8FD14F]">Administration CMS</p>
                </div>
                <button type="button" className="ml-auto lg:hidden" onClick={() => setOpen(false)} aria-label="Close menu">
                    <X className="h-5 w-5" />
                </button>
            </div>

            <nav className="flex-1 overflow-y-auto px-3 py-4" aria-label="Administration">
                <ul className="space-y-1">
                    {adminNav.map((item) => {
                        const Icon = icons[item.icon] ?? FileText;

                        return (
                            <li key={item.route}>
                                <Link
                                    href={item.url}
                                    className={cn(
                                        'flex items-center gap-3 rounded-lg px-3 py-2 text-[13px] font-medium transition',
                                        item.active ? 'bg-[#8FD14F] text-[#082B20]' : 'text-white/70 hover:bg-white/10 hover:text-white',
                                    )}
                                    aria-current={item.active ? 'page' : undefined}
                                >
                                    <Icon className="h-4 w-4 shrink-0" />
                                    <span className="truncate">{item.label}</span>
                                </Link>
                            </li>
                        );
                    })}
                </ul>
            </nav>

            <div className="border-t border-white/10 p-3">
                <div className="flex items-center gap-3 rounded-lg px-3 py-2">
                    <span className="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-sm font-semibold text-[#8FD14F]">
                        {auth.user?.initials || 'GB'}
                    </span>
                    <div className="min-w-0 flex-1">
                        <p className="truncate text-sm font-medium">{auth.user?.name}</p>
                        <p className="truncate text-[11px] text-white/50">{auth.user?.roles?.[0]?.replace(/-/g, ' ')}</p>
                    </div>
                    <button type="button" onClick={logout} className="rounded p-1.5 text-white/50 hover:bg-white/10 hover:text-white" aria-label="Log out">
                        <LogOut className="h-4 w-4" />
                    </button>
                </div>
                <Link href="/" className="mt-1 flex items-center justify-center gap-2 rounded-lg border border-white/10 py-2 text-[11px] uppercase tracking-wider text-white/60 hover:text-white">
                    View public website
                </Link>
            </div>
        </div>
    );

    return (
        <div className="min-h-screen bg-[#F4F6F4] text-[#14281F]">
            <aside className="fixed inset-y-0 left-0 z-40 hidden w-64 lg:block">{sidebar}</aside>

            {open && (
                <div className="fixed inset-0 z-50 lg:hidden">
                    <button type="button" className="absolute inset-0 bg-black/50" aria-label="Close menu" onClick={() => setOpen(false)} />
                    <aside className="absolute inset-y-0 left-0 w-72">{sidebar}</aside>
                </div>
            )}

            <div className="lg:pl-64">
                <header className="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-[#e3e8e3] bg-white/95 px-4 backdrop-blur lg:px-8">
                    <button type="button" onClick={() => setOpen(true)} className="rounded-lg border border-[#e0e6e1] p-2 lg:hidden" aria-label="Open menu">
                        <MenuIcon className="h-5 w-5" />
                    </button>
                    <div className="min-w-0">
                        <p className="text-[11px] uppercase tracking-[0.16em] text-[#7A8E82]">Administration</p>
                        <h1 className="truncate font-serif text-lg font-bold text-[#0B3D2E]">{current?.label ?? 'Dashboard'}</h1>
                    </div>
                    <div className="ml-auto flex items-center gap-3">
                        <Link href="/" className="hidden text-sm font-medium text-[#5B7065] hover:text-[#0B3D2E] sm:block">
                            View site
                        </Link>
                        <span className="flex h-9 w-9 items-center justify-center rounded-full bg-[#E7F5E9] text-xs font-bold text-[#0B3D2E]" title={auth.user?.name}>
                            {auth.user?.initials || 'GB'}
                        </span>
                    </div>
                </header>

                {flash?.success && (
                    <div role="status" className="border-b border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 lg:px-8">
                        {flash.success}
                    </div>
                )}
                {flash?.error && (
                    <div role="alert" className="border-b border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-900 lg:px-8">
                        {flash.error}
                    </div>
                )}

                <main className="px-4 py-6 lg:px-8 lg:py-8">{children}</main>
            </div>
        </div>
    );
}
