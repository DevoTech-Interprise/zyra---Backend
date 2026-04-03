<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function create($data)
    {
        $user = auth()->user();

        return DB::transaction(function () use ($data, $user) {

            $total = 0;

            // 🔒 Validar estoque antes
            foreach ($data['items'] as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'error' => 'Estoque insuficiente',
                        'product' => $product->name
                    ], 400);
                }
            }

            // 🧾 Criar venda
            $sale = Sale::create([
                'user_id' => $user->id,
                'payment_method' => $data['payment_method'],
                'status' => 'paid',
                'total' => 0
            ]);

            // 📦 Criar itens + baixar estoque
            foreach ($data['items'] as $item) {

                $product = Product::find($item['product_id']);

                $itemTotal = $product->sale_price * $item['quantity'];
                $total += $itemTotal;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->sale_price,
                    'total' => $itemTotal
                ]);

                // 🔻 Baixa de estoque
                $product->decrement('stock', $item['quantity']);
            }

            // 💰 Atualizar total da venda
            $sale->update(['total' => $total]);

            return response()->json($sale->load('items'));
        });
    }
}
