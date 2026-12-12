<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed the key-value Setting store that replaces the old SiteSetting
     * singleton table. All values here are sensible German-business
     * defaults for Harry Deutscher Reiseleiter Zanzibar; an admin CMS
     * editor (built separately) is expected to let staff change these.
     *
     * Real values confirmed from the previous Next.js frontend build output
     * (database/seeders/../.trash/fe_next): whatsapp_number and
     * contact_email. Social handles and contact_address are this seeder's
     * own best-judgment placeholders.
     *
     * color_* values were later changed (per explicit owner request) to
     * match the palette of the sister site "Safari Mit Harry" (green/gold/
     * dark/sand) for cross-brand visual consistency. Since Setting::set()
     * here only fires on missing keys, re-running this seeder will NOT
     * overwrite color_* values already present in the database - update
     * those directly via Admin > Settings if they were seeded before this
     * change.
     */
    public function run(): void
    {
        $settings = [
            // ── Analytics / tracking (all optional, empty until a real ID is added) ──
            'ga4_id' => '',
            'gtm_id' => '',
            'google_ads_id' => '',
            'meta_pixel_id' => '',
            'ms_clarity_id' => '',
            'bing_webmaster_id' => '',
            'tiktok_pixel_id' => '',
            'pinterest_tag_id' => '',
            'google_site_verification' => '',

            // ── Contact / business ──────────────────────────────────────────
            'whatsapp_number' => '255628256724',
            'maintenance_mode' => '0',
            'site_name' => 'Harry Deutscher Reiseleiter Zanzibar',
            'contact_email' => 'harrisonharuna7@gmail.com',
            'contact_phone' => '+255 628 256 724',
            'contact_address' => 'Sansibar, Tansania',
            'social_instagram' => 'https://instagram.com/harryzanzibar',
            'social_facebook' => 'https://facebook.com/harryzanzibar',
            'social_tripadvisor' => 'https://www.tripadvisor.com/',

            // ── Homepage hero fallback images (real hero_slides table takes
            // priority; these are only shown if no active hero slide exists) ──
            'hero_image_1' => 'tours/safari-blue.jpg',
            'hero_image_2' => 'tours/mnemba.jpg',
            'hero_image_3' => 'tours/nord-sansibar.jpg',
            'about_image' => 'tours/stone-town.jpg',
            'cta_image' => 'tours/jozani.jpg',

            // ── Content blocks ──────────────────────────────────────────────
            'home_intro_text' => 'Private, deutschsprachige Touren und Ausflüge auf Sansibar – geplant von Harry, der auf der Insel geboren und aufgewachsen ist.',
            // Hero image for the Sansibar Touren listing page. Empty falls
            // back to the bundled beach photo in public/images.
            'tours_hero_image' => '',
            'about_hero_image' => '',
            'about_intro_text' => 'Harry ist auf Sansibar geboren und aufgewachsen und begleitet seit vielen Jahren deutschsprachige Gäste auf seiner Heimatinsel – persönlich, verlässlich und ohne große Gruppen.',

            // ── Brand colors: matched to sister site "Safari Mit Harry" ──
            // deep green / gold / near-black / warm sand ──
            'color_primary' => '#1F4D3A',
            'color_primary_light' => '#2D6B52',
            'color_secondary' => '#D4A017',
            'color_secondary_light' => '#E8B84B',
            'color_accent' => '#1A1A1A',
            'color_sand' => '#E9DFC8',
            'color_bg' => '#FAF8F1',
        ];

        foreach ($settings as $key => $value) {
            if (Setting::where('key', $key)->doesntExist()) {
                Setting::set($key, $value);
            }
        }
    }
}
