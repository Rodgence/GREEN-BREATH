import type { Localized } from '@/types/cms';

export function pick(value: unknown, locale: string): string {
    if (value === null || value === undefined) {
        return '';
    }

    if (typeof value === 'string' || typeof value === 'number') {
        return String(value);
    }

    if (Array.isArray(value)) {
        return value.join('\n');
    }

    if (typeof value === 'object') {
        const record = value as Record<string, unknown>;
        const selected = record[locale] ?? record.en ?? Object.values(record)[0];

        return selected === null || selected === undefined ? '' : String(selected);
    }

    return '';
}

export function pickList(value: unknown, locale: string): string[] {
    if (Array.isArray(value)) {
        return value.map(String);
    }

    if (typeof value === 'string') {
        return value.split('\n').filter((line) => line.trim() !== '');
    }

    if (value && typeof value === 'object') {
        const record = value as Record<string, unknown>;
        const selected = record[locale] ?? record.en ?? Object.values(record)[0];

        return Array.isArray(selected) ? selected.map(String) : typeof selected === 'string' ? selected.split('\n') : [];
    }

    return [];
}

export function splitLines(items: string[]): string[][] {
    return items.map((item) => item.split('|').map((part) => part.trim()));
}

export function isLocalized(value: unknown): value is Localized {
    return !!value && typeof value === 'object' && !Array.isArray(value);
}

export function translatePath(path: string, locale: string): string {
    const [base, query] = path.split('?');
    const params = new URLSearchParams(query ?? '');
    params.set('lang', locale);

    return `${base}?${params.toString()}`;
}
