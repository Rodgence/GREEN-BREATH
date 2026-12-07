<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public static function linkOptions(): array
    {
        $routes = [
            'home' => 'Home',
            'programmes.index' => 'Programmes (index)',
            'projects.index' => 'Projects (index)',
            'news.index' => 'News & Articles',
            'gallery.index' => 'Gallery',
            'publications.index' => 'Publications',
            'contact' => 'Contact',
            'volunteer' => 'Volunteer',
            'partnership' => 'Partnership',
            'donate' => 'Donate',
        ];

        $options = collect($routes)->map(fn ($label, $name) => ['value' => 'route:'.$name, 'label' => $label]);

        Page::query()->published()->orderBy('slug')->get()->each(function ($page) use ($options) {
            $options->push(['value' => 'page:'.$page->slug, 'label' => 'Page: '.$page->t('title')]);
        });

        return $options->values()->all();
    }

    public function index(): Response
    {
        $this->authorize('viewAny', Menu::class);

        $menus = Menu::query()->with(['allItems'])->orderBy('id')->get();

        return Inertia::render('admin/menus/index', [
            'menus' => $menus->map(fn ($menu) => [
                'id' => $menu->id,
                'key' => $menu->key,
                'name' => $menu->name,
                'items' => $menu->allItems->whereNull('parent_id')->map(fn ($item) => $this->itemPayload($item, $menu))->values(),
                'update_url' => route('admin.menus.update', $menu),
                'items_url' => route('admin.menus.items.store', $menu),
            ]),
            'linkOptions' => $this->linkOptions(),
            'canUpdate' => auth()->user()->can('menus.update'),
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $this->authorize('update', $menu);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $menu->update($validated);

        return back()->with('success', 'Menu updated.');
    }

    public function storeItem(Request $request, Menu $menu)
    {
        $this->authorize('update', $menu);

        $validated = $request->validate($this->itemRules());
        $menu->allItems()->create([
            ...$this->normalise($validated),
            'sort_order' => (int) $menu->allItems()->max('sort_order') + 1,
        ]);

        return back()->with('success', 'Menu item added.');
    }

    public function updateItem(Request $request, Menu $menu, MenuItem $item)
    {
        $this->authorize('update', $menu);
        abort_unless($item->menu_id === $menu->id, 404);

        $validated = $request->validate($this->itemRules($item));
        $item->update($this->normalise($validated));

        return back()->with('success', 'Menu item updated.');
    }

    public function destroyItem(Menu $menu, MenuItem $item)
    {
        $this->authorize('update', $menu);
        abort_unless($item->menu_id === $menu->id, 404);
        $item->delete();

        return back()->with('success', 'Menu item removed.');
    }

    public function reorder(Request $request, Menu $menu)
    {
        $this->authorize('update', $menu);

        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            $menu->allItems()->whereKey($id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }

    protected function itemRules(?MenuItem $item = null): array
    {
        return [
            'label' => ['required', 'array'],
            'label.en' => ['required', 'string', 'max:120'],
            'label.sw' => ['nullable', 'string', 'max:120'],
            'url' => ['nullable', 'string', 'max:500', function ($attribute, $value, $fail) {
                if (filled($value) && ! str_starts_with($value, '/') && ! str_starts_with($value, 'http')) {
                    $fail('The URL must start with / or http.');
                }
            }],
            'route' => ['nullable', 'string', 'max:120', function ($attribute, $value, $fail) {
                if (filled($value) && ! Route::has($value)) {
                    $fail('The selected named route does not exist.');
                }
            }],
            'parent_id' => ['nullable', 'integer', Rule::exists('menu_items', 'id'), function ($attribute, $value, $fail) use ($item) {
                if ($item && (int) $value === $item->id) {
                    $fail('An item cannot be its own parent.');
                }
            }],
            'target' => ['required', 'in:_self,_blank'],
            'is_visible' => ['boolean'],
        ];
    }

    protected function normalise(array $validated): array
    {
        return [
            ...$validated,
            'is_visible' => $validated['is_visible'] ?? false,
            'target' => $validated['target'] ?? '_self',
        ];
    }

    protected function itemPayload(MenuItem $item, Menu $menu): array
    {
        return [
            'id' => $item->id,
            'label' => $item->label,
            'label_text' => $item->t('label'),
            'url' => $item->url,
            'route' => $item->route,
            'href' => $item->href(),
            'target' => $item->target,
            'parent_id' => $item->parent_id,
            'sort_order' => $item->sort_order,
            'is_visible' => (bool) $item->is_visible,
            'update_url' => route('admin.menus.items.update', [$menu, $item]),
            'delete_url' => route('admin.menus.items.destroy', [$menu, $item]),
            'children' => $item->children->map(fn ($child) => $this->itemPayload($child, $menu))->values(),
        ];
    }
}
