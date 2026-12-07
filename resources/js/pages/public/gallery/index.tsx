import { Link } from '@inertiajs/react';
import { Camera, Image as ImageIcon } from 'lucide-react';

import PublicLayout from '@/layouts/public-layout';
import type { Meta } from '@/types/cms';

interface Album {
    id: number;
    slug: string;
    title: string;
    description: string;
    cover: string | null;
    images_count: number;
    url: string;
}

export default function GalleryIndex({ albums, meta }: { albums: Album[]; meta: Meta }) {
    return (
        <PublicLayout meta={meta}>
            <section className="bg-[#0B3D2E] px-4 py-20 text-white lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#8FD14F]">Media</p>
                    <h1 className="mt-3 font-serif text-4xl font-bold sm:text-5xl">Photo gallery</h1>
                    <p className="mt-5 max-w-2xl text-lg leading-relaxed text-white/75">Restoration sites, community nurseries, volunteers and the people behind our work.</p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-14 lg:px-8">
                {albums.length === 0 ? (
                    <div className="rounded-2xl border border-dashed border-[#cfdad2] bg-white p-12 text-center">
                        <Camera className="mx-auto h-8 w-8 text-[#9AA8A0]" />
                        <p className="mt-3 font-serif text-xl font-semibold text-[#0B3D2E]">Albums are being prepared</p>
                    </div>
                ) : (
                    <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {albums.map((album) => (
                            <Link key={album.id} href={album.url} className="group overflow-hidden rounded-2xl border border-[#e0e8e1] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                                <div className="relative h-56 overflow-hidden">
                                    {album.cover ? (
                                        <img src={album.cover} alt="" className="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                                    ) : (
                                        <div className="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#0B3D2E] to-[#2F9E44] text-white/70">
                                            <ImageIcon className="h-10 w-10" />
                                        </div>
                                    )}
                                    <span className="absolute bottom-3 right-3 rounded-full bg-black/60 px-2.5 py-1 text-xs font-medium text-white">
                                        {album.images_count} photos
                                    </span>
                                </div>
                                <div className="p-5">
                                    <h2 className="font-serif text-xl font-bold text-[#0B3D2E]">{album.title}</h2>
                                    <p className="mt-2 line-clamp-2 text-sm text-[#4B6358]">{album.description}</p>
                                </div>
                            </Link>
                        ))}
                    </div>
                )}
            </section>
        </PublicLayout>
    );
}
