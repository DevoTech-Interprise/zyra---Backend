<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function create($data)
    {
        $user = auth()->user();
        $company = $user->company;
        $plan = $company->plan;

        //Verificar limite do plano
        $totalProducts = Product::count();

        if ($plan->max_products !== null && $totalProducts >= $plan->max_products) {
            return response()->json([
                'error' => 'Limite do plano atingido',
                'message' => 'Faça upgrade para adicionar mais produtos.'
            ], 403);
        }

        $product = Product::create([
            'company_id' => $company->id,
            'name' => $data['name'],
            'sku' => $data['sku'] ?? null,
            'cost_price' => $data['cost_price'] ?? 0,
            'sale_price' => $data['sale_price'],
            'stock' => $data['stock'] ?? 0,
            'min_stock' => $data['min_stock'] ?? 0,
        ]);

        return response()->json($product, 201);
    }

    public function list()
    {
        return Product::all();
    }
}
