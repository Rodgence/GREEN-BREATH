import { Link, useForm } from '@inertiajs/react';
import { ArrowLeft, Save } from 'lucide-react';
import { type FormEvent } from 'react';

import MediaPicker from '@/components/admin/media-picker';
import { AdminCard, AdminPageHeader } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';

interface Field {
    name: string;
    label: string;
    type: string;
    translatable?: boolean;
    required?: boolean;
    help?: string;
    placeholder?: string;
    options?: Record<string, string> | { value: string; label: string }[];
}

type Values = Record<string, any>;

function optionList(options?: Field['options']): { value: string; label: string }[] {
    if (!options) {
        return [];
    }

    if (Array.isArray(options)) {
        return options;
    }

    return Object.entries(options).map(([value, label]) => ({ value, label }));
}

function inputValue(value: unknown, type: string): string {
    if (value === null || value === undefined) {
        return '';
    }

    if (type === 'date') {
        return String(value).slice(0, 10);
    }

    if (type === 'datetime') {
        return String(value).replace(' ', 'T').slice(0, 16);
    }

    return String(value);
}

function initialValue(field: Field, record: Values | null): any {
    const value = record?.[field.name];

    if (field.type === 'checkbox') {
        return Boolean(value);
    }

    if (field.type === 'tags' || field.type === 'multiselect') {
        return Array.isArray(value) ? value : [];
    }

    if (field.translatable) {
        if (field.type === 'lines') {
            return {
                en: Array.isArray(value?.en) ? value.en : [],
                sw: Array.isArray(value?.sw) ? value.sw : [],
            };
        }

        return {
            en: typeof value?.en === 'string' ? value.en : (value?.en ?? ''),
            sw: typeof value?.sw === 'string' ? value.sw : (value?.sw ?? ''),
        };
    }

    if (field.type === 'select' || field.type === 'number' || field.type === 'decimal') {
        return value ?? '';
    }

    return value ?? '';
}

function textareaValue(value: unknown): string {
    if (Array.isArray(value)) {
        return value.join('\n');
    }

    return typeof value === 'string' ? value : '';
}

