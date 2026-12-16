<?php

namespace App\Http\Controllers;

use App\Http\Requests\MorphogeneticPeriodRequest;
use App\Services\Morphogenetic\MorphogeneticAnalysisService;

class CommunityLeaderMorphogeneticController extends Controller
{
    public function __construct(private MorphogeneticAnalysisService $analysis)
    {
    }

    public function index(MorphogeneticPeriodRequest $request)
    {
        $start = $request->startDate();
        $end   = $request->endDate();

        return view('dashboard.morphogenetic', [
            'startDate' => $start,
            'endDate'   => $end,
        ] + $this->analysis->analyze($start, $end));
    }
}