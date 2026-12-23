<?php

namespace App\Console\Commands;

use App\Services\InstagramCrawlerService;

class CrawlInstagramCommand extends BaseCrawlCommand
{
    protected $signature = 'instagram:crawl';

    protected $description = 'Mengambil postingan Instagram terkait Bandung Raya';

    public function handle(InstagramCrawlerService $crawler): int
    {
        return $this->runCrawl(fn () => $crawler->crawl(), [
            'start' => 'Memulai crawling Instagram...',
            'done' => 'Crawling Instagram selesai!',
        ]);
    }
}