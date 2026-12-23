<?php

namespace App\Services;

use App\Models\ScrapedArticle;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TelegramCrawlerService extends YouTubeCrawlerService
{
    // Channel publik (tanpa @)
    protected array $channels = ['InfoDariAnda', 'infokajianbandung'];

    public function crawl(): array
    {
        $result = ['fetched' => 0, 'saved' => 0, 'duplicates' => 0];
        $failed = [];

        foreach ($this->channels as $channel) {
            $html = Http::withOptions(['force_ip_resolve' => 'v4'])
                ->connectTimeout(30)
                ->timeout(60)
                ->get("https://t.me/s/$channel?q=Bandung")
                ->throw()
                ->body();

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="UTF-8">' . preg_replace('~<br\s*/?>~i', "\n", $html));
            libxml_clear_errors();

            $xpath = new DOMXPath($dom);
            $messages = $xpath->query('//div[@data-post]');

            if ($messages->length === 0) {
                $failed[] = $channel;
                continue;
            }

            foreach ($messages as $message) {
                $result['fetched']++;

                $postId = $message->getAttribute('data-post');
                $text = trim($xpath->evaluate('string(.//div[contains(@class,"js-message_text")])', $message));
                $region = $this->detectRegion($text);

                if (!$region) {
                    continue;
                }

                $date = $xpath->evaluate('string(.//a[contains(@class,"tgme_widget_message_date")]/time/@datetime)', $message);
                $style = $xpath->evaluate('string(.//*[contains(@class,"tgme_widget_message_photo_wrap") or contains(@class,"tgme_widget_message_video_thumb")]/@style)', $message);
                $isVideo = $xpath->query('.//*[contains(@class,"tgme_widget_message_video_thumb")]', $message)->length > 0;
                $url = "https://t.me/$postId";

                $article = ScrapedArticle::updateOrCreate(
                    ['url_hash' => hash('sha256', $url)],
                    [
                        'source_name' => 'Telegram',
                        'source_type' => 'social_media',
                        'platform' => 'Telegram',
                        'author_name' => $channel,
                        'content_type' => $isVideo ? 'video' : 'post',
                        'title' => Str::limit(trim(preg_replace('~https?://\S+~', '', $text)) ?: $text, 150),
                        'excerpt' => Str::limit($text, 1000),
                        'raw_content' => $text,
                        'url' => $url,
                        'external_id' => $postId,
                        'matched_region' => $region,
                        'published_at' => $date
                            ? Carbon::parse($date)->setTimezone(config('app.timezone'))
                            : null,
                        'fetched_at' => now(),
                    ]
                );

                $article->wasRecentlyCreated ? $result['saved']++ : $result['duplicates']++;

                if (preg_match("~background-image:url\('([^']+)'\)~", $style, $image)) {
                    $article->image_url = $image[1];
                    $article->save();
                }
            }
        }

        if (count($failed) === count($this->channels)) {
            throw new \RuntimeException('Tidak ada postingan terbaca dari: ' . implode(', ', $failed));
        }

        return $result;
    }
}