<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use App\Models\VolunteerOpportunity;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerController extends Controller
{
    public function index(): Response
    {
        $opportunities = VolunteerOpportunity::query()->where('is_open', true)->with('project')->latest()->get()
            ->map(fn ($opportunity) => [
                'id' => $opportunity->id,
                'title' => $opportunity->t('title'),
                'description' => $opportunity->t('description'),
                'location' => $opportunity->location,
                'commitment' => $opportunity->commitment,
                'slots' => $opportunity->slots,
                'project' => $opportunity->project?->t('title'),
            ]);

        return Inertia::render('public/volunteer', [
            'opportunities' => $opportunities,
            'meta' => [
                'title' => 'Volunteer With Us',
                'description' => 'Join GREEN BREATH as a volunteer and help restore degraded landscapes while renewing community livelihoods.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['required', 'string', 'max:40'],
            'location' => ['required', 'string', 'max:180'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'availability' => ['nullable', 'string', 'max:120'],
            'preferred_activities' => ['nullable', 'array'],
            'preferred_activities.*' => ['string', 'max:120'],
            'consent' => ['accepted'],
        ]);

        Volunteer::create([
            ...$validated,
            'skills' => filled($validated['skills'] ?? null)
                ? array_values(array_filter(array_map('trim', explode(',', $validated['skills']))))
                : [],
            'preferred_activities' => $validated['preferred_activities'] ?? [],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you for applying. Our volunteer coordinator will review your application and contact you.');
    }
}
