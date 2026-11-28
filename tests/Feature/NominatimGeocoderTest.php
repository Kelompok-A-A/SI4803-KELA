<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Services\Geocoding\NominatimGeocoder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Tests\TestCase;

/** PBI 11: geocoding nama lokasi menjadi koordinat (Nominatim). */
class NominatimGeocoderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Sleep::fake();

        config([
            'services.geocoder.url' => 'https://nominatim.test/search',
            'services.geocoder.email' => 'tes@example.com',
        ]);
    }

    public function test_returns_coordinates_and_sends_expected_request(): void
    {
        [$lat, $lng] = $this->insideBandung();

        Http::fake(['nominatim.test/*' => Http::response([
            ['lat' => (string) $lat, 'lon' => (string) $lng, 'display_name' => 'Dago, Bandung'],
        ], 200)]);

        $result = app(NominatimGeocoder::class)->geocode('Dago');

        $this->assertEqualsWithDelta($lat, $result['latitude'], 0.000001);
        $this->assertEqualsWithDelta($lng, $result['longitude'], 0.000001);
        $this->assertSame('Dago, Bandung', $result['display_name']);

        Http::assertSent(function (Request $request) {
            $query = $this->queryOf($request);
            $bounds = Event::BANDUNG_BOUNDS;

            return $query['q'] === 'Dago, Bandung'
                && $query['format'] === 'jsonv2'
                && $query['limit'] === '1'
                && $query['countrycodes'] === 'id'
                && $query['bounded'] === '1'
                && $query['email'] === 'tes@example.com'
                && $query['viewbox'] === implode(',', [
                    $bounds['lng_min'], $bounds['lat_max'], $bounds['lng_max'], $bounds['lat_min'],
                ])
                && str_contains($request->header('User-Agent')[0] ?? '', 'tes@example.com');
        });
    }

    public function test_city_name_is_not_appended_twice(): void
    {
        Http::fake(['nominatim.test/*' => Http::response([], 200)]);

        app(NominatimGeocoder::class)->geocode('Alun-Alun Bandung');

        Http::assertSent(fn (Request $request) => $this->queryOf($request)['q'] === 'Alun-Alun Bandung');
    }

    public function test_second_attempt_drops_the_most_specific_part(): void
    {
        [$lat, $lng] = $this->insideBandung();

        Http::fake(['nominatim.test/*' => Http::sequence()
            ->push([], 200)
            ->push([['lat' => (string) $lat, 'lon' => (string) $lng, 'display_name' => 'Kelurahan Dago']], 200)]);

        $result = app(NominatimGeocoder::class)->geocode('Warung Tidak Dikenal, Kelurahan Dago');

        $this->assertNotNull($result);

        $queries = [];
        Http::assertSent(function (Request $request) use (&$queries) {
            $queries[] = $this->queryOf($request)['q'];

            return true;
        });

        $this->assertSame([
            'Warung Tidak Dikenal, Kelurahan Dago, Bandung',
            'Kelurahan Dago, Bandung',
        ], $queries);
    }

    public function test_returns_null_after_two_failed_attempts(): void
    {
        Http::fake(['nominatim.test/*' => Http::response([], 200)]);

        $this->assertNull(app(NominatimGeocoder::class)->geocode('Tempat A, Tempat B, Tempat C'));

        Http::assertSentCount(2);
    }

    public function test_result_outside_bandung_is_rejected(): void
    {
        Http::fake(['nominatim.test/*' => Http::response([
            ['lat' => '-7.98', 'lon' => '112.63', 'display_name' => 'Malang'],
        ], 200)]);

        $this->assertNull(app(NominatimGeocoder::class)->geocode('Alun-Alun Malang'));
    }

    public function test_successful_result_is_cached(): void
    {
        [$lat, $lng] = $this->insideBandung();

        Http::fake(['nominatim.test/*' => Http::response([
            ['lat' => (string) $lat, 'lon' => (string) $lng, 'display_name' => 'Dago'],
        ], 200)]);

        $geocoder = app(NominatimGeocoder::class);
        $first = $geocoder->geocode('Dago');
        $second = $geocoder->geocode('  dago  ');

        $this->assertSame($first, $second);
        Http::assertSentCount(1);
    }

    public function test_service_errors_return_null_without_exception(): void
    {
        Http::fake(['nominatim.test/*' => Http::response('Too Many Requests', 429)]);

        $this->assertNull(app(NominatimGeocoder::class)->geocode('Dago'));
    }

    public function test_malformed_payload_returns_null(): void
    {
        Http::fake(['nominatim.test/*' => Http::response([
            ['lat' => 'bukan angka', 'lon' => null],
        ], 200)]);

        $this->assertNull(app(NominatimGeocoder::class)->geocode('Dago'));
    }

    public function test_blank_location_returns_null_without_calling_the_api(): void
    {
        Http::fake();

        $this->assertNull(app(NominatimGeocoder::class)->geocode('   '));
        $this->assertNull(app(NominatimGeocoder::class)->geocode(null));

        Http::assertNothingSent();
    }

    /** @return array{0: float, 1: float} */
    private function insideBandung(): array
    {
        $bounds = Event::BANDUNG_BOUNDS;

        return [
            round(($bounds['lat_min'] + $bounds['lat_max']) / 2, 6),
            round(($bounds['lng_min'] + $bounds['lng_max']) / 2, 6),
        ];
    }

    /** @return array<string, string> */
    private function queryOf(Request $request): array
    {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        return $query;
    }
}