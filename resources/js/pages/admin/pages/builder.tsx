import { Head, Link, router, useForm } from '@inertiajs/react';
import {
    ArrowDown,
    ArrowUp,
    Copy,
    Eye,
    EyeOff,
    GripVertical,
    Layers,
    Pencil,
    Plus,
    Settings2,
    Trash2,
} from 'lucide-react';
import { useState, type FormEvent } from 'react';

import MediaPicker from '@/components/admin/media-picker';
import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';

interface Field {
    key?: string;
    name?: string;
    label: string;
    type: string;
    translatable?: boolean;
    options?: Record<string, string> | { value: string; label: string }[];
    help?: string;
}

interface SectionType {
    type: string;
    label: string;
    description: string;
    fields: Field[];
}

interface SectionRow {
    id: number;
    type: string;
    label: string;
    name: string;
    content: Record<string, any>;
    settings: Record<string, any>;
    sort_order: number;
    is_visible: boolean;
    update_url: string;
    delete_url: string;
    duplicate_url: string;
    toggle_url: string;
}

interface PageData {
    id: number;
    slug: string;
    display_title: string;
    title: Record<string, string>;
    subtitle: Record<string, string>;
    excerpt: Record<string, string>;
    body: Record<string, string>;
    meta_title: Record<string, string>;
    meta_description: Record<string, string>;
    status: string;
    is_home: boolean;
    published_at: string | null;
    og_image: string | null;
    view_url: string;
    preview_url: string;
    update_url: string;
    sections_url: string;
    publish_url: string;
    duplicate_url: string;
}

function optionsList(options?: Field['options']) {
    if (!options) {
        return [];
    }

    return Array.isArray(options) ? options : Object.entries(options).map(([value, label]) => ({ value, label }));
}

function blankValue(field: Field): any {
    if (field.type === 'checkbox') {
        return false;
    }

    if (field.translatable) {
        return field.type === 'lines' ? { en: [], sw: [] } : { en: '', sw: '' };
    }

    return '';
}

function contentState(fields: Field[], content: Record<string, any>): Record<string, any> {
    const state: Record<string, any> = {};

    fields.forEach((field) => {
        const key = field.key ?? '';
        const value = content?.[key];

        if (field.translatable) {
            state[key] = field.type === 'lines'
                ? { en: Array.isArray(value?.en) ? value.en : [], sw: Array.isArray(value?.sw) ? value.sw : [] }
                : { en: value?.en ?? '', sw: value?.sw ?? '' };
        } else if (field.type === 'checkbox') {
            state[key] = Boolean(value);
        } else {
            state[key] = value ?? '';
        }
    });

    return state;
}

function EditorField({ field, value, onChange }: { field: Field; value: any; onChange: (value: any) => void }) {
    const translatable = !!field.translatable;

    if (field.type === 'media') {
        return (
            <div className="md:col-span-2">
                <Label className="text-[#0B3D2E]">{field.label}</Label>
                <div className="mt-1.5">
                    <MediaPicker value={typeof value === 'string' ? value : ''} onChange={onChange} />
                </div>
            </div>
        );
    }

    if (field.type === 'checkbox') {
        return (
            <label className="flex items-center gap-2 rounded-lg border border-[#e3e8e3] px-3 py-2 text-sm">
                <input type="checkbox" checked={!!value} onChange={(event) => onChange(event.target.checked)} className="h-4 w-4 accent-[#2F9E44]" />
                {field.label}
            </label>
        );
    }

    if (field.type === 'select') {
        return (
            <div>
                <Label className="text-[#0B3D2E]">{field.label}</Label>
                <select
                    value={value ?? ''}
                    onChange={(event) => onChange(event.target.value)}
                    className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm"
                >
                    <option value="">Select…</option>
                    {optionsList(field.options).map((option) => (
                        <option key={option.value} value={option.value}>
                            {option.label}
                        </option>
                    ))}
                </select>
            </div>
        );
    }

    if (translatable) {
        return (
            <div className="md:col-span-2">
                <Label className="text-[#0B3D2E]">{field.label}</Label>
                <div className="mt-1.5 grid gap-2 md:grid-cols-2">
                    {(['en', 'sw'] as const).map((locale) => (
                        <div key={locale}>
                            <span className="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-[#7A8E82]">{locale === 'en' ? 'English' : 'Kiswahili'}</span>
                            {field.type === 'lines' ? (
                                <textarea
                                    rows={4}
                                    value={Array.isArray(value?.[locale]) ? value[locale].join('\n') : ''}
                                    onChange={(event) => onChange({ ...value, [locale]: event.target.value.split('\n').filter((line) => line.trim() !== '') })}
                                    className="w-full rounded-lg border border-[#d8e2da] px-3 py-2 text-sm"
                                    placeholder="One per line"
                                />
                            ) : field.type === 'textarea' || field.type === 'richtext' ? (
                                <textarea
                                    rows={field.type === 'richtext' ? 5 : 3}
                                    value={value?.[locale] ?? ''}
                                    onChange={(event) => onChange({ ...value, [locale]: event.target.value })}
                                    className="w-full rounded-lg border border-[#d8e2da] px-3 py-2 font-mono text-xs"
                                />
                            ) : (
                                <Input value={value?.[locale] ?? ''} onChange={(event) => onChange({ ...value, [locale]: event.target.value })} />
                            )}
                        </div>
                    ))}
                </div>
            </div>
        );
    }

    if (field.type === 'textarea' || field.type === 'richtext') {
        return (
            <div className="md:col-span-2">
                <Label className="text-[#0B3D2E]">{field.label}</Label>
                <textarea
                    rows={field.type === 'richtext' ? 6 : 3}
                    value={value ?? ''}
                    onChange={(event) => onChange(event.target.value)}
                    className="mt-1 w-full rounded-lg border border-[#d8e2da] px-3 py-2 font-mono text-xs"
                />
            </div>
        );
    }

    return (
        <div>
            <Label className="text-[#0B3D2E]">{field.label}</Label>
            <Input value={value ?? ''} onChange={(event) => onChange(event.target.value)} className="mt-1" />
        </div>
    );
}

