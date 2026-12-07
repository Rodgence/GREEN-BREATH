<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PagePresenter;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(PagePresenter $presenter): Response
    {
        $page = Page::query()->published()->where('is_home', true)->first()
            ?? Page::query()->published()->where('slug', 'home')->first();

        abort_unless($page, 404);

        return Inertia::render('public/home', [
            'page' => $presenter->present($page),
        ]);
    }
}
