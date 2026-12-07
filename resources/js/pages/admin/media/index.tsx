import { router, useForm } from '@inertiajs/react';
import { FileText, Search, Trash2, Upload } from 'lucide-react';
import { useState, type FormEvent } from 'react';

import { AdminCard, AdminPageHeader, AdminPagination, EmptyState } from '@/components/admin/ui';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AdminLayout from '@/layouts/admin-layout';
import type { Paginated } from '@/types/cms';

interface Media {
    id: number;
    url: string;
    original_name: string;
    mime_type: string;
    size: number;
    width: number | null;
    height: number | null;
    alt: Record<string, string> | null;
    caption: Record<string, string> | null;
    album_id: number | null;
    album: string | null;
    created_at: string;
    update_url: string;
    delete_url: string;
}

export default function MediaIndex({
    media,
    albums,
    filters,
    uploadUrl,
    canUpload,
    canDelete,
}: {
    media: Paginated<Media>;
    albums: { value: number; label: string }[];
    filters: { q?: string; album_id?: string };
    uploadUrl: string;
    canUpload: boolean;
    canDelete: boolean;
}) {
    const [query, setQuery] = useState(filters.q ?? '');
    const [editing, setEditing] = useState<Media | null>(null);
    const uploadForm = useForm({ files: [] as File[], album_id: '' });
    const editForm = useForm({
        alt: { en: '', sw: '' },
        caption: { en: '', sw: '' },
        album_id: '' as number | '',
        sort_order: 0,
    });

    function apply(event?: FormEvent) {
        event?.preventDefault();
        router.get('/admin/media', { q: query || undefined, album_id: filters.album_id }, { preserveState: true, preserveScroll: true });
    }

    function upload(event: FormEvent) {
        event.preventDefault();
        uploadForm.post(uploadUrl, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => uploadForm.reset(),
        });
    }

    function openEdit(item: Media) {
        setEditing(item);
        editForm.setData({
            alt: { en: item.alt?.en ?? '', sw: item.alt?.sw ?? '' },
            caption: { en: item.caption?.en ?? '', sw: item.caption?.sw ?? '' },
            album_id: item.album_id ?? '',
            sort_order: 0,
        });
    }

    function saveEdit(event: FormEvent) {
        event.preventDefault();
        if (!editing) {
            return;
        }

        editForm.put(editing.update_url, { preserveScroll: true, onSuccess: () => setEditing(null) });
    }

    return (
        <AdminLayout>
            <AdminPageHeader
                title="Gallery & Media Library"
                description="Central media library with accessible alternative text, captions, albums and usage protection. Files used by published content cannot be deleted."
                actions={
                    <Button asChild variant="outline" size="sm">
                        <a href="/admin/gallery">Manage albums</a>
                    </Button>
                }
            />

            <div className="grid gap-5 xl:grid-cols-4">
                {canUpload && (
                    <AdminCard className="p-5">
                        <h2 className="font-serif text-lg font-bold text-[#0B3D2E]">Upload media</h2>
                        <form onSubmit={upload} className="mt-4 space-y-3">
                            <div>
                                <Label className="text-[#0B3D2E]">Files</Label>
                                <input
                                    type="file"
                                    multiple
                                    accept="image/jpeg,image/png,image/webp,image/gif,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4,.webm"
                                    onChange={(event) => uploadForm.setData('files', Array.from(event.target.files ?? []))}
                                    className="mt-1 block w-full rounded-lg border border-[#d8e2da] bg-white px-3 py-2 text-xs"
                                    required
                                />
                                <p className="mt-1 text-[11px] text-[#7A8E82]">Images are optimised automatically (max 1920px, WebP). Max 20 MB per file.</p>
                            </div>
                            <div>
                                <Label className="text-[#0B3D2E]">Album</Label>
                                <select value={uploadForm.data.album_id} onChange={(event) => uploadForm.setData('album_id', event.target.value)} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                    <option value="">Unassigned</option>
                                    {albums.map((album) => (
                                        <option key={album.value} value={album.value}>{album.label}</option>
                                    ))}
                                </select>
                            </div>
                            <Button type="submit" size="sm" disabled={uploadForm.processing} className="w-full bg-[#2F9E44] hover:bg-[#268a3a]">
                                <Upload className="h-4 w-4" /> {uploadForm.processing ? 'Uploading…' : 'Upload files'}
                            </Button>
                            {uploadForm.progress && <p className="text-xs text-[#5B7065]">{uploadForm.progress.percentage}% uploaded</p>}
                            {uploadForm.errors.files && <p className="text-xs text-rose-600">{uploadForm.errors.files}</p>}
                        </form>
                    </AdminCard>
                )}

                <div className="xl:col-span-3">
                    <AdminCard>
                        <form onSubmit={apply} className="flex flex-col gap-2 border-b border-[#eef2ef] p-4 sm:flex-row">
                            <div className="relative flex-1">
                                <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                                <input value={query} onChange={(event) => setQuery(event.target.value)} placeholder="Search media" className="h-9 w-full rounded-lg border border-[#d8e2da] pl-9 pr-3 text-sm" aria-label="Search media" />
                            </div>
                            <Button type="submit" size="sm" variant="outline" className="h-9">Search</Button>
                        </form>

                        {media.data.length === 0 ? (
                            <EmptyState title="No media files" description="Upload images, documents or video files to the library." />
                        ) : (
                            <div className="grid gap-3 p-4 sm:grid-cols-3 lg:grid-cols-4">
                                {media.data.map((item) => (
                                    <div key={item.id} className="overflow-hidden rounded-xl border border-[#e3e8e3] bg-white">
                                        {item.mime_type.startsWith('image/') ? (
                                            <button type="button" onClick={() => openEdit(item)} className="block w-full">
                                                <img src={item.url} alt={item.alt?.en ?? ''} className="aspect-[4/3] w-full object-cover" loading="lazy" />
                                            </button>
                                        ) : (
                                            <div className="flex aspect-[4/3] w-full items-center justify-center bg-[#F3F7F4] text-[#5B7065]">
                                                <FileText className="h-8 w-8" />
                                            </div>
                                        )}
                                        <div className="p-2.5">
                                            <p className="truncate text-xs font-medium text-[#0B3D2E]" title={item.original_name}>{item.original_name}</p>
                                            <p className="text-[10px] text-[#7A8E82]">
                                                {(item.size / 1024).toFixed(0)} KB {item.width ? `· ${item.width}×${item.height}` : ''} {item.album ? `· ${item.album}` : ''}
                                            </p>
                                            <div className="mt-1.5 flex gap-1">
                                                <Button type="button" size="sm" variant="ghost" className="h-7 flex-1 px-1 text-[11px]" onClick={() => openEdit(item)}>Edit</Button>
                                                {canDelete && (
                                                    <Button
                                                        type="button"
                                                        size="icon"
                                                        variant="ghost"
                                                        className="h-7 w-7 text-rose-600"
                                                        aria-label="Delete media"
                                                        onClick={() => {
                                                            if (window.confirm('Delete this media file? Files in use cannot be deleted.')) {
                                                                router.delete(item.delete_url, { preserveScroll: true });
                                                            }
                                                        }}
                                                    >
                                                        <Trash2 className="h-3.5 w-3.5" />
                                                    </Button>
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}

                        <AdminPagination paginator={media} />
                    </AdminCard>
                </div>
            </div>

            <Dialog open={!!editing} onOpenChange={(open) => !open && setEditing(null)}>
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Media details</DialogTitle>
                        <DialogDescription>Alternative text and captions improve accessibility in both languages.</DialogDescription>
                    </DialogHeader>
                    {editing && (
                        <form onSubmit={saveEdit} className="space-y-3">
                            {editing.mime_type.startsWith('image/') && <img src={editing.url} alt="" className="max-h-40 w-full rounded-lg object-cover" />}
                            <div className="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <Label className="text-[#0B3D2E]">Alt text (English)</Label>
                                    <Input value={editForm.data.alt.en} onChange={(event) => editForm.setData('alt', { ...editForm.data.alt, en: event.target.value })} className="mt-1" />
                                </div>
                                <div>
                                    <Label className="text-[#0B3D2E]">Alt text (Kiswahili)</Label>
                                    <Input value={editForm.data.alt.sw} onChange={(event) => editForm.setData('alt', { ...editForm.data.alt, sw: event.target.value })} className="mt-1" />
                                </div>
                                <div>
                                    <Label className="text-[#0B3D2E]">Caption (English)</Label>
                                    <Input value={editForm.data.caption.en} onChange={(event) => editForm.setData('caption', { ...editForm.data.caption, en: event.target.value })} className="mt-1" />
                                </div>
                                <div>
                                    <Label className="text-[#0B3D2E]">Caption (Kiswahili)</Label>
                                    <Input value={editForm.data.caption.sw} onChange={(event) => editForm.setData('caption', { ...editForm.data.caption, sw: event.target.value })} className="mt-1" />
                                </div>
                            </div>
                            <div>
                                <Label className="text-[#0B3D2E]">Album</Label>
                                <select value={editForm.data.album_id} onChange={(event) => editForm.setData('album_id', event.target.value ? Number(event.target.value) : '')} className="mt-1 h-10 w-full rounded-lg border border-[#d8e2da] bg-white px-2 text-sm">
                                    <option value="">Unassigned</option>
                                    {albums.map((album) => (
                                        <option key={album.value} value={album.value}>{album.label}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="flex justify-end gap-2 border-t border-[#eef2ef] pt-3">
                                <Button type="button" variant="ghost" onClick={() => setEditing(null)}>Cancel</Button>
                                <Button type="submit" disabled={editForm.processing} className="bg-[#2F9E44] hover:bg-[#268a3a]">Save details</Button>
                            </div>
                        </form>
                    )}
                </DialogContent>
            </Dialog>
        </AdminLayout>
    );
}
