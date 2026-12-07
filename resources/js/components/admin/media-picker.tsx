import { FileText, Image as ImageIcon, Search, Upload } from 'lucide-react';
import { useEffect, useState } from 'react';

import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';

interface LibraryItem {
    id: number;
    url: string;
    name: string;
    mime_type: string;
    is_image: boolean;
}

export default function MediaPicker({
    value,
    onChange,
    placeholder = 'https://... or choose from media library',
}: {
    value?: string | null;
    onChange: (value: string) => void;
    placeholder?: string;
}) {
    const [open, setOpen] = useState(false);
    const [items, setItems] = useState<LibraryItem[]>([]);
    const [loading, setLoading] = useState(false);
    const [query, setQuery] = useState('');

    useEffect(() => {
        if (!open) {
            return;
        }

        const controller = new AbortController();
        setLoading(true);

        fetch(`/admin/media/library?q=${encodeURIComponent(query)}`, {
            headers: { Accept: 'application/json' },
            signal: controller.signal,
        })
            .then((response) => response.json())
            .then((payload) => setItems(payload.data ?? []))
            .catch(() => undefined)
            .finally(() => setLoading(false));

        return () => controller.abort();
    }, [open, query]);

    return (
        <div className="space-y-2">
            <div className="flex gap-2">
                <Input value={value ?? ''} onChange={(event) => onChange(event.target.value)} placeholder={placeholder} />
                <Button type="button" variant="outline" onClick={() => setOpen(true)}>
                    Browse
                </Button>
            </div>
            {value && (
                <div className="flex items-center gap-3 rounded-lg border border-[#e3e8e3] bg-[#FAFBFA] p-2">
                    {/\.(png|jpe?g|webp|gif|svg)(\?.*)?$/i.test(value) || value.includes('/storage/') ? (
                        <img src={value} alt="" className="h-12 w-16 rounded object-cover" />
                    ) : (
                        <span className="flex h-12 w-16 items-center justify-center rounded bg-white text-[#5B7065]">
                            <FileText className="h-5 w-5" />
                        </span>
                    )}
                    <span className="min-w-0 flex-1 truncate text-xs text-[#5B7065]">{value}</span>
                    <button type="button" onClick={() => onChange('')} className="text-xs font-medium text-rose-600 hover:underline">
                        Remove
                    </button>
                </div>
            )}

            <Dialog open={open} onOpenChange={setOpen}>
                <DialogContent className="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>Media library</DialogTitle>
                    </DialogHeader>
                    <div className="relative">
                        <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A8E82]" />
                        <Input value={query} onChange={(event) => setQuery(event.target.value)} placeholder="Search files" className="pl-9" />
                    </div>
                    <div className="max-h-[50vh] overflow-y-auto">
                        {loading ? (
                            <p className="py-8 text-center text-sm text-[#5B7065]">Loading media…</p>
                        ) : items.length === 0 ? (
                            <p className="py-8 text-center text-sm text-[#5B7065]">No media found.</p>
                        ) : (
                            <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                {items.map((item) => (
                                    <button
                                        key={item.id}
                                        type="button"
                                        onClick={() => {
                                            onChange(item.url);
                                            setOpen(false);
                                        }}
                                        className="overflow-hidden rounded-lg border border-[#e3e8e3] text-left transition hover:border-[#2F9E44]"
                                    >
                                        {item.is_image ? (
                                            <img src={item.url} alt={item.name} className="aspect-[4/3] w-full object-cover" loading="lazy" />
                                        ) : (
                                            <span className="flex aspect-[4/3] w-full items-center justify-center bg-[#F3F7F4] text-[#5B7065]">
                                                <FileText className="h-6 w-6" />
                                            </span>
                                        )}
                                        <span className="block truncate px-2 py-1.5 text-[11px] text-[#3E5549]">{item.name}</span>
                                    </button>
                                ))}
                            </div>
                        )}
                    </div>
                    <div className="flex items-center justify-between border-t border-[#eef2ef] pt-3">
                        <p className="text-xs text-[#7A8E82]">Upload and edit files in Gallery &amp; Media Library.</p>
                        <Button asChild variant="outline" size="sm">
                            <a href="/admin/media" target="_blank" rel="noreferrer">
                                <Upload className="h-4 w-4" /> Open library
                            </a>
                        </Button>
                    </div>
                </DialogContent>
            </Dialog>
        </div>
    );
}

export function MediaPreview({ url, className = '' }: { url?: string | null; className?: string }) {
    if (!url) {
        return (
            <span className={`flex items-center justify-center rounded bg-[#F3F7F4] text-[#9AA8A0] ${className}`}>
                <ImageIcon className="h-5 w-5" />
            </span>
        );
    }

    return <img src={url} alt="" className={`rounded object-cover ${className}`} loading="lazy" />;
}
