<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Models\Programme;
use App\Models\Project;
use App\Models\Publication;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $add = function (string $loc, ?string $lastmod = null) use (&$urls) {
            $urls[] = [
                'loc' => $loc,
                'lastmod' => $lastmod,
                'en' => $loc.(str_contains($loc, '?') ? '&' : '?').'lang=en',
                'sw' => $loc.(str_contains($loc, '?') ? '&' : '?').'lang=sw',
            ];
        };

        $add(route('home'));
        $add(route('programmes.index'));
        $add(route('projects.index'));
        $add(route('news.index'));
        $add(route('gallery.index'));
        $add(route('publications.index'));
        $add(route('contact'));
        $add(route('volunteer'));
        $add(route('partnership'));
        $add(route('donate'));

        Page::query()->published()->where('is_home', false)->get()
            ->each(fn (Page $page) => $add(route('pages.show', $page->slug), $page->updated_at?->toAtomString()));

        Programme::query()->published()->get()
            ->each(fn (Programme $programme) => $add(route('programmes.show', $programme->slug)));

        Project::query()->publiclyVisible()->get()
            ->each(fn (Project $project) => $add(route('projects.show', $project->slug)));

        Article::query()->published()->get()
            ->each(fn (Article $article) => $add(route('news.show', $article->slug), $article->published_at?->toAtomString()));

        GalleryAlbum::query()->where('status', 'published')->get()
            ->each(fn (GalleryAlbum $album) => $add(route('gallery.show', $album->slug)));

        Publication::query()->where('is_public', true)->get()
            ->each(fn (Publication $publication) => $add(route('publications.download', $publication->slug)));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.htmlspecialchars($url['loc'])."</loc>\n";
            if ($url['lastmod']) {
                $xml .= '    <lastmod>'.htmlspecialchars($url['lastmod'])."</lastmod>\n";
            }
            $xml .= '    <xhtml:link rel="alternate" hreflang="en" href="'.htmlspecialchars($url['en'])."\" />\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="sw" href="'.htmlspecialchars($url['sw'])."\" />\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
