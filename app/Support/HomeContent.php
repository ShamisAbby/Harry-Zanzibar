<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Every editable text and image of the public home page.
 *
 * The schema below drives both the admin editor (Site Content → Home Page)
 * and the values the home page reads. Saved values live in one JSON setting
 * ("home_content"); anything not saved yet falls back to the defaults here,
 * which are the texts and images the page originally shipped with.
 *
 * Field types:
 *   text, textarea, image   – single value
 *   group                   – fixed number of items (layout depends on it)
 *   repeater                – items can be added / removed / reordered
 */
class HomeContent
{
    public const SETTING = 'home_content';

    public static function schema(): array
    {
        $legacy = fn (string $key, string $fallback) => trim((string) Setting::get($key, '')) ?: $fallback;

        return [
            'hero' => [
                'title' => 'Hero', 'icon' => 'fa-solid fa-panorama', 'desc' => 'The big opening section with the slider',
                'note' => 'The background photos come from <a href="'.route('admin.hero-slides.index').'">Hero Slider</a>; the three small photos are your highlighted tours.',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Ihr deutschsprachiger Reiseleiter auf Sansibar'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Main heading', 'default' => 'Deutschsprachige private Touren auf Sansibar'],
                    'lead' => ['type' => 'textarea', 'label' => 'Intro text', 'default' => $legacy('home_intro_text', 'Private, deutschsprachige Touren und Ausflüge auf Sansibar – geplant von Harry, der auf der Insel geboren und aufgewachsen ist.')],
                    'btn_primary' => ['type' => 'text', 'label' => 'Main button', 'default' => 'Touren entdecken', 'half' => true],
                    'btn_secondary' => ['type' => 'text', 'label' => 'Second button', 'default' => 'Direkt anfragen', 'half' => true],
                    'tabs' => ['type' => 'group', 'label' => 'Tabs at the bottom of the hero', 'item' => 'Tab', 'fields' => [
                        'label' => ['type' => 'text', 'label' => 'Text'],
                    ], 'default' => [
                        ['label' => '01. Tagesausflüge'], ['label' => '02. Mehrtagestouren'], ['label' => '03. Tansania Safaris'], ['label' => '04. Individuelle Tour'],
                    ]],
                    'fallback_image' => ['type' => 'image', 'label' => 'Background when the slider is empty', 'default' => 'images/harry-mit-gaesten.jpg'],
                ],
            ],

            'inquiry' => [
                'title' => 'Quick inquiry', 'icon' => 'fa-brands fa-whatsapp', 'desc' => 'WhatsApp bar under the hero',
                'fields' => [
                    'label' => ['type' => 'text', 'label' => 'Heading', 'default' => 'Ihre Schnellanfrage', 'half' => true],
                    'sub' => ['type' => 'text', 'label' => 'Text below the heading', 'default' => 'Antwort direkt von Harry per WhatsApp', 'half' => true],
                    'button' => ['type' => 'text', 'label' => 'Button', 'default' => 'Anfragen', 'half' => true],
                ],
            ],

