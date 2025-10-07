<?php
require_once 'config/database.php';

try {
    $db = new Database();
    
    // Map our category slugs to existing category IDs or create new ones
    $category_mapping = [
        'electronics' => 'Electronics',
        'fashion' => 'Fashion', 
        'home' => 'Home & Garden',
        'automotive' => 'Automotive',
        'sports' => 'Sports & Fitness',
        'beauty' => 'Beauty & Care',
        'books' => 'Books & Media',
        'grocery' => 'Grocery'
    ];
    
    // Get existing categories
    $existing_categories = $db->fetchAll('SELECT id, name, slug FROM categories');
    $category_lookup = [];
    foreach($existing_categories as $cat) {
        $category_lookup[$cat['name']] = $cat['id'];
    }
    
    // Define products for each category
    $categories_data = [
        'Electronics' => [
            ['name' => 'iPhone 15 Pro Max', 'description' => 'Latest Apple smartphone with advanced camera system', 'price' => 129900],
            ['name' => 'Samsung Galaxy S24 Ultra', 'description' => 'Premium Android phone with S Pen', 'price' => 119999],
            ['name' => 'MacBook Pro M3', 'description' => 'Professional laptop with M3 chip', 'price' => 159900],
            ['name' => 'Dell XPS 13', 'description' => 'Ultrabook with InfinityEdge display', 'price' => 89990],
            ['name' => 'Sony WH-1000XM5', 'description' => 'Noise-cancelling wireless headphones', 'price' => 29990],
            ['name' => 'AirPods Pro 2', 'description' => 'Active noise cancellation earbuds', 'price' => 24900],
            ['name' => 'iPad Air 5th Gen', 'description' => 'Powerful tablet with M1 chip', 'price' => 54900],
            ['name' => 'Samsung 55" 4K TV', 'description' => 'Smart TV with Crystal UHD display', 'price' => 45990],
            ['name' => 'PlayStation 5', 'description' => 'Next-gen gaming console', 'price' => 54990],
            ['name' => 'Nintendo Switch OLED', 'description' => 'Gaming console with OLED screen', 'price' => 34990]
        ],
        'Fashion' => [
            ['name' => 'Nike Air Max 270', 'description' => 'Comfortable running shoes with Max Air', 'price' => 12995],
            ['name' => 'Levi\'s 501 Original Jeans', 'description' => 'Classic straight fit denim jeans', 'price' => 3995],
            ['name' => 'Zara Cotton T-Shirt', 'description' => 'Premium cotton basic t-shirt', 'price' => 1295],
            ['name' => 'Adidas Ultraboost 22', 'description' => 'High-performance running shoes', 'price' => 15995],
            ['name' => 'H&M Summer Dress', 'description' => 'Elegant floral summer dress', 'price' => 2295],
            ['name' => 'Puma Classic Sneakers', 'description' => 'Retro-style canvas sneakers', 'price' => 5995],
            ['name' => 'Uniqlo Heattech Shirt', 'description' => 'Thermal long-sleeve shirt', 'price' => 1995],
            ['name' => 'Vans Old Skool', 'description' => 'Iconic skateboarding shoes', 'price' => 6995],
            ['name' => 'Gap Hoodie', 'description' => 'Comfortable cotton hoodie', 'price' => 3995],
            ['name' => 'Converse Chuck Taylor', 'description' => 'Classic canvas high-top sneakers', 'price' => 5995]
        ],
        'Home & Garden' => [
            ['name' => 'IKEA MALM Bed Frame', 'description' => 'Modern platform bed with storage', 'price' => 12995],
            ['name' => 'Philips LED Bulbs Pack', 'description' => 'Energy-efficient LED light bulbs', 'price' => 1295],
            ['name' => 'Kitchen Knife Set', 'description' => 'Professional stainless steel knife set', 'price' => 3995],
            ['name' => 'Dyson V15 Vacuum', 'description' => 'Cordless stick vacuum cleaner', 'price' => 45990],
            ['name' => 'Garden Tools Set', 'description' => 'Complete gardening tool kit', 'price' => 2995],
            ['name' => 'Memory Foam Mattress', 'description' => 'Orthopedic memory foam mattress', 'price' => 15995],
            ['name' => 'Coffee Maker', 'description' => 'Programmable drip coffee maker', 'price' => 4995],
            ['name' => 'Air Purifier', 'description' => 'HEPA air purifier for allergies', 'price' => 12995],
            ['name' => 'Blender & Juicer', 'description' => 'High-speed blender with juicer attachment', 'price' => 6995],
            ['name' => 'Bed Sheet Set', 'description' => 'Premium cotton bed sheet set', 'price' => 1995]
        ],
        'Automotive' => [
            ['name' => 'Car Phone Mount', 'description' => 'Magnetic car phone holder', 'price' => 995],
            ['name' => 'Car Charger', 'description' => 'Fast charging car adapter', 'price' => 695],
            ['name' => 'Car Air Freshener', 'description' => 'Long-lasting car fragrance', 'price' => 295],
            ['name' => 'Car Floor Mats', 'description' => 'Rubber car floor mats set', 'price' => 1995],
            ['name' => 'Car Seat Covers', 'description' => 'Universal car seat covers', 'price' => 2995],
            ['name' => 'Car Dashboard Camera', 'description' => '1080p HD dash cam', 'price' => 4995],
            ['name' => 'Car Bluetooth Speaker', 'description' => 'Hands-free car speakerphone', 'price' => 1995],
            ['name' => 'Car Cleaning Kit', 'description' => 'Complete car cleaning supplies', 'price' => 1495],
            ['name' => 'Car Emergency Kit', 'description' => 'Roadside emergency assistance kit', 'price' => 2995],
            ['name' => 'Car Tire Pressure Gauge', 'description' => 'Digital tire pressure monitor', 'price' => 995]
        ],
        'Sports & Fitness' => [
            ['name' => 'Yoga Mat Premium', 'description' => 'Non-slip eco-friendly yoga mat', 'price' => 1995],
            ['name' => 'Dumbbell Set 10kg', 'description' => 'Adjustable weight dumbbell set', 'price' => 4995],
            ['name' => 'Resistance Bands', 'description' => 'Multi-level resistance band set', 'price' => 995],
            ['name' => 'Running Shoes', 'description' => 'Lightweight running shoes', 'price' => 8995],
            ['name' => 'Fitness Tracker', 'description' => 'Smart fitness watch with GPS', 'price' => 12995],
            ['name' => 'Protein Powder', 'description' => 'Whey protein supplement', 'price' => 2995],
            ['name' => 'Water Bottle', 'description' => 'Insulated stainless steel bottle', 'price' => 1295],
            ['name' => 'Jump Rope', 'description' => 'Adjustable speed jump rope', 'price' => 695],
            ['name' => 'Pilates Ring', 'description' => 'Flexibility and strength training ring', 'price' => 1995],
            ['name' => 'Foam Roller', 'description' => 'Massage and recovery foam roller', 'price' => 1495]
        ],
        'Beauty & Care' => [
            ['name' => 'Skincare Routine Set', 'description' => 'Complete daily skincare kit', 'price' => 3995],
            ['name' => 'Makeup Brush Set', 'description' => 'Professional makeup brush collection', 'price' => 1995],
            ['name' => 'Hair Dryer', 'description' => 'Ionic hair dryer with diffuser', 'price' => 4995],
            ['name' => 'Face Moisturizer', 'description' => 'Hydrating face cream with SPF', 'price' => 1295],
            ['name' => 'Lipstick Set', 'description' => 'Matte lipstick color collection', 'price' => 2995],
            ['name' => 'Shampoo & Conditioner', 'description' => 'Sulfate-free hair care duo', 'price' => 1995],
            ['name' => 'Body Lotion', 'description' => 'Nourishing body moisturizer', 'price' => 995],
            ['name' => 'Nail Polish Set', 'description' => 'Long-lasting nail polish colors', 'price' => 1495],
            ['name' => 'Facial Cleanser', 'description' => 'Gentle foaming face wash', 'price' => 895],
            ['name' => 'Eye Cream', 'description' => 'Anti-aging eye treatment cream', 'price' => 2495]
        ],
        'Books & Media' => [
            ['name' => 'Programming Book', 'description' => 'Learn Python programming language', 'price' => 1295],
            ['name' => 'Fiction Novel', 'description' => 'Bestselling mystery thriller', 'price' => 595],
            ['name' => 'Cookbook', 'description' => 'Healthy recipes cookbook', 'price' => 995],
            ['name' => 'Self-Help Book', 'description' => 'Personal development guide', 'price' => 795],
            ['name' => 'Children\'s Book', 'description' => 'Illustrated children\'s storybook', 'price' => 395],
            ['name' => 'History Book', 'description' => 'World history comprehensive guide', 'price' => 1595],
            ['name' => 'Biography', 'description' => 'Inspiring life story biography', 'price' => 895],
            ['name' => 'Science Book', 'description' => 'Popular science exploration book', 'price' => 1195],
            ['name' => 'Art Book', 'description' => 'Famous paintings art collection', 'price' => 1995],
            ['name' => 'Travel Guide', 'description' => 'Complete travel destination guide', 'price' => 1295]
        ],
        'Grocery' => [
            ['name' => 'Organic Honey', 'description' => 'Pure organic wildflower honey', 'price' => 495],
            ['name' => 'Olive Oil Extra Virgin', 'description' => 'Premium cold-pressed olive oil', 'price' => 695],
            ['name' => 'Quinoa Organic', 'description' => 'Superfood quinoa grain', 'price' => 795],
            ['name' => 'Almonds Raw', 'description' => 'Premium quality raw almonds', 'price' => 895],
            ['name' => 'Green Tea', 'description' => 'Antioxidant-rich green tea', 'price' => 395],
            ['name' => 'Dark Chocolate', 'description' => '70% cocoa dark chocolate bar', 'price' => 295],
            ['name' => 'Coconut Oil', 'description' => 'Virgin coconut cooking oil', 'price' => 495],
            ['name' => 'Dried Fruits Mix', 'description' => 'Healthy dried fruit assortment', 'price' => 695],
            ['name' => 'Whole Wheat Pasta', 'description' => 'Organic whole wheat pasta', 'price' => 395],
            ['name' => 'Sea Salt', 'description' => 'Natural Himalayan pink salt', 'price' => 195]
        ]
    ];
    
    // Add products to existing categories
    foreach($categories_data as $category_name => $products) {
        if (isset($category_lookup[$category_name])) {
            $category_id = $category_lookup[$category_name];
            echo "Adding products to existing category: {$category_name}<br>";
        } else {
            // Create new category
            $category_id = $db->insert('categories', [
                'name' => $category_name,
                'slug' => strtolower(str_replace([' ', '&'], ['-', ''], $category_name)),
                'description' => "Products in {$category_name} category"
            ]);
            echo "Created new category: {$category_name}<br>";
        }
        
        // Add products for this category
        foreach ($products as $product) {
            // Generate slug from product name
            $slug = strtolower(str_replace([' ', '&', '\'', '"', '(', ')', '[', ']', '{', '}', ',', '.', '!', '?', ':', ';'], ['-', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''], $product['name']));
            $slug = preg_replace('/-+/', '-', $slug); // Remove multiple dashes
            $slug = trim($slug, '-'); // Remove leading/trailing dashes
            
            $product_id = $db->insert('products', [
                'title' => $product['name'],
                'slug' => $slug,
                'description' => $product['description'],
                'price' => $product['price'],
                'category_id' => $category_id,
                'seller_id' => 1,
                'stock_quantity' => 100,
                'status' => 'active'
            ]);
            
            // Add primary image for product
            $db->insert('product_images', [
                'product_id' => $product_id,
                'image_path' => 'uploads/placeholder.jpg',
                'is_primary' => 1
            ]);
        }
        
        echo "Added 10 products to {$category_name}<br>";
    }
    
    echo "<br><strong>Success!</strong> All products have been added successfully!";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
