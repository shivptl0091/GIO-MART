<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request; 

class DashboardController extends Controller
{
      public function index()
    {
        /* ───── BASIC STATS ───── */
        $totalProducts = Product::count();
        $totalOrders   = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $totalUsers    = User::count();

        /* ───── TOP PRODUCTS ───── */
        $topProducts = OrderItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_sold'),
                DB::raw('SUM(qty * price) as total_revenue')
            )
            ->with(['product.category'])
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return (object)[
                    'name'          => $item->product->name ?? 'N/A',
                    'category'      => optional($item->product->category)->name,
                    'total_sold'    => (int) $item->total_sold,
                    'total_revenue' => (float) $item->total_revenue,
                ];
            });

        /* ───── TOP CATEGORIES ───── */
        $topCategories = Category::select(
                'categories.id',
                'categories.name',
                DB::raw('COALESCE(SUM(order_items.qty * order_items.price),0) as total_revenue')
            )
            ->join('products', 'products.category_id', '=', 'categories.id')
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        /* ───── MONTHLY SALES ───── */
        $monthlySales = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $monthlySalesLabels = [
            'Jan','Feb','Mar','Apr','May','Jun',
            'Jul','Aug','Sep','Oct','Nov','Dec'
        ];

        $monthlySalesData = collect(range(1, 12))
            ->map(function ($m) use ($monthlySales) {
                return (int) ($monthlySales[$m] ?? 0);
            })
            ->values();

        return view('dashboard', compact(
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'totalUsers',
            'topProducts',
            'topCategories',
            'monthlySalesLabels',
            'monthlySalesData'
        ));
    }



    public function dashboard()
{
    $totalOrders = Order::count();

    $totalRevenue = Order::where('payment_status', 'paid')->sum('total');

    // This week orders
    $thisWeekOrders = Order::whereBetween('created_at', [
        Carbon::now()->startOfWeek(),
        Carbon::now()->endOfWeek()
    ])->count();

    // Last week orders
    $lastWeekOrders = Order::whereBetween('created_at', [
        Carbon::now()->subWeek()->startOfWeek(),
        Carbon::now()->subWeek()->endOfWeek()
    ])->count();

    // Growth %
    $orderGrowthPercent = $lastWeekOrders > 0
        ? (($thisWeekOrders - $lastWeekOrders) / $lastWeekOrders) * 100
        : 100;

    $orderGrowthCount = $thisWeekOrders - $lastWeekOrders;

    // Revenue growth (same logic)
    $thisWeekRevenue = Order::where('payment_status', 'paid')
        ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
        ->sum('total');

    $lastWeekRevenue = Order::where('payment_status', 'paid')
        ->whereBetween('created_at', [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()])
        ->sum('total');

    $salesGrowthPercent = $lastWeekRevenue > 0
        ? (($thisWeekRevenue - $lastWeekRevenue) / $lastWeekRevenue) * 100
        : 100;

    return view('dashboard', compact(
        'totalOrders',
        'totalRevenue',
        'orderGrowthPercent',
        'orderGrowthCount',
        'salesGrowthPercent'
    ));
}
public function export(Request $request)
{
    $days = $request->days ?? 14;

    $orders = Order::where('created_at', '>=', Carbon::now()->subDays($days))
        ->orderBy('created_at', 'desc')
        ->get();

    $fileName = "orders_last_{$days}_days.csv";

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
    ];

    $columns = ['ID', 'Name', 'Phone', 'Total', 'Status', 'Date'];

    $callback = function () use ($orders, $columns) {
        $file = fopen('php://output', 'w');

        fputcsv($file, $columns);

        foreach ($orders as $order) {
            fputcsv($file, [
                $order->id,
                $order->full_name,
                $order->phone,
                $order->total_amount,
                $order->order_status,
                $order->created_at->format('Y-m-d'),
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

}