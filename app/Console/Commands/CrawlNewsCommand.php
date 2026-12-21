<?php

namespace App\Console\Commands;

use App\Services\RssCrawlerService;

class CrawlNewsCommand extends BaseCrawlCommand
{
    protected $signature = 'news:crawl';

    protected $description = 'Mengambil berita RSS untuk wilayah Bandung Raya';

    public function handle(RssCrawlerService $crawler): int
    {
        return $this->runCrawl(fn () => $crawler->crawl(), [
            'start' => 'Memulai crawling berita Bandung Raya...',
            'done' => 'Crawling selesai!',
            'fetched_label' => 'Berita diperiksa',
            'saved_label' => 'Berita tersimpan',
            'duplicates_label' => 'Duplikat',
            'stats_method' => 'line',
        ]);
    }
}
