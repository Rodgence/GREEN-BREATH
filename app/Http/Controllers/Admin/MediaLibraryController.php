<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MediaLibraryController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', MediaItem::class);

        $query = MediaItem::query()->with('album');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('original_name', 'like', "%{$search}%")->orWhere('alt', 'like', "%{$search}%"));
        }

        if ($album = $request->query('album_id')) {
            $query->where('album_id', $album);
        }

        $media = $query->latest()->paginate(36)->withQueryString()->through(fn ($item) => [
            'id' => $item->id,
            'url' => $item->url(),
            'original_name' => $item->original_name,
            'mime_type' => $item->mime_type,
            'size' => $item->size,
            'width' => $item->width,
            'height' => $item->height,
            'alt' => $item->alt,
            'caption' => $item->caption,
            'album_id' => $item->album_id,
            'album' => $item->album?->t('title'),
            'created_at' => $item->created_at?->format('d M Y'),
            'update_url' => route('admin.media.update', $item),
            'delete_url' => route('admin.media.destroy', $item),
        ]);

        return Inertia::render('admin/media/index', [
            'media' => $media,
            'albums' => GalleryAlbum::query()->orderBy('sort_order')->get()->map(fn ($album) => [
                'value' => $album->id,
                'label' => $album->t('title'),
            ]),
            'filters' => $request->only(['q', 'album_id']),
            'uploadUrl' => route('admin.media.store'),
            'canUpload' => auth()->user()->can('gallery.create'),
            'canDelete' => auth()->user()->can('gallery.delete'),
        ]);
    }

    public function library(Request $request)
    {
        $this->authorize('viewAny', MediaItem::class);

        $items = MediaItem::query()
            ->when($request->query('q'), fn ($query, $search) => $query->where('original_name', 'like', "%{$search}%"))
            ->when($request->query('album_id'), fn ($query, $album) => $query->where('album_id', $album))
            ->latest()
            ->limit(60)
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'url' => $item->url(),
                'name' => $item->original_name,
                'mime_type' => $item->mime_type,
                'is_image' => $item->isImage(),
            ]);

        return response()->json(['data' => $items]);
    }

    public function store(Request $request, MediaService $media)
    {
        $this->authorize('create', MediaItem::class);

        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['file', 'max:20480', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,ppt,pptx,mp4,webm'],
            'album_id' => ['nullable', 'exists:gallery_albums,id'],
            'folder' => ['nullable', 'string', 'max:60'],
        ]);

        $uploaded = 0;

        foreach ($request->file('files', []) as $file) {
            $media->upload($file, $request->input('folder', 'uploads'), $request->input('album_id'));
            $uploaded++;
        }

        return back()->with('success', $uploaded.' file(s) uploaded to the media library.');
    }

    public function update(Request $request, MediaItem $mediaItem)
    {
        $this->authorize('update', $mediaItem);

        $validated = $request->validate([
            'alt' => ['nullable', 'array'],
            'alt.en' => ['nullable', 'string', 'max:255'],
            'alt.sw' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'array'],
            'caption.en' => ['nullable', 'string', 'max:500'],
            'caption.sw' => ['nullable', 'string', 'max:500'],
            'album_id' => ['nullable', 'exists:gallery_albums,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $mediaItem->update($validated);

        return back()->with('success', 'Media details updated.');
    }

    public function destroy(MediaItem $mediaItem, MediaService $media)
    {
        $this->authorize('delete', $mediaItem);

        if (! $media->delete($mediaItem)) {
            return back()->with('error', 'This file is in use on published content and cannot be deleted. Replace it or remove it from the content first.');
        }

        return back()->with('success', 'Media file deleted.');
    }
}
