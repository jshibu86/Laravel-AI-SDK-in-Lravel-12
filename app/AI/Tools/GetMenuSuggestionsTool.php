<?php
namespace App\AI\Tools;

use Prism\Prism\Tool;
use Prism\Prism\ValueObjects\ToolOutput;
use App\Models\MenuItem;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class GetMenuSuggestionsTool extends Tool
{
    public function name(): string { return 'get_menu_suggestions'; }

    public function description(): string
    {
        return "Get smart menu suggestions based on popularity, profit margin, low performers, and trending items.";
    }

    public function parameters(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'type' => [
                    'type'        => 'string',
                    'description' => 'Suggestion type: best_sellers, high_margin, low_performers, trending, promote'
                ],
            ],
            'required' => ['type'],
        ];
    }

    public function handle(...$args): ToolOutput|string
    {
        $type = $args['type'] ?? $args[0] ?? 'best_sellers';

        $data = match($type) {
            'best_sellers'   => $this->getBestSellers(),
            'high_margin'    => $this->getHighMargin(),
            'low_performers' => $this->getLowPerformers(),
            'trending'       => $this->getTrending(),
            'promote'        => $this->getItemsToPromote(),
            default          => $this->getBestSellers(),
        };

        return new ToolOutput(json_encode($data));
    }

    private function getBestSellers(): array
    {
        $items = MenuItem::orderBy('total_orders', 'desc')
            ->take(10)
            ->with('category')
            ->get()
            ->map(fn($i) => [
                'name'         => $i->name,
                'category'     => $i->category->name,
                'total_orders' => $i->total_orders,
                'price'        => $i->price,
                'rating'       => $i->rating,
            ]);
        return ['type' => 'best_sellers', 'items' => $items];
    }

    private function getHighMargin(): array
    {
        $items = MenuItem::whereNotNull('cost_price')
            ->where('cost_price', '>', 0)
            ->get()
            ->map(fn($i) => [
                'name'          => $i->name,
                'price'         => $i->price,
                'cost_price'    => $i->cost_price,
                'profit_margin' => round((($i->price - $i->cost_price) / $i->price) * 100, 1) . '%',
                'profit'        => round($i->price - $i->cost_price, 2),
            ])
            ->sortByDesc('profit')
            ->take(10)
            ->values();
        return ['type' => 'high_margin', 'items' => $items];
    }

    private function getLowPerformers(): array
    {
        $items = MenuItem::where('is_available', true)
            ->orderBy('total_orders', 'asc')
            ->take(10)
            ->with('category')
            ->get()
            ->map(fn($i) => [
                'name'         => $i->name,
                'category'     => $i->category->name,
                'total_orders' => $i->total_orders,
                'price'        => $i->price,
                'rating'       => $i->rating,
                'suggestion'   => 'Consider promotion or price adjustment',
            ]);
        return ['type' => 'low_performers', 'items' => $items];
    }

    private function getTrending(): array
    {
        $items = OrderItem::whereHas('order', fn($q) =>
                $q->where('ordered_at', '>=', now()->subDays(7))
                  ->where('payment_status', 'paid'))
            ->select('item_name', DB::raw('SUM(quantity) as recent_orders'))
            ->groupBy('item_name')
            ->orderBy('recent_orders', 'desc')
            ->take(10)
            ->get();
        return ['type' => 'trending_this_week', 'items' => $items];
    }

    private function getItemsToPromote(): array
    {
        // High margin but low orders — ideal to promote
        $items = MenuItem::whereNotNull('cost_price')
            ->where('cost_price', '>', 0)
            ->where('total_orders', '<', 50)
            ->get()
            ->map(fn($i) => [
                'name'          => $i->name,
                'price'         => $i->price,
                'profit_margin' => round((($i->price - $i->cost_price) / $i->price) * 100, 1) . '%',
                'total_orders'  => $i->total_orders,
                'reason'        => 'High margin but low orders — great promotion candidate',
            ])
            ->sortByDesc('profit_margin')
            ->take(10)
            ->values();
        return ['type' => 'items_to_promote', 'items' => $items];
    }
}