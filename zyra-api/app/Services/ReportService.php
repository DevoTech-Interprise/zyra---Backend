<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function dashboard()
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        // Vendas de hoje
        $salesToday = Sale::whereDate('created_at', $today)->sum('total');

        // Vendas do mês
        $salesMonth = Sale::where('created_at', '>=', $monthStart)->sum('total');

        // Total de vendas
        $totalSales = Sale::count();

        // Estoque baixo
        $lowStok = Product::whereColumn('stock', '<=', 'min_stock')->count();

        // Produtos mais vendidos
        $topProducts = SaleItem::select(
            'product_id',
            DB::raw('SUM(quantity) as total_sold')
        )
        ->groupBy('product_id')
        ->orderByDesc('total_sold')
        ->limit(5)
        ->get();

        // Lucro estimado
        $profit = SaleItem::join(
            'products', 'sale_items.product_id', '=', 'products.id'
        )
        ->select(
            DB::raw('SUM((sale_items.unit_price - products.cost_price) * sale_items.quantity) as profit')
        )
        ->value('profit');

        return response()->json([
            'sales_today' => $salesToday,
            'sales_month' => $salesMonth,
            'total_sales' => $totalSales,
            'low_stock' => $lowStok,
            'top_products' => $topProducts,
            'profit' => $profit ?? 0
        ]);
    }
}

?>
