<?php
/**
 * Plugin Name: Vulnerable Product Search (DEMO - DO NOT USE IN PRODUCTION)
 * Description: DEMO plugin showing SQL injection vulnerability - FOR EDUCATIONAL PURPOSES ONLY
 * Version: 1.0
 * Author: Security Demo
 *
 * WARNING: This plugin is intentionally vulnerable for educational purposes.
 * NEVER use this code in production!
 */

// VULNERABLE CODE - DO NOT USE IN PRODUCTION
function vulnerable_product_search() {
    global $wpdb;

    // VULNERABILITY: Direct use of $_GET parameter without sanitization
    if (isset($_GET['product_id'])) {
        $product_id = $_GET['product_id'];

        // DANGEROUS: Query built with string concatenation
        $query = "SELECT * FROM wp_products WHERE id = " . $product_id;

        $results = $wpdb->get_results($query);

        if ($results) {
            foreach ($results as $product) {
                echo "<h3>" . $product->name . "</h3>";
                echo "<p>" . $product->description . "</p>";
            }
        }
    }
}

// Register shortcode
add_shortcode('product_search', 'vulnerable_product_search');

// Create vulnerable endpoint
add_action('init', function() {
    if (isset($_GET['search_product'])) {
        vulnerable_product_search();
        exit;
    }
});
?>
