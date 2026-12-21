<?php

namespace App\Services;

use App\Models\ScrapedArticle;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class InstagramCrawlerService extends YouTubeCrawlerService
{
    // Akun Business/Creator publik yang mau dibaca (tanpa @)media
    protected array $accounts = ['prfmnews', 'infobandungraya', 'infobdg'];

    public function crawl(): array
    {
        $token = config('services.instagram.access_token');
        $userId = config('services.instagram.user_id');

        if (!$token || !$userId) {
            throw new \RuntimeException('Token atau ID Instagram belum dikonfigurasi.');
        }

        $result = ['fetched' => 0, 'saved' => 0, 'duplicates' => 0];
        $failed = [];

        foreach ($this->accounts as $username) {
            $response = Http::withToken($token)
                ->withOptions(['force_ip_resolve' => 'v4'])
                ->connectTimeout(30)
                ->timeout(60)
                ->get("https://graph.facebook.com/v25.0/$userId", [
                    'fields' => "business_discovery.username($username){media.limit(25){id,caption,media_type,permalink,timestamp,media_url,thumbnail_url}}",
                ]);

            if ($response->failed()) {
                $failed[] = "$username: " . $response->json('error.message');
                continue;
            }

            foreach ($response->json('business_discovery.media.data', []) as $item) {
                $this->save($result, 'Instagram', [
                    'id' => $item['id'],
                    'url' => $item['permalink'] ?? null,
                    'text' => $item['caption'] ?? '',
                    'author' => $username,
                    'type' => ($item['media_type'] ?? '') === 'VIDEO' ? 'video' : 'image',
                    'date' => $item['timestamp'] ?? null,
                    'image' => ($item['media_type'] ?? '') === 'VIDEO'
                    ? ($item['thumbnail_url'] ?? null)
                    : ($item['media_url'] ?? null),
                ]);
            }
        }

        foreach ($failed as $message) {
            logger()->warning("Instagram $message");
        }

        if (count($failed) === count($this->accounts)) {
            throw new \RuntimeException(implode(' | ', $failed));
        }

        return $result;
    }

    protected function fetch(string $token, string $path, string $fields): array
    {
        return Http::withToken($token)
            ->withOptions(['force_ip_resolve' => 'v4'])
            ->connectTimeout(30)
            ->timeout(60)
            ->get("https://graph.facebook.com/v25.0/$path", ['fields' => $fields, 'limit' => 25])
            ->throw()
            ->json('data', []);
    }

    protected function save(array &$result, string $platform, array $post): void
    {
        $result['fetched']++;
        $region = $this->detectRegion($post['text']);

        if (!$region || !$post['url']) {
            return;
        }

        $article = ScrapedArticle::updateOrCreate(
            ['url_hash' => hash('sha256', $post['url'])],
            [
                'source_name' => $platform,
                'source_type' => 'social_media',
                'platform' => $platform,
                'author_name' => $post['author'],
                'content_type' => $post['type'],
                'title' => Str::limit($post['text'], 150),
                'excerpt' => Str::limit($post['text'], 1000),
                'raw_content' => $post['text'],
                'url' => $post['url'],
                'external_id' => $post['id'],
                'matched_region' => $region,
                'published_at' => $post['date']
                    ? Carbon::parse($post['date'])->setTimezone(config('app.timezone'))
                    : null,
                'fetched_at' => now(),
            ]
        );
        if (!empty($post['image'])) {
        $article->image_url = $post['image'];
        $article->save();
        }
        $article->wasRecentlyCreated ? $result['saved']++ : $result['duplicates']++;
    }
}