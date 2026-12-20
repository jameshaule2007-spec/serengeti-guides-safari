<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Fomu ya "Plan my safari" na newsletter.
 * Maombi yanatumwa kwa email ya kampuni (MAIL_* kwenye .env) — hakuna database.
 */
class ContactController extends Controller
{
    public function show(Request $request): View
    {
        return view('pages.contact', [
            'tours' => Content::tours(),
            'guides' => Content::guides(),
            // ?tour=slug kutoka ukurasa wa tour, ?guide=slug kutoka ukurasa wa mwongozaji
            'selectedTour' => old('tour', $request->query('tour')),
            'selectedGuide' => old('guide', $request->query('guide')),
            // kutoka kadi ya hero ya ukurasa wa mwanzo: ?adults=&children=&group=
            'adults' => (int) old('adults', max(1, min(50, (int) $request->query('adults', 2)))),
            'children' => (int) old('children', max(0, min(50, (int) $request->query('children', 0)))),
            'group' => old('group', in_array($request->query('group'), ['Couple', 'Solo', 'Family', 'Friends'], true) ? $request->query('group') : ''),
            'interests' => ['Great Migration', 'Big cats', 'Ngorongoro Crater', 'Photography', 'Honeymoon', 'Family', 'Zanzibar beach', 'Kilimanjaro', 'Cultural visit', 'Birding'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // _gotcha ni mtego wa spam bots: binadamu haioni, kwa hiyo ikijazwa tunapuuza ombi.
        if (filled($request->input('_gotcha'))) {
            return redirect(lang_url('/contact'))->with('sent', true);
        }

        $data = $request->validate([
            'arrival' => ['required', 'date_format:Y-m'],
            'days' => ['nullable', 'string', 'max:20'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:50'],
            'children' => ['nullable', 'integer', 'min:0', 'max:50'],
            'group' => ['nullable', 'in:Couple,Solo,Family,Friends'],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['string', 'max:50'],
            'budget' => ['nullable', 'string', 'max:40'],
            'tour' => ['nullable', 'string', 'max:100'],
            'guide' => ['nullable', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $tour = filled($data['tour'] ?? null) ? (Content::tour($data['tour'])['title'] ?? $data['tour']) : '—';
        $guide = filled($data['guide'] ?? null) ? (Content::guide($data['guide'])['name'] ?? $data['guide']) : 'No preference';

        $body = implode("\n", [
            'New safari request from the website',
            '',
            'Name: '.$data['name'],
            'Email: '.$data['email'],
            'WhatsApp / phone: '.($data['phone'] ?? '—'),
            'Country: '.($data['country'] ?? '—'),
            '',
            'Arrival: '.$data['arrival'],
            'Days on safari: '.($data['days'] ?? '—'),
            'Adults: '.($data['adults'] ?? '—').' · Children: '.($data['children'] ?? '0').' · Travelling as: '.($data['group'] ?? '—'),
            'Interests: '.implode(', ', $data['interests'] ?? []),
            'Budget pp: '.($data['budget'] ?? '—'),
            'Safari they liked: '.$tour,
            'Preferred guide: '.$guide,
            '',
            'Message:',
            $data['message'] ?? '—',
        ]);

        try {
            Mail::raw($body, function ($m) use ($data) {
                $m->to(Content::site('email'))
                    ->replyTo($data['email'], $data['name'])
                    ->subject('Safari request: '.$data['name'].' ('.$data['arrival'].')');
            });
        } catch (\Throwable $e) {
            Log::error('Contact form email failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('mail_error', true);
        }

        return redirect(lang_url('/contact'))->with('sent', true);
    }

    /** Ukurasa wa "Contact us" (simu, WhatsApp, email, ramani na fomu fupi) */
    public function contactUs(): View
    {
        $site = Content::site();

        return view('pages.contact-us', [
            'hours' => Content::hours(),
            'subjects' => ['Safari', 'Kilimanjaro or trekking', 'Day trip', 'Booking I already have', 'Something else'],
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'TravelAgency',
                'name' => $site['name'],
                'email' => $site['email'],
                'telephone' => $site['phone'],
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Arusha', 'addressCountry' => 'TZ'],
            ],
        ]);
    }

    /** Fomu fupi ya /contact-us */
    public function message(Request $request): RedirectResponse
    {
        if (filled($request->input('_gotcha'))) {
            return redirect(lang_url('/contact-us'))->with('sent', true);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $body = implode("\n", [
            'New message from the website (Contact us)',
            '',
            'Name: '.$data['name'],
            'Email: '.$data['email'],
            'WhatsApp / phone: '.($data['phone'] ?? '—'),
            'Subject: '.($data['subject'] ?? '—'),
            '',
            $data['message'],
        ]);

        try {
            Mail::raw($body, fn ($m) => $m->to(Content::site('email'))
                ->replyTo($data['email'], $data['name'])
                ->subject('Website message: '.($data['subject'] ?? 'General').' ('.$data['name'].')'));
        } catch (\Throwable $e) {
            Log::error('Contact-us email failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('mail_error', true);
        }

        return redirect(lang_url('/contact-us'))->with('sent', true);
    }

    public function newsletter(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:160']]);

        // TODO: unganisha na Mailchimp / Brevo. Kwa sasa tunatuma email kwa ofisi.
        try {
            Mail::raw('Newsletter sign-up: '.$data['email'], fn ($m) => $m
                ->to(Content::site('email'))
                ->subject('Newsletter sign-up'));
        } catch (\Throwable $e) {
            Log::error('Newsletter email failed', ['error' => $e->getMessage()]);
        }

        return back()->with('newsletter', true);
    }
}
