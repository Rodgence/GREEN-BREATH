<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PagePresenter;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function show(string $slug, PagePresenter $presenter): Response
    {
        $page = Page::query()->published()->where('slug', $slug)->firstOrFail();

        abort_if($page->is_home, 404);

        return Inertia::render('public/page', [
            'page' => $presenter->present($page),
        ]);
    }
}
