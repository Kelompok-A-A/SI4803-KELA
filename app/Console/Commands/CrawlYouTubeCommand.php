<?php

namespace App\Console\Commands;

use App\Services\YouTubeCrawlerService;

class CrawlYouTubeCommand extends BaseCrawlCommand
{
    protected $signature = 'youtube:crawl';

    protected $description = 'Mengambil data video YouTube terkait Bandung Raya';

    public function handle(YouTubeCrawlerService $crawler): int
    {
        return $this->runCrawl(fn () => $crawler->crawl(), [
            'start' => 'Memulai crawling YouTube...',
            'done' => 'Crawling YouTube selesai!',
        ]);
    }
}
