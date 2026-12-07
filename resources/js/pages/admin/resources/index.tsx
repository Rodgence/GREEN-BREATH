import { Link, router } from '@inertiajs/react';
import { ExternalLink, Pencil, Plus, Search, Trash2 } from 'lucide-react';
import { useState, type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, AdminPagination, EmptyState, StatusBadge } from '@/components/admin/ui';
import { MediaPreview } from '@/components/admin/media-picker';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/admin-layout';
import type { Paginated } from '@/types/cms';

interface Column {
    key: string;
    label: string;
    type: string;
    translated?: boolean;
}

interface Resource {
    key: string;
    title: string;
    description?: string;
    baseUrl: string;
    createUrl: string | null;
    canCreate: boolean;
    columns: Column[];
    searchable: string[];
}

type RecordRow = Record<string, any> & {
    id: number;
    edit_url?: string;
    show_url?: string;
    delete_url?: string;
    view_url?: string;
    manage_url?: string;
};

export default function ResourceIndex({
    resource,
    records,
    filters,
    filterDefinitions = {},
}: {
    resource: Resource;
    records: Paginated<RecordRow>;
    filters: Record<string, string | undefined>;
    filterDefinitions: Record<string, { label: string; options: { value: string; label: string }[] }>;
}) {
    const [query, setQuery] = useState(filters.q ?? '');

    function applyFilters(overrides: Record<string, string | undefined> = {}) {
        router.get(resource.baseUrl, { ...filters, q: query || undefined, ...overrides }, { preserveState: true, preserveScroll: true, replace: true });
    }

    function submit(event: FormEvent) {
        event.preventDefault();
        applyFilters();
    }

    function destroy(record: RecordRow) {
        if (!record.delete_url) {
            return;
        }

        if (window.confirm(`Delete this ${resource.title.toLowerCase()}? This action may be reversible only through database recovery.`)) {
            router.delete(record.delete_url, { preserveScroll: true });
        }
    }

    function cell(record: RecordRow, column: Column) {
        const value = record[column.key];

        if (column.type === 'badge') {
            return <StatusBadge status={value} />;
        }

        if (column.type === 'boolean') {
            return (
                <span className={`inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold ${value ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'}`}>
                    {value ? 'Yes' : 'No'}
                </span>
            );
        }

        if (column.type === 'number') {
            return <span className="tabular-nums">{Number(value ?? 0).toLocaleString()}</span>;
        }

        if (column.type === 'progress') {
            return (
                <div className="flex min-w-[90px] items-center gap-2">
                    <div className="h-1.5 flex-1 overflow-hidden rounded-full bg-[#e6eee8]">
                        <div className="h-full rounded-full bg-[#2F9E44]" style={{ width: `${Math.min(100, Number(value ?? 0))}%` }} />
                    </div>
                    <span className="text-[11px] text-[#5B7065]">{Number(value ?? 0)}%</span>
                </div>
            );
        }

        if (column.type === 'image') {
            return <MediaPreview url={value} className="h-10 w-14" />;
        }

        if (value === null || value === undefined || value === '') {
            return <span className="text-[#B4C0B8]">—</span>;
        }

        return <span className="line-clamp-2 max-w-xs">{String(value)}</span>;
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title={resource.title}
                description={resource.description}
                actions={
                    resource.canCreate && resource.createUrl ? (
                        <Button asChild size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]">
                            <Link href={resource.createUrl}>
                                <Plus className="h-4 w-4" /> New {resource.title.toLowerCase()}
                            </Link>
                        </Button>
                    ) : null
                }
            />

            <AdminCard>
                <div className="border-b border-[#eef2ef] p-4">
                    <form onSubmit={submit} className="flex flex-col gap-2 sm:flex-row">
                        <div className="relative flex-1">
                            <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                            <input
                                value={query}
                                onChange={(event) => setQuery(event.target.value)}
                                placeholder={`Search ${resource.title.toLowerCase()} records`}
                                aria-label="Search records"
                                className="h-9 w-full rounded-lg border border-[#d8e2da] bg-white pl-9 pr-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                            />
                        </div>
                        {Object.entries(filterDefinitions).map(([key, filter]) => (
                            <select
                                key={key}
                                value={filters[key] ?? ''}
                                onChange={(event) => applyFilters({ [key]: event.target.value || undefined })}
                                aria-label={filter.label}
                                className="h-9 rounded-lg border border-[#d8e2da] bg-white px-2.5 text-sm focus:border-[#2F9E44] focus:outline-none"
                            >
                                <option value="">{filter.label}: All</option>
                                {filter.options.map((option) => (
                                    <option key={option.value} value={option.value}>
                                        {option.label}
                                    </option>
                                ))}
                            </select>
                        ))}
                        <Button type="submit" size="sm" variant="outline" className="h-9">
                            Search
                        </Button>
                        {(filters.q || Object.keys(filterDefinitions).some((key) => filters[key])) && (
                            <Button type="button" size="sm" variant="ghost" className="h-9" onClick={() => router.get(resource.baseUrl)}>
                                Clear
                            </Button>
                        )}
                    </form>
                </div>

                {records.data.length === 0 ? (
                    <EmptyState title={`No ${resource.title.toLowerCase()} records found`} description="Adjust your filters or create a new record." />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[760px] text-left text-sm">
                            <thead className="bg-[#FAFBFA] text-[11px] uppercase tracking-wide text-[#7A8E82]">
                                <tr>
                                    {resource.columns.map((column) => (
                                        <th key={column.key} scope="col" className="px-4 py-3 font-semibold">
                                            {column.label}
                                        </th>
                                    ))}
                                    <th scope="col" className="px-4 py-3 text-right font-semibold">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-[#f0f3f0]">
                                {records.data.map((record) => (
                                    <tr key={record.id} className="align-top transition hover:bg-[#FAFCFA]">
                                        {resource.columns.map((column) => (
                                            <td key={column.key} className="px-4 py-3 text-[#33473D]">
                                                {cell(record, column)}
                                            </td>
                                        ))}
                                        <td className="px-4 py-3">
                                            <div className="flex items-center justify-end gap-1">
                                                {(record.show_url || record.manage_url) && (
                                                    <Button asChild size="sm" variant="ghost" className="h-8 px-2 text-xs">
                                                        <Link href={record.show_url || record.manage_url || '#'}>Open</Link>
                                                    </Button>
                                                )}
                                                {record.edit_url && (
                                                    <Button asChild size="icon" variant="ghost" className="h-8 w-8" aria-label="Edit">
                                                        <Link href={record.edit_url}>
                                                            <Pencil className="h-4 w-4" />
                                                        </Link>
                                                    </Button>
                                                )}
                                                {record.view_url && (
                                                    <Button asChild size="icon" variant="ghost" className="h-8 w-8" aria-label="View on website">
                                                        <a href={record.view_url} target="_blank" rel="noreferrer">
                                                            <ExternalLink className="h-4 w-4" />
                                                        </a>
                                                    </Button>
                                                )}
                                                {record.delete_url && (
                                                    <Button type="button" size="icon" variant="ghost" className="h-8 w-8 text-rose-600 hover:text-rose-700" aria-label="Delete" onClick={() => destroy(record)}>
                                                        <Trash2 className="h-4 w-4" />
                                                    </Button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                <AdminPagination paginator={records} />
            </AdminCard>
        </AdminLayout>
    );
}
