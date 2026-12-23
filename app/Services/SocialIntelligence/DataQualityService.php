<?php

namespace App\Services\SocialIntelligence;

use App\Models\SocialActor;
use App\Models\SocialRelationship;

/**
 * Menjalankan pemeriksaan kelengkapan dan konsistensi data Social Dynamics.
 * Service ini hanya membaca data dan tidak melakukan perubahan otomatis.
 */
class DataQualityService
{
    /**
     * Menghasilkan metrik dan temuan kualitas data untuk dashboard.
     *
     * @return array{
     *     actorsWithoutRegion:int,
     *     relationshipsWithoutStartDate:int,
     *     relationshipsWithoutHistory:int,
     *     relationshipsWithInvalidDateRange:int,
     *     issues:array<int, string>,
     *     issueCount:int
     * }
     */
    public function analyze(): array
    {
        $actorsWithoutRegion = SocialActor::query()
            ->whereNull('region_id')
            ->count();

        $relationshipsWithoutStartDate = SocialRelationship::query()
            ->whereNull('started_at')
            ->count();

        $relationshipsWithoutHistory = SocialRelationship::query()
            ->doesntHave('histories')
            ->count();

        $relationshipsWithInvalidDateRange = SocialRelationship::query()
            ->whereNotNull('started_at')
            ->whereNotNull('ended_at')
            ->whereColumn('ended_at', '<', 'started_at')
            ->count();

        $issues = [];

        if ($actorsWithoutRegion > 0) {
            $issues[] = $actorsWithoutRegion . ' aktor belum memiliki wilayah.';
        }

        if ($relationshipsWithoutStartDate > 0) {
            $issues[] = $relationshipsWithoutStartDate . ' hubungan belum memiliki tanggal mulai.';
        }

        if ($relationshipsWithoutHistory > 0) {
            $issues[] = $relationshipsWithoutHistory . ' hubungan belum memiliki catatan histori.';
        }

        if ($relationshipsWithInvalidDateRange > 0) {
            $issues[] = $relationshipsWithInvalidDateRange . ' hubungan memiliki rentang tanggal yang tidak valid.';
        }

        return [
            'actorsWithoutRegion' => $actorsWithoutRegion,
            'relationshipsWithoutStartDate' => $relationshipsWithoutStartDate,
            'relationshipsWithoutHistory' => $relationshipsWithoutHistory,
            'relationshipsWithInvalidDateRange' => $relationshipsWithInvalidDateRange,
            'issues' => $issues,
            'issueCount' => count($issues),
        ];
    }
}
