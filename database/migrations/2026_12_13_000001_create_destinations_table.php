<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();          // short line on cards
            $table->text('intro')->nullable();              // 1–2 sentences under the title
            $table->longText('description')->nullable();    // main text on the destination page
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_home')->default(true);
            $table->unsignedInteger('order')->default(0);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('destination_tour', function (Blueprint $table) {
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->primary(['destination_id', 'tour_id']);
        });

        $this->importHomepagePlaces();
    }

    /**
     * Carry over the four places that were shown on the home page (with any
     * texts / photos already changed in Site Content → Home Page) and link
     * them to the tours that visit them.
     */
    private function importHomepagePlaces(): void
    {
        $saved = json_decode((string) DB::table('settings')->where('key', 'home_content')->value('value'), true) ?: [];
        $items = $saved['destinations']['items'] ?? [];
        $legacy = fn ($key, $fallback) => trim((string) DB::table('settings')->where('key', $key)->value('value')) ?: $fallback;

        $places = [
            [
                'name' => 'Nungwi', 'tagline' => 'Weiße Strände · Sonnenuntergänge · Dhau-Boote', 'image' => $legacy('hero_image_1', 'tours/nord-sansibar.jpg'),
                'intro' => 'Der Norden Sansibars: türkisfarbenes Wasser, feine Sandstrände und die schönsten Sonnenuntergänge der Insel.',
                'description' => "Nungwi und das benachbarte Kendwa liegen an der Nordspitze Sansibars. Hier ist das Meer auch bei Ebbe zum Baden geeignet, und am Abend segeln die traditionellen Dhau-Boote in den Sonnenuntergang.\n\nIm Fischerdorf sehen Sie, wie Dhaus noch von Hand gebaut werden, und im Mnarani-Aquarium leben gerettete Meeresschildkröten. Mit Harry verbinden Sie den Norden gern mit Stone Town oder einer Bootstour.",
                'keywords' => ['nungwi', 'kendwa', 'nord-sansibar', 'nord sansibar'],
            ],
            [
                'name' => 'Stone Town', 'tagline' => 'Gewürzmärkte · Altstadtgassen · Geschichte', 'image' => $legacy('about_image', 'tours/stone-town.jpg'),
                'intro' => 'Die UNESCO-Altstadt von Sansibar: verwinkelte Gassen, geschnitzte Türen und Jahrhunderte Geschichte.',
                'description' => "Stone Town ist das historische Herz Sansibars und seit 2000 UNESCO-Welterbe. Arabische, indische, afrikanische und europäische Einflüsse prägen die Häuser, die kunstvoll geschnitzten Türen und die lebendigen Märkte.\n\nMit Harry entdecken Sie den Darajani-Markt, das ehemalige Sklavenmarkt-Gelände, die Gassen rund um das Old Fort und den Forodhani-Garten am Abend. Ganz in der Nähe liegt Prison Island mit ihren Riesenschildkröten.",
                'keywords' => ['stone town', 'stonetown', 'prison island', 'changuu'],
            ],
            [
                'name' => 'Mnemba', 'tagline' => 'Schnorcheln · Korallenriff · Klares Wasser', 'image' => $legacy('hero_image_2', 'tours/mnemba.jpg'),
                'intro' => 'Das Mnemba-Atoll gilt als das schönste Schnorchelrevier Sansibars – mit Delfinen, Schildkröten und bunten Riffen.',
                'description' => "Vor der Nordostküste liegt das geschützte Mnemba-Atoll. Das Wasser ist hier besonders klar, und am Riff begegnen Ihnen Schwärme bunter Fische, Seesterne und mit etwas Glück Delfine und Meeresschildkröten.\n\nDie Insel selbst ist privat, doch das Riff rundherum erkunden Sie bequem vom Boot aus. Harry plant die Tour so, dass Sie die ruhigsten Stunden am Riff erleben.",
                'keywords' => ['mnemba'],
            ],
            [
                'name' => 'Jozani Forest', 'tagline' => 'Regenwald · Rote Stummelaffen · Mangroven', 'image' => 'tours/jozani.jpg',
                'intro' => 'Sansibars einziger Nationalpark: Heimat der seltenen Roten Stummelaffen, die es nur hier gibt.',
                'description' => "Der Jozani-Chwaka-Bay-Nationalpark schützt den letzten großen Wald der Insel. Auf einem kurzen Rundweg begegnen Sie den Roten Stummelaffen (Kirk's Red Colobus), die nur auf Sansibar vorkommen.\n\nÜber einen Holzsteg geht es außerdem durch die Mangroven. Viele Gäste verbinden Jozani mit einer Gewürztour, bei der Sie Nelken, Zimt, Vanille und Muskat direkt an der Pflanze kennenlernen.",
                'keywords' => ['jozani'],
            ],
        ];

        $tours = DB::table('tours')->get(['id', 'title', 'location_name', 'slug']);
        $now = now();

        foreach ($places as $i => $place) {
            // keep anything already changed in the Home Page editor
            $item = $items[$i] ?? [];
            $name = trim((string) ($item['title'] ?? '')) ?: $place['name'];
            $slug = Str::slug($name) ?: 'reiseziel-'.($i + 1);
            while (DB::table('destinations')->where('slug', $slug)->exists()) {
                $slug .= '-'.($i + 1);
            }

            $id = DB::table('destinations')->insertGetId([
                'name' => $name,
                'slug' => $slug,
                'tagline' => trim((string) ($item['text'] ?? '')) ?: $place['tagline'],
                'intro' => $place['intro'],
                'description' => $place['description'],
                'image' => trim((string) ($item['image'] ?? '')) ?: $place['image'],
                'is_active' => true,
                'show_on_home' => true,
                'order' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($tours as $tour) {
                $haystack = mb_strtolower($tour->title.' '.$tour->location_name.' '.$tour->slug);
                foreach ($place['keywords'] as $kw) {
                    if (str_contains($haystack, $kw)) {
                        DB::table('destination_tour')->insertOrIgnore(['destination_id' => $id, 'tour_id' => $tour->id]);
                        break;
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_tour');
        Schema::dropIfExists('destinations');
    }
};
