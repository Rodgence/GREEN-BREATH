<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        if (! Setting::get('newsletter_enabled', true)) {
            return back()->with('error', 'Newsletter subscription is currently unavailable.');
        }
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:180'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        $subscriber = NewsletterSubscriber::query()->where('email', $validated['email'])->first();

        if ($subscriber) {
            $subscriber->update([
                'is_active' => true,
                'unsubscribed_at' => null,
                'name' => $validated['name'] ?: $subscriber->name,
                'locale' => app()->getLocale(),
            ]);
        } else {
            NewsletterSubscriber::create([
                'email' => $validated['email'],
                'name' => $validated['name'] ?? null,
                'locale' => app()->getLocale(),
                'is_active' => true,
            ]);
        }

        return back()->with('success', 'You are subscribed to the GREEN BREATH newsletter.');
    }

    public function unsubscribe(string $token)
    {
        $subscriber = NewsletterSubscriber::query()->where('token', $token)->firstOrFail();
        $subscriber->update(['is_active' => false, 'unsubscribed_at' => now()]);

        return redirect()->route('home')->with('success', 'You have been unsubscribed from the GREEN BREATH newsletter.');
    }
}
