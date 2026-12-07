export function formatMoney(amount: number | string | null | undefined, currency = 'TZS'): string {
    const value = Number(amount ?? 0);

    return `${new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(value)} ${currency}`;
}

export function formatNumber(value: number | string | null | undefined): string {
    return new Intl.NumberFormat('en-US').format(Number(value ?? 0));
}

export function formatDate(value: string | null | undefined): string {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
}

export const statusTone: Record<string, string> = {
    confirmed: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    pending: 'bg-amber-100 text-amber-800 border-amber-200',
    failed: 'bg-rose-100 text-rose-800 border-rose-200',
    cancelled: 'bg-slate-100 text-slate-700 border-slate-200',
    refunded: 'bg-violet-100 text-violet-800 border-violet-200',
    published: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    draft: 'bg-slate-100 text-slate-700 border-slate-200',
    scheduled: 'bg-blue-100 text-blue-800 border-blue-200',
    archived: 'bg-slate-100 text-slate-600 border-slate-200',
    active: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    planned: 'bg-blue-100 text-blue-800 border-blue-200',
    paused: 'bg-amber-100 text-amber-800 border-amber-200',
    completed: 'bg-teal-100 text-teal-800 border-teal-200',
    approved: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    declined: 'bg-rose-100 text-rose-800 border-rose-200',
    new: 'bg-blue-100 text-blue-800 border-blue-200',
    reviewing: 'bg-amber-100 text-amber-800 border-amber-200',
    contacted: 'bg-indigo-100 text-indigo-800 border-indigo-200',
    read: 'bg-slate-100 text-slate-700 border-slate-200',
    replied: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    closed: 'bg-slate-100 text-slate-600 border-slate-200',
    in_progress: 'bg-blue-100 text-blue-800 border-blue-200',
    delayed: 'bg-rose-100 text-rose-800 border-rose-200',
    inactive: 'bg-slate-100 text-slate-600 border-slate-200',
};

export function humanize(value: string | null | undefined): string {
    if (!value) {
        return '';
    }

    return value.replace(/_/g, ' ').replace(/\b\w/g, (character) => character.toUpperCase());
}
