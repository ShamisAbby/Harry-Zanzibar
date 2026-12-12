<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data-side half of the October 2026 content & compliance pass.
 *
 * Shipped as a migration rather than a raw .sql file so it runs identically on
 * local XAMPP and on the live server using the application's own database
 * credentials — nobody has to type a MySQL password, and it is recorded in the
 * migrations table so it cannot be applied twice by accident.
 *
 * Every statement is also written to be safe if re-run manually.
 */
return new class extends Migration
{
    /** Demo testimonials created by the old TourSeeder — invented names. */
    private const DEMO_REVIEW_AUTHORS = [
        'Sabine & Markus',
        'Familie Weber',
        'Thomas Keller',
        'Julia Hoffmann',
        'Anna & Felix',
    ];

    public function up(): void
    {
        // ── 1. Zanzibar prices are quoted on request ──────────────────────
        // price_from is retained as an internal reference; price_hidden is what
        // the site reads. Tour::getPriceHiddenAttribute() enforces this in PHP
        // as well, so an import cannot republish a price.
        if (Schema::hasColumn('tours', 'price_hidden')) {
            DB::table('tours')->update(['price_hidden' => true]);
        }

        // ── 3. Remove seeded demo reviews, then refresh the rating caches ──
        if (Schema::hasTable('tour_reviews')) {
            DB::table('tour_reviews')
                ->where('source', 'website')
                ->whereIn('author_name', self::DEMO_REVIEW_AUTHORS)
                ->delete();

            foreach (DB::table('tours')->pluck('id') as $tourId) {
                $stats = DB::table('tour_reviews')
                    ->where('tour_id', $tourId)
                    ->where('is_approved', true)
                    ->selectRaw('COUNT(*) AS c, AVG(rating) AS r')
                    ->first();

                DB::table('tours')->where('id', $tourId)->update([
                    'rating_cache' => round((float) ($stats->r ?? 0), 1),
                    'review_count_cache' => (int) ($stats->c ?? 0),
                ]);
            }
        }

        // ── Settings ──────────────────────────────────────────────────────
        $this->setSetting('contact_address', 'Sansibar, Tansania');

        $this->setSetting(
            'home_intro_text',
            'Private, deutschsprachige Touren und Ausflüge auf Sansibar – geplant von Harry, '
            .'der auf der Insel geboren und aufgewachsen ist.'
        );

        $this->setSetting(
            'about_intro_text',
            'Harry ist auf Sansibar geboren und aufgewachsen und begleitet seit vielen Jahren '
            .'deutschsprachige Gäste auf seiner Heimatinsel – persönlich, verlässlich und ohne große Gruppen.'
        );

        // Impressum fields start empty: the page renders nothing for an empty
        // value rather than showing a placeholder to a customer. Fill these in
        // under Admin → Einstellungen.
        $this->addSettingIfMissing('legal_address', '');
        $this->addSettingIfMissing('legal_representative', '');
        $this->addSettingIfMissing('legal_vat_id', '');

        // Price-visibility kill switch; '1' re-enables published prices.
        $this->addSettingIfMissing('tour_prices_public', '0');
    }

    public function down(): void
    {
        // Deliberately irreversible. Restoring invented review counts, demo
        // testimonials and published Zanzibar prices would reintroduce exactly
        // the inaccuracies this migration exists to remove.
    }

    private function setSetting(string $key, string $value): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            ['value' => $value, 'updated_at' => now()]
        );
    }

    private function addSettingIfMissing(string $key, string $value): void
    {
        if (! DB::table('settings')->where('key', $key)->exists()) {
            DB::table('settings')->insert([
                'key' => $key,
                'value' => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
