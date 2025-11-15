<?php
/**
 * Plugin Name: Secure Product Search (BEST PRACTICE)
 * Description: Example of SECURE WordPress plugin - SAFE for production
 * Version: 1.0
 * Author: Security Demo
 *
 * This plugin demonstrates secure coding practices to prevent SQL injection.
 */

// ===== METHOD 1: Using wpdb->prepare() (RECOMMENDED) =====
function secure_product_search_v1() {
    global $wpdb;

    if (isset($_GET['product_id'])) {
        // SECURE: Validate and sanitize input
        $product_id = intval($_GET['product_id']); // Force integer

        // SECURE: Use prepared statement
        $query = $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}products WHERE id = %d",
            $product_id
        );

        $results = $wpdb->get_results($query);

        if ($results) {
            foreach ($results as $product) {
                // SECURE: Escape output
                echo "<h3>" . esc_html($product->name) . "</h3>";
                echo "<p>" . esc_html($product->description) . "</p>";
            }
        } else {
            echo "<p>No product found.</p>";
        }
    }
}

// ===== METHOD 2: Using Multiple Parameters =====
function secure_product_search_v2() {
    global $wpdb;

    if (isset($_GET['category']) && isset($_GET['min_price'])) {
        // SECURE: Sanitize different data types
        $category = sanitize_text_field($_GET['category']);
        $min_price = floatval($_GET['min_price']);
        $max_price = floatval($_GET['max_price']);

        // SECURE: Prepared statement with multiple placeholders
        $query = $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}products
             WHERE category = %s
             AND price BETWEEN %f AND %f
             ORDER BY price ASC",
            $category,
            $min_price,
            $max_price
        );

        $results = $wpdb->get_results($query);

        return $results;
    }
}

// ===== METHOD 3: Using WordPress Built-in Functions =====
function secure_user_lookup() {
    if (isset($_GET['user_id'])) {
        // SECURE: Use WordPress functions instead of direct SQL
        $user_id = intval($_GET['user_id']);
        $user = get_user_by('id', $user_id);

        if ($user) {
            echo "<p>Username: " . esc_html($user->user_login) . "</p>";
            echo "<p>Email: " . esc_html($user->user_email) . "</p>";
        }
    }
}

// ===== METHOD 4: Array of Values (IN clause) =====
function secure_multiple_products() {
    global $wpdb;

    if (isset($_GET['product_ids'])) {
        // SECURE: Sanitize array of IDs
        $product_ids = array_map('intval', explode(',', $_GET['product_ids']));

        // Create placeholders for IN clause
        $placeholders = implode(',', array_fill(0, count($product_ids), '%d'));

        // SECURE: Prepared statement with IN clause
        $query = $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}products WHERE id IN ($placeholders)",
            $product_ids
        );

        $results = $wpdb->get_results($query);

        return $results;
    }
}

// ===== METHOD 5: Using WP_Query (for posts) =====
function secure_post_search() {
    if (isset($_GET['author_id'])) {
        // SECURE: Use WP_Query with sanitized arguments
        $args = array(
            'author' => intval($_GET['author_id']),
            'post_type' => 'post',
            'posts_per_page' => 10,
            'post_status' => 'publish'
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                the_title('<h3>', '</h3>');
                the_excerpt();
            }
            wp_reset_postdata();
        }
    }
}

// ===== VALIDATION FUNCTIONS =====
function validate_and_sanitize_input($input, $type = 'text') {
    switch ($type) {
        case 'int':
            return intval($input);

        case 'float':
            return floatval($input);

        case 'email':
            return sanitize_email($input);

        case 'url':
            return esc_url_raw($input);

        case 'text':
        default:
            return sanitize_text_field($input);
    }
}

// ===== SECURE AJAX ENDPOINT =====
add_action('wp_ajax_secure_product_search', 'ajax_secure_product_search');
add_action('wp_ajax_nopriv_secure_product_search', 'ajax_secure_product_search');

function ajax_secure_product_search() {
    // Verify nonce for CSRF protection
    check_ajax_referer('product_search_nonce', 'nonce');

    global $wpdb;

    $product_id = intval($_POST['product_id']);

    $query = $wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}products WHERE id = %d",
        $product_id
    );

    $result = $wpdb->get_row($query);

    if ($result) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error('Product not found');
    }
}

// ===== SECURITY BEST PRACTICES CHECKLIST =====
/*

✅ 1. ALWAYS use $wpdb->prepare() for dynamic queries
✅ 2. ALWAYS validate input (intval, floatval, etc.)
✅ 3. ALWAYS sanitize input (sanitize_text_field, etc.)
✅ 4. ALWAYS escape output (esc_html, esc_attr, etc.)
✅ 5. Use WordPress built-in functions when possible
✅ 6. Use nonces for CSRF protection
✅ 7. Check user capabilities (current_user_can)
✅ 8. Never trust user input
✅ 9. Use wpdb->prefix instead of hardcoded "wp_"
✅ 10. Keep WordPress and plugins updated

PLACEHOLDER TYPES in $wpdb->prepare():
- %d - Integer
- %f - Float
- %s - String

SANITIZATION FUNCTIONS:
- sanitize_text_field() - General text
- sanitize_email() - Email addresses
- sanitize_url() / esc_url_raw() - URLs
- sanitize_file_name() - File names
- wp_kses() / wp_kses_post() - HTML content

ESCAPING FUNCTIONS (for output):
- esc_html() - HTML content
- esc_attr() - HTML attributes
- esc_url() - URLs
- esc_js() - JavaScript
- esc_sql() - SQL (but use prepare() instead!)

*/

// Register shortcode
add_shortcode('secure_product_search', 'secure_product_search_v1');
?>
