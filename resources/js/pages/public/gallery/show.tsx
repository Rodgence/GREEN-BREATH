import { Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';

import PublicLayout from '@/layouts/public-layout';
import type { Meta } from '@/types/cms';

interface MediaImage {
    id: number;
    url: string;
    alt: string;
    caption: string;
}

export default function GalleryShow({
    album,
    images,
    meta,
}: {
    album: { title: string; description: string; images_count: number };
    images: MediaImage[];
    meta: Meta;
}) {
    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-16 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <Link href="/gallery" className="inline-flex items-center gap-2 text-sm text-white/70 hover:text-white">
                        <ArrowLeft className="h-4 w-4" /> All albums
                    </Link>
                    <h1 className="mt-5 font-serif text-4xl font-bold sm:text-5xl">{album.title}</h1>
                    {album.description && <p className="mt-4 max-w-2xl text-lg text-white/75">{album.description}</p>}
                    <p className="mt-3 text-sm text-white/50">{album.images_count} photographs</p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-14 lg:px-8">
                {images.length === 0 ? (
                    <div className="rounded-2xl border border-dashed border-[#cfdad2] bg-white p-12 text-center">
                        <p className="font-serif text-xl font-semibold text-[#0B3D2E]">No images in this album yet</p>
                    </div>
                ) : (
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {images.map((image) => (
                            <figure key={image.id} className="overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white">
                                <img src={image.url} alt={image.alt || image.caption || ''} className="aspect-[4/3] w-full object-cover" loading="lazy" />
                                {(image.caption || image.alt) && (
                                    <figcaption className="px-4 py-3 text-sm text-[#4B6358]">{image.caption || image.alt}</figcaption>
                                )}
                            </figure>
                        ))}
                    </div>
                )}
            </section>
        </PublicLayout>
    );
}
