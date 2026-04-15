<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Starters',    'cuisine_type' => 'Mixed',      'description' => 'Appetizers and starters'],
            ['name' => 'Pizza',       'cuisine_type' => 'Italian',    'description' => 'Wood-fired and classic pizzas'],
            ['name' => 'Pasta',       'cuisine_type' => 'Italian',    'description' => 'Fresh pasta dishes'],
            ['name' => 'Burgers',     'cuisine_type' => 'American',   'description' => 'Gourmet burgers'],
            ['name' => 'Grills',      'cuisine_type' => 'BBQ',        'description' => 'Grilled meats and vegetables'],
            ['name' => 'Curries',     'cuisine_type' => 'Indian',     'description' => 'Authentic Indian curries'],
            ['name' => 'Rice & Noodles', 'cuisine_type' => 'Asian',   'description' => 'Asian rice and noodle dishes'],
            ['name' => 'Salads',      'cuisine_type' => 'Healthy',    'description' => 'Fresh and healthy salads'],
            ['name' => 'Desserts',    'cuisine_type' => 'Mixed',      'description' => 'Sweet treats and desserts'],
            ['name' => 'Beverages',   'cuisine_type' => 'Mixed',      'description' => 'Hot and cold drinks'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'         => $cat['name'],
                'slug'         => Str::slug($cat['name']),
                'cuisine_type' => $cat['cuisine_type'],
                'description'  => $cat['description'],
                'is_active'    => true,
            ]);
        }
    }
}