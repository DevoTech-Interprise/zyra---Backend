<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'sale_price' => 'required|numeric|min:0',
        ]);

        return $this->service->create($request->all());
    }

    public function index()
    {
        return $this->service->list();
    }
}
