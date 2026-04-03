<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

class ReportController extends Controller
{
    protected $service;

    public function __construct(ReportService $service)
    {
        $this->service = $service;
    }

    public function dashboard()
    {
        return $this->service->dashboard();
    }
}

?>
