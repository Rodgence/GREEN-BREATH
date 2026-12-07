<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'key' => 'main',
                'name' => 'Main navigation',
                'items' => [
                    ['label' => ['en' => 'Home', 'sw' => 'Mwanzo'], 'route' => 'home'],
                    ['label' => ['en' => 'About Us', 'sw' => 'Kuhusu Sisi'], 'url' => '/p/about'],
                    [
                        'label' => ['en' => 'Programmes', 'sw' => 'Programu'],
                        'route' => 'programmes.index',
                        'children' => [
                            ['label' => ['en' => 'Restoration & Forestry', 'sw' => 'Urejeshaji na Misitu'], 'url' => '/programmes/green-restoration-forestry'],
                            ['label' => ['en' => 'Green Energy', 'sw' => 'Nishati Safi'], 'url' => '/programmes/green-energy'],
                            ['label' => ['en' => 'Green Products', 'sw' => 'Bidhaa za Kijani'], 'url' => '/programmes/green-products-sustainable-materials'],
                            ['label' => ['en' => 'Green Education', 'sw' => 'Elimu ya Mazingira'], 'url' => '/programmes/green-education-environmental-awareness'],
                            ['label' => ['en' => 'Health & Environment', 'sw' => 'Afya na Mazingira'], 'url' => '/programmes/health-environment'],
                            ['label' => ['en' => 'Economy & Environment', 'sw' => 'Uchumi na Mazingira'], 'url' => '/programmes/economy-environment'],
                        ],
                    ],
                    ['label' => ['en' => 'Projects', 'sw' => 'Miradi'], 'route' => 'projects.index'],
                    ['label' => ['en' => 'News', 'sw' => 'Habari'], 'route' => 'news.index'],
                    [
                        'label' => ['en' => 'Get Involved', 'sw' => 'Shiriki Nasi'],
                        'url' => '#',
                        'children' => [
                            ['label' => ['en' => 'Volunteer', 'sw' => 'Kujitolea'], 'route' => 'volunteer'],
                            ['label' => ['en' => 'Partner With Us', 'sw' => 'Shirikiana Nasi'], 'route' => 'partnership'],
                            ['label' => ['en' => 'Donate', 'sw' => 'Changia'], 'route' => 'donate'],
                        ],
                    ],
                    ['label' => ['en' => 'Contact', 'sw' => 'Wasiliana'], 'route' => 'contact'],
                ],
            ],
            [
                'key' => 'footer',
                'name' => 'Footer navigation',
                'items' => [
                    ['label' => ['en' => 'About Us', 'sw' => 'Kuhusu Sisi'], 'url' => '/p/about'],
                    ['label' => ['en' => 'Programmes', 'sw' => 'Programu'], 'route' => 'programmes.index'],
                    ['label' => ['en' => 'Projects', 'sw' => 'Miradi'], 'route' => 'projects.index'],
                    ['label' => ['en' => 'Publications', 'sw' => 'Machapisho'], 'route' => 'publications.index'],
                    ['label' => ['en' => 'Gallery', 'sw' => 'Matunzio'], 'route' => 'gallery.index'],
                    ['label' => ['en' => 'Contact', 'sw' => 'Wasiliana'], 'route' => 'contact'],
                ],
            ],
            [
                'key' => 'legal',
                'name' => 'Legal navigation',
                'items' => [
                    ['label' => ['en' => 'Privacy Policy', 'sw' => 'Sera ya Faragha'], 'url' => '/p/privacy-policy'],
                    ['label' => ['en' => 'Terms of Use', 'sw' => 'Masharti ya Matumizi'], 'url' => '/p/terms-of-use'],
                    ['label' => ['en' => 'Donation & Refund Policy', 'sw' => 'Sera ya Michango na Marejesho'], 'url' => '/p/donation-refund-policy'],
                    ['label' => ['en' => 'Cookie Policy', 'sw' => 'Sera ya Vidakuzi'], 'url' => '/p/cookie-policy'],
                    ['label' => ['en' => 'Accessibility', 'sw' => 'Ufikivu'], 'url' => '/p/accessibility'],
                    ['label' => ['en' => 'Image Credits', 'sw' => 'Sifa za Picha'], 'url' => '/p/image-credits'],
                ],
            ],
        ];

        foreach ($menus as $menuData) {
            $menu = Menu::query()->updateOrCreate(['key' => $menuData['key']], ['name' => $menuData['name']]);

            $menu->allItems()->delete();

            $order = 1;

            foreach ($menuData['items'] as $item) {
                $parent = $menu->allItems()->create([
                    'label' => $item['label'],
                    'url' => $item['url'] ?? null,
                    'route' => $item['route'] ?? null,
                    'target' => '_self',
                    'sort_order' => $order++,
                    'is_visible' => true,
                ]);

                foreach ($item['children'] ?? [] as $child) {
                    $menu->allItems()->create([
                        'parent_id' => $parent->id,
                        'label' => $child['label'],
                        'url' => $child['url'] ?? null,
                        'route' => $child['route'] ?? null,
                        'target' => '_self',
                        'sort_order' => $order++,
                        'is_visible' => true,
                    ]);
                }
            }
        }
    }
}
