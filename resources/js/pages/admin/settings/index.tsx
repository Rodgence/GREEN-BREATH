import { router } from '@inertiajs/react';
import { Save } from 'lucide-react';
import { useState } from 'react';

import MediaPicker from '@/components/admin/media-picker';
import { AdminCard, AdminPageHeader } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';

interface SettingField {
    key: string;
    label: string;
    type: string;
    group: string;
}

interface Group {
    label: string;
    fields: SettingField[];
}

export default function SettingsIndex({
    groups,
    values,
    updateUrl,
    canUpdate,
}: {
    groups: Record<string, Group>;
    values: Record<string, Record<string, unknown>>;
    updateUrl: string;
    canUpdate: boolean;
}) {
    const flatten: Record<string, any> = {};
    Object.values(values).forEach((group) => {
        Object.entries(group).forEach(([key, value]) => {
            flatten[key] = value;
        });
    });

    const [data, setData] = useState<Record<string, any>>(flatten);
    const [saving, setSaving] = useState(false);

    function save() {
        setSaving(true);
        router.put(updateUrl, data, { preserveScroll: true, onFinish: () => setSaving(false) });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Website Settings"
                description="Organisation identity, contact details, social links, SEO defaults and site configuration. Gateway credentials and cryptographic secrets remain in protected environment configuration."
                actions={
                    canUpdate ? (
                        <Button type="button" size="sm" disabled={saving} className="bg-[#2F9E44] hover:bg-[#268a3a]" onClick={save}>
                            <Save className="h-4 w-4" /> {saving ? 'Saving…' : 'Save settings'}
                        </Button>
                    ) : null
                }
            />

            <div className="space-y-5">
                {Object.entries(groups).map(([groupKey, group]) => (
                    <AdminCard key={groupKey} className="p-5">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">{group.label}</h2>
                        <div className="mt-4 grid gap-4 md:grid-cols-2">
                            {group.fields.map((field) => (
                                <div key={field.key} className={field.type === 'textarea' || field.type === 'media' ? 'md:col-span-2' : ''}>
                                    <Label className="text-[#0B3D2E]">{field.label}</Label>
                                    {field.type === 'checkbox' ? (
                                        <label className="mt-1 flex items-center gap-2 rounded-lg border border-[#e3e8e3] px-3 py-2 text-sm text-[#3E5549]">
                                            <input
                                                type="checkbox"
                                                checked={!!data[field.key]}
                                                disabled={!canUpdate}
                                                onChange={(event) => setData({ ...data, [field.key]: event.target.checked })}
                                                className="h-4 w-4 accent-[#2F9E44]"
                                            />
                                            Enabled
                                        </label>
                                    ) : field.type === 'textarea' ? (
                                        <textarea
                                            rows={3}
                                            value={data[field.key] ?? ''}
                                            disabled={!canUpdate}
                                            onChange={(event) => setData({ ...data, [field.key]: event.target.value })}
                                            className="mt-1 w-full rounded-lg border border-[#d8e2da] px-3 py-2 text-sm"
                                        />
                                    ) : field.type === 'media' ? (
                                        <div className="mt-1">
                                            <MediaPicker value={data[field.key] ?? ''} onChange={(value) => setData({ ...data, [field.key]: value })} />
                                        </div>
                                    ) : (
                                        <Input
                                            type={field.type === 'email' ? 'email' : field.type === 'url' ? 'url' : 'text'}
                                            value={data[field.key] ?? ''}
                                            disabled={!canUpdate}
                                            onChange={(event) => setData({ ...data, [field.key]: event.target.value })}
                                            className="mt-1"
                                        />
                                    )}
                                    <p className="mt-1 text-[10px] text-[#9AA8A0]">{field.key}</p>
                                </div>
                            ))}
                        </div>
                    </AdminCard>
                ))}
            </div>
        </AdminLayout>
    );
}
