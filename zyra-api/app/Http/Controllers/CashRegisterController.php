<?php

namespace App\Http\Controllers;


use App\Services\CashRegisterService;
use Illuminate\Http\Request;

class CashRegisterController extends Controller
{
    protected $service;

    public function __construct(CashRegisterService $service)
    {
        $this->service = $service;
    }

    public function open(Request $request)
    {
        $this->validate($request, [
            'opening_balance' => 'required|numeric',
        ]);

        return $this->service->open($request->all());
    }

    public function close(Request $request)
    {
        $this->validate($request, [
            'closing_balance' => 'required|numeric',
        ]);

        return $this->service->close($request->all());
    }

    public function current()
    {
        return $this->service->current();
    }
}
