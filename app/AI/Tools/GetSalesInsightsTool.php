<?php
namespace App\AI\Tools;

use Prism\Prism\Tool;
use Prism\Prism\ValueObjects\ToolOutput;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GetSalesInsightsTool extends Tool
{
    public function name(): string { return 'get_sales_insights'; }

    public function description(): string
    {
        return "Get sales data, revenue, order stats, top selling items, and trends. Use for sales analysis, revenue queries, performance insights.";
    }

    public function parameters(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'period' => [
                    'type'        => 'string',
                    'description' => 'Time period: today, yesterday, this_week, last_week, this_month, last_month, last_30_days, last_90_days'
                ],
            ],
            'required' => ['period'],
        ];
    }

    public function handle(...$args): ToolOutput|string
    {
        \Log::info("GetSalesInsightsTool raw args: " . json_encode($args));
        
        $period = $args['period'] ?? $args[0] ?? 'today';
        \Log::info("GetSalesInsightsTool called with period: " . $period);

        [$startDate, $endDate] = $this->getDateRange($period);
        \Log::info("Date range: " . $startDate . " to " . $endDate);

        $orders = Order::whereBetween('ordered_at', [$startDate, $endDate]);

        // Basic stats
        $totalOrders   = (clone $orders)->count();
        $totalRevenue  = (clone $orders)->where('payment_status', 'paid')->sum('total_amount');
        $avgOrderValue = $totalOrders > 0 ? round($totalRevenue / max((clone $orders)->where('payment_status', 'paid')->count(), 1), 2) : 0;
        $cancelledOrders = (clone $orders)->where('status', 'cancelled')->count();

        // Order type breakdown
        $byType = (clone $orders)->select('order_type', DB::raw('count(*) as count'), DB::raw('sum(total_amount) as revenue'))
            ->groupBy('order_type')
            ->get();

        // Payment method breakdown
        $byPayment = (clone $orders)->where('payment_status', 'paid')
            ->select('payment_method', DB::raw('count(*) as count'))
            ->groupBy('payment_method')
            ->get();

        // Top selling items
        $topItems = OrderItem::whereHas('order', function($q) use ($startDate, $endDate) {
                $q->whereBetween('ordered_at', [$startDate, $endDate])
                  ->where('payment_status', 'paid');
            })
            ->select('menu_item_id', 'item_name',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('menu_item_id', 'item_name')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // Daily revenue for the period
        $dailyRevenue = (clone $orders)->where('payment_status', 'paid')
            ->select(DB::raw('DATE(ordered_at) as date'), DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return new ToolOutput(json_encode([
            'period'         => $period,
            'date_range'     => ['from' => $startDate->toDateString(), 'to' => $endDate->toDateString()],
            'summary' => [
                'total_orders'    => $totalOrders,
                'total_revenue'   => round($totalRevenue, 2),
                'avg_order_value' => $avgOrderValue,
                'cancelled_orders'=> $cancelledOrders,
                'cancellation_rate' => $totalOrders > 0 ? round(($cancelledOrders / $totalOrders) * 100, 1) . '%' : '0%',
            ],
            'by_order_type'  => $byType,
            'by_payment'     => $byPayment,
            'top_items'      => $topItems,
            'daily_trend'    => $dailyRevenue,
        ]));
    }

    private function getDateRange(string $period): array
    {
        return match($period) {
            'today'        => [Carbon::today(),                  Carbon::now()],
            'yesterday'    => [Carbon::yesterday(),              Carbon::yesterday()->endOfDay()],
            'this_week'    => [Carbon::now()->startOfWeek(),     Carbon::now()],
            'last_week'    => [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()],
            'this_month'   => [Carbon::now()->startOfMonth(),    Carbon::now()],
            'last_month'   => [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()],
            'last_30_days' => [Carbon::now()->subDays(30),       Carbon::now()],
            'last_90_days' => [Carbon::now()->subDays(90),       Carbon::now()],
            default        => [Carbon::now()->subDays(30),       Carbon::now()],
        };
    }
}