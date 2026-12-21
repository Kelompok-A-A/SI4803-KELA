<?php

namespace App\Services\Geocoding;

use App\Models\Event;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Sleep;

/**
 * PBI 11: mengubah nama lokasi menjadi koordinat lewat Nominatim (OpenStreetMap).
 * Bersifat "best effort": bila gagal atau tidak ketemu, hasilnya null dan
 * analyst menentukan titik sendiri di peta.
 */
class NominatimGeocoder
{
    private const MAX_ATTEMPTS = 2;

    private const CACHE_DAYS = 30;

    /** Jeda minimal antar permintaan (detik), sesuai kebijakan pemakaian Nominatim. */
    private const MIN_INTERVAL = 1.1;

    private static float $lastRequestAt = 0.0;

    /**
     * @return array{latitude: float, longitude: float, display_name: string}|null
     */
    public function geocode(?string $locationName): ?array
    {
        $locationName = trim((string) $locationName);

        if ($locationName === '') {
            return null;
        }

        $cacheKey = 'geocode:'.md5(mb_strtolower($locationName));
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        foreach ($this->candidates($locationName) as $query) {
            $result = $this->search($query);

            if ($result !== null) {
                Cache::put($cacheKey, $result, now()->addDays(self::CACHE_DAYS));

                return $result;
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    private function candidates(string $name): array
    {
        $segments = array_values(array_filter(
            array_map('trim', explode(',', $name)),
            fn (string $segment) => $segment !== ''
        ));

        if ($segments === []) {
            return [];
        }

        $withCity = function (array $parts): string {
            $text = implode(', ', $parts);

            return str_contains(mb_strtolower($text), 'bandung') ? $text : $text.', Bandung';
        };

        $candidates = [$withCity($segments)];

        if (count($segments) > 1) {
            $candidates[] = $withCity(array_slice($segments, 1));
        }

        return array_slice(array_values(array_unique($candidates)), 0, self::MAX_ATTEMPTS);
    }

    /**
     * @return array{latitude: float, longitude: float, display_name: string}|null
     */
    private function search(string $query): ?array
    {
        $bounds = Event::BANDUNG_BOUNDS;

        $params = [
            'q' => $query,
            'format' => 'jsonv2',
            'limit' => 1,
            'countrycodes' => 'id',
            // Urutan Nominatim: kiri, atas, kanan, bawah (lng_min, lat_max, lng_max, lat_min).
            'viewbox' => implode(',', [
                $bounds['lng_min'], $bounds['lat_max'], $bounds['lng_max'], $bounds['lat_min'],
            ]),
            'bounded' => 1,
        ];

        if (filled(config('services.geocoder.email'))) {
            $params['email'] = config('services.geocoder.email');
        }

        $this->throttle();

        try {
            $response = Http::withHeaders([
                'User-Agent' => $this->userAgent(),
                'Accept-Language' => 'id',
            ])
                ->timeout(10)
                ->get((string) config('services.geocoder.url'), $params);
        } catch (ConnectionException $e) {
            Log::warning('Geocoding gagal tersambung ke layanan Nominatim.');

            return null;
        }

        if ($response->failed()) {
            Log::warning('Geocoding ditolak layanan Nominatim.', ['status' => $response->status()]);

            return null;
        }

        $first = data_get($response->json(), '0');

        if (! is_array($first) || ! is_numeric($first['lat'] ?? null) || ! is_numeric($first['lon'] ?? null)) {
            return null;
        }

        $lat = (float) $first['lat'];
        $lng = (float) $first['lon'];

        // Pertahanan tambahan: hasil harus tetap berada di dalam batas Bandung.
        if ($lat < $bounds['lat_min'] || $lat > $bounds['lat_max']
            || $lng < $bounds['lng_min'] || $lng > $bounds['lng_max']) {
            return null;
        }

        return [
            'latitude' => $lat,
            'longitude' => $lng,
            'display_name' => (string) ($first['display_name'] ?? $query),
        ];
    }

    private function userAgent(): string
    {
        $email = config('services.geocoder.email');

        return 'SI4803-KELA-GIS/1.0'.(filled($email) ? " ({$email})" : '');
    }

    private function throttle(): void
    {
        $elapsed = microtime(true) - self::$lastRequestAt;

        if (self::$lastRequestAt > 0 && $elapsed < self::MIN_INTERVAL) {
            Sleep::usleep((int) ((self::MIN_INTERVAL - $elapsed) * 1_000_000));
        }

        self::$lastRequestAt = microtime(true);
    }
}