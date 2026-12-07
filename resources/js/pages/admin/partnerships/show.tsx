import { useForm } from '@inertiajs/react';
import { Mail, Phone } from 'lucide-react';
import { type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';
import { humanize } from '@/lib/format';

export default function PartnershipShow({
    enquiry,
    staff,
    statuses,
}: {
    enquiry: {
        id: number;
        organisation_name: string;
        contact_name: string;
        email: string;
        phone: string | null;
        type: string;
        message: string;
        status: string;
        internal_notes: string | null;
        assigned_to: number | null;
        assignee: string | null;
        created_at: string;
    };
    staff: { value: number; label: string }[];
    statuses: string[];
}) {
    const form = useForm({
        status: enquiry.status,
        assigned_to: enquiry.assigned_to ?? '',
        internal_notes: enquiry.internal_notes ?? '',
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.put(`/admin/partnerships/${enquiry.id}`, { preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title={enquiry.organisation_name}
                description={`${humanize(enquiry.type)} enquiry received ${enquiry.created_at}`}
                actions={<StatusBadge status={enquiry.status} />}
            />

            <div className="grid gap-5 lg:grid-cols-3">
                <AdminCard className="p-5">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Enquiry</h2>
                    <dl className="mt-4 space-y-3 text-sm">
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Contact</dt>
                            <dd className="mt-1 text-[#0B3D2E]">{enquiry.contact_name}</dd>
                        </div>
                        <div className="flex items-center gap-2 text-[#3E5549]"><Mail className="h-4 w-4 text-[#2F9E44]" /> {enquiry.email}</div>
                        <p className="flex items-center gap-2 text-[#3E5549]"><Phone className="h-4 w-4 text-[#2F9E44]" /> {enquiry.phone ?? 'No phone'}</p>
                        <div>
                            <dt className="text-xs uppercase tracking-wide text-[#7A8E82]">Assigned to</dt>
                            <dd className="mt-1 text-[#3E5549]">{enquiry.assignee ?? 'Unassigned'}</dd>
                        </div>
                    </dl>
                    <div className="mt-5 rounded-lg bg-[#F3F7F4] p-4 text-sm leading-relaxed text-[#3E5549]">{enquiry.message}</div>
                </AdminCard>

                <AdminCard className="p-5 lg:col-span-2">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Track enquiry</h2>
                    <form onSubmit={submit} className="mt-4 grid gap-3 sm:grid-cols-2">
                        <div>
                            <Label className="text-[#0B3D2E]">Status</Label>
                            <select value={form.data.status} onChange={(event) => form.setData('status', event.target.value)} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                {statuses.map((status) => (
                                    <option key={status} value={status}>{humanize(status)}</option>
                                ))}
                            </select>
                        </div>
                        <div>
                            <Label className="text-[#0B3D2E]">Responsible staff</Label>
                            <select value={form.data.assigned_to} onChange={(event) => form.setData('assigned_to', event.target.value ? Number(event.target.value) : '')} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                <option value="">Unassigned</option>
                                {staff.map((person) => (
                                    <option key={person.value} value={person.value}>{person.label}</option>
                                ))}
                            </select>
                        </div>
                        <div className="sm:col-span-2">
                            <Label className="text-[#0B3D2E]">Internal notes</Label>
                            <textarea rows={5} value={form.data.internal_notes} onChange={(event) => form.setData('internal_notes', event.target.value)} className="mt-1 w-full rounded-lg border border-[#d8e2da] px-3 py-2 text-sm" />
                        </div>
                        <div className="sm:col-span-2">
                            <Button type="submit" size="sm" disabled={form.processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">Save enquiry</Button>
                        </div>
                    </form>
                </AdminCard>
            </div>
        </AdminLayout>
    );
}
