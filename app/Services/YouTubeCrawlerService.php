<?php

namespace App\Services;

use App\Models\ScrapedArticle;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class YouTubeCrawlerService
{
    protected array $searchQueries = [
        'Kota Bandung',
        'Kabupaten Bandung',
        'Bandung Barat',
        'Kota Cimahi',
    ];

    protected array $regions = [
        'Kabupaten Bandung Barat' => [
            'bandung barat',
            'kabupaten bandung barat',
            'kab bandung barat',
            'ngamprah',
            'lembang',
            'padalarang',
        ],
        'Kabupaten Bandung' => [
            'kabupaten bandung',
            'kab bandung',
            'soreang',
            'dayeuhkolot',
            'baleendah',
            'majalaya',
        ],
        'Kota Cimahi' => [
            'kota cimahi',
            'cimahi',
        ],
        'Kota Bandung' => [
            'kota bandung',
            'bandung kota',
            'bandung',
        ],
    ];

    public function crawl(): array
    {
        $result = [
            'fetched' => 0,
            'saved' => 0,
            'duplicates' => 0,
        ];

        $apiKey = config('services.youtube.key');

        if (!$apiKey) {
            throw new \RuntimeException(
                'YouTube API Key belum dikonfigurasi.'
            );
        }

        $processedVideos = [];

        foreach ($this->searchQueries as $query) {

            $response = Http::timeout(30)->get(
                'https://www.googleapis.com/youtube/v3/search',
                [
                    'key' => $apiKey,
                    'part' => 'snippet',
                    'q' => $query,
                    'type' => 'video',
                    'regionCode' => 'ID',
                    'relevanceLanguage' => 'id',
                    'order' => 'date',
                    'maxResults' => 25,
                ]
            );

            $response->throw();

            $items = $response->json('items', []);

            foreach ($items as $item) {

                $videoId = $item['id']['videoId'] ?? null;

                if (!$videoId || isset($processedVideos[$videoId])) {
                    continue;
                }

                $processedVideos[$videoId] = true;
                $result['fetched']++;

                $snippet = $item['snippet'] ?? [];

                $title = $snippet['title'] ?? '';
                $description = $snippet['description'] ?? '';
                $channelTitle = $snippet['channelTitle'] ?? '';

                $matchedRegion = $this->detectRegion(
                    $title . ' ' . $description . ' ' . $channelTitle
                );

                // Hanya simpan video yang wilayahnya dapat dikenali.
                if (!$matchedRegion) {
                    continue;
                }

                $url = 'https://www.youtube.com/watch?v=' . $videoId;

                $article = ScrapedArticle::updateOrCreate(
                    [
                        'url_hash' => hash('sha256', $url),
                    ],
                    [
                        'source_name' => 'YouTube',
                        'source_type' => 'social_media',
                        'platform' => 'YouTube',
                        'author_name' => $channelTitle,
                        'content_type' => 'video',
                        'title' => $title,
                        'excerpt' => Str::limit($description, 1000),
                        'raw_content' => $description,
                        'url' => $url,
                        'external_id' => $videoId,
                        'matched_region' => $matchedRegion,
                        'published_at' => $snippet['publishedAt'] ?? null,
                        'fetched_at' => now(),
                    ]
                );

                if ($article->wasRecentlyCreated) {
                    $result['saved']++;
                } else {
                    $result['duplicates']++;
                }
            }
        }

        return $result;
    }

    protected function detectRegion(string $text): ?string
    {
        $text = Str::lower($text);

        foreach ($this->regions as $region => $keywords) {
            foreach ($keywords as $keyword) {
                if (Str::contains($text, $keyword)) {
                    return $region;
                }
            }
        }

        return null;
    }
}
