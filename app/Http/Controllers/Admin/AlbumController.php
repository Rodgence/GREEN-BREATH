<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AlbumController extends ResourceController
{
    protected array $searchable = ['slug', 'title'];

    protected array $withCount = ['media'];

    protected function modelClass(): string
    {
        return GalleryAlbum::class;
    }

    protected function module(): string
    {
        return 'gallery';
    }

    protected function resourceTitle(): string
    {
        return 'Gallery album';
    }

    protected function description(): string
    {
        return 'Create albums and publish photo highlights. Media files are managed in the media library.';
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Album', 'type' => 'text'],
            ['key' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['key' => 'media_count', 'label' => 'Media', 'type' => 'number'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ['key' => 'published_at', 'label' => 'Published', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Album title', 'type' => 'text', 'translatable' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'translatable' => true],
            ['name' => 'cover_media_id', 'label' => 'Cover image', 'type' => 'select', 'options' => MediaItem::query()->where('mime_type', 'like', 'image/%')->latest()->limit(100)->get()->mapWithKeys(fn ($media) => [$media->id => $media->original_name])->all(), 'placeholder' => 'No cover image'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Published']],
            ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            ...$this->translatedRule('title', true),
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:gallery_albums,slug'.($record ? ','.$record->id : '')],
            ...$this->translatedRule('description'),
            'cover_media_id' => ['nullable', 'exists:media_items,id'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function prepareData(array $validated, ?Model $record = null): array
    {
        $validated['slug'] = filled($validated['slug'] ?? null) ? Str::slug($validated['slug']) : Str::slug($validated['title']['en'] ?? 'album');
        $validated['sort_order'] ??= 0;
        $validated['published_at'] = $validated['status'] === 'published'
            ? ($validated['published_at'] ?? now())
            : null;

        return $validated;
    }

    protected function map(Model $record): array
    {
        return [
            'id' => $record->id,
            'title' => $record->t('title'),
            'slug' => $record->slug,
            'media_count' => $record->media_count ?? 0,
            'status' => $record->status,
            'published_at' => $record->published_at?->format('d M Y'),
            'edit_url' => route('admin.gallery.edit', $record),
            'delete_url' => route('admin.gallery.destroy', $record),
            'view_url' => route('gallery.show', $record->slug),
        ];
    }
}
