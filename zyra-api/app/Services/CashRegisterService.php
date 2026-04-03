<?php

namespace App\Services;

use App\Models\CashRegister;
use App\Models\Sale;
use carbon\Carbon;

class CashRegisterService
{
    public function open($data)
    {
        $user = auth()->user();


        $openCash = CashRegister::where('user_id', $user->id)
            ->whereNull('closed_at')
            ->first();

        if ($openCash) {

            return response()->json([
                'error' => 'Já existe um caixa aberto'
            ], 400);
        }

        $cash = CashRegister::create([
            'user_id' => $user->id,
            'opening_balance' => $data['opening_balance'],
            'opened_at' => Carbon::now()
        ]);

        return response()->json($cash, 201);
    }

    public function close($data)
    {
        $user = auth()->user();

        $cash = CashRegister::where('user_id', $user->id)
            ->whereNull('closed_at')
            ->first();

        if (!$cash) {
            return response()->json([
                'error' => 'Nenhum caixa aberto encontrado'
            ], 400);
        }

        // Calcular o total de vendas do caixa
        $totalSales = Sale::where('user_id', $user->id)
            ->whereBetween('created_at', [$cash->opened_at, Carbon::now()])
            ->sum('total');

        $cash->update([
            'closing_balance' => $data['closing_balance'],
            'total_sales' => $totalSales,
            'closed_at' => Carbon::now(),
            'notes' => $data['notes'] ?? null
        ]);

        return response()->json($cash, 200);
    }

    public function current()
    {
        return CashRegister::where('user_id', auth()->id())
            ->whereNull('closed_at')
            ->first();
    }
}
