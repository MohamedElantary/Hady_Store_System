<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportResource;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {
    }

    public function index(Request $request): ReportResource
    {
        $summary = $this->reportService->summary(
            $request->all()
        );

        return new ReportResource($summary);
    }
}
