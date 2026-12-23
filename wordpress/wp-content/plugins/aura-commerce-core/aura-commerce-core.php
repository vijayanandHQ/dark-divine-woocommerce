<?php
/**
 * Plugin Name: Aura Commerce Core
 * Description: Core e-commerce capabilities for Aura & Co. (Wishlist, Product Comparison, Sandbox Indian Payment Gateway, Newsletter, Contact, Mailpit SMTP, Security & Performance).
 * Version: 1.0.0
 * Author: Aura & Co. Engineering
 * Text Domain: aura-commerce-core
 * Requires Plugins: woocommerce
 */

defined('ABSPATH') || exit;

define('AURA_CORE_VERSION', '1.0.0');
define('AURA_CORE_PATH', plugin_dir_path(__FILE__));
define('AURA_CORE_URL', plugin_dir_url(__FILE__));

if (!defined('AURA_MAILPIT_ENABLED')) {
    define('AURA_MAILPIT_ENABLED', true);
}

register_activation_hook(__FILE__, 'aura_core_activate');
function aura_core_activate() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();

    $subscribers_table = $wpdb->prefix . 'aura_subscribers';
    $sql_subscribers = "CREATE TABLE {$subscribers_table} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        email VARCHAR(190) NOT NULL,
        status VARCHAR(32) NOT NULL DEFAULT 'subscribed',
        source VARCHAR(64) NOT NULL DEFAULT 'footer',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) {$charset_collate};";

    $contact_table = $wpdb->prefix . 'aura_contact_messages';
    $sql_contact = "CREATE TABLE {$contact_table} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(190) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        order_ref VARCHAR(64) DEFAULT '',
        message TEXT NOT NULL,
        ip_hash VARCHAR(64) DEFAULT '',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY email (email)
    ) {$charset_collate};";

    dbDelta($sql_subscribers);
    dbDelta($sql_contact);
    flush_rewrite_rules();
}

add_action('plugins_loaded', 'aura_core_init', 20);
function aura_core_init() {
    require_once AURA_CORE_PATH . 'includes/class-aura-mailer.php';
    require_once AURA_CORE_PATH . 'includes/class-aura-security-seo.php';
    require_once AURA_CORE_PATH . 'includes/class-aura-engagement.php';

    Aura_Mailer::init();
    Aura_Security_SEO::init();
    Aura_Engagement::init();

    if (class_exists('WooCommerce')) {
        require_once AURA_CORE_PATH . 'includes/class-aura-wishlist.php';
        require_once AURA_CORE_PATH . 'includes/class-aura-compare.php';
        require_once AURA_CORE_PATH . 'includes/class-aura-gateway-sandbox.php';

        Aura_Wishlist::init();
        Aura_Compare::init();

        add_filter('woocommerce_payment_gateways', function ($gateways) {
            $gateways[] = 'WC_Gateway_Aura_Sandbox';
            return $gateways;
        });
    }
}
