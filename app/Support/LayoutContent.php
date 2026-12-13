<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Header, menus and footer of every public page (Site Content → Header & Footer).
 * Defaults are the texts and images the layout originally shipped with.
 */
class LayoutContent extends ContentStore
{
    public const SETTING = 'layout_content';

    /** Site-relative path of a named route, e.g. "/sansibar-touren". */
    private static function path(string $route, string $suffix = ''): string
    {
        try {
            return (parse_url(route($route), PHP_URL_PATH) ?: '/').$suffix;
        } catch (\Throwable $e) {
            return '/';
        }
    }

    public static function schema(): array
    {
        $p = fn (string $r, string $s = '') => self::path($r, $s);
        $linkFields = [
            'label' => ['type' => 'text', 'label' => 'Text', 'half' => true],
            'url' => ['type' => 'text', 'label' => 'Link', 'half' => true, 'help' => 'A page path like /kontakt or a full https:// address.'],
        ];
        $settingsNote = 'Email, phone, WhatsApp number, address and social links come from <a href="'.route('admin.settings.index').'#contact">Settings</a>.';

        return [
            'logos' => [
                'title' => 'Logos', 'icon' => 'fa-solid fa-copyright', 'desc' => 'Logo on dark and light backgrounds',
                'note' => 'A PNG with a transparent background works best, about 700 × 240 pixels.',
                'fields' => [
                    'logo_light' => ['type' => 'image', 'label' => 'White logo (over photos and in the footer)', 'default' => 'images/logo-white.png', 'half' => true, 'preview' => 'logo-dark'],
                    'logo_dark' => ['type' => 'image', 'label' => 'Coloured logo (white header and mobile menu)', 'default' => 'images/logo.png', 'half' => true, 'preview' => 'logo'],
                ],
            ],

            'topbar' => [
                'title' => 'Top bar', 'icon' => 'fa-solid fa-grip-lines', 'desc' => 'Thin bar above the menu (desktop)',
                'note' => $settingsNote,
                'fields' => [
                    'promo' => ['type' => 'text', 'label' => 'Middle text', 'default' => 'Private Touren auf Deutsch –', 'half' => true],
                    'promo_link' => ['type' => 'text', 'label' => 'Middle link text (opens the contact page)', 'default' => 'jetzt unverbindlich anfragen', 'half' => true],
                    'links' => ['type' => 'repeater', 'label' => 'Links on the right', 'item' => 'Link', 'min' => 0, 'max' => 5, 'fields' => $linkFields, 'default' => [
                        ['label' => 'Gästebewertungen', 'url' => $p('reviews.index')],
                        ['label' => 'Reiseblog', 'url' => $p('blog.index')],
                        ['label' => 'Galerie', 'url' => $p('gallery')],
                    ]],
                ],
            ],

            'menu' => [
                'title' => 'Main menu', 'icon' => 'fa-solid fa-bars', 'desc' => 'Menu labels and the header button',
                'note' => 'The menu items always link to their pages; you can change what they are called. The same labels are used in the mobile menu.',
                'fields' => [
                    'home' => ['type' => 'text', 'label' => 'Home', 'default' => 'Home', 'half' => true],
                    'about' => ['type' => 'text', 'label' => 'About page', 'default' => 'Über Harry', 'half' => true],
                    'tours' => ['type' => 'text', 'label' => 'Tours (with dropdown)', 'default' => 'Sansibar Touren', 'half' => true],
                    'safaris' => ['type' => 'text', 'label' => 'Safaris', 'default' => 'Tansania Safaris', 'half' => true],
                    'blog' => ['type' => 'text', 'label' => 'Blog', 'default' => 'Blog', 'half' => true],
                    'contact' => ['type' => 'text', 'label' => 'Contact', 'default' => 'Kontakt', 'half' => true],
                    'reviews' => ['type' => 'text', 'label' => 'Reviews (mobile menu)', 'default' => 'Gästebewertungen', 'half' => true],
                    'wishlist' => ['type' => 'text', 'label' => 'Wishlist (mobile menu)', 'default' => 'Wunschliste', 'half' => true],
                    'button' => ['type' => 'text', 'label' => 'Header button (opens the contact page)', 'default' => 'Unverbindlich anfragen', 'half' => true],
                ],
            ],

            'dropdown' => [
                'title' => 'Tours dropdown', 'icon' => 'fa-solid fa-caret-down', 'desc' => 'Texts in the tours menu',
                'note' => 'Tour counts and the featured tour update by themselves from your tours.',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Touren entdecken', 'half' => true],
                    'badge' => ['type' => 'text', 'label' => 'Label on the featured tour', 'default' => 'Beliebt', 'half' => true],
                    'items' => ['type' => 'group', 'label' => 'Menu entries', 'item' => 'Entry', 'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Title'],
                        'text' => ['type' => 'text', 'label' => 'Description'],
                    ], 'default' => [
                        ['title' => 'Alle Touren', 'text' => 'Das komplette Angebot auf einen Blick'],
                        ['title' => 'Tagesausflüge', 'text' => 'Inseln, Strände & Kultur an einem Tag'],
                        ['title' => 'Mehrtagestouren', 'text' => 'Rundreisen mit Übernachtung'],
                    ]],
                    'foot_text' => ['type' => 'text', 'label' => 'Bottom strip text', 'default' => 'Wunschtour nicht dabei? Harry plant sie individuell.', 'half' => true],
                    'foot_link' => ['type' => 'text', 'label' => 'Bottom strip link (opens the contact page)', 'default' => 'Tour anfragen', 'half' => true],
                ],
            ],

            'newsletter' => [
                'title' => 'Newsletter', 'icon' => 'fa-regular fa-envelope', 'desc' => 'Sign-up box at the top of the footer',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Unser Newsletter'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Reisetipps & Neuigkeiten von der Gewürzinsel – direkt in Ihr Postfach.'],
                    'placeholder' => ['type' => 'text', 'label' => 'Email field placeholder', 'default' => 'Ihre E-Mail-Adresse', 'half' => true],
                    'button' => ['type' => 'text', 'label' => 'Button', 'default' => 'Anmelden', 'half' => true],
                    'note' => ['type' => 'text', 'label' => 'Small print (a link to the privacy policy is added after it)', 'default' => 'Kein Spam, jederzeit abmeldbar. Mit der Anmeldung akzeptieren Sie unsere'],
                    'note_link' => ['type' => 'text', 'label' => 'Privacy policy link text', 'default' => 'Datenschutzerklärung', 'half' => true],
                ],
            ],

            'footer' => [
                'title' => 'Footer', 'icon' => 'fa-solid fa-table-columns', 'desc' => 'Photo, link columns and copyright',
                'note' => $settingsNote.' The "popular tours" column lists your highlighted tours.',
                'fields' => [
                    'image' => ['type' => 'image', 'label' => 'Footer photo', 'default' => trim((string) Setting::get('cta_image', '')) ?: 'images/harry-mit-gaesten.jpg', 'half' => true],
                    'word' => ['type' => 'text', 'label' => 'Large faint word in the background', 'default' => 'Sansibar', 'half' => true],
                    'col1_title' => ['type' => 'text', 'label' => 'Column 1 heading', 'default' => 'Information'],
                    'col1_links' => ['type' => 'repeater', 'label' => 'Column 1 links', 'item' => 'Link', 'min' => 0, 'max' => 10, 'fields' => $linkFields, 'default' => [
                        ['label' => 'Über Harry', 'url' => $p('about')],
                        ['label' => 'Sansibar Touren', 'url' => $p('tours.index')],
                        ['label' => 'Reiseziele', 'url' => $p('destinations.index')],
                        ['label' => 'Tagesausflüge', 'url' => $p('tours.dayTrips')],
                        ['label' => 'Mehrtagestouren', 'url' => $p('tours.multiDay')],
                        ['label' => 'Tansania Safaris', 'url' => $p('safaris.redirect')],
                        ['label' => 'Reiseblog', 'url' => $p('blog.index')],
                    ]],
                    'col2_title' => ['type' => 'text', 'label' => 'Column 2 heading', 'default' => 'Hilfe'],
                    'col2_links' => ['type' => 'repeater', 'label' => 'Column 2 links', 'item' => 'Link', 'min' => 0, 'max' => 10, 'fields' => $linkFields, 'default' => [
                        ['label' => 'Kontakt', 'url' => $p('contact')],
                        ['label' => 'Häufige Fragen', 'url' => $p('home', '#faq')],
                        ['label' => 'Gästebewertungen', 'url' => $p('reviews.index')],
                        ['label' => 'Galerie', 'url' => $p('gallery')],
                        ['label' => 'Wunschliste', 'url' => $p('wishlist.index')],
                        ['label' => 'AGB', 'url' => $p('legal.agb')],
                    ]],
                    'contact_title' => ['type' => 'text', 'label' => 'Contact column heading', 'default' => 'Kontakt', 'half' => true],
                    'whatsapp_label' => ['type' => 'text', 'label' => 'WhatsApp link text', 'default' => 'WhatsApp schreiben', 'half' => true],
                    'tours_title' => ['type' => 'text', 'label' => 'Popular tours column heading', 'default' => 'Beliebte Touren', 'half' => true],
                    'copyright' => ['type' => 'text', 'label' => 'Text after "© year site name."', 'default' => 'Alle Rechte vorbehalten.', 'half' => true],
                ],
            ],
        ];
    }

    /** A stored link: site paths stay relative, anything else is used as typed. */
    public static function href(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '#';
        }
        if (preg_match('#^(https?:|mailto:|tel:|/|\#)#i', $url)) {
            return $url;
        }

        return '/'.ltrim($url, '/');
    }
}
