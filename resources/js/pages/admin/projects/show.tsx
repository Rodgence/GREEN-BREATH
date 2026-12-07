import { Link, router, useForm } from '@inertiajs/react';
import { BadgeCheck, CalendarDays, MapPin, Plus, Target, Trash2 } from 'lucide-react';
import { type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';
import { formatNumber, humanize } from '@/lib/format';

interface Project {
    id: number;
    code: string;
    title: string;
    slug: string;
    status: string;
    programme: string | null;
    location: string | null;
    beneficiaries: number;
    budget: string | number | null;
    start_date: string | null;
    end_date: string | null;
    edit_url: string;
    view_url: string;
}

export default function ProjectManage({
    project,
    milestones,
    updates,
    indicators,
}: {
    project: Project;
    milestones: { id: number; title: string; description: string; due_date: string | null; status: string; completed_at: string | null }[];
    updates: { id: number; title: string; body: string; published_at: string | null; image: string | null }[];
    indicators: { id: number; name: string; unit: string | null; target_value: string | number | null; achieved_value: string | number | null; is_verified: boolean; verified_at: string | null }[];
}) {
    const milestoneForm = useForm({
        title: { en: '', sw: '' },
        description: { en: '', sw: '' },
        due_date: '',
        status: 'pending',
        completed_at: '',
    });

    const updateForm = useForm({ title: { en: '', sw: '' }, body: { en: '', sw: '' }, image: '', published_at: '' });

    const indicatorForm = useForm({ name: { en: '', sw: '' }, unit: '', target_value: '', achieved_value: '' });

    function addMilestone(event: FormEvent) {
        event.preventDefault();
        milestoneForm.post(`/admin/projects/${project.id}/milestones`, { preserveScroll: true, onSuccess: () => milestoneForm.reset() });
    }

    function addUpdate(event: FormEvent) {
        event.preventDefault();
        updateForm.post(`/admin/projects/${project.id}/updates`, { preserveScroll: true, onSuccess: () => updateForm.reset() });
    }

    function addIndicator(event: FormEvent) {
        event.preventDefault();
        indicatorForm.post(`/admin/projects/${project.id}/indicators`, { preserveScroll: true, onSuccess: () => indicatorForm.reset() });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title={project.title}
                description={`${project.code} · ${project.programme ?? 'No programme'} · ${project.location ?? 'No location'}`}
                actions={
                    <>
                        <StatusBadge status={project.status} />
                        <Button asChild variant="outline" size="sm">
                            <Link href={project.edit_url}>Edit project</Link>
                        </Button>
                        <Button asChild variant="outline" size="sm">
                            <a href={project.view_url} target="_blank" rel="noreferrer">
                                View public page
                            </a>
                        </Button>
                    </>
                }
            />

            <div className="grid gap-4 sm:grid-cols-4">
                {[
                    { label: 'Beneficiaries', value: formatNumber(project.beneficiaries) },
                    { label: 'Start date', value: project.start_date ?? '—' },
                    { label: 'End date', value: project.end_date ?? '—' },
                    { label: 'Budget', value: project.budget ? `${Number(project.budget).toLocaleString()} TZS` : '—' },
                ].map((item) => (
                    <AdminCard key={item.label} className="p-4">
                        <p className="text-[11px] uppercase tracking-wide text-[#7A8E82]">{item.label}</p>
                        <p className="mt-1 font-semibold text-[#0B3D2E]">{item.value}</p>
                    </AdminCard>
                ))}
            </div>

            <div className="mt-5 grid gap-5 xl:grid-cols-2">
                <AdminCard className="p-5">
                    <div className="flex items-center gap-2">
                        <CalendarDays className="h-4 w-4 text-[#2F9E44]" />
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Milestones</h2>
                    </div>
                    <ul className="mt-4 space-y-2">
                        {milestones.map((milestone) => (
                            <li key={milestone.id} className="flex items-start justify-between gap-3 rounded-lg border border-[#eef2ef] p-3">
                                <div>
                                    <p className="text-sm font-medium text-[#0B3D2E]">{milestone.title}</p>
                                    <p className="text-[11px] text-[#7A8E82]">
                                        {milestone.due_date ?? 'No due date'} · <StatusBadge status={milestone.status} />
                                    </p>
                                </div>
                                <Button type="button" size="icon" variant="ghost" className="h-7 w-7 text-rose-600" onClick={() => router.delete(`/admin/projects/${project.id}/milestones/${milestone.id}`, { preserveScroll: true })} aria-label="Delete milestone">
                                    <Trash2 className="h-3.5 w-3.5" />
                                </Button>
                            </li>
                        ))}
                        {milestones.length === 0 && <li className="text-sm text-[#7A8E82]">No milestones yet.</li>}
                    </ul>

                    <form onSubmit={addMilestone} className="mt-5 space-y-3 border-t border-[#eef2ef] pt-4">
                        <div className="grid gap-2 sm:grid-cols-2">
                            <Input placeholder="Milestone (English)" value={milestoneForm.data.title.en} onChange={(event) => milestoneForm.setData('title', { ...milestoneForm.data.title, en: event.target.value })} required />
                            <Input placeholder="Hatua (Kiswahili)" value={milestoneForm.data.title.sw} onChange={(event) => milestoneForm.setData('title', { ...milestoneForm.data.title, sw: event.target.value })} />
                        </div>
                        <div className="grid gap-2 sm:grid-cols-3">
                            <Input type="date" value={milestoneForm.data.due_date} onChange={(event) => milestoneForm.setData('due_date', event.target.value)} aria-label="Due date" />
                            <select value={milestoneForm.data.status} onChange={(event) => milestoneForm.setData('status', event.target.value)} className="h-10 rounded-lg border border-[#d8e2da] bg-white px-2 text-sm" aria-label="Status">
                                {['pending', 'in_progress', 'completed', 'delayed'].map((status) => (
                                    <option key={status} value={status}>{humanize(status)}</option>
                                ))}
                            </select>
                            <Button type="submit" size="sm" disabled={milestoneForm.processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                                <Plus className="h-4 w-4" /> Add
                            </Button>
                        </div>
                        {((milestoneForm.errors as Record<string, string | undefined>)['title.en']) && <p className="text-xs text-rose-600">{String((milestoneForm.errors as Record<string, string | undefined>)['title.en'])}</p>}
                    </form>
                </AdminCard>

                <AdminCard className="p-5">
                    <div className="flex items-center gap-2">
                        <Target className="h-4 w-4 text-[#2F9E44]" />
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Impact indicators</h2>
                    </div>
                    <ul className="mt-4 space-y-2">
                        {indicators.map((indicator) => (
                            <li key={indicator.id} className="flex items-start justify-between gap-3 rounded-lg border border-[#eef2ef] p-3">
                                <div>
                                    <p className="text-sm font-medium text-[#0B3D2E]">{indicator.name}</p>
                                    <p className="text-[11px] text-[#7A8E82]">
                                        {Number(indicator.achieved_value ?? 0).toLocaleString()} {indicator.unit} of {indicator.target_value ? Number(indicator.target_value).toLocaleString() : '—'}
                                        {indicator.is_verified ? ' · Verified' : ' · Pending verification'}
                                    </p>
                                </div>
                                <div className="flex items-center gap-1">
                                    <Button type="button" size="icon" variant="ghost" className="h-7 w-7" onClick={() => router.post(`/admin/projects/${project.id}/indicators/${indicator.id}/verify`, {}, { preserveScroll: true })} aria-label="Toggle verification">
                                        <BadgeCheck className={`h-4 w-4 ${indicator.is_verified ? 'text-[#2F9E44]' : 'text-[#B4C0B8]'}`} />
                                    </Button>
                                    <Button type="button" size="icon" variant="ghost" className="h-7 w-7 text-rose-600" onClick={() => router.delete(`/admin/projects/${project.id}/indicators/${indicator.id}`, { preserveScroll: true })} aria-label="Delete indicator">
                                        <Trash2 className="h-3.5 w-3.5" />
                                    </Button>
                                </div>
                            </li>
                        ))}
                        {indicators.length === 0 && <li className="text-sm text-[#7A8E82]">No indicators yet.</li>}
                    </ul>

                    <form onSubmit={addIndicator} className="mt-5 space-y-3 border-t border-[#eef2ef] pt-4">
                        <div className="grid gap-2 sm:grid-cols-2">
                            <Input placeholder="Indicator (English)" value={indicatorForm.data.name.en} onChange={(event) => indicatorForm.setData('name', { ...indicatorForm.data.name, en: event.target.value })} required />
                            <Input placeholder="Kiashiria (Kiswahili)" value={indicatorForm.data.name.sw} onChange={(event) => indicatorForm.setData('name', { ...indicatorForm.data.name, sw: event.target.value })} />
                        </div>
                        <div className="grid gap-2 sm:grid-cols-4">
                            <Input placeholder="Unit" value={indicatorForm.data.unit} onChange={(event) => indicatorForm.setData('unit', event.target.value)} />
                            <Input type="number" placeholder="Target" value={indicatorForm.data.target_value} onChange={(event) => indicatorForm.setData('target_value', event.target.value)} />
                            <Input type="number" placeholder="Achieved" value={indicatorForm.data.achieved_value} onChange={(event) => indicatorForm.setData('achieved_value', event.target.value)} />
                            <Button type="submit" size="sm" disabled={indicatorForm.processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                                <Plus className="h-4 w-4" /> Add
                            </Button>
                        </div>
                    </form>
                </AdminCard>
            </div>

            <AdminCard className="mt-5 p-5">
                <div className="flex items-center gap-2">
                    <MapPin className="h-4 w-4 text-[#2F9E44]" />
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Progress updates</h2>
                </div>
                <div className="mt-4 space-y-2">
                    {updates.map((update) => (
                        <div key={update.id} className="flex items-start justify-between gap-3 rounded-lg border border-[#eef2ef] p-3">
                            <div>
                                <p className="text-sm font-medium text-[#0B3D2E]">{update.title}</p>
                                <p className="text-[11px] text-[#7A8E82]">{update.published_at}</p>
                                <div className="prose-site mt-1 line-clamp-2 text-xs text-[#5B7065]" dangerouslySetInnerHTML={{ __html: update.body }} />
                            </div>
                            <Button type="button" size="icon" variant="ghost" className="h-7 w-7 text-rose-600" onClick={() => router.delete(`/admin/projects/${project.id}/updates/${update.id}`, { preserveScroll: true })} aria-label="Delete update">
                                <Trash2 className="h-3.5 w-3.5" />
                            </Button>
                        </div>
                    ))}
                    {updates.length === 0 && <p className="text-sm text-[#7A8E82]">No updates published yet.</p>}
                </div>

                <form onSubmit={addUpdate} className="mt-5 space-y-3 border-t border-[#eef2ef] pt-4">
                    <div className="grid gap-2 sm:grid-cols-2">
                        <div>
                            <Label className="text-[#0B3D2E]">Title (English)</Label>
                            <Input value={updateForm.data.title.en} onChange={(event) => updateForm.setData('title', { ...updateForm.data.title, en: event.target.value })} required className="mt-1" />
                        </div>
                        <div>
                            <Label className="text-[#0B3D2E]">Title (Kiswahili)</Label>
                            <Input value={updateForm.data.title.sw} onChange={(event) => updateForm.setData('title', { ...updateForm.data.title, sw: event.target.value })} className="mt-1" />
                        </div>
                    </div>
                    <div className="grid gap-2 sm:grid-cols-2">
                        <textarea rows={3} placeholder="Update body (HTML supported)" value={updateForm.data.body.en} onChange={(event) => updateForm.setData('body', { ...updateForm.data.body, en: event.target.value })} className="rounded-lg border border-[#d8e2da] px-3 py-2 font-mono text-xs" />
                        <textarea rows={3} placeholder="Maudhui (Kiswahili)" value={updateForm.data.body.sw} onChange={(event) => updateForm.setData('body', { ...updateForm.data.body, sw: event.target.value })} className="rounded-lg border border-[#d8e2da] px-3 py-2 font-mono text-xs" />
                    </div>
                    <div className="grid gap-2 sm:grid-cols-3">
                        <Input placeholder="Image URL" value={updateForm.data.image} onChange={(event) => updateForm.setData('image', event.target.value)} />
                        <Input type="datetime-local" value={updateForm.data.published_at} onChange={(event) => updateForm.setData('published_at', event.target.value)} aria-label="Publish date" />
                        <Button type="submit" size="sm" disabled={updateForm.processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                            <Plus className="h-4 w-4" /> Publish update
                        </Button>
                    </div>
                </form>
            </AdminCard>
        </AdminLayout>
    );
}
