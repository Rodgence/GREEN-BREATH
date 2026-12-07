import { useForm } from '@inertiajs/react';
import { Mail, Reply } from 'lucide-react';
import { type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, StatusBadge } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';
import { humanize } from '@/lib/format';

export default function MessageShow({
    message,
    statuses,
}: {
    message: {
        id: number;
        name: string;
        email: string;
        phone: string | null;
        subject: string;
        category: string;
        message: string;
        status: string;
        created_at: string;
        replied_at: string | null;
    };
    statuses: string[];
}) {
    const form = useForm({ status: message.status });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post(`/admin/messages/${message.id}/status`, { preserveScroll: true });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title={message.subject}
                description={`From ${message.name} · ${message.created_at}`}
                actions={
                    <>
                        <StatusBadge status={message.status} />
                        <Button asChild size="sm" variant="outline">
                            <a href={`mailto:${message.email}?subject=${encodeURIComponent('Re: ' + message.subject)}`}>
                                <Reply className="h-4 w-4" /> Reply by email
                            </a>
                        </Button>
                    </>
                }
            />

            <div className="grid gap-5 lg:grid-cols-3">
                <AdminCard className="p-5">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Sender</h2>
                    <div className="mt-4 space-y-2 text-sm">
                        <p className="font-medium text-[#0B3D2E]">{message.name}</p>
                        <p className="flex items-center gap-2 text-[#3E5549]"><Mail className="h-4 w-4 text-[#2F9E44]" /> {message.email}</p>
                        {message.phone && <p className="text-[#3E5549]">{message.phone}</p>}
                        <p className="text-xs uppercase tracking-wide text-[#7A8E82]">{humanize(message.category)}</p>
                        {message.replied_at && <p className="text-xs text-[#7A8E82]">Marked replied {message.replied_at}</p>}
                    </div>

                    <form onSubmit={submit} className="mt-5 border-t border-[#eef2ef] pt-4">
                        <Label className="text-[#0B3D2E]">Status</Label>
                        <select value={form.data.status} onChange={(event) => form.setData('status', event.target.value)} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                            {statuses.map((status) => (
                                <option key={status} value={status}>{humanize(status)}</option>
                            ))}
                        </select>
                        <Button type="submit" size="sm" disabled={form.processing} className="mt-3 w-full bg-[#2F9E44] hover:bg-[#268a3a]">
                            Update status
                        </Button>
                    </form>
                </AdminCard>

                <AdminCard className="p-5 lg:col-span-2">
                    <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Message</h2>
                    <div className="mt-4 whitespace-pre-line rounded-lg bg-[#F3F7F4] p-5 text-sm leading-relaxed text-[#3E5549]">{message.message}</div>
                </AdminCard>
            </div>
        </AdminLayout>
    );
}
