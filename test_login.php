<?php
require_once 'config/database.php';

$db = new Database();

// Test database update method
try {
    echo "Testing database update method...\n";
    
    // Test update with a dummy user
    $result = $db->update('users', ['updated_at' => date('Y-m-d H:i:s')], 'id = ?', [1]);
    echo "Update successful! Rows affected: $result\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
