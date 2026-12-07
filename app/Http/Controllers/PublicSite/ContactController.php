<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Providers\AppServiceProvider;
use App\Services\PagePresenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class ContactController extends Controller
{
    public function index(PagePresenter $presenter): Response
    {
        $page = Page::query()->published()->where('slug', 'contact')->first();

        return Inertia::render('public/contact', [
            'page' => $page ? $presenter->present($page) : null,
            'meta' => [
                'title' => 'Contact Us',
                'description' => 'Contact GREEN BREATH in Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania. Enquire about community restoration, partnerships and volunteering.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        if (filled($request->input('website'))) {
            return back()->with('success', 'Thank you for your message.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
            'category' => ['nullable', 'in:general,restoration,partnership,volunteer,media,donation,complaint'],
        ]);

        $message = ContactMessage::create($validated);

        try {
            Mail::raw(
                "New website enquiry #{$message->id}\n\n"
                ."Name: {$message->name}\nEmail: {$message->email}\nPhone: ".($message->phone ?: '-')."\n"
                ."Category: {$message->category}\nSubject: {$message->subject}\n\n{$message->message}",
                fn ($mail) => $mail->to(AppServiceProvider::publicSettings()['email'] ?? 'director@greenbreath.org')
                    ->subject('Website enquiry: '.$message->subject),
            );
        } catch (Throwable $exception) {
            report($exception);
        }

        return back()->with('success', 'Thank you for contacting GREEN BREATH. Our team will respond shortly.');
    }
}
