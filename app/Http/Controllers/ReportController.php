<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        // Total Sales Stats
        $dailySales = Order::whereDate('created_at', $today)->sum('total_amount');
        $weeklySales = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_amount');
        $monthlySales = Order::whereMonth('created_at', Carbon::now()->month)->sum('total_amount');

        // Top Selling Products
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->take(5)
            ->get();

        // Sales Trends (Last 7 Days) for Chart
        $trends = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Recent Transactions
        $transactions = Order::with('items.product')->latest()->take(10)->get();

        return Inertia::render('Reports/Index', [
            'stats' => [
                'daily' => $dailySales,
                'weekly' => $weeklySales,
                'monthly' => $monthlySales
            ],
            'topProducts' => $topProducts,
            'trends' => $trends,
            'transactions' => $transactions
        ]);
    }
}
