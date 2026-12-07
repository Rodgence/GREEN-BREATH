<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\PartnershipEnquiry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PartnershipController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('public/partnership', [
            'types' => [
                'corporate' => 'Corporate partnership',
                'community' => 'Community group',
                'donor' => 'Donor or foundation',
                'development' => 'Development organisation',
                'government' => 'Government agency',
                'research' => 'Research or academic institution',
            ],
            'meta' => [
                'title' => 'Partnerships & Collaborations',
                'description' => 'Partner with GREEN BREATH on landscape restoration, green enterprise, environmental education and community resilience.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organisation_name' => ['required', 'string', 'max:180'],
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'type' => ['required', 'string', 'max:60'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        PartnershipEnquiry::create([...$validated, 'status' => 'new']);

        return back()->with('success', 'Thank you for your interest in partnering with GREEN BREATH. Our team will review your enquiry and respond shortly.');
    }
}
