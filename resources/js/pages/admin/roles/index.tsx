import { router } from '@inertiajs/react';
import { Lock, Save, ShieldCheck } from 'lucide-react';
import { useState } from 'react';

import { AdminCard, AdminPageHeader } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import AdminLayout from '@/layouts/admin-layout';

interface Role {
    id: number;
    name: string;
    label: string;
    users_count: number;
    permissions_count: number;
    permissions: string[];
    update_url: string;
    locked: boolean;
}

export default function RolesIndex({
    roles,
    modules,
    actions,
    canUpdate,
}: {
    roles: Role[];
    modules: Record<string, string>;
    actions: Record<string, string>;
    allPermissions: string[];
    canUpdate: boolean;
}) {
    const [selectedId, setSelectedId] = useState(roles[0]?.id ?? 0);
    const [draft, setDraft] = useState<Record<number, string[]>>({});
    const selected = roles.find((role) => role.id === selectedId) ?? roles[0];
    const permissions = selected ? draft[selected.id] ?? selected.permissions : [];

    function toggle(permission: string) {
        if (!selected || selected.locked) {
            return;
        }

        const next = permissions.includes(permission) ? permissions.filter((item) => item !== permission) : [...permissions, permission];
        setDraft({ ...draft, [selected.id]: next });
    }

    function save() {
        if (!selected) {
            return;
        }

        router.put(selected.update_url, { permissions }, { preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Users, Roles & Permissions"
                description="Role-based access control at module and action level. The Super Administrator always retains full access."
                actions={
                    <Button asChild variant="outline" size="sm">
                        <a href="/admin/users">Manage users</a>
                    </Button>
                }
            />

            <div className="grid gap-5 lg:grid-cols-4">
                <AdminCard className="p-3">
                    <p className="px-2 py-1 text-[11px] font-semibold uppercase tracking-wide text-[#7A8E82]">Roles</p>
                    <ul className="mt-1 space-y-1">
                        {roles.map((role) => (
                            <li key={role.id}>
                                <button
                                    type="button"
                                    onClick={() => setSelectedId(role.id)}
                                    className={`w-full rounded-lg px-3 py-2.5 text-left text-sm transition ${selected?.id === role.id ? 'bg-[#0B3D2E] text-white' : 'text-[#3E5549] hover:bg-[#F3F7F4]'}`}
                                >
                                    <span className="flex items-center justify-between gap-2">
                                        <span className="font-medium">{role.label}</span>
                                        {role.locked && <Lock className="h-3.5 w-3.5 opacity-70" />}
                                    </span>
                                    <span className={`text-[11px] ${selected?.id === role.id ? 'text-white/60' : 'text-[#7A8E82]'}`}>
                                        {role.users_count} users · {role.permissions_count} permissions
                                    </span>
                                </button>
                            </li>
                        ))}
                    </ul>
                </AdminCard>

                <AdminCard className="p-5 lg:col-span-3">
                    {selected && (
                        <>
                            <div className="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 className="flex items-center gap-2 font-serif text-lg font-bold text-[#0B3D2E]">
                                        <ShieldCheck className="h-5 w-5 text-[#2F9E44]" /> {selected.label}
                                    </h2>
                                    <p className="text-xs text-[#7A8E82]">Role key: {selected.name}</p>
                                </div>
                                {canUpdate && !selected.locked && (
                                    <Button type="button" size="sm" className="bg-[#2F9E44] hover:bg-[#268a3a]" onClick={save}>
                                        <Save className="h-4 w-4" /> Save permissions
                                    </Button>
                                )}
                            </div>

                            {selected.locked && (
                                <p className="mt-3 rounded-lg bg-[#F3F7F4] px-3 py-2 text-xs text-[#5B7065]">
                                    The Super Administrator role cannot be restricted. All permissions are granted by design.
                                </p>
                            )}

                            <div className="mt-5 overflow-x-auto">
                                <table className="w-full min-w-[760px] border-separate border-spacing-0 text-sm">
                                    <thead>
                                        <tr>
                                            <th className="sticky left-0 bg-white px-3 py-2 text-left text-[11px] uppercase tracking-wide text-[#7A8E82]">Module</th>
                                            {Object.entries(actions).map(([action, label]) => (
                                                <th key={action} className="px-2 py-2 text-center text-[10px] uppercase tracking-wide text-[#7A8E82]">{label}</th>
                                            ))}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {Object.entries(modules).map(([module, label]) => (
                                            <tr key={module} className="border-t border-[#f0f3f0]">
                                                <td className="sticky left-0 bg-white px-3 py-2 font-medium text-[#0B3D2E]">{label}</td>
                                                {Object.keys(actions).map((action) => {
                                                    const permission = `${module}.${action}`;
                                                    const checked = selected.locked || permissions.includes(permission);

                                                    return (
                                                        <td key={permission} className="px-2 py-2 text-center">
                                                            <input
                                                                type="checkbox"
                                                                checked={checked}
                                                                disabled={selected.locked || !canUpdate}
                                                                onChange={() => toggle(permission)}
                                                                className="h-4 w-4 accent-[#2F9E44] disabled:opacity-50"
                                                                aria-label={`${label} ${actions[action]}`}
                                                            />
                                                        </td>
                                                    );
                                                })}
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </>
                    )}
                </AdminCard>
            </div>
        </AdminLayout>
    );
}