            'about' => [
                'title' => 'About Harry', 'icon' => 'fa-solid fa-user-tie', 'desc' => 'Photo, introduction and 4 highlights',
                'fields' => [
                    'image' => ['type' => 'image', 'label' => 'Photo', 'default' => 'images/about-harry-polaroid.png'],
                    'stamp' => ['type' => 'text', 'label' => 'Round stamp text', 'default' => 'KARIBU SANSIBAR · POLE POLE · KARIBU ·', 'help' => 'Runs around the circle on the photo. Keep it short (about 40 characters).'],
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Ihr Sansibar-Partner'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Ihr maßgeschneidertes Sansibar-Erlebnis – persönlich geplant auf Deutsch'],
                    'text' => ['type' => 'textarea', 'rows' => 5, 'label' => 'Text', 'default' => 'Jambo! Ich bin Harry, auf Sansibar geboren und aufgewachsen. Gemeinsam mit meinem Team organisiere ich private, deutschsprachige Touren und zeige Ihnen nicht nur die bekannten Sehenswürdigkeiten, sondern auch das Leben, die Kultur und die Menschen unserer Insel.'],
                    'features' => ['type' => 'group', 'label' => 'Highlights', 'item' => 'Highlight', 'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Title'],
                        'text' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Text'],
                    ], 'default' => [
                        ['title' => 'Deutschsprachig', 'text' => 'Persönliche Beratung und Begleitung auf Deutsch durch Harry und sein Team.'],
                        ['title' => 'Maßgeschneidert', 'text' => 'Individuelle Touren statt Pauschalprogramm – abgestimmt auf Ihre Wünsche.'],
                        ['title' => 'Sicher & zuverlässig', 'text' => 'Lokale Erfahrung, persönliche Betreuung und sorgfältige Organisation.'],
                        ['title' => 'Lokal & respektvoll', 'text' => 'Lokale Guides und Fahrer, respektvoller Umgang mit Natur und Menschen.'],
                    ]],
                    'button' => ['type' => 'text', 'label' => 'Button', 'default' => 'Mehr über Harry', 'half' => true],
                    'rating_text' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Text next to the stars', 'default' => "Bewertungen unserer Gäste\nauf Google & TripAdvisor", 'half' => true],
                ],
            ],

            'destinations' => [
                'title' => 'Destinations', 'icon' => 'fa-solid fa-map-location-dot', 'desc' => '4 places with photos',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Orte, die Sie erleben werden'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Sansibars schönste Orte entdecken'],
                    'items' => ['type' => 'group', 'label' => 'Places', 'item' => 'Place', 'fields' => [
                        'image' => ['type' => 'image', 'label' => 'Photo'],
                        'title' => ['type' => 'text', 'label' => 'Name'],
                        'text' => ['type' => 'text', 'label' => 'Short line'],
                    ], 'default' => [
                        ['title' => 'Nungwi', 'text' => 'Weiße Strände · Sonnenuntergänge · Dhau-Boote', 'image' => $legacy('hero_image_1', 'tours/nord-sansibar.jpg')],
                        ['title' => 'Stone Town', 'text' => 'Gewürzmärkte · Altstadtgassen · Geschichte', 'image' => $legacy('about_image', 'tours/stone-town.jpg')],
                        ['title' => 'Mnemba', 'text' => 'Schnorcheln · Korallenriff · Klares Wasser', 'image' => $legacy('hero_image_2', 'tours/mnemba.jpg')],
                        ['title' => 'Jozani Forest', 'text' => 'Regenwald · Rote Stummelaffen · Mangroven', 'image' => 'tours/jozani.jpg'],
                    ]],
                    'button' => ['type' => 'text', 'label' => 'Button', 'default' => 'Alle Touren ansehen', 'half' => true],
                ],
            ],

            'services' => [
                'title' => 'Services', 'icon' => 'fa-solid fa-hand-holding-heart', 'desc' => '6 service cards and the promo box',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Für eine entspannte Reise'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Rundum gut betreut auf Sansibar'],
                    'cards' => ['type' => 'group', 'label' => 'Service cards', 'item' => 'Card', 'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Title'],
                        'text' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Text'],
                    ], 'default' => [
                        ['title' => 'Abholung vom Hotel', 'text' => 'Wir holen Sie direkt an Ihrer Unterkunft ab und bringen Sie wieder zurück.'],
                        ['title' => 'Deutschsprachige Begleitung', 'text' => 'Harry oder ein deutschsprachiges Teammitglied ist den ganzen Tag dabei.'],
                        ['title' => 'Private Touren', 'text' => 'Keine großen Gruppen – Ihr eigenes Tempo, Ihre eigenen Pausen.'],
                        ['title' => 'Flexible Planung', 'text' => 'Programm, Dauer und Startzeit planen wir gemeinsam nach Ihren Wünschen.'],
                        ['title' => 'Beratung per WhatsApp', 'text' => 'Schnelle, persönliche Antworten – vor und während Ihrer Reise.'],
                        ['title' => 'Lokale Partner', 'text' => 'Wir arbeiten mit Fahrern, Bootsleuten und Guides von der Insel.'],
                    ]],
                    'promo_image' => ['type' => 'image', 'label' => 'Promo box: background photo', 'default' => $legacy('cta_image', 'tours/jozani.jpg')],
                    'promo_eyebrow' => ['type' => 'text', 'label' => 'Promo box: small heading', 'default' => 'Ganz nach Ihren Wünschen', 'half' => true],
                    'promo_title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Promo box: big text', 'default' => "Ihre Tour,\nIhr Tempo", 'half' => true],
                    'promo_badge_1' => ['type' => 'text', 'label' => 'Promo badge: line 1', 'default' => 'Unverbindlich', 'half' => true],
                    'promo_badge_2' => ['type' => 'text', 'label' => 'Promo badge: line 2', 'default' => 'anfragen', 'half' => true],
                    'promo_text' => ['type' => 'textarea', 'rows' => 3, 'label' => 'Promo box: text', 'default' => 'Kein Standardprogramm: Wir planen Ihren Tag auf Sansibar gemeinsam mit Ihnen – kostenlos und unverbindlich.'],
                    'promo_button' => ['type' => 'text', 'label' => 'Promo box: button', 'default' => 'Tour planen', 'half' => true],
                ],
            ],

            'tours' => [
                'title' => 'Popular tours', 'icon' => 'fa-solid fa-route', 'desc' => 'Headings of the tours grid',
                'note' => 'The tours shown here are the ones marked as <b>Highlight</b> in <a href="'.route('admin.tours.index').'">Tours</a>.',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Beliebte Reisen'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Unsere meistgebuchten Touren'],
                    'empty' => ['type' => 'text', 'label' => 'Text when there are no tours', 'default' => 'Bald finden Sie hier unsere Touren.'],
                    'btn_primary' => ['type' => 'text', 'label' => 'Main button', 'default' => 'Alle Sansibar Touren ansehen', 'half' => true],
                    'btn_secondary' => ['type' => 'text', 'label' => 'Second button', 'default' => 'Tansania Safaris', 'half' => true],
                ],
            ],

            'reviews' => [
                'title' => 'Guest reviews', 'icon' => 'fa-solid fa-star', 'desc' => 'Testimonials and photos',
                'fields' => [
                    'bg_image' => ['type' => 'image', 'label' => 'Background photo (shown darkened)', 'default' => $legacy('hero_image_3', 'tours/nord-sansibar.jpg'), 'half' => true],
                    'photo' => ['type' => 'image', 'label' => 'Photo next to the reviews', 'default' => 'images/harry-mit-gaesten.jpg', 'half' => true],
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Echte Gäste · Echte Erlebnisse'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Was unsere Gäste berichten'],
                    'items' => ['type' => 'repeater', 'label' => 'Testimonials', 'item' => 'Testimonial', 'min' => 1, 'max' => 8, 'fields' => [
                        'tab' => ['type' => 'text', 'label' => 'Tab label', 'half' => true],
                        'tour' => ['type' => 'text', 'label' => 'Tour / headline', 'half' => true],
                        'quote' => ['type' => 'textarea', 'rows' => 3, 'label' => 'Quote'],
                        'name' => ['type' => 'text', 'label' => 'Guest name', 'half' => true],
                        'origin' => ['type' => 'text', 'label' => 'Country', 'half' => true],
                        'source' => ['type' => 'text', 'label' => 'Source (Google, TripAdvisor…)', 'half' => true],
                    ], 'default' => [
                        ['name' => 'Sabine & Markus', 'origin' => 'Österreich', 'tab' => 'Safari Blue', 'quote' => 'Harry hat uns Sansibar auf Deutsch so nahegebracht, wie es kein Reiseführer könnte. Safari Blue war der Höhepunkt unserer Flitterwochen.', 'tour' => 'Safari Blue & Nord-Sansibar Kombireise', 'source' => 'Google'],
                        ['name' => 'Familie Weber', 'origin' => 'Deutschland', 'tab' => 'Familie', 'quote' => 'Mit zwei Kindern war uns wichtig, dass alles reibungslos läuft. Harry hat jedes Detail durchdacht – von der Abholung bis zum letzten Sonnenuntergang.', 'tour' => 'Jozani Forest & Gewürztour', 'source' => 'TripAdvisor'],
                        ['name' => 'Thomas Keller', 'origin' => 'Schweiz', 'tab' => 'Schnorcheln', 'quote' => 'Persönlicher, authentischer und professioneller geht es nicht. Die Mnemba-Tour war eines der eindrücklichsten Erlebnisse meines Lebens.', 'tour' => 'Mnemba Island Schnorcheltour', 'source' => 'Google'],
                    ]],
                    'button' => ['type' => 'text', 'label' => 'Button', 'default' => 'Alle Bewertungen lesen', 'half' => true],
                ],
            ],

            'blog' => [
                'title' => 'Blog', 'icon' => 'fa-solid fa-newspaper', 'desc' => 'Heading above the latest posts',
                'note' => 'The posts themselves are your 3 newest published <a href="'.route('admin.blog.index').'">Blog Posts</a>. The section is hidden while there are none.',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Vom Reiseblog'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Reisetipps & Insider-Wissen'],
                    'text' => ['type' => 'textarea', 'rows' => 3, 'label' => 'Text', 'default' => 'Visum, beste Reisezeit, die schönsten Strände: Harry teilt, was Sie vor und während Ihrer Sansibar-Reise wissen sollten.'],
                    'link' => ['type' => 'text', 'label' => 'Link text', 'default' => 'Alle Artikel ansehen', 'half' => true],
                ],
            ],

            'faq' => [
                'title' => 'FAQ', 'icon' => 'fa-solid fa-circle-question', 'desc' => 'Questions and answers',
                'note' => 'These questions are also given to Google as structured FAQ data.',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Häufige Fragen'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Gut zu wissen vor Ihrer Reise'],
                    'text' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Text', 'default' => 'Ihre Frage ist nicht dabei? Harry antwortet Ihnen persönlich – meist noch am selben Tag.'],
                    'btn_primary' => ['type' => 'text', 'label' => 'Main button', 'default' => 'Frage stellen', 'half' => true],
                    'btn_secondary' => ['type' => 'text', 'label' => 'WhatsApp button', 'default' => 'WhatsApp', 'half' => true],
                    'items' => ['type' => 'repeater', 'label' => 'Questions', 'item' => 'Question', 'min' => 1, 'max' => 15, 'fields' => [
                        'question' => ['type' => 'text', 'label' => 'Question'],
                        'answer' => ['type' => 'textarea', 'rows' => 3, 'label' => 'Answer'],
                    ], 'default' => [
                        ['question' => 'Sprechen die Reiseleiter wirklich Deutsch?', 'answer' => 'Ja. Harry und sein deutschsprachiges Team begleiten die Touren auf Deutsch – ohne Übersetzung und ohne Missverständnisse.'],
                        ['question' => 'Bietet Harry auch Safari-Touren an?', 'answer' => 'Auf Sansibar selbst ist die beliebteste Bootstour Safari Blue. Für eine klassische Safari auf dem tansanischen Festland arbeiten wir mit unserem erfahrenen Partnerteam in Arusha zusammen.'],
                        ['question' => 'Wie läuft die Buchung und Bezahlung ab?', 'answer' => 'Sie können uns über das Buchungsformular oder WhatsApp kontaktieren. Nach der persönlichen Bestätigung erhalten Sie alle weiteren Informationen zur Buchung und Bezahlung.'],
                        ['question' => 'Sind die Touren auch für Familien mit Kindern geeignet?', 'answer' => 'Ja. Viele unserer Touren sind auch für Familien geeignet. Das Programm und Tempo können wir gerne an die Kinder anpassen.'],
                    ]],
                ],
            ],

            'cta' => [
                'title' => 'Final call to action', 'icon' => 'fa-solid fa-bullhorn', 'desc' => 'Dark box at the end of the page',
                'fields' => [
                    'eyebrow' => ['type' => 'text', 'label' => 'Small heading', 'default' => 'Bereit für Sansibar?'],
                    'title' => ['type' => 'textarea', 'rows' => 2, 'label' => 'Heading', 'default' => 'Planen Sie jetzt Ihre private Tour – persönlich mit Harry'],
                    'text' => ['type' => 'textarea', 'rows' => 3, 'label' => 'Text', 'default' => 'Erzählen Sie uns, wann Sie auf der Insel sind und was Sie erleben möchten. Wir melden uns mit einem individuellen Vorschlag – unverbindlich und kostenlos.'],
                    'btn_primary' => ['type' => 'text', 'label' => 'Main button', 'default' => 'Unverbindlich anfragen', 'half' => true],
                    'btn_secondary' => ['type' => 'text', 'label' => 'WhatsApp button', 'default' => 'Harry auf WhatsApp schreiben', 'half' => true],
                    'image_1' => ['type' => 'image', 'label' => 'Photo 1', 'default' => $legacy('hero_image_2', 'tours/mnemba.jpg'), 'half' => true],
                    'image_2' => ['type' => 'image', 'label' => 'Photo 2', 'default' => $legacy('about_image', 'tours/stone-town.jpg'), 'half' => true],
                ],
            ],

            'seo' => [
                'title' => 'SEO', 'icon' => 'fa-solid fa-magnifying-glass', 'desc' => 'Google title snippet text',
                'fields' => [
                    'description' => ['type' => 'textarea', 'rows' => 3, 'label' => 'Meta description', 'help' => 'Shown under the page title in Google results. About 150–160 characters.', 'default' => 'Individuelle Sansibar Touren, Safari Blue Bootsausflüge und Insel-Erlebnisse mit einem deutschsprachigen, ortsansässigen Reiseleiter. Persönlich geplant, auf Deutsch begleitet.'],
                    'keywords' => ['type' => 'textarea', 'rows' => 3, 'label' => 'Keywords', 'help' => 'Comma separated.', 'default' => 'Sansibar Touren, Zanzibar Tours, Sansibar Safari, Safari Blue, Zanzibar Safari, deutschsprachiger Reiseleiter Sansibar, lokaler Tourguide Zanzibar, Sansibar Ausflüge, Sansibar Reiseleiter Deutsch, Tansania Safari kombinieren'],
                ],
            ],
        ];
    }

    /** Saved values merged over the defaults, section by section. */
    public static function get(): array
    {
        $saved = json_decode((string) Setting::get(self::SETTING, ''), true) ?: [];
        $out = [];

        foreach (self::schema() as $sKey => $section) {
            foreach ($section['fields'] as $fKey => $field) {
                $value = $saved[$sKey][$fKey] ?? null;
                $out[$sKey][$fKey] = match ($field['type']) {
                    'group' => self::mergeGroup($field, $value),
                    'repeater' => is_array($value) ? array_values($value) : $field['default'],
                    default => (is_string($value) && $value !== '') ? $value : ($field['default'] ?? ''),
                };
            }
        }

        return $out;
    }

    /** Fixed-length group: item i, field k → saved, else default. */
    private static function mergeGroup(array $field, $saved): array
    {
        $items = [];
        foreach ($field['default'] as $i => $def) {
            foreach ($field['fields'] as $k => $sub) {
                $v = $saved[$i][$k] ?? null;
                $items[$i][$k] = (is_string($v) && $v !== '') ? $v : ($def[$k] ?? '');
            }
        }

        return $items;
    }

    /** Public URL for a stored image path (storage file, public asset or full URL). */
    public static function url(?string $path, string $fallback = 'images/harry-mit-gaesten.jpg'): string
    {
        $path = trim((string) $path) ?: $fallback;
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        $path = ltrim($path, '/');

        return is_file(storage_path('app/public/'.$path)) || is_file(public_path('storage/'.$path))
            ? asset('storage/'.$path)
            : asset($path);
    }

    /** Form field name used for an image so the media picker works (no brackets). */
    public static function imageInput(string $section, string $field, ?int $index = null, ?string $sub = null): string
    {
        return 'img__'.$section.'__'.$field.($index !== null ? '__'.$index.'__'.$sub : '');
    }
}
