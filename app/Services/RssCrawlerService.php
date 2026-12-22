<?php

namespace App\Services;

use App\Models\ScrapedArticle;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use SimpleXMLElement;
use Throwable;

class RssCrawlerService
{
    protected array $sources = [
        'ANTARA Jabar' => 'https://jabar.antaranews.com/rss/terkini.xml',
        'Detik Jabar' => 'https://www.detik.com/jabar/rss',
        'ANTARA Jabar Top News' => 'https://jabar.antaranews.com/rss/top-news.xml',
        'CNN Indonesia' => 'https://www.cnnindonesia.com/rss',
        'CNBC Indonesia' => 'https://www.cnbcindonesia.com/rss',
        'Republika' => 'https://republika.co.id/rss',
        'RRI' => 'https://www.rri.co.id/rss',
        'Mongabay Indonesia' => 'https://www.mongabay.co.id/feed',
    ];

    // Urutan penting: yang paling spesifik diperiksa lebih dulu
    protected array $regions = [
        'Kabupaten Bandung Barat' => [
            'bandung barat', 'kbb', 'lembang', 'padalarang', 'ngamprah', 'parongpong', 'batujajar',
        ],
        'Kabupaten Bandung' => [
            'kabupaten bandung', 'kab bandung', 'soreang', 'dayeuhkolot', 'baleendah',
            'majalaya', 'cileunyi', 'rancaekek', 'ciwidey', 'pangalengan',
        ],
        'Kota Cimahi' => ['cimahi'],
        'Kota Bandung' => ['bandung'],
    ];

    public function crawl(): array
    {
        $result = ['fetched' => 0, 'saved' => 0, 'duplicates' => 0, 'errors' => []];

        foreach ($this->sources as $sourceName => $feedUrl) {
            try {
                $response = Http::timeout(30)
                    ->withHeaders(['User-Agent' => 'CommunityChronicler/1.0'])
                    ->get($feedUrl)
                    ->throw();

                $xml = new SimpleXMLElement($response->body(), LIBXML_NOCDATA);
                $items = $xml->channel->item ?? [];

                if (count($items) === 0) {
                    $result['errors'][] = "$sourceName: tidak ada berita yang terbaca.";
                    continue;
                }

                foreach ($items as $item) {
                    $result['fetched']++;

                    $title = $this->clean((string) $item->title);
                    $description = $this->clean((string) $item->description);
                    $url = trim((string) $item->link);

                    if ($title === '' || $url === '') {
                        continue;
                    }

                    $region = $this->detectRegion("$title $description");

                    if (!$region) {
                        continue;
                    }

                    $publishedAt = null;
                    $pubDate = trim((string) $item->pubDate);

                    if ($pubDate !== '') {
                        try {
                            $publishedAt = now()->parse($pubDate)->setTimezone(config('app.timezone'));
                        } catch (Throwable $e) {
                            $publishedAt = null;
                        }
                    }

                    $data = [
                        'source_name' => $sourceName,
                        'source_type' => 'news',
                        'content_type' => 'article',
                        'title' => $title,
                        'excerpt' => Str::limit($description, 1000),
                        'url' => $url,
                        'matched_region' => $region,
                        'published_at' => $publishedAt,
                        'fetched_at' => now(),
                    ];

                    $article = ScrapedArticle::updateOrCreate(['url_hash' => hash('sha256', $url)], $data);

                    $article->wasRecentlyCreated ? $result['saved']++ : $result['duplicates']++;

                    if ($image = $this->findImage($item)) {
                        $article->image_url = $image;
                        $article->save();
                    }
                }
            } catch (Throwable $e) {
                $result['errors'][] = "$sourceName: " . $e->getMessage();
            }
        }

        return $result;
    }

    protected function clean(string $text): string
    {
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }

    protected function findImage(SimpleXMLElement $item): ?string
    {
        if (isset($item->enclosure['url'])) {
            return (string) $item->enclosure['url'];
        }

        $media = $item->children('http://search.yahoo.com/mrss/');

        foreach (['content', 'thumbnail'] as $tag) {
            if (isset($media->$tag) && ($url = (string) $media->$tag->attributes()->url)) {
                return $url;
            }
        }

        if (preg_match('~<img[^>]+src=["\']([^"\']+)~i', (string) $item->description, $match)) {
            return html_entity_decode($match[1]);
        }

        return null;
    }

    protected function detectRegion(string $text): ?string
    {
        $text = Str::lower($text);

        foreach ($this->regions as $region => $terms) {
            foreach ($terms as $term) {
                if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($term, '/') . '(?![\p{L}\p{N}])/u', $text)) {
                    return $region;
                }
            }
        }

        return null;
    }
}