<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use App\Support\ThemeColors;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SettingsController extends Controller
{
    /**
     * The Setting keys this controller's index/update pair is responsible
     * for. The remaining seeded keys (hero_image_*, about_image, cta_image,
     * home_intro_text, about_intro_text) are edited on the dedicated
     * SiteContentController pages instead. The website colours (theme_*)
     * live here too, in the Colors section.
     */
    private const KEYS = [
        'site_name', 'contact_email', 'contact_phone', 'contact_address',
        'whatsapp_number', 'maintenance_mode',
        'social_instagram', 'social_facebook', 'social_tripadvisor',
        'ga4_id', 'gtm_id', 'google_ads_id', 'meta_pixel_id', 'ms_clarity_id',
        'bing_webmaster_id', 'tiktok_pixel_id', 'pinterest_tag_id', 'google_site_verification',
    ];

    public function index()
    {
        $settings = [];
        foreach (self::KEYS as $key) {
            $settings[$key] = Setting::get($key, '');
        }

        $colors = ThemeColors::current();
        $colorDefaults = ThemeColors::DEFAULTS;
        $colorPresets = ThemeColors::PRESETS;

        return view('admin.settings.index', compact('settings', 'colors', 'colorDefaults', 'colorPresets'));
    }

    /** Send every public page to the IndexNow search engines (Bing, Yandex, …). */
    public function indexNow()
    {
        if (\App\Support\Seo::isLocal()) {
            return response()->json(['ok' => false, 'message' => 'This only works on the live website.'], 422);
        }
        $urls = collect([
            route('home'), route('tours.index'), route('tours.dayTrips'), route('tours.multiDay'),
            route('about'), route('blog.index'), route('reviews.index'), route('gallery'), route('contact'),
        ])
            ->merge(\App\Models\Tour::active()->pluck('slug')->map(fn ($s) => route('tours.show', $s)))
            ->merge(\App\Models\BlogPost::published()->pluck('slug')->map(fn ($s) => route('blog.show', $s)));
        if (\App\Models\Destination::ready()) {
            $urls = $urls->push(route('destinations.index'))
                ->merge(\App\Models\Destination::active()->pluck('slug')->map(fn ($s) => route('destinations.show', $s)));
        }
        \App\Support\Seo::notify($urls->unique()->values()->all());

        return response()->json(['ok' => true, 'count' => $urls->unique()->count(),
            'message' => $urls->unique()->count().' pages sent to Bing, Yandex and the other IndexNow search engines.']);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_address' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:50',
            'maintenance_mode' => 'nullable|boolean',
            'social_instagram' => 'nullable|url|max:255',
            'social_facebook' => 'nullable|url|max:255',
            'social_tripadvisor' => 'nullable|url|max:255',
            'ga4_id' => 'nullable|string|max:255',
            'gtm_id' => 'nullable|string|max:255',
            'google_ads_id' => 'nullable|string|max:255',
            'meta_pixel_id' => 'nullable|string|max:255',
            'ms_clarity_id' => 'nullable|string|max:255',
            'bing_webmaster_id' => 'nullable|string|max:255',
            'tiktok_pixel_id' => 'nullable|string|max:255',
            'pinterest_tag_id' => 'nullable|string|max:255',
            'google_site_verification' => 'nullable|string|max:255',
            'theme_primary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme_highlight' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme_background' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'theme_primary.regex' => 'The main colour must be a hex code like #0d3a48.',
            'theme_highlight.regex' => 'The highlight colour must be a hex code like #d5e880.',
            'theme_background.regex' => 'The background colour must be a hex code like #dcf7ff.',
        ]);

        $validated['maintenance_mode'] = $request->boolean('maintenance_mode') ? '1' : '0';

        foreach (self::KEYS as $key) {
            Setting::set($key, $validated[$key] ?? '');
        }
        foreach (array_keys(ThemeColors::DEFAULTS) as $key) {
            Setting::set($key, strtolower($validated[$key]));
        }

        $tab = preg_replace('/[^a-z]/', '', (string) $request->input('_tab', ''));

        return redirect()->to(route('admin.settings.index').($tab ? '#'.$tab : ''))->with('success', 'Settings saved.');
    }

    public function newsletter(Request $request)
    {
        $query = NewsletterSubscriber::latest('subscribed_at');

        if ($request->filled('search')) {
            $query->where('email', 'like', '%'.$request->search.'%');
        }

        $subscribers = $query->paginate(30)->withQueryString();

        $stats = [
            'total' => NewsletterSubscriber::count(),
            'active' => NewsletterSubscriber::whereNull('unsubscribed_at')->count(),
            'unsubscribed' => NewsletterSubscriber::whereNotNull('unsubscribed_at')->count(),
        ];

        return view('admin.newsletter.index', compact('subscribers', 'stats'));
    }

    public function exportNewsletter(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="newsletter-abonnenten.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['E-Mail', 'Name', 'Sprache', 'Angemeldet am', 'Abgemeldet am']);

            NewsletterSubscriber::orderBy('id')->chunk(200, function ($chunk) use ($file) {
                foreach ($chunk as $subscriber) {
                    fputcsv($file, [
                        $subscriber->email,
                        $subscriber->name,
                        $subscriber->locale,
                        optional($subscriber->subscribed_at)->format('Y-m-d H:i'),
                        optional($subscriber->unsubscribed_at)->format('Y-m-d H:i'),
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function messages(Request $request)
    {
        $query = ContactMessage::latest();

        if ($request->filled('status')) {
            $query->where('is_read', $request->status === 'read');
        }

        $messages = $query->paginate(20)->withQueryString();
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function showMessage(ContactMessage $contactMessage)
    {
        if (! $contactMessage->is_read) {
            $contactMessage->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('contactMessage'));
    }

    public function destroyMessage(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }

    public function bulkDestroyMessages(Request $request)
    {
        $ids = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ])['ids'];

        $deleted = ContactMessage::whereIn('id', $ids)->delete();

        return back()->with('success', $deleted.' '.($deleted === 1 ? 'message' : 'messages').' deleted.');
    }

    public function destroySubscriber(NewsletterSubscriber $subscriber)
    {
        $email = $subscriber->email;
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', $email.' removed from the newsletter.');
    }

    public function bulkDestroySubscribers(Request $request)
    {
        $ids = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ])['ids'];

        $deleted = NewsletterSubscriber::whereIn('id', $ids)->delete();

        return back()->with('success', $deleted.' '.($deleted === 1 ? 'subscriber' : 'subscribers').' deleted.');
    }
}
