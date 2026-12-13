<?php

namespace Tests\Feature;

use App\Services\Ai\AiServiceException;
use App\Services\Ai\EventExtractor;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Tests\TestCase;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;

/** PBI 11: layanan ekstraksi event dari teks berita lewat AI. */
class EventExtractorTest extends TestCase
{
    private const CLASSIFICATIONS = ['Kejadian', 'Prestasi', 'Inovasi'];

    private const REGIONS = ['Dago', 'Lembang'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-29 10:00:00', 'Asia/Jakarta'));

        config([
            'services.ai.key' => 'test-key',
            'services.ai.base_url' => 'https://ai.test/v1',
            'services.ai.model' => 'model-uji',
        ]);
    }

    public function test_extracts_structured_events_and_sends_expected_request(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([[
            'title' => 'Kerja Bakti Sungai Cikapundung',
            'description' => 'Warga membersihkan sungai.',
            'occurred_at' => '2026-11-14 07:30',
            'location_name' => 'Sungai Cikapundung, Dago',
            'classification' => 'Kejadian',
            'region' => 'Dago',
            'social_groups' => ['Karang Taruna RW 05'],
        ]]), 200)]);

        $events = $this->extract('Karang Taruna RW 05 kerja bakti di Dago.');

        $this->assertCount(1, $events);
        $this->assertSame('Kerja Bakti Sungai Cikapundung', $events[0]['title']);
        $this->assertSame('Warga membersihkan sungai.', $events[0]['description']);
        $this->assertSame('2026-11-14T07:30', $events[0]['occurred_at']);
        $this->assertSame('Sungai Cikapundung, Dago', $events[0]['location_name']);
        $this->assertSame('Kejadian', $events[0]['classification']);
        $this->assertSame('Dago', $events[0]['region']);
        $this->assertSame(['Karang Taruna RW 05'], $events[0]['social_groups']);

        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer test-key')
            && $request->url() === 'https://ai.test/v1/chat/completions'
            && $request['model'] === 'model-uji'
            && str_contains($request['messages'][0]['content'], 'Prestasi')
            && str_contains($request['messages'][0]['content'], 'Lembang')
            && str_contains($request['messages'][1]['content'], 'Karang Taruna RW 05 kerja bakti'));
    }

    public function test_markdown_fences_and_extra_text_are_tolerated(): void
    {
        $json = json_encode(['events' => [['title' => 'Event Berpagar']]]);

        Http::fake(['ai.test/*' => Http::response([
            'choices' => [['message' => ['content' => "Berikut hasilnya:\n```json\n{$json}\n```"]]],
        ], 200)]);

        $events = $this->extract('Teks apa saja.');

        $this->assertSame('Event Berpagar', $events[0]['title']);
    }

    public function test_unknown_classification_and_region_become_null(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([[
            'title' => 'Event A',
            'classification' => 'Bencana Alam',
            'region' => 'Cimahi',
        ], [
            'title' => 'Event B',
            'classification' => 'prestasi',
            'region' => 'LEMBANG',
        ]]), 200)]);

        $events = $this->extract('Teks apa saja.');

        $this->assertNull($events[0]['classification']);
        $this->assertNull($events[0]['region']);
        $this->assertSame('Prestasi', $events[1]['classification']);
        $this->assertSame('Lembang', $events[1]['region']);
    }

    public function test_dates_are_validated_and_normalized(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([
            ['title' => 'A', 'occurred_at' => '2026-11-14 07:30'],
            ['title' => 'B', 'occurred_at' => '2026-11-14'],
            ['title' => 'C', 'occurred_at' => '2026-13-45 99:99'],
            ['title' => 'D', 'occurred_at' => 'kemarin'],
            ['title' => 'E', 'occurred_at' => null],
        ]), 200)]);

        $events = $this->extract('Teks apa saja.');

        $this->assertSame('2026-11-14T07:30', $events[0]['occurred_at']);
        $this->assertSame('2026-11-14T00:00', $events[1]['occurred_at']);
        $this->assertNull($events[2]['occurred_at']);
        $this->assertNull($events[3]['occurred_at']);
        $this->assertNull($events[4]['occurred_at']);
    }

    public function test_social_groups_are_cleaned(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([[
            'title' => 'Event A',
            'social_groups' => ['  Karang Taruna  ', 'karang taruna', '', 123, 'PKK'],
        ]]), 200)]);

        $events = $this->extract('Teks apa saja.');

        $this->assertSame(['Karang Taruna', 'PKK'], $events[0]['social_groups']);
    }

    public function test_untitled_events_are_skipped_and_empty_result_is_allowed(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([
            ['title' => '', 'description' => 'Tanpa judul'],
            'bukan objek',
        ]), 200)]);

        $this->assertSame([], $this->extract('Teks apa saja.'));
    }

    public function test_events_are_limited_to_five(): void
    {
        $many = array_map(fn ($i) => ['title' => "Event {$i}"], range(1, 8));

        Http::fake(['ai.test/*' => Http::response($this->reply($many), 200)]);

        $this->assertCount(5, $this->extract('Teks apa saja.'));
    }

    public function test_non_json_reply_is_rejected(): void
    {
        Http::fake(['ai.test/*' => Http::response([
            'choices' => [['message' => ['content' => 'Maaf, saya tidak bisa membantu.']]],
        ], 200)]);

        $this->expectException(AiServiceException::class);
        $this->expectExceptionMessage('tidak dapat dibaca');

        $this->extract('Teks apa saja.');
    }

    public function test_missing_api_key_fails_without_calling_the_api(): void
    {
        config(['services.ai.key' => null]);
        Http::fake();

        try {
            $this->extract('Teks apa saja.');
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $e) {
            $this->assertStringContainsString('AI_API_KEY', $e->getMessage());
        }

        Http::assertNothingSent();
    }

    public function test_blank_text_is_rejected_without_calling_the_api(): void
    {
        Http::fake();

        $this->expectException(AiServiceException::class);

        try {
            $this->extract("   \n  ");
        } finally {
            Http::assertNothingSent();
        }
    }

    public function test_temporary_503_is_retried(): void
    {
        Sleep::fake();

        Http::fake(['ai.test/*' => Http::sequence()
            ->push('Layanan sibuk', 503)
            ->push($this->reply([['title' => 'Berhasil setelah ulang']]), 200)]);

        $events = $this->extract('Teks apa saja.');

        $this->assertSame('Berhasil setelah ulang', $events[0]['title']);
        Http::assertSentCount(2);
    }

    public function test_persistent_503_gives_friendly_error(): void
    {
        Sleep::fake();

        Http::fake(['ai.test/*' => Http::response('Layanan sibuk', 503)]);

        try {
            $this->extract('Teks apa saja.');
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $e) {
            $this->assertStringContainsString('sibuk', $e->getMessage());
            $this->assertStringNotContainsString('test-key', $e->getMessage());
        }

        Http::assertSentCount(2);
    }

    public function test_invalid_key_is_not_retried(): void
    {
        Sleep::fake();

        Http::fake(['ai.test/*' => Http::response('Unauthorized', 401)]);

        try {
            $this->extract('Teks apa saja.');
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $e) {
            $this->assertStringContainsString('AI_API_KEY', $e->getMessage());
        }

        Http::assertSentCount(1);
    }

    public function test_unknown_model_gives_a_hint(): void
    {
        Http::fake(['ai.test/*' => Http::response('Not found', 404)]);

        try {
            $this->extract('Teks apa saja.');
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $e) {
            $this->assertStringContainsString('AI_MODEL', $e->getMessage());
        }
    }

        public function test_common_ai_date_formats_are_normalized_to_wib(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([
            ['title' => 'A', 'occurred_at' => '2026-11-14 07:30:00'],
            ['title' => 'B', 'occurred_at' => '2026-11-14T07:30:00+07:00'],
            ['title' => 'C', 'occurred_at' => '2026-11-14T00:30:00Z'],
            ['title' => 'D', 'occurred_at' => '2026-11-14T07:30:00+0700'],
            ['title' => 'E', 'occurred_at' => '2026-11-14T07:30'],
        ]), 200)]);

        foreach ($this->extract('Teks apa saja.') as $event) {
            $this->assertSame('2026-11-14T07:30', $event['occurred_at'], $event['title']);
            $this->assertNull($event['occurred_at_note'], $event['title']);
        }
    }

    public function test_unusable_dates_come_with_a_reason(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([
            ['title' => 'A', 'occurred_at' => '2026-11-14'],
            ['title' => 'B', 'occurred_at' => null],
            ['title' => 'C', 'occurred_at' => 'kemarin'],
            ['title' => 'D', 'occurred_at' => '2026-12-25 10:00'],
            ['title' => 'E', 'occurred_at' => '2026-13-45 99:99'],
        ]), 200)]);

        $events = $this->extract('Teks apa saja.');

        $this->assertSame(['2026-11-14T00:00', 'date_only'], [$events[0]['occurred_at'], $events[0]['occurred_at_note']]);
        $this->assertSame([null, 'missing'], [$events[1]['occurred_at'], $events[1]['occurred_at_note']]);
        $this->assertSame([null, 'unreadable'], [$events[2]['occurred_at'], $events[2]['occurred_at_note']]);
        $this->assertSame('kemarin', $events[2]['occurred_at_raw']);
        $this->assertSame([null, 'future'], [$events[3]['occurred_at'], $events[3]['occurred_at_note']]);
        $this->assertSame([null, 'unreadable'], [$events[4]['occurred_at'], $events[4]['occurred_at_note']]);
    }

    public function test_prompt_tells_the_ai_todays_date_for_relative_dates(): void
    {
        Http::fake(['ai.test/*' => Http::response($this->reply([['title' => 'A']]), 200)]);

        $this->extract('Kemarin warga kerja bakti.');

        Http::assertSent(fn ($request) => str_contains($request['messages'][0]['content'], '2026-11-29')
            && str_contains($request['messages'][0]['content'], 'Minggu, 29 November 2026'));
    }

        public function test_bad_request_points_to_key_and_model_and_is_not_retried(): void
    {
        Sleep::fake();

        Http::fake(['ai.test/*' => Http::response('API key not valid', 400)]);

        try {
            $this->extract('Teks apa saja.');
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $e) {
            $this->assertStringContainsString('AI_API_KEY', $e->getMessage());
            $this->assertStringContainsString('AI_MODEL', $e->getMessage());
            $this->assertStringNotContainsString('test-key', $e->getMessage());
        }

        Http::assertSentCount(1);
    }

    public function test_connection_failure_gives_a_clear_message(): void
    {
        Sleep::fake();

        Http::fake(['ai.test/*' => fn () => throw new ConnectionException('cURL error 6: Could not resolve host')]);

        try {
            $this->extract('Teks apa saja.');
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $e) {
            $this->assertStringContainsString('terhubung', $e->getMessage());
            $this->assertStringNotContainsString('test-key', $e->getMessage());
        }
    }

    public function test_ssl_certificate_problem_gives_a_specific_hint(): void
    {
        Sleep::fake();

        Http::fake(['ai.test/*' => fn () => throw new ConnectionException(
            'cURL error 60: SSL certificate problem: unable to get local issuer certificate'
        )]);

        try {
            $this->extract('Teks apa saja.');
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $e) {
            $this->assertStringContainsString('curl.cainfo', $e->getMessage());
        }
    }

    /** @return array<int, array<string, mixed>> */
    private function extract(string $text): array
    {
        return app(EventExtractor::class)->extract($text, self::CLASSIFICATIONS, self::REGIONS);
    }

    /** @param array<int, mixed> $events */
    private function reply(array $events): array
    {
        return ['choices' => [['message' => ['content' => json_encode(['events' => $events])]]]];
    }
}