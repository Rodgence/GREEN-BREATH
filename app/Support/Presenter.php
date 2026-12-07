<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Campaign;
use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use App\Models\Partner;
use App\Models\Programme;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;

class Presenter
{
    public static function image(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public static function programme(Programme $programme): array
    {
        return [
            'id' => $programme->id,
            'slug' => $programme->slug,
            'title' => $programme->t('title'),
            'tagline' => $programme->t('tagline'),
            'description' => $programme->t('description'),
            'objectives' => $programme->getTranslationList('objectives'),
            'activities' => $programme->getTranslationList('activities'),
            'outcomes' => $programme->getTranslationList('outcomes'),
            'icon' => $programme->icon,
            'image' => static::image($programme->image),
            'color' => $programme->color,
            'url' => route('programmes.show', $programme->slug),
            'projects_count' => $programme->projects_count ?? $programme->projects()->count(),
        ];
    }

    public static function project(Project $project): array
    {
        return [
            'id' => $project->id,
            'code' => $project->code,
            'slug' => $project->slug,
            'title' => $project->t('title'),
            'summary' => $project->t('summary'),
            'description' => $project->t('description'),
            'objectives' => $project->getTranslationList('objectives'),
            'location' => $project->location,
            'district' => $project->district,
            'region' => $project->region,
            'status' => $project->status,
            'start_date' => $project->start_date?->format('M Y'),
            'end_date' => $project->end_date?->format('M Y'),
            'beneficiaries' => $project->beneficiaries,
            'beneficiary_description' => $project->t('beneficiary_description'),
            'budget' => $project->budget ? (float) $project->budget : null,
            'currency' => $project->currency,
            'image' => static::image($project->image),
            'gallery' => collect($project->gallery ?? [])->map(fn ($image) => static::image($image))->filter()->values()->all(),
            'video_url' => $project->video_url,
            'is_featured' => $project->is_featured,
            'programme' => $project->relationLoaded('programme') && $project->programme ? [
                'title' => $project->programme->t('title'),
                'slug' => $project->programme->slug,
            ] : null,
            'progress' => $project->progressPercent(),
            'raised' => $project->totalRaised(),
            'url' => route('projects.show', $project->slug),
        ];
    }

    public static function campaign(Campaign $campaign): array
    {
        return [
            'id' => $campaign->id,
            'slug' => $campaign->slug,
            'title' => $campaign->t('title'),
            'summary' => $campaign->t('summary'),
            'description' => $campaign->t('description'),
            'image' => static::image($campaign->image),
            'goal_amount' => (float) $campaign->goal_amount,
            'raised_amount' => (float) $campaign->raised_amount,
            'currency' => $campaign->currency,
            'progress' => $campaign->progressPercent(),
            'presets' => $campaign->amountPresets(),
            'ends_at' => $campaign->ends_at?->format('d M Y'),
            'project' => $campaign->relationLoaded('project') && $campaign->project ? [
                'title' => $campaign->project->t('title'),
                'slug' => $campaign->project->slug,
            ] : null,
            'url' => route('donate.campaign', $campaign->slug),
        ];
    }

    public static function article(Article $article): array
    {
        return [
            'id' => $article->id,
            'slug' => $article->slug,
            'title' => $article->t('title'),
            'excerpt' => $article->t('excerpt'),
            'body' => $article->t('body'),
            'image' => static::image($article->image),
            'video_url' => $article->video_url,
            'tags' => $article->tags ?? [],
            'is_featured' => $article->is_featured,
            'published_at' => $article->published_at?->format('d M Y'),
            'reading_minutes' => $article->readingMinutes(),
            'category' => $article->relationLoaded('category') && $article->category ? [
                'name' => $article->category->t('name'),
                'slug' => $article->category->slug,
            ] : null,
            'author' => $article->relationLoaded('author') && $article->author ? $article->author->name : 'GREEN BREATH',
            'url' => route('news.show', $article->slug),
        ];
    }

    public static function teamMember(TeamMember $member): array
    {
        return [
            'id' => $member->id,
            'name' => $member->name,
            'role' => $member->t('role'),
            'bio' => $member->t('bio'),
            'photo' => static::image($member->photo),
            'email' => $member->email,
        ];
    }

    public static function partner(Partner $partner): array
    {
        return [
            'id' => $partner->id,
            'name' => $partner->name,
            'slug' => $partner->slug,
            'logo' => static::image($partner->logo),
            'description' => $partner->t('description'),
            'website' => $partner->website,
            'category' => $partner->category,
        ];
    }

    public static function publication(Publication $publication): array
    {
        return [
            'id' => $publication->id,
            'slug' => $publication->slug,
            'title' => $publication->t('title'),
            'description' => $publication->t('description'),
            'cover_image' => static::image($publication->cover_image),
            'type' => $publication->type,
            'published_at' => $publication->published_at?->format('d M Y'),
            'file_url' => route('publications.download', $publication->slug),
            'is_downloadable' => filled($publication->file_path),
            'downloads' => $publication->downloads,
        ];
    }

    public static function media(MediaItem $media): array
    {
        return [
            'id' => $media->id,
            'url' => $media->url(),
            'alt' => $media->t('alt'),
            'caption' => $media->t('caption'),
            'mime_type' => $media->mime_type,
            'width' => $media->width,
            'height' => $media->height,
        ];
    }

    public static function album(GalleryAlbum $album): array
    {
        return [
            'id' => $album->id,
            'slug' => $album->slug,
            'title' => $album->t('title'),
            'description' => $album->t('description'),
            'cover' => $album->cover ? static::image($album->cover->path) : null,
            'images_count' => $album->media_count ?? $album->media()->count(),
            'url' => route('gallery.show', $album->slug),
        ];
    }
}
