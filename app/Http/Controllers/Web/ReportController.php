<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    public function index()
    {
        $reportsByYear = $this->reportService->getGroupedByYear();
        return view('web.reports.index', compact('reportsByYear'));
    }
}
