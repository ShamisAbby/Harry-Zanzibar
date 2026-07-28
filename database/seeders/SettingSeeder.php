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
     * contact_email. Social handles, contact_address, and the three
     * color_* hex values are this seeder's own best-judgment placeholders
     * (documented in full in the task report) since no exact source was
     * found - a beach/ocean palette (turquoise, sand, navy) was chosen
     * deliberately to keep this a BEACH business, not a safari one.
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
            'business_hours' => 'Mo–So 08:00–19:00 Uhr',
            'social_instagram' => 'https://instagram.com/harryzanzibar',
            'social_facebook' => 'https://facebook.com/harryzanzibar',
            'social_tripadvisor' => 'https://www.tripadvisor.com/',
            'social_tiktok' => '',
            'social_youtube' => '',
            'social_linkedin' => '',
            'google_review_url' => '',

            // ── Homepage hero fallback images (real hero_slides table takes
            // priority; these are only shown if no active hero slide exists) ──
            'hero_image_1' => 'tours/safari-blue.jpg',
            'hero_image_2' => 'tours/mnemba.jpg',
            'hero_image_3' => 'tours/nord-sansibar.jpg',
            'about_image' => 'tours/stone-town.jpg',
            'cta_image' => 'tours/jozani.jpg',

            // ── Content blocks ──────────────────────────────────────────────
            'home_intro_text' => 'Harry ist Ihr deutschsprachiger Ansprechpartner auf Sansibar – von Schnorcheltouren an traumhaften Riffen bis zu individuell geplanten Mehrtagesreisen entlang der schönsten Strände der Insel.',
            'about_intro_text' => 'Seit vielen Jahren zeigt Harry deutschsprachigen Gästen sein Sansibar: türkisfarbenes Wasser, weiße Sandstrände und die Kultur der Gewürzinsel – persönlich, verlässlich und mit Liebe zum Detail geplant.',

            // ── Brand colors: turquoise / sand-gold / deep navy / warm off-white ──
            'color_primary' => '#0E7490',
            'color_secondary' => '#F4B942',
            'color_accent' => '#0F172A',
            'color_bg' => '#FAFAF8',
        ];

        foreach ($settings as $key => $value) {
            if (Setting::where('key', $key)->doesntExist()) {
                Setting::set($key, $value);
            }
        }
    }
}
