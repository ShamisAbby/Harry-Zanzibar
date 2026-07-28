<?php

namespace Database\Seeders;

use App\Models\PageVisit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PageVisitSeeder extends Seeder
{
    /**
     * Seed ~2 weeks of plausible fake analytics data so the future admin
     * dashboard (PageVisit::stats/topPages/dailyTrend/etc.) has something
     * to display. Uses fake() (fakerphp/faker) for IPs/user agents.
     */
    public function run(): void
    {
        $pages = [
            ['path' => '/', 'weight' => 30],
            ['path' => '/touren', 'weight' => 20],
            ['path' => '/touren/safari-blue', 'weight' => 12],
            ['path' => '/touren/mnemba-island-schnorcheltour', 'weight' => 10],
            ['path' => '/touren/stone-town-kulturtour', 'weight' => 8],
            ['path' => '/blog', 'weight' => 6],
            ['path' => '/blog/stone-town-der-komplette-reisefuehrer', 'weight' => 5],
            ['path' => '/ueber-uns', 'weight' => 6],
            ['path' => '/kontakt', 'weight' => 8],
            ['path' => '/bewertungen', 'weight' => 4],
        ];

        $devices = ['desktop' => 50, 'mobile' => 42, 'tablet' => 8];
        $browsers = ['Chrome', 'Chrome', 'Safari', 'Firefox', 'Edge', 'Safari'];
        $referers = [
            'https://www.google.de', 'https://www.google.de', 'https://www.google.com',
            'https://www.bing.com', 'https://www.facebook.com', 'https://www.instagram.com',
            '', '', '', '',
        ];

        $records = [];
        $now = Carbon::now();

        for ($daysAgo = 13; $daysAgo >= 0; $daysAgo--) {
            $date = $now->copy()->subDays($daysAgo);
            $isWeekend = in_array($date->dayOfWeek, [0, 6], true);

            $base = 25 + (13 - $daysAgo) * 1.2;
            if ($isWeekend) {
                $base *= 0.8;
            }

            $dailyVisits = (int) round($base * (0.8 + random_int(0, 40) / 100));
            $seenSessions = [];

            for ($i = 0; $i < $dailyVisits; $i++) {
                $hourWeights = [0, 0, 0, 0, 0, 0, 1, 2, 4, 6, 7, 8, 7, 6, 7, 8, 7, 6, 5, 4, 3, 2, 1, 0];
                $hour = $this->weightedIndex($hourWeights);
                $visitTime = $date->copy()->setTime($hour, random_int(0, 59), random_int(0, 59));

                $page = $this->weightedChoice($pages);
                $sessionId = 'sess_'.md5(random_int(0, PHP_INT_MAX).$i.$daysAgo);
                $isUnique = ! in_array($sessionId, $seenSessions, true);
                if ($isUnique) {
                    $seenSessions[] = $sessionId;
                }

                $deviceChoices = array_map(
                    fn ($k, $v) => ['value' => $k, 'weight' => $v],
                    array_keys($devices),
                    array_values($devices)
                );
                $device = $this->weightedChoice($deviceChoices)['value'];

                $isBot = random_int(1, 100) <= 3;

                $records[] = [
                    'url' => 'https://harry-zanzibar.test'.$page['path'],
                    'path' => $page['path'],
                    'session_id' => $sessionId,
                    'ip_address' => random_int(1, 254).'.'.random_int(1, 254).'.'.random_int(1, 254).'.'.random_int(1, 254),
                    'user_agent' => fake()->userAgent(),
                    'device_type' => $device,
                    'browser' => $browsers[array_rand($browsers)],
                    'is_bot' => $isBot,
                    'is_unique' => $isUnique && ! $isBot,
                    'referer' => $referers[array_rand($referers)],
                    'created_at' => $visitTime,
                ];

                if (count($records) >= 500) {
                    PageVisit::insert($records);
                    $records = [];
                }
            }
        }

        if (! empty($records)) {
            PageVisit::insert($records);
        }
    }

    private function weightedIndex(array $weights): int
    {
        $total = array_sum($weights);
        if ($total === 0) {
            return 0;
        }

        $rand = random_int(1, $total);
        $cumulative = 0;
        foreach ($weights as $i => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $i;
            }
        }

        return count($weights) - 1;
    }

    private function weightedChoice(array $items): array
    {
        $total = array_sum(array_column($items, 'weight'));
        $rand = random_int(1, max(1, $total));
        $cumulative = 0;
        foreach ($items as $item) {
            $cumulative += $item['weight'];
            if ($rand <= $cumulative) {
                return $item;
            }
        }

        return $items[array_key_last($items)];
    }
}
