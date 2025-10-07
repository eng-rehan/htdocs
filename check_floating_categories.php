<?php
require_once 'config/database.php';

$db = new Database();

echo "Checking categories for floating cards...<br><br>";

// Check all categories
$categories = $db->fetchAll("SELECT id, name, slug FROM categories");

echo "<strong>All Categories:</strong><br>";
foreach($categories as $cat) {
    echo "ID: {$cat['id']} | Name: {$cat['name']} | Slug: {$cat['slug']}<br>";
}

echo "<br><strong>Looking for floating card categories:</strong><br>";

// Check specific slugs
$floating_slugs = ['sports-fitness', 'beauty-care', 'books-media', 'sports--fitness', 'beauty--care', 'books--media'];

foreach($floating_slugs as $slug) {
    $category = $db->fetch("SELECT id, name, slug FROM categories WHERE slug = ?", [$slug]);
    if ($category) {
        echo "✅ Found: {$category['name']} (slug: {$category['slug']})<br>";
    } else {
        echo "❌ Not found: {$slug}<br>";
    }
}

echo "<br><strong>Creating missing categories...</strong><br>";

// Create missing categories
$categories_to_create = [
    ['name' => 'Sports & Fitness', 'slug' => 'sports-fitness'],
    ['name' => 'Beauty & Care', 'slug' => 'beauty-care'],
    ['name' => 'Books & Media', 'slug' => 'books-media']
];

foreach($categories_to_create as $cat) {
    $existing = $db->fetch("SELECT id FROM categories WHERE slug = ?", [$cat['slug']]);
    
    if (!$existing) {
        try {
            $id = $db->insert('categories', [
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'description' => $cat['name'] . ' products and services',
                'is_active' => 1
            ]);
            echo "✅ Created: {$cat['name']} (ID: {$id})<br>";
        } catch (Exception $e) {
            echo "❌ Error creating {$cat['name']}: " . $e->getMessage() . "<br>";
        }
    } else {
        echo "✅ Already exists: {$cat['name']}<br>";
    }
}

echo "<br><strong>🎉 Categories ready for floating cards!</strong>";
?>
