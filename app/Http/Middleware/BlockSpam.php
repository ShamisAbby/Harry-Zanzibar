<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Silent spam filter for the public forms (contact, newsletter, booking,
 * enquiry, review) of harrydeutscherreiseleiter.com. Forms include resources/views/partials/antispam.blade.php,
 * which adds a hidden honeypot field and an encrypted render timestamp.
 *
 * Bots that fail a check get a normal-looking "success" redirect, so they do
 * not learn what was blocked, but nothing is stored and no e-mail is sent.
 */
class BlockSpam
{
    /** Minimum seconds between rendering the form and submitting it. */
    private const MIN_SECONDS = 4;

    /** A form older than this asks the visitor to send again. */
    private const MAX_SECONDS = 60 * 60 * 12;

    public function handle(Request $request, Closure $next): Response
    {
        $reason = $this->detect($request);

        if ($reason === 'expired') {
            return back()->withInput()->withErrors([
                'message' => 'Das Formular ist abgelaufen. Bitte senden Sie es erneut.',
            ]);
        }

        if ($reason !== null) {
            Log::channel(config('logging.default'))->info('Spam blocked', [
                'reason' => $reason,
                'route'  => optional($request->route())->getName(),
                'ip'     => $request->ip(),
                'email'  => $request->input('email'),
            ]);

            // Back to the form, not to /danke: the thank-you page counts
            // conversions for Google Ads / GA4 and must only see real enquiries.
            return back()
                ->with('success', 'Vielen Dank! Ihre Nachricht wurde gesendet.')
                ->with('newsletter_success', 'Vielen Dank für Ihre Anmeldung!')
                ->with('review_success', 'Vielen Dank für Ihre Bewertung! Sie wird nach kurzer Prüfung veröffentlicht.');
        }

        return $next($request);
    }

    private function detect(Request $request): ?string
    {
        // 1. Honeypots: hidden from people, bots fill every field.
        if (filled($request->input('website')) || filled($request->input('company_url'))) {
            return 'honeypot';
        }

        // 2. Timing: bots submit instantly or replay old tokens.
        try {
            $renderedAt = (int) Crypt::decryptString((string) $request->input('_form_ts'));
        } catch (\Throwable $e) {
            return 'missing_token';
        }
        $elapsed = time() - $renderedAt;
        if ($elapsed < self::MIN_SECONDS) {
            return 'too_fast';
        }
        if ($elapsed > self::MAX_SECONDS) {
            return 'expired';
        }

        // 3. Content heuristics.
        $name    = trim((string) ($request->input('name') ?? $request->input('customer_name') ?? $request->input('author_name') ?? ''));
        $message = trim((string) ($request->input('message') ?? $request->input('comment') ?? ''));

        if ($name !== '' && $this->looksLikeGibberish($name)) {
            return 'gibberish_name';
        }
        if ($message !== '' && $this->looksLikeGibberish($message)) {
            return 'gibberish_message';
        }
        if (preg_match('~https?://|www\.~i', $name)) {
            return 'link_in_name';
        }
        if (preg_match_all('~https?://|www\.~i', $message) > 2) {
            return 'too_many_links';
        }
        if (preg_match('/[\x{0400}-\x{04FF}\x{4E00}-\x{9FFF}]{6,}/u', $name.' '.$message)) {
            return 'foreign_script';
        }
        if ($message !== '' && $this->looksLikeSalesPitch($message)) {
            return 'sales_pitch';
        }

        return null;
    }

    /**
     * Cold sales outreach (SEO, marketing, "list your tours on our platform",
     * crypto, loans ...). Needs two different signals, or one signal plus a
     * link, so a guest mentioning a single word like "Partner" is not blocked.
     */
    private function looksLikeSalesPitch(string $message): bool
    {
        $text = mb_strtolower($message);

        $signals = [
            'seo', 'backlink', 'guest post', 'website traffic', 'more traffic', 'organic traffic', 'google ranking',
            'first page of google', 'page 1 of google', 'rank your website', 'domain authority', 'lead generation',
            'digital marketing', 'social media marketing', 'marketing agency', 'marketing services', 'web design services',
            'website redesign', 'app development', 'outsourc', 'virtual assistant', 'appointment setting',
            'explainer video', 'video marketing', 'ai agent', 'ai chatbot', 'chatbot for your',
            'list your tours', 'list your business', 'listing on our', 'our platform', 'travel platform', 'marketplace',
            'free listing', 'commission-free', 'partnership opportunity', 'collaboration opportunity', 'business proposal',
            'increase your bookings', 'more bookings', 'boost your sales', 'grow your business', 'reach more customers',
            'crypto', 'bitcoin', 'forex', 'investment opportunity', 'business loan', 'funding', 'casino', 'viagra',
            'unsubscribe', 'opt out', 'reply stop', 'telegram', 'whatsapp me', 'per month', 'pricing plans', 'free trial',
            'quick question about your website', 'i came across your website', 'i was checking your website',
            'i noticed your website', 'your website could', 'kostenlose analyse', 'suchmaschinenoptimierung',
            'mehr buchungen', 'ihre website optimieren',
        ];

        $hits = 0;
        foreach ($signals as $signal) {
            $tail = $signal === 'outsourc' ? '' : '(?![a-z])';
            $pattern = '/(?<![a-z])'.preg_quote($signal, '/').$tail.'/u';
            if (preg_match($pattern, $text)) {
                $hits++;
            }
        }

        $hasLink = (bool) preg_match('~https?://|www\.~i', $text);

        return $hits >= 2 || ($hits >= 1 && $hasLink);
    }

    /**
     * Random keyboard strings like "wkrxswnugt" or
     * "dwtpitrtgoopgfmwyekswdfmvlwpxt": one long token without spaces and/or
     * long runs of consonants that do not occur in real names or words.
     */
    private function looksLikeGibberish(string $text): bool
    {
        $letters = preg_replace('/[^a-zäöüß]/u', '', mb_strtolower($text));
        if ($letters === '') {
            return false;
        }

        // A single "word" of 15+ letters with no spaces is not a real message.
        if (! preg_match('/\s/u', trim($text)) && mb_strlen($letters) >= 15) {
            return true;
        }

        // A word with 6+ consonants in a row (ignoring German "sch" words such as
        // "Angstschweiß"); joining words first would create false runs.
        foreach (preg_split('/[^a-zäöüß]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            if (str_contains($word, 'sch')) {
                continue;
            }
            if (preg_match('/[bcdfghjklmnpqrstvwxzß]{6,}/u', $word)) {
                return true;
            }
        }

        // Almost no vowels across a reasonably long string.
        if (mb_strlen($letters) >= 10) {
            $vowels = preg_match_all('/[aeiouyäöü]/', $letters);
            if ($vowels / mb_strlen($letters) < 0.12) {
                return true;
            }
        }

        return false;
    }
}
