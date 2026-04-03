<?php

namespace App\Http\Controllers;

use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected $service;

    public function __construct(SaleService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'payment_method' => 'required',
            'items' => 'required|array|min:1',
        ]);

        return $this->service->create($request->all());
    }
}
