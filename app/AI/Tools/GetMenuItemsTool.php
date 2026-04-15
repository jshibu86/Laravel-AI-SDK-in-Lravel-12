<?php
namespace App\AI\Tools;

use Prism\Prism\Tool;
use Prism\Prism\ValueObjects\ToolOutput;
use App\Models\MenuItem;

class GetMenuItemsTool extends Tool
{
    public function name(): string { return 'get_menu_items'; }

    public function description(): string
    {
        return "Get menu items with category, cuisine, price, rating, dietary type. Use for menu queries, suggestions, popular items.";
    }

    public function parameters(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'filter' => [
                    'type'        => 'string',
                    'description' => 'Optional filter: cuisine type, dietary type, category name, or "popular" or "featured"'
                ],
            ],
            'required' => [],
        ];
    }

    public function handle(...$args): ToolOutput|string
    {
        $filter = $args['filter'] ?? $args[0] ?? '';

        $query = MenuItem::with('category')
            ->where('is_available', true);

        if ($filter === 'popular') {
            $query->orderBy('total_orders', 'desc')->take(10);
        } elseif ($filter === 'featured') {
            $query->where('is_featured', true);
        } elseif (!empty($filter)) {
            $query->where(function($q) use ($filter) {
                $q->where('cuisine_type', 'like', "%$filter%")
                  ->orWhere('dietary_type', 'like', "%$filter%")
                  ->orWhereHas('category', fn($q) => $q->where('name', 'like', "%$filter%"));
            });
        }

        $items = $query->get()->map(fn($item) => [
            'id'           => $item->id,
            'name'         => $item->name,
            'category'     => $item->category->name,
            'cuisine_type' => $item->cuisine_type,
            'dietary_type' => $item->dietary_type,
            'price'        => $item->price,
            'rating'       => $item->rating,
            'total_orders' => $item->total_orders,
            'calories'     => $item->calories,
            'prep_time'    => $item->preparation_time . ' mins',
            'description'  => $item->description,
            'is_featured'  => $item->is_featured,
        ]);

        return new ToolOutput(json_encode([
            'total' => $items->count(),
            'items' => $items
        ]));
    }
}