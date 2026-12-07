<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class SubscriberController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $this->authorize('viewAny', NewsletterSubscriber::class);

        $query = NewsletterSubscriber::query();

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('email', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
        }

        if (filled($request->query('status'))) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        $records = $query->latest()->paginate(25)->withQueryString()->through(fn ($subscriber) => [
            'id' => $subscriber->id,
            'email' => $subscriber->email,
            'name' => $subscriber->name,
            'locale' => strtoupper($subscriber->locale),
            'is_active' => (bool) $subscriber->is_active,
            'subscribed_at' => $subscriber->subscribed_at?->format('d M Y'),
            'unsubscribed_at' => $subscriber->unsubscribed_at?->format('d M Y'),
        ]);

        return Inertia::render('admin/subscribers/index', [
            'records' => $records,
            'filters' => $request->only(['q', 'status']),
            'counts' => [
                'active' => NewsletterSubscriber::query()->where('is_active', true)->count(),
                'total' => NewsletterSubscriber::query()->count(),
            ],
            'canExport' => auth()->user()->can('subscribers.export'),
        ]);
    }

    public function toggle(NewsletterSubscriber $subscriber)
    {
        $this->authorize('update', $subscriber);

        $subscriber->update([
            'is_active' => ! $subscriber->is_active,
            'unsubscribed_at' => $subscriber->is_active ? now() : null,
        ]);

        return back()->with('success', 'Subscriber updated.');
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $this->authorize('delete', $subscriber);
        $subscriber->delete();

        return back()->with('success', 'Subscriber removed.');
    }

    public function export()
    {
        $this->authorize('export', NewsletterSubscriber::class);

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Name', 'Locale', 'Active', 'Subscribed', 'Unsubscribed']);

            NewsletterSubscriber::query()->orderBy('created_at')->chunk(500, function ($subscribers) use ($handle) {
                foreach ($subscribers as $subscriber) {
                    fputcsv($handle, [
                        $subscriber->email,
                        $subscriber->name,
                        $subscriber->locale,
                        $subscriber->is_active ? 'yes' : 'no',
                        $subscriber->subscribed_at?->toDateString(),
                        $subscriber->unsubscribed_at?->toDateString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'greenbreath-newsletter-subscribers-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }
}
