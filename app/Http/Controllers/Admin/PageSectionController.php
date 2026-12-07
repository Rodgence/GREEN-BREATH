<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Support\SectionRegistry;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    public function store(Request $request, Page $page)
    {
        $this->authorize('update', $page);

        $validated = $request->validate([
            'type' => ['required', 'string', 'in:'.implode(',', SectionRegistry::keys())],
            'name' => ['nullable', 'string', 'max:120'],
            'content' => ['nullable', 'array'],
            'settings' => ['nullable', 'array'],
        ]);

        $page->sections()->create([
            'type' => $validated['type'],
            'name' => $validated['name'] ?? SectionRegistry::label($validated['type']),
            'content' => SectionRegistry::sanitize($validated['type'], $validated['content'] ?? []),
            'settings' => $this->sanitizeSettings($validated['settings'] ?? []),
            'sort_order' => (int) $page->sections()->max('sort_order') + 1,
            'is_visible' => true,
        ]);

        return back()->with('success', 'Section added.');
    }

    public function update(Request $request, Page $page, PageSection $section)
    {
        $this->authorize('update', $page);
        abort_unless($section->page_id === $page->id, 404);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'content' => ['nullable', 'array'],
            'settings' => ['nullable', 'array'],
            'is_visible' => ['boolean'],
        ]);

        $section->update([
            'name' => $validated['name'] ?? $section->name,
            'content' => SectionRegistry::sanitize($section->type, $validated['content'] ?? []),
            'settings' => $this->sanitizeSettings($validated['settings'] ?? []),
            'is_visible' => $validated['is_visible'] ?? $section->is_visible,
        ]);

        return back()->with('success', 'Section updated.');
    }

    public function destroy(Page $page, PageSection $section)
    {
        $this->authorize('update', $page);
        abort_unless($section->page_id === $page->id, 404);
        $section->delete();

        return back()->with('success', 'Section removed.');
    }

    public function duplicate(Page $page, PageSection $section)
    {
        $this->authorize('update', $page);
        abort_unless($section->page_id === $page->id, 404);

        $copy = $section->replicate();
        $copy->sort_order = (int) $page->sections()->max('sort_order') + 1;
        $copy->name = $section->name.' (copy)';
        $copy->save();

        return back()->with('success', 'Section duplicated.');
    }

    public function toggle(Page $page, PageSection $section)
    {
        $this->authorize('update', $page);
        abort_unless($section->page_id === $page->id, 404);

        $section->update(['is_visible' => ! $section->is_visible]);

        return back()->with('success', 'Section visibility updated.');
    }

    public function reorder(Request $request, Page $page)
    {
        $this->authorize('update', $page);

        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            $page->sections()->whereKey($id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }

    protected function sanitizeSettings(array $settings): array
    {
        return [
            'background' => in_array($settings['background'] ?? null, ['none', 'light', 'muted', 'dark', 'primary', 'accent'], true)
                ? $settings['background'] : 'none',
            'padding' => in_array($settings['padding'] ?? null, ['sm', 'md', 'lg'], true)
                ? $settings['padding'] : 'md',
            'alignment' => in_array($settings['alignment'] ?? null, ['left', 'center'], true)
                ? $settings['alignment'] : 'left',
            'container' => in_array($settings['container'] ?? null, ['normal', 'wide', 'full'], true)
                ? $settings['container'] : 'normal',
        ];
    }
}
