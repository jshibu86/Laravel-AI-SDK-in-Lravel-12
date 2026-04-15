<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuItemSeeder extends Seeder
{
    public function run()
    {
        $items = [
            // Starters
            ['category' => 'Starters', 'name' => 'Garlic Bread',         'cuisine' => 'Italian',  'price' => 4.99,  'cost' => 1.50, 'dietary' => 'veg',     'calories' => 180, 'prep' => 5,  'desc' => 'Toasted bread with garlic butter and herbs'],
            ['category' => 'Starters', 'name' => 'Chicken Wings',        'cuisine' => 'American', 'price' => 9.99,  'cost' => 3.50, 'dietary' => 'non-veg', 'calories' => 320, 'prep' => 15, 'desc' => 'Crispy wings with choice of sauce'],
            ['category' => 'Starters', 'name' => 'Veg Spring Rolls',     'cuisine' => 'Asian',    'price' => 6.99,  'cost' => 2.00, 'dietary' => 'vegan',   'calories' => 220, 'prep' => 10, 'desc' => 'Crispy rolls filled with mixed vegetables'],
            ['category' => 'Starters', 'name' => 'Soup of the Day',      'cuisine' => 'Mixed',    'price' => 5.99,  'cost' => 1.80, 'dietary' => 'veg',     'calories' => 150, 'prep' => 8,  'desc' => 'Fresh homemade soup served with bread'],

            // Pizza
            ['category' => 'Pizza', 'name' => 'Margherita Pizza',        'cuisine' => 'Italian',  'price' => 12.99, 'cost' => 4.00, 'dietary' => 'veg',     'calories' => 800, 'prep' => 20, 'desc' => 'Classic tomato, mozzarella, and basil'],
            ['category' => 'Pizza', 'name' => 'Pepperoni Pizza',         'cuisine' => 'Italian',  'price' => 14.99, 'cost' => 5.00, 'dietary' => 'non-veg', 'calories' => 950, 'prep' => 20, 'desc' => 'Loaded with pepperoni and mozzarella'],
            ['category' => 'Pizza', 'name' => 'BBQ Chicken Pizza',       'cuisine' => 'American', 'price' => 15.99, 'cost' => 5.50, 'dietary' => 'non-veg', 'calories' => 980, 'prep' => 20, 'desc' => 'BBQ sauce, chicken, onions, peppers'],
            ['category' => 'Pizza', 'name' => 'Veggie Supreme Pizza',    'cuisine' => 'Italian',  'price' => 13.99, 'cost' => 4.50, 'dietary' => 'veg',     'calories' => 750, 'prep' => 20, 'desc' => 'Loaded with fresh seasonal vegetables'],

            // Pasta
            ['category' => 'Pasta', 'name' => 'Spaghetti Bolognese',     'cuisine' => 'Italian',  'price' => 13.99, 'cost' => 4.50, 'dietary' => 'non-veg', 'calories' => 720, 'prep' => 18, 'desc' => 'Classic meat sauce with spaghetti'],
            ['category' => 'Pasta', 'name' => 'Penne Arrabbiata',        'cuisine' => 'Italian',  'price' => 11.99, 'cost' => 3.50, 'dietary' => 'vegan',   'calories' => 580, 'prep' => 15, 'desc' => 'Spicy tomato sauce with penne'],
            ['category' => 'Pasta', 'name' => 'Fettuccine Alfredo',      'cuisine' => 'Italian',  'price' => 12.99, 'cost' => 4.00, 'dietary' => 'veg',     'calories' => 820, 'prep' => 15, 'desc' => 'Creamy parmesan sauce with fettuccine'],
            ['category' => 'Pasta', 'name' => 'Seafood Linguine',        'cuisine' => 'Italian',  'price' => 17.99, 'cost' => 7.00, 'dietary' => 'non-veg', 'calories' => 680, 'prep' => 20, 'desc' => 'Mixed seafood in white wine sauce'],

            // Burgers
            ['category' => 'Burgers', 'name' => 'Classic Beef Burger',   'cuisine' => 'American', 'price' => 12.99, 'cost' => 4.50, 'dietary' => 'non-veg', 'calories' => 750, 'prep' => 12, 'desc' => 'Beef patty with lettuce, tomato, cheese'],
            ['category' => 'Burgers', 'name' => 'Chicken Burger',        'cuisine' => 'American', 'price' => 11.99, 'cost' => 4.00, 'dietary' => 'non-veg', 'calories' => 620, 'prep' => 12, 'desc' => 'Grilled chicken with coleslaw and mayo'],
            ['category' => 'Burgers', 'name' => 'Veggie Burger',         'cuisine' => 'American', 'price' => 10.99, 'cost' => 3.50, 'dietary' => 'vegan',   'calories' => 520, 'prep' => 12, 'desc' => 'Plant-based patty with fresh toppings'],
            ['category' => 'Burgers', 'name' => 'Double Smash Burger',   'cuisine' => 'American', 'price' => 16.99, 'cost' => 6.00, 'dietary' => 'non-veg', 'calories' => 980, 'prep' => 15, 'desc' => 'Double smashed patties with special sauce'],

            // Grills
            ['category' => 'Grills', 'name' => 'Grilled Ribeye Steak',   'cuisine' => 'BBQ',      'price' => 28.99, 'cost' => 12.00, 'dietary' => 'non-veg', 'calories' => 850, 'prep' => 25, 'desc' => '300g ribeye with fries and salad'],
            ['category' => 'Grills', 'name' => 'BBQ Ribs',               'cuisine' => 'American', 'price' => 24.99, 'cost' => 10.00, 'dietary' => 'non-veg', 'calories' => 920, 'prep' => 30, 'desc' => 'Slow-cooked ribs with BBQ glaze'],
            ['category' => 'Grills', 'name' => 'Grilled Salmon',         'cuisine' => 'Mixed',    'price' => 22.99, 'cost' => 9.00,  'dietary' => 'non-veg', 'calories' => 480, 'prep' => 20, 'desc' => 'Atlantic salmon with lemon butter sauce'],
            ['category' => 'Grills', 'name' => 'Mixed Grill Platter',    'cuisine' => 'BBQ',      'price' => 32.99, 'cost' => 14.00, 'dietary' => 'non-veg', 'calories' => 1200, 'prep' => 35, 'desc' => 'Selection of grilled meats for sharing'],

            // Curries
            ['category' => 'Curries', 'name' => 'Butter Chicken',        'cuisine' => 'Indian',   'price' => 14.99, 'cost' => 5.00, 'dietary' => 'non-veg', 'calories' => 680, 'prep' => 20, 'desc' => 'Creamy tomato-based chicken curry'],
            ['category' => 'Curries', 'name' => 'Palak Paneer',          'cuisine' => 'Indian',   'price' => 12.99, 'cost' => 4.00, 'dietary' => 'veg',     'calories' => 520, 'prep' => 18, 'desc' => 'Cottage cheese in spinach gravy'],
            ['category' => 'Curries', 'name' => 'Lamb Rogan Josh',       'cuisine' => 'Indian',   'price' => 16.99, 'cost' => 7.00, 'dietary' => 'non-veg', 'calories' => 720, 'prep' => 25, 'desc' => 'Aromatic Kashmiri lamb curry'],
            ['category' => 'Curries', 'name' => 'Dal Makhani',           'cuisine' => 'Indian',   'price' => 11.99, 'cost' => 3.00, 'dietary' => 'vegan',   'calories' => 420, 'prep' => 15, 'desc' => 'Creamy black lentil curry'],

            // Rice & Noodles
            ['category' => 'Rice & Noodles', 'name' => 'Chicken Fried Rice',  'cuisine' => 'Asian', 'price' => 11.99, 'cost' => 3.50, 'dietary' => 'non-veg', 'calories' => 620, 'prep' => 15, 'desc' => 'Wok-fried rice with chicken and vegetables'],
            ['category' => 'Rice & Noodles', 'name' => 'Pad Thai',            'cuisine' => 'Asian', 'price' => 13.99, 'cost' => 4.50, 'dietary' => 'non-veg', 'calories' => 580, 'prep' => 15, 'desc' => 'Classic Thai noodles with shrimp'],
            ['category' => 'Rice & Noodles', 'name' => 'Vegetable Biryani',   'cuisine' => 'Indian','price' => 12.99, 'cost' => 4.00, 'dietary' => 'vegan',   'calories' => 550, 'prep' => 20, 'desc' => 'Fragrant basmati rice with vegetables'],
            ['category' => 'Rice & Noodles', 'name' => 'Beef Chow Mein',      'cuisine' => 'Asian', 'price' => 13.99, 'cost' => 4.50, 'dietary' => 'non-veg', 'calories' => 640, 'prep' => 15, 'desc' => 'Stir-fried noodles with beef and vegetables'],

            // Salads
            ['category' => 'Salads', 'name' => 'Caesar Salad',           'cuisine' => 'American', 'price' => 9.99,  'cost' => 2.50, 'dietary' => 'veg',     'calories' => 320, 'prep' => 8,  'desc' => 'Romaine, croutons, parmesan, caesar dressing'],
            ['category' => 'Salads', 'name' => 'Greek Salad',            'cuisine' => 'Mixed',    'price' => 8.99,  'cost' => 2.00, 'dietary' => 'vegan',   'calories' => 280, 'prep' => 8,  'desc' => 'Tomatoes, cucumber, olives, feta cheese'],
            ['category' => 'Salads', 'name' => 'Grilled Chicken Salad',  'cuisine' => 'Healthy',  'price' => 12.99, 'cost' => 4.00, 'dietary' => 'non-veg', 'calories' => 380, 'prep' => 12, 'desc' => 'Mixed greens with grilled chicken strips'],

            // Desserts
            ['category' => 'Desserts', 'name' => 'Chocolate Lava Cake',  'cuisine' => 'Mixed',    'price' => 7.99,  'cost' => 2.50, 'dietary' => 'veg',     'calories' => 480, 'prep' => 12, 'desc' => 'Warm chocolate cake with molten center'],
            ['category' => 'Desserts', 'name' => 'Tiramisu',             'cuisine' => 'Italian',  'price' => 6.99,  'cost' => 2.00, 'dietary' => 'veg',     'calories' => 420, 'prep' => 5,  'desc' => 'Classic Italian coffee dessert'],
            ['category' => 'Desserts', 'name' => 'Mango Sorbet',         'cuisine' => 'Asian',    'price' => 5.99,  'cost' => 1.50, 'dietary' => 'vegan',   'calories' => 180, 'prep' => 3,  'desc' => 'Refreshing mango sorbet'],
            ['category' => 'Desserts', 'name' => 'Cheesecake',           'cuisine' => 'American', 'price' => 6.99,  'cost' => 2.00, 'dietary' => 'veg',     'calories' => 450, 'prep' => 5,  'desc' => 'New York style cheesecake with berry coulis'],

            // Beverages
            ['category' => 'Beverages', 'name' => 'Fresh Orange Juice',  'cuisine' => 'Mixed',    'price' => 4.99,  'cost' => 1.00, 'dietary' => 'vegan',   'calories' => 120, 'prep' => 3,  'desc' => 'Freshly squeezed orange juice'],
            ['category' => 'Beverages', 'name' => 'Mango Lassi',         'cuisine' => 'Indian',   'price' => 4.99,  'cost' => 1.20, 'dietary' => 'veg',     'calories' => 180, 'prep' => 3,  'desc' => 'Chilled mango yogurt drink'],
            ['category' => 'Beverages', 'name' => 'Cappuccino',          'cuisine' => 'Italian',  'price' => 3.99,  'cost' => 0.80, 'dietary' => 'veg',     'calories' => 80,  'prep' => 3,  'desc' => 'Espresso with steamed milk foam'],
            ['category' => 'Beverages', 'name' => 'Sparkling Water',     'cuisine' => 'Mixed',    'price' => 2.99,  'cost' => 0.50, 'dietary' => 'vegan',   'calories' => 0,   'prep' => 1,  'desc' => 'Chilled sparkling mineral water'],
        ];

        foreach ($items as $item) {
            $category = Category::where('name', $item['category'])->first();
            if (!$category) continue;

            MenuItem::create([
                'category_id'      => $category->id,
                'name'             => $item['name'],
                'slug'             => Str::slug($item['name']),
                'description'      => $item['desc'],
                'cuisine_type'     => $item['cuisine'],
                'price'            => $item['price'],
                'cost_price'       => $item['cost'],
                'dietary_type'     => $item['dietary'],
                'calories'         => $item['calories'],
                'preparation_time' => $item['prep'],
                'is_available'     => true,
                'is_featured'      => in_array($item['name'], ['Butter Chicken', 'Pepperoni Pizza', 'Classic Beef Burger', 'Grilled Ribeye Steak']),
                'rating'           => round(rand(35, 50) / 10, 1),
                'total_orders'     => rand(10, 500),
            ]);
        }
    }
}