function PageSettings({ page, fields }: { page: PageData; fields: Field[] }) {
    const { data, setData, put, processing, errors, recentlySuccessful } = useForm({
        title: page.title ?? { en: '', sw: '' },
        slug: page.slug,
        subtitle: page.subtitle ?? { en: '', sw: '' },
        excerpt: page.excerpt ?? { en: '', sw: '' },
        body: page.body ?? { en: '', sw: '' },
        status: page.status,
        published_at: page.published_at ? page.published_at.slice(0, 16) : '',
        is_home: page.is_home,
        og_image: page.og_image ?? '',
        meta_title: page.meta_title ?? { en: '', sw: '' },
        meta_description: page.meta_description ?? { en: '', sw: '' },
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        put(page.update_url, { preserveScroll: true });
    }

    const settingsFields = fields.filter((field) => !['title', 'slug', 'is_home'].includes(field.name ?? ''));

    return (
        <form onSubmit={submit}>
            <AdminCard className="p-5">
                <div className="grid gap-4 md:grid-cols-2">
                    <div className="md:col-span-2">
                        <EditorField
                            field={{ name: 'title', key: 'title', label: 'Page title', type: 'text', translatable: true }}
                            value={data.title}
                            onChange={(value) => setData('title', value)}
                        />
                        {((errors as Record<string, string | undefined>)['title.en']) && <p className="mt-1 text-xs text-rose-600">{String((errors as Record<string, string | undefined>)['title.en'])}</p>}
                    </div>
                    <div>
                        <Label className="text-[#0B3D2E]">URL slug</Label>
                        <Input value={data.slug} onChange={(event) => setData('slug', event.target.value)} className="mt-1" />
                    </div>
                    <div>
                        <Label className="text-[#0B3D2E]">Status</Label>
                        <select value={data.status} onChange={(event) => setData('status', event.target.value)} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    {settingsFields.map((field) => {
                        const name = field.name ?? '';
                        const value = (data as any)[name];
                        const onChange = (next: any) => setData(name as any, next);

                        return <EditorField key={name} field={{ ...field, key: name }} value={value} onChange={onChange} />;
                    })}
                    <div className="flex items-center gap-2 rounded-lg border border-[#e3e8e3] px-3 py-2 text-sm">
                        <input id="is-home" type="checkbox" checked={data.is_home} onChange={(event) => setData('is_home', event.target.checked)} className="h-4 w-4 accent-[#2F9E44]" />
                        <label htmlFor="is-home">Use as homepage</label>
                    </div>
                </div>
                <div className="mt-4 flex items-center justify-end gap-2">
                    {recentlySuccessful && <span className="text-xs text-emerald-700">Saved</span>}
                    <Button type="submit" size="sm" disabled={processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                        Save page settings
                    </Button>
                </div>
            </AdminCard>
        </form>
    );
}

export default function PageBuilder({
    page,
    sections,
    sectionTypes,
    reorderUrl,
    fields,
}: {
    page: PageData;
    sections: SectionRow[];
    sectionTypes: SectionType[];
    reorderUrl: string;
    fields: Field[];
}) {
    const [settingsOpen, setSettingsOpen] = useState(false);
    const [chooserOpen, setChooserOpen] = useState(false);
    const [editing, setEditing] = useState<{ mode: 'create' | 'edit'; type: string; section?: SectionRow } | null>(null);
    const [content, setContent] = useState<Record<string, any>>({});
    const [settings, setSettings] = useState<Record<string, any>>({});
    const [name, setName] = useState('');
    const [saving, setSaving] = useState(false);

    function openCreate(type: SectionType) {
        const state = contentState(type.fields, {});
        setEditing({ mode: 'create', type: type.type });
        setContent(state);
        setSettings({ background: 'none', padding: 'md', alignment: 'left', container: 'normal' });
        setName(type.label);
        setChooserOpen(false);
    }

    function openEdit(section: SectionRow) {
        const type = sectionTypes.find((item) => item.type === section.type);
        setEditing({ mode: 'edit', type: section.type, section });
        setContent(contentState(type?.fields ?? [], section.content ?? {}));
        setSettings({ background: 'none', padding: 'md', alignment: 'left', container: 'normal', ...(section.settings ?? {}) });
        setName(section.name ?? type?.label ?? '');
    }

    function saveSection(event: FormEvent) {
        event.preventDefault();
        if (!editing) {
            return;
        }

        const payload = { type: editing.type, name, content, settings };
        setSaving(true);

        const options = {
            preserveScroll: true,
            onSuccess: () => setEditing(null),
            onFinish: () => setSaving(false),
        };

        if (editing.mode === 'create') {
            router.post(page.sections_url, payload, options);
        } else if (editing.section) {
            router.put(editing.section.update_url, { name, content, settings, is_visible: editing.section.is_visible }, options);
        }
    }

    function move(index: number, direction: -1 | 1) {
        const target = index + direction;

        if (target < 0 || target >= sections.length) {
            return;
        }

        const ids = sections.map((section) => section.id);
        [ids[index], ids[target]] = [ids[target], ids[index]];
        router.post(reorderUrl, { ids }, { preserveScroll: true });
    }

    const activeType = editing ? sectionTypes.find((type) => type.type === editing.type) : null;

    return (
        <AdminLayout>
            <Head title={`Page builder - ${page.display_title}`} />
            <AdminPageHeader
                title={page.display_title}
                description={`/${page.slug === 'home' ? '' : 'p/' + page.slug} · ${sections.length} sections`}
                actions={
                    <>
                        <StatusBadge status={page.status} />
                        <Button asChild variant="outline" size="sm">
                            <a href={page.preview_url} target="_blank" rel="noreferrer">
                                <Eye className="h-4 w-4" /> Preview
                            </a>
                        </Button>
                        <Button asChild variant="outline" size="sm">
                            <a href={page.view_url} target="_blank" rel="noreferrer">
                                <Eye className="h-4 w-4" /> View
                            </a>
                        </Button>
                        <Button type="button" variant="outline" size="sm" onClick={() => setSettingsOpen((open) => !open)}>
                            <Settings2 className="h-4 w-4" /> Page settings
                        </Button>
                        <Button type="button" size="sm" variant="outline" onClick={() => router.post(page.duplicate_url, {}, { preserveScroll: true })}>
                            <Copy className="h-4 w-4" /> Duplicate
                        </Button>
                        <Button type="button" size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]" onClick={() => router.post(page.publish_url, {}, { preserveScroll: true })}>
                            {page.status === 'published' ? 'Unpublish' : 'Publish'}
                        </Button>
                    </>
                }
            />

            {settingsOpen && (
                <div className="mb-5">
                    <PageSettings page={page} fields={fields} />
                </div>
            )}

            <div className="grid gap-5 xl:grid-cols-3">
                <div className="space-y-3 xl:col-span-2">
                    {sections.length === 0 && (
                        <AdminCard className="p-10 text-center">
                            <Layers className="mx-auto h-8 w-8 text-[#9AA8A0]" />
                            <p className="mt-3 font-serif text-lg font-semibold text-[#0B3D2E]">This page has no sections yet</p>
                            <p className="mt-1 text-sm text-[#5B7065]">Add a hero, text block, programme cards or another approved section.</p>
                            <Button type="button" size="sm" className="mt-4 bg-[#2F9E44] hover:bg-[#268a3a]" onClick={() => setChooserOpen(true)}>
                                <Plus className="h-4 w-4" /> Add section
                            </Button>
                        </AdminCard>
                    )}

                    {sections.map((section, index) => (
                        <AdminCard key={section.id} className={`p-4 ${section.is_visible ? '' : 'opacity-60'}`}>
                            <div className="flex flex-wrap items-center gap-3">
                                <GripVertical className="h-4 w-4 text-[#B4C0B8]" />
                                <div className="min-w-0 flex-1">
                                    <div className="flex flex-wrap items-center gap-2">
                                        <p className="font-semibold text-[#0B3D2E]">{section.name || section.label}</p>
                                        <span className="rounded bg-[#F3F7F4] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#5B7065]">{section.label}</span>
                                        {!section.is_visible && <span className="text-[10px] uppercase text-amber-700">Hidden</span>}
                                    </div>
                                    <p className="mt-0.5 truncate text-xs text-[#7A8E82]">{section.type} · order {section.sort_order}</p>
                                </div>
                                <div className="flex items-center gap-1">
                                    <Button type="button" size="icon" variant="ghost" className="h-8 w-8" disabled={index === 0} onClick={() => move(index, -1)} aria-label="Move up">
                                        <ArrowUp className="h-4 w-4" />
                                    </Button>
                                    <Button type="button" size="icon" variant="ghost" className="h-8 w-8" disabled={index === sections.length - 1} onClick={() => move(index, 1)} aria-label="Move down">
                                        <ArrowDown className="h-4 w-4" />
                                    </Button>
                                    <Button type="button" size="icon" variant="ghost" className="h-8 w-8" onClick={() => router.post(section.toggle_url, {}, { preserveScroll: true })} aria-label={section.is_visible ? 'Hide' : 'Show'}>
                                        {section.is_visible ? <EyeOff className="h-4 w-4" /> : <Eye className="h-4 w-4" />}
                                    </Button>
                                    <Button type="button" size="icon" variant="ghost" className="h-8 w-8" onClick={() => openEdit(section)} aria-label="Edit">
                                        <Pencil className="h-4 w-4" />
                                    </Button>
                                    <Button type="button" size="icon" variant="ghost" className="h-8 w-8" onClick={() => router.post(section.duplicate_url, {}, { preserveScroll: true })} aria-label="Duplicate">
                                        <Copy className="h-4 w-4" />
                                    </Button>
                                    <Button
                                        type="button"
                                        size="icon"
                                        variant="ghost"
                                        className="h-8 w-8 text-rose-600"
                                        aria-label="Delete"
                                        onClick={() => {
                                            if (window.confirm('Remove this section from the page?')) {
                                                router.delete(section.delete_url, { preserveScroll: true });
                                            }
                                        }}
                                    >
                                        <Trash2 className="h-4 w-4" />
                                    </Button>
                                </div>
                            </div>
                        </AdminCard>
                    ))}

                    {sections.length > 0 && (
                        <Button type="button" variant="outline" className="w-full" onClick={() => setChooserOpen(true)}>
                            <Plus className="h-4 w-4" /> Add section
                        </Button>
                    )}
                </div>

                <div>
                    <AdminCard className="p-5">
                        <h3 className="font-serif text-lg font-bold text-[#0B3D2E]">Page builder</h3>
                        <p className="mt-2 text-sm leading-relaxed text-[#5B7065]">
                            Sections are stored in the database and rendered by approved, controlled components. Administrators can reorder, hide, duplicate and edit every section without changing code.
                        </p>
                        <ul className="mt-4 space-y-2 text-xs text-[#5B7065]">
                            <li className="rounded-lg bg-[#F3F7F4] px-3 py-2">Supported section types: {sectionTypes.length}</li>
                            <li className="rounded-lg bg-[#F3F7F4] px-3 py-2">Bilingual content: English and Kiswahili</li>
                            <li className="rounded-lg bg-[#F3F7F4] px-3 py-2">Draft, preview and publish workflow</li>
                            <li className="rounded-lg bg-[#F3F7F4] px-3 py-2">Audit logging on every change</li>
                        </ul>
                        <Link href="/admin/media" className="mt-4 inline-block text-sm font-semibold text-[#2F9E44] hover:underline">
                            Open media library
                        </Link>
                    </AdminCard>
                </div>
            </div>

            <Dialog open={chooserOpen} onOpenChange={setChooserOpen}>
                <DialogContent className="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Add a section</DialogTitle>
                        <DialogDescription>Choose an approved section type. Content stays editable from the CMS.</DialogDescription>
                    </DialogHeader>
                    <div className="grid max-h-[55vh] gap-3 overflow-y-auto sm:grid-cols-2">
                        {sectionTypes.map((type) => (
                            <button key={type.type} type="button" onClick={() => openCreate(type)} className="rounded-xl border border-[#e3e8e3] p-4 text-left transition hover:border-[#2F9E44] hover:bg-[#FAFCFA]">
                                <p className="font-semibold text-[#0B3D2E]">{type.label}</p>
                                <p className="mt-1 text-xs text-[#5B7065]">{type.description}</p>
                            </button>
                        ))}
                    </div>
                </DialogContent>
            </Dialog>

            <Dialog open={!!editing} onOpenChange={(open) => !open && setEditing(null)}>
                <DialogContent className="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>{editing?.mode === 'create' ? 'Add' : 'Edit'} {activeType?.label ?? 'section'}</DialogTitle>
                        <DialogDescription>Content supports English and Kiswahili. Presentation settings control background, spacing and alignment.</DialogDescription>
                    </DialogHeader>

                    {editing && (
                        <form onSubmit={saveSection} className="max-h-[65vh] space-y-4 overflow-y-auto pr-1">
                            <div>
                                <Label className="text-[#0B3D2E]">Internal section name</Label>
                                <Input value={name} onChange={(event) => setName(event.target.value)} className="mt-1" />
                            </div>

                            <div className="grid gap-4 md:grid-cols-2">
                                {(activeType?.fields ?? []).map((field) => (
                                    <EditorField
                                        key={field.key}
                                        field={field}
                                        value={content[field.key ?? ''] ?? blankValue(field)}
                                        onChange={(value) => setContent((current) => ({ ...current, [field.key ?? '']: value }))}
                                    />
                                ))}
                            </div>

                            <div className="rounded-xl border border-[#e3e8e3] bg-[#FAFBFA] p-4">
                                <p className="text-xs font-semibold uppercase tracking-wide text-[#7A8E82]">Presentation</p>
                                <div className="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                    <label className="text-xs text-[#5B7065]">
                                        Background
                                        <select value={settings.background} onChange={(event) => setSettings({ ...settings, background: event.target.value })} className="mt-1 h-9 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                            {['none', 'light', 'muted', 'dark', 'primary', 'accent'].map((option) => (
                                                <option key={option} value={option}>{option}</option>
                                            ))}
                                        </select>
                                    </label>
                                    <label className="text-xs text-[#5B7065]">
                                        Padding
                                        <select value={settings.padding} onChange={(event) => setSettings({ ...settings, padding: event.target.value })} className="mt-1 h-9 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                            {['sm', 'md', 'lg'].map((option) => (
                                                <option key={option} value={option}>{option}</option>
                                            ))}
                                        </select>
                                    </label>
                                    <label className="text-xs text-[#5B7065]">
                                        Alignment
                                        <select value={settings.alignment} onChange={(event) => setSettings({ ...settings, alignment: event.target.value })} className="mt-1 h-9 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                            {['left', 'center'].map((option) => (
                                                <option key={option} value={option}>{option}</option>
                                            ))}
                                        </select>
                                    </label>
                                    <label className="text-xs text-[#5B7065]">
                                        Container
                                        <select value={settings.container} onChange={(event) => setSettings({ ...settings, container: event.target.value })} className="mt-1 h-9 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                            {['normal', 'wide', 'full'].map((option) => (
                                                <option key={option} value={option}>{option}</option>
                                            ))}
                                        </select>
                                    </label>
                                </div>
                            </div>

                            <div className="flex justify-end gap-2 border-t border-[#eef2ef] pt-3">
                                <Button type="button" variant="ghost" onClick={() => setEditing(null)}>
                                    Cancel
                                </Button>
                                <Button type="submit" disabled={saving} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                                    {saving ? 'Saving…' : 'Save section'}
                                </Button>
                            </div>
                        </form>
                    )}
                </DialogContent>
            </Dialog>
        </AdminLayout>
    );
}
