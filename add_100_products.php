<?php
require_once 'config/database.php';

// Sample product data for 100 random products
$products = [
    // Electronics
    ['name' => 'Samsung Galaxy S24 Ultra', 'description' => 'Latest flagship smartphone with advanced camera system', 'price' => 129999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400'],
    ['name' => 'iPhone 15 Pro Max', 'description' => 'Premium smartphone with titanium design', 'price' => 159999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=400'],
    ['name' => 'MacBook Pro M3', 'description' => 'High-performance laptop for professionals', 'price' => 199999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400'],
    ['name' => 'Sony WH-1000XM5', 'description' => 'Noise-cancelling wireless headphones', 'price' => 29999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400'],
    ['name' => 'Samsung 55" QLED TV', 'description' => '4K Smart TV with quantum dot technology', 'price' => 89999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=400'],
    ['name' => 'Nintendo Switch OLED', 'description' => 'Gaming console with OLED display', 'price' => 35999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=400'],
    ['name' => 'iPad Air 5th Gen', 'description' => 'Powerful tablet with M1 chip', 'price' => 54999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400'],
    ['name' => 'Dell XPS 13', 'description' => 'Ultrabook with InfinityEdge display', 'price' => 129999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400'],
    ['name' => 'Canon EOS R5', 'description' => 'Professional mirrorless camera', 'price' => 299999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=400'],
    ['name' => 'AirPods Pro 2nd Gen', 'description' => 'Wireless earbuds with active noise cancellation', 'price' => 24999, 'category' => 'Electronics', 'image' => 'https://images.unsplash.com/photo-1572569511254-d8f925fe2cbb?w=400'],

    // Fashion
    ['name' => 'Nike Air Max 270', 'description' => 'Comfortable running shoes with Air Max technology', 'price' => 12999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400'],
    ['name' => 'Levi\'s 501 Original Jeans', 'description' => 'Classic straight-fit denim jeans', 'price' => 3999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400'],
    ['name' => 'Adidas Ultraboost 22', 'description' => 'Premium running shoes with Boost technology', 'price' => 15999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=400'],
    ['name' => 'Zara Cotton T-Shirt', 'description' => 'Comfortable cotton t-shirt for everyday wear', 'price' => 999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400'],
    ['name' => 'H&M Summer Dress', 'description' => 'Elegant summer dress with floral pattern', 'price' => 1999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400'],
    ['name' => 'Puma Suede Classic', 'description' => 'Timeless sneakers with suede upper', 'price' => 7999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400'],
    ['name' => 'Uniqlo Hoodie', 'description' => 'Comfortable fleece hoodie for casual wear', 'price' => 2999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400'],
    ['name' => 'Ray-Ban Aviator Sunglasses', 'description' => 'Classic aviator sunglasses with UV protection', 'price' => 15999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400'],
    ['name' => 'Calvin Klein Underwear Set', 'description' => 'Premium cotton underwear set', 'price' => 2499, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1583743814966-8936f37f4b39?w=400'],
    ['name' => 'Tommy Hilfiger Polo Shirt', 'description' => 'Classic polo shirt with embroidered logo', 'price' => 3999, 'category' => 'Fashion', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400'],

    // Home & Garden
    ['name' => 'IKEA MALM Bed Frame', 'description' => 'Modern bed frame with storage drawers', 'price' => 15999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400'],
    ['name' => 'Dyson V15 Vacuum Cleaner', 'description' => 'Cordless vacuum with laser dust detection', 'price' => 59999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Philips Hue Smart Bulbs', 'description' => 'Smart LED bulbs with app control', 'price' => 3999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'KitchenAid Stand Mixer', 'description' => 'Professional stand mixer for baking', 'price' => 45999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400'],
    ['name' => 'Tempur-Pedic Pillow', 'description' => 'Memory foam pillow for better sleep', 'price' => 8999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400'],
    ['name' => 'Nespresso Vertuo Coffee Machine', 'description' => 'Premium coffee machine with capsule system', 'price' => 24999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400'],
    ['name' => 'Bose SoundLink Speaker', 'description' => 'Portable Bluetooth speaker with great sound', 'price' => 12999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400'],
    ['name' => 'Dyson Air Purifier', 'description' => 'HEPA air purifier for clean indoor air', 'price' => 39999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Instant Pot Pressure Cooker', 'description' => 'Multi-functional electric pressure cooker', 'price' => 12999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400'],
    ['name' => 'Roomba i7+ Robot Vacuum', 'description' => 'Smart robot vacuum with self-emptying base', 'price' => 89999, 'category' => 'Home & Garden', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],

    // Sports & Fitness
    ['name' => 'Peloton Exercise Bike', 'description' => 'Interactive exercise bike with live classes', 'price' => 199999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400'],
    ['name' => 'Yoga Mat Premium', 'description' => 'Non-slip yoga mat for all fitness activities', 'price' => 1999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400'],
    ['name' => 'Dumbbell Set 20kg', 'description' => 'Adjustable dumbbell set for home gym', 'price' => 8999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400'],
    ['name' => 'Fitbit Versa 4', 'description' => 'Smart fitness tracker with GPS', 'price' => 19999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1544117519-31a4b719223d?w=400'],
    ['name' => 'Wilson Tennis Racket', 'description' => 'Professional tennis racket for all skill levels', 'price' => 7999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=400'],
    ['name' => 'Nike Basketball Shoes', 'description' => 'High-performance basketball shoes', 'price' => 12999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400'],
    ['name' => 'Resistance Bands Set', 'description' => 'Complete set of resistance bands for workouts', 'price' => 1499, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400'],
    ['name' => 'Garmin Forerunner 955', 'description' => 'Advanced GPS running watch', 'price' => 49999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1544117519-31a4b719223d?w=400'],
    ['name' => 'Protein Powder Whey', 'description' => 'Premium whey protein for muscle building', 'price' => 3999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1593095948071-474c5cc2989d?w=400'],
    ['name' => 'Cycling Helmet Safety', 'description' => 'Lightweight cycling helmet with ventilation', 'price' => 2999, 'category' => 'Sports & Fitness', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],

    // Automotive
    ['name' => 'Car Phone Mount', 'description' => 'Magnetic car phone mount with wireless charging', 'price' => 1999, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Dash Cam', 'description' => '4K dash cam with night vision', 'price' => 8999, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Air Freshener', 'description' => 'Premium car air freshener with long-lasting scent', 'price' => 499, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Seat Covers', 'description' => 'Waterproof car seat covers for protection', 'price' => 2999, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Floor Mats', 'description' => 'All-weather car floor mats with custom fit', 'price' => 1999, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Jump Starter Power Bank', 'description' => 'Portable jump starter with power bank function', 'price' => 5999, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Phone Charger', 'description' => 'Fast charging car phone charger with dual ports', 'price' => 999, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Cleaning Kit', 'description' => 'Complete car cleaning kit with microfiber towels', 'price' => 1499, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Tire Pressure Gauge', 'description' => 'Digital tire pressure gauge for safety', 'price' => 799, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Car Emergency Kit', 'description' => 'Comprehensive car emergency kit with first aid', 'price' => 3999, 'category' => 'Automotive', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],

    // Beauty & Personal Care
    ['name' => 'Dyson Hair Dryer', 'description' => 'Professional hair dryer with intelligent heat control', 'price' => 29999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400'],
    ['name' => 'SK-II Facial Treatment Essence', 'description' => 'Premium facial treatment essence for glowing skin', 'price' => 8999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=400'],
    ['name' => 'Oral-B Electric Toothbrush', 'description' => 'Smart electric toothbrush with app connectivity', 'price' => 5999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?w=400'],
    ['name' => 'Clarisonic Facial Cleansing Brush', 'description' => 'Deep cleansing facial brush for radiant skin', 'price' => 12999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=400'],
    ['name' => 'Foreo Luna 3 Facial Cleanser', 'description' => 'Silicone facial cleansing device with T-Sonic technology', 'price' => 15999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=400'],
    ['name' => 'La Mer Moisturizing Cream', 'description' => 'Luxury moisturizing cream with marine ingredients', 'price' => 49999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=400'],
    ['name' => 'GHD Hair Straightener', 'description' => 'Professional hair straightener with ceramic plates', 'price' => 19999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400'],
    ['name' => 'Chanel No. 5 Perfume', 'description' => 'Classic luxury perfume with timeless fragrance', 'price' => 8999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=400'],
    ['name' => 'Philips Norelco Electric Shaver', 'description' => 'Precision electric shaver for smooth shaving', 'price' => 7999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?w=400'],
    ['name' => 'Olaplex Hair Treatment', 'description' => 'Professional hair treatment for damaged hair', 'price' => 3999, 'category' => 'Beauty & Personal Care', 'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400'],

    // Books & Media
    ['name' => 'Kindle Paperwhite', 'description' => 'E-reader with waterproof design and built-in light', 'price' => 12999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400'],
    ['name' => 'The Psychology of Money', 'description' => 'Bestselling book about money and investing', 'price' => 399, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400'],
    ['name' => 'Atomic Habits Book', 'description' => 'Guide to building good habits and breaking bad ones', 'price' => 499, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400'],
    ['name' => 'Bluetooth Headphones', 'description' => 'Wireless noise-cancelling headphones for music', 'price' => 8999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400'],
    ['name' => 'Gaming Mouse RGB', 'description' => 'High-precision gaming mouse with RGB lighting', 'price' => 3999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400'],
    ['name' => 'Mechanical Keyboard', 'description' => 'RGB mechanical keyboard for gaming and typing', 'price' => 6999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400'],
    ['name' => 'Gaming Chair Ergonomic', 'description' => 'Comfortable gaming chair with lumbar support', 'price' => 19999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1592078615290-033ee584e267?w=400'],
    ['name' => 'Monitor 27" 4K', 'description' => 'Ultra HD monitor for work and entertainment', 'price' => 29999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400'],
    ['name' => 'Webcam HD Streaming', 'description' => 'High-definition webcam for video calls and streaming', 'price' => 4999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400'],
    ['name' => 'Microphone USB Podcast', 'description' => 'Professional USB microphone for podcasting', 'price' => 7999, 'category' => 'Books & Media', 'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400'],

    // Toys & Games
    ['name' => 'LEGO Creator Set', 'description' => 'Creative building blocks set for all ages', 'price' => 2999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Nerf Blaster Elite', 'description' => 'Foam dart blaster for outdoor fun', 'price' => 1999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Remote Control Drone', 'description' => 'HD camera drone with GPS and auto-return', 'price' => 19999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Board Game Monopoly', 'description' => 'Classic property trading board game', 'price' => 1499, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Puzzle 1000 Pieces', 'description' => 'High-quality jigsaw puzzle for relaxation', 'price' => 999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Action Figure Collectible', 'description' => 'Limited edition action figure for collectors', 'price' => 2999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'RC Car High Speed', 'description' => 'Remote control car with 2.4GHz radio', 'price' => 4999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Magic Set Beginner', 'description' => 'Complete magic tricks set for beginners', 'price' => 1999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Science Experiment Kit', 'description' => 'Educational science kit for kids', 'price' => 2999, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Art Supplies Set', 'description' => 'Complete art supplies kit for creative projects', 'price' => 1499, 'category' => 'Toys & Games', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],

    // Health & Wellness
    ['name' => 'Blood Pressure Monitor', 'description' => 'Digital blood pressure monitor with memory', 'price' => 2999, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400'],
    ['name' => 'Thermometer Digital', 'description' => 'Fast and accurate digital thermometer', 'price' => 799, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400'],
    ['name' => 'Massage Gun Percussion', 'description' => 'Deep tissue massage gun for muscle recovery', 'price' => 8999, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400'],
    ['name' => 'Pulse Oximeter', 'description' => 'Finger pulse oximeter for oxygen saturation', 'price' => 1999, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400'],
    ['name' => 'Weight Scale Smart', 'description' => 'Smart body weight scale with app sync', 'price' => 3999, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400'],
    ['name' => 'Essential Oil Diffuser', 'description' => 'Ultrasonic essential oil diffuser for aromatherapy', 'price' => 2499, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400'],
    ['name' => 'Vitamin D3 Supplements', 'description' => 'High-quality vitamin D3 supplements', 'price' => 999, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400'],
    ['name' => 'Yoga Blocks Set', 'description' => 'Eco-friendly cork yoga blocks for practice', 'price' => 1499, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400'],
    ['name' => 'Meditation Cushion', 'description' => 'Comfortable meditation cushion for mindfulness', 'price' => 1999, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400'],
    ['name' => 'Sleep Eye Mask', 'description' => 'Silk sleep eye mask for better rest', 'price' => 799, 'category' => 'Health & Wellness', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400'],

    // Pet Supplies
    ['name' => 'Dog Food Premium', 'description' => 'High-quality dog food with natural ingredients', 'price' => 1999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Cat Litter Box', 'description' => 'Self-cleaning cat litter box with odor control', 'price' => 8999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Dog Leash Retractable', 'description' => 'Retractable dog leash with comfortable grip', 'price' => 999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Cat Scratching Post', 'description' => 'Multi-level cat scratching post with toys', 'price' => 2999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Fish Tank 20 Gallon', 'description' => 'Complete fish tank setup with filter and heater', 'price' => 4999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Bird Cage Large', 'description' => 'Spacious bird cage with perches and toys', 'price' => 3999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Dog Toy Interactive', 'description' => 'Interactive dog toy for mental stimulation', 'price' => 1499, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Cat Food Wet', 'description' => 'Premium wet cat food with real meat', 'price' => 799, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Dog Bed Orthopedic', 'description' => 'Memory foam dog bed for joint support', 'price' => 3999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],
    ['name' => 'Pet Grooming Kit', 'description' => 'Complete pet grooming kit with brushes', 'price' => 1999, 'category' => 'Pet Supplies', 'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400'],

    // Office Supplies
    ['name' => 'Standing Desk Adjustable', 'description' => 'Electric height-adjustable standing desk', 'price' => 29999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400'],
    ['name' => 'Ergonomic Office Chair', 'description' => 'Comfortable ergonomic office chair with lumbar support', 'price' => 19999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1592078615290-033ee584e267?w=400'],
    ['name' => 'Wireless Mouse Logitech', 'description' => 'Wireless optical mouse with ergonomic design', 'price' => 1999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400'],
    ['name' => 'Monitor Stand Dual', 'description' => 'Dual monitor stand with cable management', 'price' => 3999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400'],
    ['name' => 'Desk Organizer Set', 'description' => 'Complete desk organizer set for productivity', 'price' => 1499, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400'],
    ['name' => 'LED Desk Lamp', 'description' => 'Adjustable LED desk lamp with USB charging', 'price' => 2499, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400'],
    ['name' => 'Notebook Set Premium', 'description' => 'High-quality notebook set for notes', 'price' => 999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400'],
    ['name' => 'Pen Set Luxury', 'description' => 'Premium pen set with multiple colors', 'price' => 1999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400'],
    ['name' => 'File Organizer Cabinet', 'description' => 'Metal file organizer cabinet with drawers', 'price' => 4999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400'],
    ['name' => 'Whiteboard Magnetic', 'description' => 'Large magnetic whiteboard for presentations', 'price' => 2999, 'category' => 'Office Supplies', 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400']
];

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    // Get admin seller ID
    $stmt = $conn->prepare("SELECT id FROM users WHERE trade_role = 'seller' AND email = 'admin@alibaba.com'");
    $stmt->execute();
    $adminSeller = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$adminSeller) {
        echo "Admin seller not found. Please run update_single_seller.php first.\n";
        exit;
    }
    
    $sellerId = $adminSeller['id'];
    
    // Get category IDs
    $categories = [];
    $stmt = $conn->prepare("SELECT id, name FROM categories");
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $categories[$row['name']] = $row['id'];
    }
    
    $addedCount = 0;
    
    foreach ($products as $product) {
        // Check if product already exists
        $stmt = $conn->prepare("SELECT id FROM products WHERE name = ?");
        $stmt->execute([$product['name']]);
        if ($stmt->fetch()) {
            continue; // Skip if product already exists
        }
        
        // Generate slug
        $slug = strtolower(str_replace([' ', '&', "'"], ['-', 'and', ''], $product['name']));
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
        
        // Insert product
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, seller_id, slug, stock_quantity, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $categoryId = $categories[$product['category']] ?? $categories['Electronics']; // Default to Electronics if category not found
        
        $stmt->execute([
            $product['name'],
            $product['description'],
            $product['price'],
            $categoryId,
            $sellerId,
            $slug,
            rand(10, 100), // Random stock quantity
            'active'
        ]);
        
        $productId = $conn->lastInsertId();
        
        // Add product image
        $stmt = $conn->prepare("INSERT INTO product_images (product_id, image_path, is_primary, created_at) VALUES (?, ?, 1, NOW())");
        $stmt->execute([$productId, $product['image']]);
        
        // Add some random reviews
        $reviewCount = rand(3, 8);
        for ($i = 0; $i < $reviewCount; $i++) {
            $rating = rand(3, 5); // Mostly positive reviews
            $reviews = [
                "Great product, highly recommend!",
                "Excellent quality and fast shipping.",
                "Perfect for my needs, thank you!",
                "Good value for money.",
                "Amazing product, exceeded expectations!",
                "Very satisfied with this purchase.",
                "Great customer service and product quality.",
                "Will definitely buy again!"
            ];
            
            $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, review_text, created_at) VALUES (?, ?, ?, ?, NOW())");
            // Use seller ID as user ID for demo (in real app, these would be actual customer reviews)
            $stmt->execute([$productId, $sellerId, $rating, $reviews[array_rand($reviews)]]);
        }
        
        $addedCount++;
    }
    
    echo "Successfully added $addedCount new products to the database!\n";
    echo "Total products in database: " . ($addedCount + count($products)) . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