export default function ResourceForm({
    resource,
    fields,
    record,
    action,
    method,
}: {
    resource: { title: string; baseUrl: string; description?: string };
    fields: Field[];
    record: Values | null;
    action: string;
    method: string;
}) {
    const initial: Values = {};
    fields.forEach((field) => {
        initial[field.name] = initialValue(field, record);
    });

    const { data, setData, post, put, processing, errors, recentlySuccessful } = useForm<Values>(initial);

    function submit(event: FormEvent) {
        event.preventDefault();

        if (method === 'put') {
            put(action, { preserveScroll: true });
        } else {
            post(action, { preserveScroll: true });
        }
    }

    function renderField(field: Field) {
        const value = data[field.name];
        const error = errors[field.name] ?? errors[`${field.name}.en`];
        const options = optionList(field.options);
        const wide = ['richtext', 'lines', 'textarea', 'media_list'].includes(field.type) || field.translatable;

        if (field.translatable) {
            return (
                <div className={`${wide ? 'md:col-span-2' : ''}`} key={field.name}>
                    <Label className="text-[#0B3D2E]">
                        {field.label}
                        {field.required && <span className="text-rose-600"> *</span>}
                    </Label>
                    <div className="mt-2 grid gap-3 md:grid-cols-2">
                        {(['en', 'sw'] as const).map((locale) => (
                            <div key={locale}>
                                <span className="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-[#7A8E82]">
                                    {locale === 'en' ? 'English' : 'Kiswahili'}
                                </span>
                                {field.type === 'lines' ? (
                                    <textarea
                                        rows={4}
                                        value={textareaValue(value?.[locale])}
                                        onChange={(event) =>
                                            setData(field.name, {
                                                ...value,
                                                [locale]: event.target.value.split('\n').filter((line) => line.trim() !== ''),
                                            })
                                        }
                                        className="w-full rounded-lg border border-[#d8e2da] bg-white px-3 py-2 text-sm focus:border-[#2F9E44] focus:outline-none"
                                        placeholder="One item per line"
                                    />
                                ) : field.type === 'textarea' || field.type === 'richtext' ? (
                                    <textarea
                                        rows={field.type === 'richtext' ? 6 : 3}
                                        value={value?.[locale] ?? ''}
                                        onChange={(event) => setData(field.name, { ...value, [locale]: event.target.value })}
                                        className="w-full rounded-lg border border-[#d8e2da] bg-white px-3 py-2 font-mono text-xs focus:border-[#2F9E44] focus:outline-none"
                                    />
                                ) : (
                                    <Input value={value?.[locale] ?? ''} onChange={(event) => setData(field.name, { ...value, [locale]: event.target.value })} />
                                )}
                            </div>
                        ))}
                    </div>
                    {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        if (field.type === 'media_list') {
            const list: string[] = Array.isArray(value) ? value : [];

            return (
                <div className="md:col-span-2" key={field.name}>
                    <Label className="text-[#0B3D2E]">{field.label}</Label>
                    <div className="mt-2 space-y-3">
                        {list.map((url, index) => (
                            <div key={`${url}-${index}`} className="flex items-start gap-2">
                                <div className="flex-1">
                                    <MediaPicker
                                        value={url}
                                        onChange={(next) => setData(field.name, list.map((item, itemIndex) => (itemIndex === index ? next : item)))}
                                    />
                                </div>
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    onClick={() => setData(field.name, list.filter((_, itemIndex) => itemIndex !== index))}
                                >
                                    Remove
                                </Button>
                            </div>
                        ))}
                        <Button type="button" variant="outline" size="sm" onClick={() => setData(field.name, [...list, ''])}>
                            Add image
                        </Button>
                    </div>
                    {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        if (field.type === 'media' || field.type === 'file') {
            return (
                <div className="md:col-span-2" key={field.name}>
                    <Label className="text-[#0B3D2E]">{field.label}</Label>
                    <div className="mt-2">
                        <MediaPicker value={typeof value === 'string' ? value : ''} onChange={(url) => setData(field.name, url)} />
                    </div>
                    {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        if (field.type === 'checkbox') {
            return (
                <div className="flex items-center gap-3 rounded-lg border border-[#e3e8e3] bg-[#FAFBFA] px-4 py-3" key={field.name}>
                    <input
                        id={`field-${field.name}`}
                        type="checkbox"
                        checked={!!value}
                        onChange={(event) => setData(field.name, event.target.checked)}
                        className="h-4 w-4 accent-[#2F9E44]"
                    />
                    <Label htmlFor={`field-${field.name}`} className="cursor-pointer text-[#0B3D2E]">
                        {field.label}
                    </Label>
                    {field.help && <span className="text-xs text-[#7A8E82]">{field.help}</span>}
                </div>
            );
        }

        if (field.type === 'select') {
            return (
                <div key={field.name}>
                    <Label className="text-[#0B3D2E]">
                        {field.label}
                        {field.required && <span className="text-rose-600"> *</span>}
                    </Label>
                    <select
                        value={value ?? ''}
                        onChange={(event) => setData(field.name, event.target.value === '' ? null : event.target.value)}
                        className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm focus:border-[#2F9E44] focus:outline-none"
                    >
                        <option value="">{field.placeholder || 'Select…'}</option>
                        {options.map((option) => (
                            <option key={option.value} value={option.value}>
                                {option.label}
                            </option>
                        ))}
                    </select>
                    {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        if (field.type === 'multiselect') {
            const selected: string[] = Array.isArray(value) ? value : [];

            return (
                <div className="md:col-span-2" key={field.name}>
                    <Label className="text-[#0B3D2E]">
                        {field.label}
                        {field.required && <span className="text-rose-600"> *</span>}
                    </Label>
                    <div className="mt-2 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        {options.map((option) => (
                            <label key={option.value} className="flex items-center gap-2 rounded-lg border border-[#e3e8e3] px-3 py-2 text-sm text-[#3E5549]">
                                <input
                                    type="checkbox"
                                    checked={selected.includes(option.value)}
                                    onChange={() =>
                                        setData(
                                            field.name,
                                            selected.includes(option.value) ? selected.filter((item) => item !== option.value) : [...selected, option.value],
                                        )
                                    }
                                    className="h-4 w-4 accent-[#2F9E44]"
                                />
                                {option.label}
                            </label>
                        ))}
                    </div>
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        if (field.type === 'tags') {
            const list: string[] = Array.isArray(value) ? value : [];

            return (
                <div className="md:col-span-2" key={field.name}>
                    <Label className="text-[#0B3D2E]">{field.label}</Label>
                    <Input
                        value={list.join(', ')}
                        onChange={(event) =>
                            setData(
                                field.name,
                                event.target.value
                                    .split(',')
                                    .map((item) => item.trim())
                                    .filter((item) => item !== ''),
                            )
                        }
                        placeholder="restoration, water, community"
                    />
                    {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        if (field.type === 'lines') {
            return (
                <div className="md:col-span-2" key={field.name}>
                    <Label className="text-[#0B3D2E]">{field.label}</Label>
                    <textarea
                        rows={5}
                        value={textareaValue(value)}
                        onChange={(event) =>
                            setData(
                                field.name,
                                event.target.value.split('\n').filter((line) => line.trim() !== ''),
                            )
                        }
                        className="mt-1 w-full rounded-lg border border-[#d8e2da] bg-white px-3 py-2 text-sm focus:border-[#2F9E44] focus:outline-none"
                        placeholder="One item per line"
                    />
                    {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        if (field.type === 'textarea' || field.type === 'richtext') {
            return (
                <div className="md:col-span-2" key={field.name}>
                    <Label className="text-[#0B3D2E]">{field.label}</Label>
                    <textarea
                        rows={field.type === 'richtext' ? 8 : 4}
                        value={value ?? ''}
                        onChange={(event) => setData(field.name, event.target.value)}
                        className="mt-1 w-full rounded-lg border border-[#d8e2da] bg-white px-3 py-2 font-mono text-xs focus:border-[#2F9E44] focus:outline-none"
                    />
                    {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                    {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
                </div>
            );
        }

        return (
            <div key={field.name}>
                <Label className="text-[#0B3D2E]">
                    {field.label}
                    {field.required && <span className="text-rose-600"> *</span>}
                </Label>
                <Input
                    type={field.type === 'password' ? 'password' : field.type === 'email' ? 'email' : field.type === 'number' || field.type === 'decimal' ? 'number' : field.type === 'date' ? 'date' : field.type === 'datetime' ? 'datetime-local' : 'text'}
                    step={field.type === 'decimal' ? '0.01' : undefined}
                    value={field.type === 'password' ? value ?? '' : inputValue(value, field.type)}
                    onChange={(event) => setData(field.name, field.type === 'number' || field.type === 'decimal' ? event.target.value : event.target.value)}
                    placeholder={field.placeholder}
                    className="mt-1"
                />
                {field.help && <p className="mt-1 text-xs text-[#7A8E82]">{field.help}</p>}
                {error && <p className="mt-1 text-xs text-rose-600">{String(error)}</p>}
            </div>
        );
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title={record ? `Edit ${resource.title.toLowerCase()}` : `New ${resource.title.toLowerCase()}`}
                description={resource.description}
                actions={
                    <Button asChild variant="outline" size="sm">
                        <Link href={resource.baseUrl}>
                            <ArrowLeft className="h-4 w-4" /> Back
                        </Link>
                    </Button>
                }
            />

            <form onSubmit={submit}>
                <AdminCard className="p-5 lg:p-6">
                    <div className="grid gap-5 md:grid-cols-2">{fields.map((field) => renderField(field))}</div>
                </AdminCard>

                <div className="sticky bottom-4 mt-5 flex items-center justify-between rounded-xl border border-[#e3e8e3] bg-white/95 px-4 py-3 shadow-lg backdrop-blur">
                    <p className="text-xs text-[#7A8E82]">
                        {recentlySuccessful ? 'Changes saved.' : 'All changes are recorded in the audit log.'}
                    </p>
                    <div className="flex gap-2">
                        <Button asChild variant="ghost" size="sm">
                            <Link href={resource.baseUrl}>Cancel</Link>
                        </Button>
                        <Button type="submit" size="sm" disabled={processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                            <Save className="h-4 w-4" /> {processing ? 'Saving…' : 'Save'}
                        </Button>
                    </div>
                </div>
            </form>
        </AdminLayout>
    );
}
