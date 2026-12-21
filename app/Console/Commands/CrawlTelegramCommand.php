<?php

namespace App\Console\Commands;

use App\Services\TelegramCrawlerService;

class CrawlTelegramCommand extends BaseCrawlCommand
{
    protected $signature = 'telegram:crawl';

    protected $description = 'Scraping channel publik Telegram terkait Bandung Raya';

    public function handle(TelegramCrawlerService $crawler): int
    {
        return $this->runCrawl(fn () => $crawler->crawl(), [
            'start' => 'Memulai scraping Telegram...',
            'failure_prefix' => 'Scraping gagal',
        ]);
    }
}
