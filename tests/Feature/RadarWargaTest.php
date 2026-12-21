<?php

namespace Tests\Feature;

use App\Http\Controllers\ScrapedArticleController;
use App\Models\ScrapedArticle;
use App\Services\InstagramCrawlerService;
use App\Services\RssCrawlerService;
use App\Services\TelegramCrawlerService;
use App\Services\YouTubeCrawlerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RadarWargaTest extends TestCase
{
    use RefreshDatabase;

    // Pengaman: batalkan kalau bukan database sementara, agar data asli tidak terhapus
    protected function beforeRefreshingDatabase()
    {
        $connection = config('database.default');

        if (config("database.connections.$connection.database") !== ':memory:') {
            $this->fail('Atur phpunit.xml ke SQLite :memory: dulu.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests(); // tidak boleh memanggil internet asli
    }

    public function test_tc01_crawl_berita(): void
    {
        $xml = '<rss><channel>
            <item><title>Banjir di Cimahi</title><link>https://contoh.test/1</link></item>
            <item><title>Macet di Surabaya</title><link>https://contoh.test/2</link></item>
        </channel></rss>';
        Http::fake(['*' => Http::response($xml)]);

        app(RssCrawlerService::class)->crawl();

        $this->assertDatabaseCount('scraped_articles', 1);
        $this->assertDatabaseHas('scraped_articles', ['source_type' => 'news', 'matched_region' => 'Kota Cimahi']);
    }

    public function test_tc02_crawl_youtube(): void
    {
        config(['services.youtube.key' => 'palsu']);
        Http::fake(['*' => Http::response(['items' => [[
            'id' => ['videoId' => 'abc123'],
            'snippet' => ['title' => 'Suasana Kota Bandung'],
        ]]])]);

        app(YouTubeCrawlerService::class)->crawl();

        $this->assertDatabaseCount('scraped_articles', 1);
        $this->assertDatabaseHas('scraped_articles', ['platform' => 'YouTube']);
    }

    public function test_tc03_crawl_instagram(): void
    {
        config(['services.instagram.access_token' => 'palsu', 'services.instagram.user_id' => '1']);
        Http::fake(['*' => Http::response(['business_discovery' => ['media' => ['data' => [[
            'id' => '10',
            'caption' => 'Acara di Lembang',
            'permalink' => 'https://instagram.com/p/contoh',
        ]]]]])]);

        app(InstagramCrawlerService::class)->crawl();

        $this->assertDatabaseCount('scraped_articles', 1);
        $this->assertDatabaseHas('scraped_articles', ['platform' => 'Instagram']);
    }

    public function test_tc04_scraping_telegram(): void
    {
        $html = '<div data-post="contoh/1">
            <div class="js-message_text">Pohon tumbang di Cimahi</div>
        </div>';
        Http::fake(['*' => Http::response($html)]);

        app(TelegramCrawlerService::class)->crawl();

        $this->assertDatabaseCount('scraped_articles', 1);
        $this->assertDatabaseHas('scraped_articles', ['platform' => 'Telegram']);
    }

    public function test_tc05_filter_platform(): void
    {
        $this->seedData();
        $this->assertSame(['Video lama'], $this->titles(['platform' => 'YouTube']));
    }

    public function test_tc06_filter_wilayah(): void
    {
        $this->seedData();
        $this->assertSame(['Foto baru'], $this->titles(['region' => 'Kota Cimahi']));
    }

    public function test_tc07_pencarian(): void
    {
        $this->seedData();
        $this->assertSame(['Video lama'], $this->titles(['search' => 'Video']));
    }

    public function test_tc08_urutan_terbaru_dan_terlama(): void
    {
        $this->seedData();
        $this->assertSame(['Foto baru', 'Video lama'], $this->titles(['sort' => 'newest']));
        $this->assertSame(['Video lama', 'Foto baru'], $this->titles(['sort' => 'oldest']));
    }

    private function seedData(): void
    {
        $rows = [
            ['Video lama', 'YouTube', 'Kota Bandung', now()->subDays(5)],
            ['Foto baru', 'Instagram', 'Kota Cimahi', now()],
        ];

        foreach ($rows as [$title, $platform, $region, $date]) {
            ScrapedArticle::create([
                'source_name' => $platform,
                'source_type' => 'social_media',
                'platform' => $platform,
                'title' => $title,
                'url' => "https://contoh.test/$platform",
                'url_hash' => hash('sha256', $platform),
                'matched_region' => $region,
                'published_at' => $date,
                'fetched_at' => now(),
            ]);
        }
    }

    private function titles(array $filter): array
    {
        $view = app(ScrapedArticleController::class)->index(Request::create('/', 'GET', $filter));

        return collect($view->getData()['articles']->items())->pluck('title')->all();
    }
}