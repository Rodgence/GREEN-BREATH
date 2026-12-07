import { router, useForm } from '@inertiajs/react';
import { CheckCircle2, Mail, MapPin, Phone, XCircle } from 'lucide-react';
import { type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';
import { humanize } from '@/lib/format';

interface Volunteer {
    id: number;
    name: string;
    email: string;
    phone: string;
    location: string | null;
    skills: string[];
    availability: string | null;
    preferred_activities: string[];
    consent: boolean;
    status: string;
    notes: string | null;
    reviewed_by: string | null;
    reviewed_at: string | null;
    created_at: string;
}

export default function VolunteerShow({
    volunteer,
    assignments,
    projects,
}: {
    volunteer: Volunteer;
    assignments: { id: number; project: string | null; role: string | null; start_date: string | null; end_date: string | null; status: string }[];
    projects: { value: number; label: string }[];
}) {
    const statusForm = useForm({ status: volunteer.status, notes: volunteer.notes ?? '' });
    const assignForm = useForm({ project_id: projects[0]?.value ?? '', role: '', start_date: '', end_date: '' });

    function saveStatus(event: FormEvent) {
        event.preventDefault();
        statusForm.post(`/admin/volunteers/${volunteer.id}/status`, { preserveScroll: true });
    }

    function assign(event: FormEvent) {
        event.preventDefault();
        assignForm.post(`/admin/volunteers/${volunteer.id}/assign`, { preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title={volunteer.name}
                description={`Applied ${volunteer.created_at} · ${volunteer.location ?? 'Location not provided'}`}
                actions={
                    <>
                        <StatusBadge status={volunteer.status} />
                        <Button asChild variant="outline" size="sm">
                            <a href={`mailto:${volunteer.email}`}>
                                <Mail className="h-4 w-4" /> Email volunteer
                            </a>
                        </Button>
                        <Button type="button" variant="outline" size="sm" onClick={() => router.get('/admin/volunteers')}>
                            Back
                        </Button>
                    </>
                }
            />

            <div className="grid gap-5 lg:grid-cols-3">
                <AdminCard className="p-5">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Application</h2>
                    <div className="mt-4 space-y-3 text-sm">
                        <p className="flex items-center gap-2 text-[#3E5549]"><Mail className="h-4 w-4 text-[#2F9E44]" /> {volunteer.email}</p>
                        <p className="flex items-center gap-2 text-[#3E5549]"><Phone className="h-4 w-4 text-[#2F9E44]" /> {volunteer.phone}</p>
                        <p className="flex items-center gap-2 text-[#3E5549]"><MapPin className="h-4 w-4 text-[#2F9E44]" /> {volunteer.location ?? '—'}</p>
                        <div>
                            <p className="text-xs uppercase tracking-wide text-[#7A8E82]">Availability</p>
                            <p className="mt-1 text-[#3E5549]">{volunteer.availability ?? '—'}</p>
                        </div>
                        <div>
                            <p className="text-xs uppercase tracking-wide text-[#7A8E82]">Skills</p>
                            <div className="mt-1 flex flex-wrap gap-1">
                                {volunteer.skills.length ? volunteer.skills.map((skill) => (
                                    <span key={skill} className="rounded-full bg-[#F3F7F4] px-2 py-0.5 text-xs text-[#0B3D2E]">{skill}</span>
                                )) : <span className="text-xs text-[#7A8E82]">None listed</span>}
                            </div>
                        </div>
                        <div>
                            <p className="text-xs uppercase tracking-wide text-[#7A8E82]">Preferred activities</p>
                            <div className="mt-1 flex flex-wrap gap-1">
                                {volunteer.preferred_activities.length ? volunteer.preferred_activities.map((activity) => (
                                    <span key={activity} className="rounded-full bg-[#E7F5E9] px-2 py-0.5 text-xs text-[#0B3D2E]">{activity}</span>
                                )) : <span className="text-xs text-[#7A8E82]">None listed</span>}
                            </div>
                        </div>
                        <div>
                            <p className="text-xs uppercase tracking-wide text-[#7A8E82]">Consent</p>
                            <p className="mt-1 text-[#3E5549]">{volunteer.consent ? 'Consent recorded' : 'Consent not recorded'}</p>
                        </div>
                        {volunteer.reviewed_by && <p className="text-xs text-[#7A8E82]">Reviewed by {volunteer.reviewed_by} on {volunteer.reviewed_at}</p>}
                    </div>
                </AdminCard>

                <div className="space-y-5 lg:col-span-2">
                    <AdminCard className="p-5">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Review application</h2>
                        <form onSubmit={saveStatus} className="mt-4 grid gap-3 sm:grid-cols-3">
                            <div>
                                <Label className="text-[#0B3D2E]">Status</Label>
                                <select value={statusForm.data.status} onChange={(event) => statusForm.setData('status', event.target.value)} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                    {['pending', 'approved', 'declined', 'active', 'inactive'].map((status) => (
                                        <option key={status} value={status}>{humanize(status)}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="sm:col-span-2">
                                <Label className="text-[#0B3D2E]">Internal notes</Label>
                                <textarea rows={2} value={statusForm.data.notes} onChange={(event) => statusForm.setData('notes', event.target.value)} className="mt-1 w-full rounded-lg border border-[#d8e2da] px-3 py-2 text-sm" />
                            </div>
                            <div className="flex gap-2 sm:col-span-3">
                                <Button type="submit" size="sm" disabled={statusForm.processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                                    <CheckCircle2 className="h-4 w-4" /> Save review
                                </Button>
                                <Button
                                    type="button"
                                    size="sm"
                                    variant="outline"
                                    onClick={() => {
                                        statusForm.setData('status', 'approved');
                                        statusForm.post(`/admin/volunteers/${volunteer.id}/status`, { preserveScroll: true });
                                    }}
                                >
                                    Approve
                                </Button>
                                <Button
                                    type="button"
                                    size="sm"
                                    variant="outline"
                                    className="text-rose-600"
                                    onClick={() => {
                                        statusForm.setData('status', 'declined');
                                        statusForm.post(`/admin/volunteers/${volunteer.id}/status`, { preserveScroll: true });
                                    }}
                                >
                                    <XCircle className="h-4 w-4" /> Decline
                                </Button>
                            </div>
                        </form>
                    </AdminCard>

                    <AdminCard className="p-5">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Project assignments</h2>
                        <ul className="mt-3 space-y-2 text-sm">
                            {assignments.map((assignment) => (
                                <li key={assignment.id} className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-[#eef2ef] p-3">
                                    <div>
                                        <p className="font-medium text-[#0B3D2E]">{assignment.project ?? 'Unassigned project'}</p>
                                        <p className="text-xs text-[#7A8E82]">{assignment.role ?? 'Volunteer'} · {assignment.start_date ?? 'No start date'} to {assignment.end_date ?? 'ongoing'}</p>
                                    </div>
                                    <StatusBadge status={assignment.status} />
                                </li>
                            ))}
                            {assignments.length === 0 && <li className="text-sm text-[#7A8E82]">No project assignments yet.</li>}
                        </ul>

                        <form onSubmit={assign} className="mt-4 grid gap-3 border-t border-[#eef2ef] pt-4 sm:grid-cols-4">
                            <div className="sm:col-span-2">
                                <Label className="text-[#0B3D2E]">Project</Label>
                                <select value={assignForm.data.project_id} onChange={(event) => assignForm.setData('project_id', Number(event.target.value))} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                    {projects.map((project) => (
                                        <option key={project.value} value={project.value}>{project.label}</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <Label className="text-[#0B3D2E]">Role</Label>
                                <Input value={assignForm.data.role} onChange={(event) => assignForm.setData('role', event.target.value)} className="mt-1" placeholder="Field volunteer" />
                            </div>
                            <div>
                                <Label className="text-[#0B3D2E]">Start date</Label>
                                <Input type="date" value={assignForm.data.start_date} onChange={(event) => assignForm.setData('start_date', event.target.value)} className="mt-1" />
                            </div>
                            <div className="sm:col-span-4">
                                <Button type="submit" size="sm" disabled={assignForm.processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">
                                    Assign to project
                                </Button>
                            </div>
                        </form>
                    </AdminCard>
                </div>
            </div>
        </AdminLayout>
    );
}
