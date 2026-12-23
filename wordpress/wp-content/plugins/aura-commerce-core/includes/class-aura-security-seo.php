<?php
defined('ABSPATH') || exit;

class Aura_Security_SEO {
    public static function init() {
        // Security hardening
        add_filter('xmlrpc_enabled', '__return_false');
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wp_shortlink_wp_head');

        // Restrict unauthenticated user enumeration via REST API
        add_filter('rest_endpoints', [__CLASS__, 'restrict_user_endpoints']);

        // Block ?author=N enumeration
        add_action('template_redirect', [__CLASS__, 'block_author_enum']);

        // Performance: remove emoji bloat
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('admin_print_styles', 'print_emoji_styles');

        // Add Organization + WebSite SearchAction JSON-LD on front page
        add_action('wp_head', [__CLASS__, 'output_store_schema'], 25);

        // Security headers fallback (Nginx also sends these)
        add_action('send_headers', [__CLASS__, 'send_security_headers']);
    }

    public static function restrict_user_endpoints($endpoints) {
        if (!is_user_logged_in()) {
            unset($endpoints['/wp/v2/users']);
            unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
        }
        return $endpoints;
    }

    public static function block_author_enum() {
        if (!is_admin() && isset($_GET['author']) && is_numeric($_GET['author'])) {
            wp_safe_redirect(home_url('/'), 301);
            exit;
        }
    }

    public static function send_security_headers() {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }

    public static function output_store_schema() {
        if (!is_front_page()) {
            return;
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'Store',
            'name'     => get_bloginfo('name'),
            'url'      => home_url('/'),
            'description' => get_bloginfo('description'),
            'priceRange'  => '₹₹',
            'address'     => [
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Bengaluru',
                'addressRegion'   => 'KA',
                'addressCountry'  => 'IN',
            ],
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => home_url('/?s={search_term_string}&post_type=product'),
                'query-input' => 'required name=search_term_string',
            ],
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
    }
}
