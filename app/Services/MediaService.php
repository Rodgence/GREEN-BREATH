<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Campaign;
use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use App\Models\PageSection;
use App\Models\Partner;
use App\Models\Programme;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function upload(UploadedFile $file, string $folder = 'uploads', ?int $albumId = null): MediaItem
    {
        $folder = trim($folder, '/');
        $mime = (string) $file->getMimeType();
        $isImage = str_starts_with($mime, 'image/');
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $extension = strtolower($file->getClientOriginalExtension());

        $path = $folder.'/'.now()->format('Y/m').'/'.$name.'-'.Str::lower(Str::random(8));
        $width = null;
        $height = null;

        if ($isImage && in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $optimised = $this->optimise($file, $width, $height);
            $path .= '.'.$optimised['extension'];
            Storage::disk('public')->put($path, $optimised['contents']);
            $mime = $optimised['mime'];
            $size = strlen($optimised['contents']);
        } else {
            $path .= '.'.($extension ?: 'bin');
            Storage::disk('public')->putFileAs(dirname($path), $file, basename($path));
            $size = $file->getSize();
            $dimensions = $isImage ? @getimagesize($file->getRealPath()) : false;
            $width = $dimensions ? $dimensions[0] : null;
            $height = $dimensions ? $dimensions[1] : null;
        }

        return MediaItem::create([
            'disk' => 'public',
            'path' => $path,
            'filename' => basename($path),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'size' => $size,
            'width' => $width,
            'height' => $height,
            'folder' => $folder,
            'album_id' => $albumId,
            'uploaded_by' => auth()->id(),
        ]);
    }

    /**
     * @return array{contents: string, extension: string, mime: string}
     */
    protected function optimise(UploadedFile $file, ?int &$width, ?int &$height): array
    {
        $contents = (string) file_get_contents($file->getRealPath());
        $image = @imagecreatefromstring($contents);

        if (! $image) {
            return [
                'contents' => $contents,
                'extension' => strtolower($file->getClientOriginalExtension()) ?: 'jpg',
                'mime' => (string) $file->getMimeType(),
            ];
        }

        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);
        $maxWidth = 1920;

        if ($originalWidth > $maxWidth) {
            $newHeight = (int) round($originalHeight * ($maxWidth / $originalWidth));
            $resized = imagecreatetruecolor($maxWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $originalWidth, $originalHeight);
            imagedestroy($image);
            $image = $resized;
            $originalWidth = $maxWidth;
            $originalHeight = $newHeight;
        }

        $width = $originalWidth;
        $height = $originalHeight;

        ob_start();
        $supportsWebp = function_exists('imagewebp');
        $supportsWebp ? imagewebp($image, null, 82) : imagejpeg($image, null, 82);
        imagedestroy($image);

        return [
            'contents' => (string) ob_get_clean(),
            'extension' => $supportsWebp ? 'webp' : 'jpg',
            'mime' => $supportsWebp ? 'image/webp' : 'image/jpeg',
        ];
    }

    public function isInUse(MediaItem $item): bool
    {
        $needle = $item->path;

        $checks = [
            PageSection::where('content', 'like', "%{$needle}%")->exists(),
            Project::where('image', $needle)->orWhere('gallery', 'like', "%{$needle}%")->exists(),
            Article::where('image', $needle)->exists(),
            Campaign::where('image', $needle)->exists(),
            Programme::where('image', $needle)->exists(),
            TeamMember::where('photo', $needle)->exists(),
            Partner::where('logo', $needle)->exists(),
            Publication::where('file_path', $needle)->orWhere('cover_image', $needle)->exists(),
            GalleryAlbum::where('cover_media_id', $item->id)->exists(),
            $item->album_id !== null && PageSection::where('type', 'gallery')
                ->where('content', 'like', '%"album_id":'.$item->album_id.'%')->exists(),
        ];

        return in_array(true, $checks, true);
    }

    public function delete(MediaItem $item): bool
    {
        if ($this->isInUse($item)) {
            return false;
        }

        Storage::disk($item->disk)->delete($item->path);
        $item->delete();

        return true;
    }
}
