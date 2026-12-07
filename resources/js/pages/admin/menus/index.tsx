import { router } from '@inertiajs/react';
import { ArrowDown, ArrowUp, Link2, Pencil, Plus, Trash2 } from 'lucide-react';
import { useState, type FormEvent } from 'react';

import { AdminCard, AdminPageHeader } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';

interface Item {
    id: number;
    label: Record<string, string>;
    label_text: string;
    url: string | null;
    route: string | null;
    href: string;
    target: string;
    parent_id: number | null;
    sort_order: number;
    is_visible: boolean;
    update_url: string;
    delete_url: string;
    children: Item[];
}

interface Menu {
    id: number;
    key: string;
    name: string;
    items: Item[];
    update_url: string;
    items_url: string;
}

type Draft = {
    mode: 'create' | 'edit';
    menu: Menu;
    parentId: number | null;
    item?: Item;
    label: { en: string; sw: string };
    route: string;
    url: string;
    target: string;
    is_visible: boolean;
};

export default function MenusIndex({
    menus,
    linkOptions,
    canUpdate,
}: {
    menus: Menu[];
    linkOptions: { value: string; label: string }[];
    canUpdate: boolean;
}) {
    const [activeId, setActiveId] = useState(menus[0]?.id ?? 0);
    const [draft, setDraft] = useState<Draft | null>(null);
    const [saving, setSaving] = useState(false);
    const active = menus.find((menu) => menu.id === activeId) ?? menus[0];

    function openCreate(menu: Menu, parentId: number | null = null) {
        setDraft({ mode: 'create', menu, parentId, label: { en: '', sw: '' }, route: '', url: '', target: '_self', is_visible: true });
    }

    function openEdit(menu: Menu, item: Item) {
        setDraft({
            mode: 'edit',
            menu,
            item,
            parentId: item.parent_id,
            label: { en: item.label?.en ?? '', sw: item.label?.sw ?? '' },
            route: item.route ?? '',
            url: item.url ?? '',
            target: item.target ?? '_self',
            is_visible: item.is_visible,
        });
    }

    function applyPreset(value: string) {
        if (!draft) {
            return;
        }

        if (value.startsWith('route:')) {
            setDraft({ ...draft, route: value.replace('route:', ''), url: '' });
        } else if (value.startsWith('page:')) {
            setDraft({ ...draft, route: '', url: `/p/${value.replace('page:', '')}` });
        }
    }

    function save(event: FormEvent) {
        event.preventDefault();
        if (!draft) {
            return;
        }

        const payload = {
            label: draft.label,
            route: draft.route || null,
            url: draft.url || null,
            parent_id: draft.parentId,
            target: draft.target,
            is_visible: draft.is_visible,
        };

        setSaving(true);
        const options = { preserveScroll: true, onSuccess: () => setDraft(null), onFinish: () => setSaving(false) };

        if (draft.mode === 'create') {
            router.post(draft.menu.items_url, payload, options);
        } else if (draft.item) {
            router.put(draft.item.update_url, payload, options);
        }
    }

    function move(menu: Menu, index: number, direction: -1 | 1) {
        const target = index + direction;
        if (!menu || target < 0 || target >= menu.items.length) {
            return;
        }

        const ids = menu.items.map((item) => item.id);
        [ids[index], ids[target]] = [ids[target], ids[index]];
        router.post(`/admin/menus/${menu.id}/reorder`, { ids }, { preserveScroll: true });
    }

    function renderItem(menu: Menu, item: Item, index: number, depth = 0) {
        return (
            <div key={item.id} className={depth > 0 ? 'ml-6 border-l border-[#eef2ef] pl-4' : ''}>
                <div className="flex flex-wrap items-center gap-2 border-b border-[#f3f6f3] py-2.5">
                    {depth === 0 && (
                        <>
                            <Button type="button" size="icon" variant="ghost" className="h-7 w-7" disabled={index === 0} onClick={() => move(menu, index, -1)} aria-label="Move up">
                                <ArrowUp className="h-3.5 w-3.5" />
                            </Button>
                            <Button type="button" size="icon" variant="ghost" className="h-7 w-7" disabled={index === menu.items.length - 1} onClick={() => move(menu, index, 1)} aria-label="Move down">
                                <ArrowDown className="h-3.5 w-3.5" />
                            </Button>
                        </>
                    )}
                    <span className="min-w-0 flex-1">
                        <span className="font-medium text-[#0B3D2E]">{item.label_text}</span>
                        <span className="ml-2 truncate font-mono text-[11px] text-[#7A8E82]">{item.route ? `route:${item.route}` : item.url ?? '—'}</span>
                        {!item.is_visible && <span className="ml-2 text-[10px] uppercase text-amber-700">Hidden</span>}
                    </span>
                    {canUpdate && (
                        <div className="flex items-center gap-1">
                            {depth === 0 && (
                                <Button type="button" size="sm" variant="ghost" className="h-7 px-2 text-xs" onClick={() => openCreate(menu, item.id)}>
                                    <Plus className="h-3.5 w-3.5" /> Sub-item
                                </Button>
                            )}
                            <Button type="button" size="icon" variant="ghost" className="h-7 w-7" onClick={() => openEdit(menu, item)} aria-label="Edit item">
                                <Pencil className="h-3.5 w-3.5" />
                            </Button>
                            <Button
                                type="button"
                                size="icon"
                                variant="ghost"
                                className="h-7 w-7 text-rose-600"
                                aria-label="Delete item"
                                onClick={() => {
                                    if (window.confirm('Remove this menu item?')) {
                                        router.delete(item.delete_url, { preserveScroll: true });
                                    }
                                }}
                            >
                                <Trash2 className="h-3.5 w-3.5" />
                            </Button>
                        </div>
                    )}
                </div>
                {item.children.map((child, childIndex) => renderItem(menu, child, childIndex, depth + 1))}
            </div>
        );
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Menus & Navigation"
                description="Control main navigation, dropdowns, footer menus and legal links with independent English and Kiswahili labels."
                actions={
                    canUpdate && active ? (
                        <Button type="button" size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]" onClick={() => openCreate(active)}>
                            <Plus className="h-4 w-4" /> Add item
                        </Button>
                    ) : null
                }
            />

            <div className="mb-4 flex flex-wrap gap-2">
                {menus.map((menu) => (
                    <button
                        key={menu.id}
                        type="button"
                        onClick={() => setActiveId(menu.id)}
                        className={`rounded-full border px-4 py-1.5 text-sm font-medium ${active?.id === menu.id ? 'border-[#0B3D2E] bg-[#0B3D2E] text-white' : 'border-[#d8e2da] bg-white text-[#0B3D2E]'}`}
                    >
                        {menu.name}
                        <span className="ml-2 text-[10px] opacity-70">{menu.key}</span>
                    </button>
                ))}
            </div>

            {active && (
                <AdminCard className="p-5">
                    <div className="flex items-center gap-2">
                        <Link2 className="h-4 w-4 text-[#2F9E44]" />
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">{active.name}</h2>
                        <span className="text-xs text-[#7A8E82]">{active.items.length} top-level items</span>
                    </div>
                    <div className="mt-3">
                        {active.items.map((item, index) => renderItem(active, item, index))}
                        {active.items.length === 0 && <p className="py-8 text-center text-sm text-[#7A8E82]">No items in this menu yet.</p>}
                    </div>
                </AdminCard>
            )}

            <Dialog open={!!draft} onOpenChange={(open) => !open && setDraft(null)}>
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>{draft?.mode === 'create' ? 'Add menu item' : 'Edit menu item'}</DialogTitle>
                        <DialogDescription>Use a named route or enter a URL. Labels are stored separately for each language.</DialogDescription>
                    </DialogHeader>

                    {draft && (
                        <form onSubmit={save} className="space-y-4">
                            <div className="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <Label className="text-[#0B3D2E]">English label *</Label>
                                    <Input value={draft.label.en} onChange={(event) => setDraft({ ...draft, label: { ...draft.label, en: event.target.value } })} required className="mt-1" />
                                </div>
                                <div>
                                    <Label className="text-[#0B3D2E]">Kiswahili label</Label>
                                    <Input value={draft.label.sw} onChange={(event) => setDraft({ ...draft, label: { ...draft.label, sw: event.target.value } })} className="mt-1" />
                                </div>
                            </div>

                            <div>
                                <Label className="text-[#0B3D2E]">Preset link</Label>
                                <select onChange={(event) => applyPreset(event.target.value)} defaultValue="" className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm">
                                    <option value="">Choose a page or route…</option>
                                    {linkOptions.map((option) => (
                                        <option key={option.value} value={option.value}>
                                            {option.label}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <Label className="text-[#0B3D2E]">Named route</Label>
                                    <Input value={draft.route} onChange={(event) => setDraft({ ...draft, route: event.target.value, url: '' })} placeholder="e.g. projects.index" className="mt-1" />
                                </div>
                                <div>
                                    <Label className="text-[#0B3D2E]">Or URL</Label>
                                    <Input value={draft.url} onChange={(event) => setDraft({ ...draft, url: event.target.value, route: '' })} placeholder="/p/about or https://…" className="mt-1" />
                                </div>
                            </div>

                            <div className="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <Label className="text-[#0B3D2E]">Parent item</Label>
                                    <select
                                        value={draft.parentId ?? ''}
                                        onChange={(event) => setDraft({ ...draft, parentId: event.target.value ? Number(event.target.value) : null })}
                                        className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm"
                                    >
                                        <option value="">Top level</option>
                                        {draft.menu.items
                                            .filter((item) => item.id !== draft.item?.id)
                                            .map((item) => (
                                                <option key={item.id} value={item.id}>
                                                    {item.label_text}
                                                </option>
                                            ))}
                                    </select>
                                </div>
                                <div>
                                    <Label className="text-[#0B3D2E]">Open in</Label>
                                    <select value={draft.target} onChange={(event) => setDraft({ ...draft, target: event.target.value })} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-3 text-sm">
                                        <option value="_self">Same tab</option>
                                        <option value="_blank">New tab</option>
                                    </select>
                                </div>
                            </div>

                            <label className="flex items-center gap-2 text-sm text-[#3E5549]">
                                <input type="checkbox" checked={draft.is_visible} onChange={(event) => setDraft({ ...draft, is_visible: event.target.checked })} className="h-4 w-4 accent-[#2F9E44]" />
                                Visible in navigation
                            </label>

                            <div className="flex justify-end gap-2 border-t border-[#eef2ef] pt-3">
                                <Button type="button" variant="ghost" onClick={() => setDraft(null)}>Cancel</Button>
                                <Button type="submit" disabled={saving} className="bg-[#2F9E44] hover:bg-[#268a3a]">{saving ? 'Saving…' : 'Save item'}</Button>
                            </div>
                        </form>
                    )}
                </DialogContent>
            </Dialog>
        </AdminLayout>
    );
}
