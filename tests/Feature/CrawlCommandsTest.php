<?php

namespace Tests\Feature;

use App\Services\InstagramCrawlerService;
use App\Services\RssCrawlerService;
use App\Services\TelegramCrawlerService;
use App\Services\YouTubeCrawlerService;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class CrawlCommandsTest extends TestCase
{
    public function test_instagram_crawl_command_outputs_summary_and_returns_success(): void
    {
        $mock = Mockery::mock(InstagramCrawlerService::class);
        $mock->shouldReceive('crawl')->once()->andReturn([
            'fetched' => 10,
            'saved' => 4,
            'duplicates' => 6,
        ]);
        $this->app->instance(InstagramCrawlerService::class, $mock);

        $this->artisan('instagram:crawl')
            ->expectsOutput('Memulai crawling Instagram...')
            ->expectsOutput('Crawling Instagram selesai!')
            ->expectsOutput('Data ditemukan: 10')
            ->expectsOutput('Data berhasil disimpan: 4')
            ->expectsOutput('Data duplikat: 6')
            ->assertExitCode(0);
    }

    public function test_instagram_crawl_command_handles_exception_and_returns_failure(): void
    {
        $mock = Mockery::mock(InstagramCrawlerService::class);
        $mock->shouldReceive('crawl')->once()->andThrow(new RuntimeException('Token tidak valid'));
        $this->app->instance(InstagramCrawlerService::class, $mock);

        $this->artisan('instagram:crawl')
            ->expectsOutput('Memulai crawling Instagram...')
            ->expectsOutput('Crawling gagal: Token tidak valid')
            ->assertExitCode(1);
    }

    public function test_youtube_crawl_command_outputs_summary_and_returns_success(): void
    {
        $mock = Mockery::mock(YouTubeCrawlerService::class);
        $mock->shouldReceive('crawl')->once()->andReturn([
            'fetched' => 8,
            'saved' => 3,
            'duplicates' => 5,
        ]);
        $this->app->instance(YouTubeCrawlerService::class, $mock);

        $this->artisan('youtube:crawl')
            ->expectsOutput('Memulai crawling YouTube...')
            ->expectsOutput('Crawling YouTube selesai!')
            ->expectsOutput('Data ditemukan: 8')
            ->expectsOutput('Data berhasil disimpan: 3')
            ->expectsOutput('Data duplikat: 5')
            ->assertExitCode(0);
    }

    public function test_telegram_crawl_command_outputs_summary_and_handles_failure(): void
    {
        $successMock = Mockery::mock(TelegramCrawlerService::class);
        $successMock->shouldReceive('crawl')->once()->andReturn([
            'fetched' => 5,
            'saved' => 2,
            'duplicates' => 3,
        ]);
        $this->app->instance(TelegramCrawlerService::class, $successMock);

        $this->artisan('telegram:crawl')
            ->expectsOutput('Memulai scraping Telegram...')
            ->expectsOutput('Data ditemukan: 5')
            ->expectsOutput('Data berhasil disimpan: 2')
            ->expectsOutput('Data duplikat: 3')
            ->assertExitCode(0);

        $failMock = Mockery::mock(TelegramCrawlerService::class);
        $failMock->shouldReceive('crawl')->once()->andThrow(new RuntimeException('Channel kosong'));
        $this->app->instance(TelegramCrawlerService::class, $failMock);

        $this->artisan('telegram:crawl')
            ->expectsOutput('Memulai scraping Telegram...')
            ->expectsOutput('Scraping gagal: Channel kosong')
            ->assertExitCode(1);
    }

    public function test_news_crawl_command_outputs_summary_and_rss_errors(): void
    {
        $mock = Mockery::mock(RssCrawlerService::class);
        $mock->shouldReceive('crawl')->once()->andReturn([
            'fetched' => 12,
            'saved' => 7,
            'duplicates' => 5,
            'errors' => ['Detik Jabar: timeout'],
        ]);
        $this->app->instance(RssCrawlerService::class, $mock);

        $this->artisan('news:crawl')
            ->expectsOutput('Memulai crawling berita Bandung Raya...')
            ->expectsOutput('Crawling selesai!')
            ->expectsOutput('Berita diperiksa: 12')
            ->expectsOutput('Berita tersimpan: 7')
            ->expectsOutput('Duplikat: 5')
            ->expectsOutput('Ada sumber RSS yang gagal diakses:')
            ->expectsOutput('Detik Jabar: timeout')
            ->assertExitCode(0);
    }
}
