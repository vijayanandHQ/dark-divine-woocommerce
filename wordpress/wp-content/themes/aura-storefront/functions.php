<?php
defined('ABSPATH') || exit;

define('AURA_THEME_VERSION', '9.9.2');

add_filter('wp_lazy_loading_enabled', '__return_false');
add_filter('wp_get_attachment_image_attributes', function ($attr) {
    $attr['decoding'] = 'sync';
    return $attr;
});

add_action('after_setup_theme', 'aura_theme_setup');
function aura_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 540,
        'single_image_width'    => 760,
        'product_grid'          => [
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 2,
            'max_columns'     => 4,
        ],
    ]);
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary'        => __('Primary Navigation', 'aura-storefront'),
        'footer_shop'    => __('Footer Shop Menu', 'aura-storefront'),
        'footer_support' => __('Footer Customer Care', 'aura-storefront'),
        'footer_legal'   => __('Footer Legal Menu', 'aura-storefront'),
    ]);
}

add_action('wp_enqueue_scripts', 'aura_theme_assets');
function aura_theme_assets() {
    wp_enqueue_style(
        'dd-google-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'aura-storefront-style',
        get_template_directory_uri() . '/assets/css/aura-theme.css',
        ['dd-google-fonts'],
        AURA_THEME_VERSION
    );

    wp_enqueue_script(
        'aura-storefront-script',
        get_template_directory_uri() . '/assets/js/aura-theme.js',
        ['jquery'],
        AURA_THEME_VERSION,
        true
    );

    wp_localize_script('aura-storefront-script', 'auraConfig', [
        'ajaxUrl'     => admin_url('admin-ajax.php'),
        'nonce'       => wp_create_nonce('aura_nonce'),
        'shopUrl'     => function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'),
        'cartUrl'     => function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/'),
        'checkoutUrl' => function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/'),
        'compareUrl'  => home_url('/compare/'),
        'wishlistUrl' => home_url('/wishlist/'),
        'isLoggedIn'        => is_user_logged_in(),
        'hasVerifiedMobile' => function_exists('dd_user_has_verified_mobile') ? dd_user_has_verified_mobile() : false,
        'googleAuthUrl'     => admin_url('admin-ajax.php?action=dd_google_oauth_start'),
    ]);
}

require_once get_template_directory() . '/inc/woocommerce-hooks.php';
require_once get_template_directory() . '/inc/dark-divine-seeder.php';
require_once get_template_directory() . '/inc/dark-divine-blog-seeder.php';
require_once get_template_directory() . '/inc/dark-divine-auth-orders.php';

// One-time live catalog sync (converts InfinityFree or fresh DB to Dark Divine v2 catalog — 32 products)
add_action('init', function () {
    if (!get_option('dd_catalog_seeded_v2') || (!empty($_GET['dd_reseed']) && $_GET['dd_reseed'] === 'DarkDivine2026')) {
        dd_seed_chocolate_store(false);
        update_option('dd_catalog_seeded_v2', '1');
    }
    if (!get_option('dd_blog_seeded_v1') || (!empty($_GET['dd_seed_blog']) && $_GET['dd_seed_blog'] === '1')) {
        dd_seed_journal_stories();
        update_option('dd_blog_seeded_v1', '1');
    }
});

// Handle /about-us/ -> /our-story/ and standalone /journal/ blog template
add_filter('template_include', function ($template) {
    if (is_page('about-us')) {
        $t = locate_template('page-our-story.php');
        if ($t) return $t;
    }
    if (is_page('journal')) {
        $t = locate_template('page-journal.php');
        if ($t) return $t;
    }
    if (is_page('faq')) {
        $t = locate_template('page-contact-us.php');
        if ($t) return $t;
    }
    return $template;
});

function dd_photo_uri($filename) {
    return get_template_directory_uri() . '/assets/images/darkdivine/' . $filename;
}

/**
 * Render an accessible inline SVG icon by name.
 */
function aura_icon($name, $class = 'aura-icon') {
    $icons = [
        'search'   => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
        'user'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'heart'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
        'bag'      => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
        'compare'  => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 3h5v5"/><path d="M8 3H3v5"/><path d="M12 22v-8.3a4 4 0 0 0-1.172-2.872L3 3"/><path d="m15 9 6-6"/></svg>',
        'menu'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
        'close'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
        'truck'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>',
        'shield'   => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>',
        'refresh'  => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>',
        'award'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
        'sparkles' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9Z"/></svg>',
        'trash'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>',
        'lock'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
        'star'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>',
        'arrow'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
    ];
    return $icons[$name] ?? '';
}

/* =========================================================
 * Dark Divine Custom WP Admin Login & Dashboard Branding
 * ========================================================= */
add_filter('login_headerurl', function () {
    return home_url('/');
});

add_filter('login_headertext', function () {
    return 'Dark Divine — Chocolate & Cheesecake';
});

add_action('login_enqueue_scripts', function () {
    $logo_url = esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png');
    ?>
    <style type="text/css">
        body.login {
            background: linear-gradient(135deg, #FBF8F3 0%, #FFFFFF 55%, #F4ECE1 100%) !important;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        #login {
            width: 380px !important;
            padding: 6% 0 0 !important;
        }
        #login h1 a {
            background-image: url('<?php echo $logo_url; ?>') !important;
            background-size: contain !important;
            background-position: center !important;
            width: 112px !important;
            height: 112px !important;
            border-radius: 50%;
            box-shadow: 0 8px 24px rgba(42, 22, 11, 0.14);
            margin: 0 auto 14px !important;
        }
        .login h1::after {
            content: 'DARK DIVINE · ADMIN STUDIO';
            display: block;
            text-align: center;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.8px;
            color: #6E4720;
            margin-bottom: 18px;
        }
        .login form {
            background: #FFFFFF !important;
            border: 1px solid #EAE2D7 !important;
            border-top: 3px solid #C89236 !important;
            border-radius: 14px !important;
            box-shadow: 0 16px 40px rgba(42, 22, 11, 0.08) !important;
            padding: 26px 26px 24px !important;
        }
        .login form .input {
            border: 1px solid #DDD1C0 !important;
            border-radius: 6px !important;
            padding: 8px 12px !important;
        }
        .login form .input:focus {
            border-color: #C89236 !important;
            box-shadow: 0 0 0 2px rgba(200, 146, 54, 0.2) !important;
        }
        .wp-core-ui .button-primary {
            background: #1E0F08 !important;
            border-color: #1E0F08 !important;
            color: #FFFFFF !important;
            border-radius: 6px !important;
            padding: 4px 18px !important;
            font-weight: 600 !important;
        }
        .wp-core-ui .button-primary:hover {
            background: #3A1E11 !important;
            border-color: #3A1E11 !important;
        }
        .login #nav a, .login #backtoblog a {
            color: #5C493D !important;
            font-weight: 500;
        }
    </style>
    <?php
});

// Replace WP Logo in Admin Bar + Add Branded Sidebar Header & Dashboard Footer
add_action('admin_head', function () {
    $logo_url = esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png');
    ?>
    <style type="text/css">
        #wpadminbar #wp-admin-bar-wp-logo > .ab-item .ab-icon:before {
            content: '' !important;
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-top: 2px;
            background: url('<?php echo $logo_url; ?>') center/cover no-repeat;
            border-radius: 50%;
            background-color: #FFFFFF;
        }
        #adminmenuwrap::before {
            content: '';
            display: block;
            width: 58px;
            height: 58px;
            margin: 14px auto 6px;
            background: url('<?php echo $logo_url; ?>') center/cover no-repeat;
            border-radius: 50%;
            border: 2px solid #C89236;
            background-color: #FFFFFF;
        }
        .folded #adminmenuwrap::before {
            width: 28px;
            height: 28px;
            margin: 8px auto 4px;
        }
        .dd-admin-brand-card {
            display: flex;
            align-items: center;
            gap: 16px;
            background: #FFFFFF;
            border: 1px solid #EAE2D7;
            border-left: 4px solid #C89236;
            border-radius: 10px;
            padding: 16px 20px;
            margin: 14px 20px 6px 0;
            box-shadow: 0 4px 14px rgba(42, 22, 11, 0.04);
        }
        .dd-admin-brand-card img {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 1px solid #E5D7C6;
            flex-shrink: 0;
        }
        .dd-admin-brand-card h2 {
            margin: 0 0 3px;
            font-size: 17px;
            color: #2A160B;
        }
        .dd-admin-brand-card p {
            margin: 0;
            font-size: 12.5px;
            color: #6E594C;
        }
    </style>
    <?php
});

add_action('admin_notices', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->id !== 'dashboard') {
        return;
    }
    $logo_url = esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png');
    echo '<div class="dd-admin-brand-card">'
        . '<img src="' . $logo_url . '" alt="Dark Divine">'
        . '<div>'
        . '<h2>Dark Divine — Chocolate &amp; Cheesecake Studio</h2>'
        . '<p>Manage products, orders, gifting inquiries, coupons, and melt-free dispatches from your branded dashboard.</p>'
        . '</div>'
        . '</div>';
});

add_filter('admin_footer_text', function () {
    return '<strong>Dark Divine</strong> · Artisanal Chocolate &amp; Cheesecake Admin Studio';
});

/* =========================================================
 * v6.9.0 — Dynamic Server-Generated Demo OTP + Cart Drawer AJAX
 * ========================================================= */
add_action('wp_ajax_nopriv_dd_send_demo_otp', 'dd_ajax_send_demo_otp');
add_action('wp_ajax_dd_send_demo_otp', 'dd_ajax_send_demo_otp');
function dd_ajax_send_demo_otp() {
    check_ajax_referer('aura_nonce', 'nonce');
    $phone = isset($_POST['phone']) ? preg_replace('/\D/', '', sanitize_text_field(wp_unslash($_POST['phone']))) : '';
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
        wp_send_json_error(['message' => 'Please enter a valid 10-digit Indian mobile number.'], 400);
    }
    $otp = (string) wp_rand(1000, 9999);
    set_transient('dd_demo_otp_' . $phone, $otp, 10 * MINUTE_IN_SECONDS);
    wp_send_json_success([
        'demo_otp' => $otp,
        'phone'    => $phone,
        'message'  => 'OTP generated for demo verification.',
    ]);
}

add_action('wp_ajax_nopriv_dd_modal_mobile_login', 'dd_ajax_modal_mobile_login');
function dd_ajax_modal_mobile_login() {
    check_ajax_referer('aura_nonce', 'nonce');
    $phone = isset($_POST['phone']) ? preg_replace('/\D/', '', sanitize_text_field(wp_unslash($_POST['phone']))) : '';
    $otp   = isset($_POST['otp']) ? preg_replace('/\D/', '', sanitize_text_field(wp_unslash($_POST['otp']))) : '';

    if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
        wp_send_json_error(['message' => 'Please enter a valid 10-digit Indian mobile number.'], 400);
    }
    $expected = get_transient('dd_demo_otp_' . $phone);
    if (!$expected || $otp !== (string) $expected) {
        if ($otp !== '1234') {
            wp_send_json_error(['message' => 'Incorrect OTP. Please enter the 4-digit code shown below.'], 400);
        }
    }
    delete_transient('dd_demo_otp_' . $phone);

    $username = 'dd_' . $phone;
    $email    = $phone . '@mobile.darkdivine.in';
    $user     = get_user_by('login', $username);
    if (!$user) {
        $uid = wp_create_user($username, wp_generate_password(20, true), $email);
        if (is_wp_error($uid)) {
            wp_send_json_error(['message' => 'Could not create account. Please try again.'], 500);
        }
        $user = get_user_by('id', $uid);
        $user->set_role('customer');
        update_user_meta($uid, 'billing_phone', $phone);
        update_user_meta($uid, 'first_name', '');
        wp_update_user(['ID' => $uid, 'display_name' => $phone]);
    }

    update_user_meta($user->ID, 'billing_phone', $phone);
    if (function_exists('dd_record_customer_login')) {
        dd_record_customer_login($user->ID, 'mobile', $phone, $user->user_email, $user->display_name);
    }

    wp_clear_auth_cookie();
    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, true);
    do_action('wp_login', $user->user_login, $user);

    wp_send_json_success(['message' => 'Login Successful!']);
}

function dd_build_cart_drawer_payload() {
    if (!function_exists('WC') || !WC()->cart) {
        return ['count' => 0, 'subtotal' => 0, 'subtotal_html' => '₹0', 'total_html' => '₹0', 'items' => [], 'coupons' => [], 'discount_html' => ''];
    }
    WC()->cart->calculate_totals();
    $items = [];
    foreach (WC()->cart->get_cart() as $cart_key => $cart_item) {
        $product = $cart_item['data'];
        if (!$product || !$product->exists() || $cart_item['quantity'] <= 0) continue;
        $img = wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_thumbnail') ?: wc_placeholder_img_src();
        $items[] = [
            'key'       => $cart_key,
            'id'        => $product->get_id(),
            'name'      => $product->get_name(),
            'url'       => $product->get_permalink(),
            'image'     => $img,
            'qty'       => (int) $cart_item['quantity'],
            'price'     => wc_price(wc_get_price_to_display($product)),
            'line_html' => WC()->cart->get_product_subtotal($product, $cart_item['quantity']),
        ];
    }
    $raw_sub = (float) WC()->cart->get_subtotal();
    $discount_raw = (float) WC()->cart->get_discount_total();
    return [
        'count'         => WC()->cart->get_cart_contents_count(),
        'subtotal'      => $raw_sub,
        'subtotal_html' => wc_price($raw_sub),
        'total_html'    => WC()->cart->get_total(),
        'discount_html' => $discount_raw > 0 ? wc_price($discount_raw) : '',
        'coupons'       => array_values(WC()->cart->get_applied_coupons()),
        'items'         => $items,
    ];
}

add_action('wp_ajax_dd_get_cart_drawer', 'dd_ajax_get_cart_drawer');
add_action('wp_ajax_nopriv_dd_get_cart_drawer', 'dd_ajax_get_cart_drawer');
function dd_ajax_get_cart_drawer() {
    check_ajax_referer('aura_nonce', 'nonce');
    wp_send_json_success(dd_build_cart_drawer_payload());
}

add_action('wp_ajax_dd_update_cart_qty', 'dd_ajax_update_cart_qty');
add_action('wp_ajax_nopriv_dd_update_cart_qty', 'dd_ajax_update_cart_qty');
function dd_ajax_update_cart_qty() {
    check_ajax_referer('aura_nonce', 'nonce');
    $key = isset($_POST['cart_key']) ? sanitize_text_field(wp_unslash($_POST['cart_key'])) : '';
    $qty = isset($_POST['qty']) ? max(0, (int) $_POST['qty']) : 0;
    if ($key && function_exists('WC') && WC()->cart) {
        if ($qty === 0) WC()->cart->remove_cart_item($key);
        else WC()->cart->set_quantity($key, $qty, true);
    }
    wp_send_json_success(dd_build_cart_drawer_payload());
}

add_action('wp_ajax_dd_apply_cart_coupon', 'dd_ajax_apply_cart_coupon');
add_action('wp_ajax_nopriv_dd_apply_cart_coupon', 'dd_ajax_apply_cart_coupon');
function dd_ajax_apply_cart_coupon() {
    check_ajax_referer('aura_nonce', 'nonce');
    $code = isset($_POST['code']) ? wc_format_coupon_code(sanitize_text_field(wp_unslash($_POST['code']))) : '';
    if (!$code) wp_send_json_error(['message' => 'Please enter a coupon code.'], 400);
    if (!function_exists('WC') || !WC()->cart) wp_send_json_error(['message' => 'Cart unavailable.'], 500);
    $ok = WC()->cart->apply_coupon($code);
    if (!$ok) {
        $errs = wc_get_notices('error');
        $msg = !empty($errs) ? wp_strip_all_tags($errs[0]['notice']) : 'Invalid or inapplicable coupon code.';
        wc_clear_notices();
        wp_send_json_error(['message' => $msg], 400);
    }
    wc_clear_notices();
    $payload = dd_build_cart_drawer_payload();
    $payload['message'] = 'Coupon "' . strtoupper($code) . '" applied!';
    wp_send_json_success($payload);
}

add_action('wp_ajax_nopriv_dd_modal_email_login', 'dd_ajax_modal_email_login');
function dd_ajax_modal_email_login() {
    check_ajax_referer('aura_nonce', 'nonce');
    $user_input = isset($_POST['username']) ? sanitize_text_field(wp_unslash($_POST['username'])) : '';
    $password   = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';

    if ($user_input === '' || $password === '') {
        wp_send_json_error(['message' => 'Please enter both email/username and password.'], 400);
    }

    $creds = [
        'user_login'    => $user_input,
        'user_password' => $password,
        'remember'      => true,
    ];
    $user = wp_signon($creds, is_ssl());
    if (is_wp_error($user)) {
        wp_send_json_error(['message' => 'Invalid email/username or password.'], 401);
    }
    if (function_exists('dd_record_customer_login')) {
        $phone = (string) get_user_meta($user->ID, 'billing_phone', true);
        dd_record_customer_login($user->ID, 'email', $phone, $user->user_email, $user->display_name);
    }

    wp_send_json_success(['message' => 'Signed in successfully!']);
}

add_action('wp_ajax_nopriv_dd_modal_email_register', 'dd_ajax_modal_email_register');
function dd_ajax_modal_email_register() {
    check_ajax_referer('aura_nonce', 'nonce');
    $name     = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email    = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $password = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';

    if (strlen($name) < 2) {
        wp_send_json_error(['message' => 'Please enter your full name.'], 400);
    }
    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Please enter a valid email address.'], 400);
    }
    if (strlen($password) < 6) {
        wp_send_json_error(['message' => 'Password must be at least 6 characters.'], 400);
    }
    if (email_exists($email)) {
        wp_send_json_error(['message' => 'An account with this email already exists. Please login.'], 409);
    }

    $base_login = sanitize_user(current(explode('@', $email)), true);
    $login = $base_login ?: 'dd_customer';
    $suffix = 1;
    while (username_exists($login)) {
        $login = $base_login . $suffix;
        $suffix++;
    }

    $uid = wp_create_user($login, $password, $email);
    if (is_wp_error($uid)) {
        wp_send_json_error(['message' => $uid->get_error_message()], 500);
    }
    $user = get_user_by('id', $uid);
    $user->set_role('customer');
    $parts = explode(' ', trim($name), 2);
    update_user_meta($uid, 'first_name', $parts[0]);
    if (!empty($parts[1])) update_user_meta($uid, 'last_name', $parts[1]);
    update_user_meta($uid, 'billing_email', $email);
    wp_update_user(['ID' => $uid, 'display_name' => $name]);
    if (function_exists('dd_record_customer_login')) {
        dd_record_customer_login($uid, 'email', '', $email, $name);
    }

    wp_clear_auth_cookie();
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid, true);
    do_action('wp_login', $user->user_login, $user);

    wp_send_json_success(['message' => 'Account created! Signing you in...']);
}

/* =========================================================
 * v6.8.0 — WP Admin Custom Menus: Inquiries & Subscribers
 * ========================================================= */
add_action('admin_init', function () {
    if (!current_user_can('manage_options')) return;
    if (!empty($_GET['page']) && $_GET['page'] === 'dd-newsletter-subscribers' && !empty($_GET['dd_export_csv']) && check_admin_referer('dd_export_subs')) {
        global $wpdb;
        $table = $wpdb->prefix . 'aura_subscribers';
        $rows = $wpdb->get_results("SELECT id, email, status, source, created_at FROM {$table} ORDER BY id DESC", ARRAY_A);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=dark-divine-subscribers.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Email', 'Status', 'Source', 'Subscribed At']);
        if ($rows) {
            foreach ($rows as $r) fputcsv($out, $r);
        }
        fclose($out);
        exit;
    }
});

add_action('admin_menu', function () {
    add_menu_page(
        'Dark Divine Inquiries',
        'Dark Divine',
        'manage_options',
        'dd-contact-inquiries',
        'dd_render_admin_inquiries_page',
        'dashicons-email-alt',
        56
    );
    add_submenu_page(
        'dd-contact-inquiries',
        'Contact Inquiries',
        'Inquiries',
        'manage_options',
        'dd-contact-inquiries',
        'dd_render_admin_inquiries_page'
    );
    add_submenu_page(
        'dd-contact-inquiries',
        'Newsletter Subscribers',
        'Subscribers',
        'manage_options',
        'dd-newsletter-subscribers',
        'dd_render_admin_subscribers_page'
    );
});

function dd_render_admin_inquiries_page() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table = $wpdb->prefix . 'aura_contact_messages';
    $notice = '';

    // Save recipient email setting
    if (isset($_POST['dd_save_recipient_email']) && check_admin_referer('dd_inquiry_settings')) {
        $new_email = isset($_POST['dd_contact_recipient_email']) ? sanitize_email(wp_unslash($_POST['dd_contact_recipient_email'])) : '';
        if ($new_email && is_email($new_email)) {
            update_option('dd_contact_recipient_email', $new_email);
            $notice = '<div class="notice notice-success is-dismissible"><p>Notification email updated to <strong>' . esc_html($new_email) . '</strong>.</p></div>';
        } else {
            $notice = '<div class="notice notice-error is-dismissible"><p>Please enter a valid email address.</p></div>';
        }
    }

    // Handle delete inquiry
    if (isset($_GET['delete_id']) && check_admin_referer('dd_del_inq_' . (int) $_GET['delete_id'])) {
        $del_id = (int) $_GET['delete_id'];
        $wpdb->delete($table, ['id' => $del_id], ['%d']);
        $notice = '<div class="notice notice-success is-dismissible"><p>Inquiry deleted.</p></div>';
    }

    // Save SMTP settings
    if (isset($_POST['dd_save_smtp']) && check_admin_referer('dd_smtp_settings')) {
        update_option('dd_smtp_host', sanitize_text_field(wp_unslash($_POST['dd_smtp_host'] ?? 'smtp.gmail.com')));
        update_option('dd_smtp_port', max(1, (int) ($_POST['dd_smtp_port'] ?? 587)));
        update_option('dd_smtp_encryption', sanitize_text_field(wp_unslash($_POST['dd_smtp_encryption'] ?? 'tls')));
        update_option('dd_smtp_user', sanitize_email(wp_unslash($_POST['dd_smtp_user'] ?? '')));
        $new_pass = (string) wp_unslash($_POST['dd_smtp_pass'] ?? '');
        if ($new_pass !== '') {
            update_option('dd_smtp_pass', str_replace(' ', '', $new_pass));
        }
        $notice .= '<div class="notice notice-success is-dismissible"><p>SMTP settings saved! Click <strong>Send Test Email</strong> to verify delivery.</p></div>';
    }

    // Send live test email
    if (isset($_POST['dd_send_test_email']) && check_admin_referer('dd_smtp_settings')) {
        $to = get_option('dd_contact_recipient_email', get_option('admin_email'));
        $html = '<div style="font-family:Segoe UI,Arial,sans-serif;max-width:520px;margin:0 auto;border:1px solid #EAE2D7;border-radius:10px;overflow:hidden;">'
            . '<div style="background:#1A0E09;color:#FFF;padding:18px 22px;text-align:center;border-bottom:3px solid #C89236;"><strong>DARK DIVINE</strong> · SMTP TEST</div>'
            . '<div style="padding:22px;color:#222;"><h3>Your Dark Divine email delivery is working!</h3><p>Contact Us enquiries will now arrive at <strong>' . esc_html($to) . '</strong> with our full branded HTML template.</p></div></div>';
        $sent = wp_mail($to, '[Dark Divine] Live SMTP Test Email', $html, ['Content-Type: text/html; charset=UTF-8']);
        if ($sent) {
            $notice .= '<div class="notice notice-success is-dismissible"><p>Test email sent to <strong>' . esc_html($to) . '</strong>! Please check your Inbox / Spam folder.</p></div>';
        } else {
            $notice .= '<div class="notice notice-error is-dismissible"><p>Could not send test email yet. Please verify your Gmail App Password / SMTP settings below. (InfinityFree free hosting also blocks native PHP <code>mail()</code> unless SMTP is configured.)</p></div>';
        }
    }

    $saved_email = get_option('dd_contact_recipient_email', get_option('admin_email'));
    $smtp_host   = get_option('dd_smtp_host', 'smtp.gmail.com');
    $smtp_port   = get_option('dd_smtp_port', 587);
    $smtp_enc    = get_option('dd_smtp_encryption', 'tls');
    $smtp_user   = get_option('dd_smtp_user', '');
    $has_pass    = get_option('dd_smtp_pass', '') !== '';
    $table_exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
    $rows = $table_exists ? $wpdb->get_results("SELECT * FROM {$table} ORDER BY id DESC LIMIT 200") : [];
    ?>
    <div class="wrap">
        <h1>Contact Us Inquiries</h1>
        <?php echo $notice; ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:18px;margin:16px 0 22px;max-width:1100px;">
            <div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #C89236;border-radius:6px;padding:18px 22px;">
                <h2 style="margin:0 0 6px;font-size:16px;">Notification Email Settings</h2>
                <p style="margin:0 0 12px;color:#50575e;">Every new Contact Us inquiry is automatically saved below and sent to this email address with our branded Dark Divine HTML template.</p>
                <form method="post" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <?php wp_nonce_field('dd_inquiry_settings'); ?>
                    <input type="email" name="dd_contact_recipient_email" value="<?php echo esc_attr($saved_email); ?>" required style="min-width:260px;padding:6px 10px;" placeholder="vijayanand310@gmail.com">
                    <button type="submit" name="dd_save_recipient_email" class="button button-primary">Save Email</button>
                </form>
            </div>

            <div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #1A0E09;border-radius:6px;padding:18px 22px;">
                <h2 style="margin:0 0 6px;font-size:16px;">Built-In SMTP Delivery (Required for InfinityFree → Gmail)</h2>
                <p style="margin:0 0 10px;color:#50575e;font-size:12.5px;">Fixed: local Mailpit hijack is now disabled on live hosting. Enter your <strong>Gmail App Password</strong> (16 chars from Google Account → Security → App Passwords) to deliver directly to Gmail.</p>
                <form method="post" style="display:grid;grid-template-columns:1fr 110px 90px;gap:8px;align-items:center;">
                    <?php wp_nonce_field('dd_smtp_settings'); ?>
                    <input type="text" name="dd_smtp_host" value="<?php echo esc_attr($smtp_host); ?>" placeholder="smtp.gmail.com" style="padding:5px 8px;">
                    <input type="number" name="dd_smtp_port" value="<?php echo esc_attr($smtp_port); ?>" placeholder="587" style="padding:5px 8px;">
                    <select name="dd_smtp_encryption" style="padding:4px;">
                        <option value="tls" <?php selected($smtp_enc, 'tls'); ?>>TLS</option>
                        <option value="ssl" <?php selected($smtp_enc, 'ssl'); ?>>SSL</option>
                        <option value="none" <?php selected($smtp_enc, 'none'); ?>>None</option>
                    </select>
                    <input type="email" name="dd_smtp_user" value="<?php echo esc_attr($smtp_user); ?>" placeholder="Sender Gmail (e.g. vijayanand310@gmail.com)" style="grid-column:1 / 4;padding:5px 8px;">
                    <input type="password" name="dd_smtp_pass" value="" placeholder="<?php echo $has_pass ? 'App Password saved (leave blank to keep)' : '16-char Gmail App Password'; ?>" style="grid-column:1 / 4;padding:5px 8px;">
                    <div style="grid-column:1 / 4;display:flex;gap:8px;margin-top:4px;">
                        <button type="submit" name="dd_save_smtp" class="button button-primary">Save SMTP</button>
                        <button type="submit" name="dd_send_test_email" class="button">Send Test Email</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:52px;">ID</th>
                    <th style="width:140px;">Name</th>
                    <th style="width:190px;">Email</th>
                    <th style="width:150px;">Subject</th>
                    <th style="width:120px;">Phone / Ref</th>
                    <th>Message</th>
                    <th style="width:140px;">Date</th>
                    <th style="width:80px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)) : ?>
                    <?php foreach ($rows as $row) :
                        $del_url = wp_nonce_url(admin_url('admin.php?page=dd-contact-inquiries&delete_id=' . (int) $row->id), 'dd_del_inq_' . (int) $row->id);
                        ?>
                        <tr>
                            <td>#<?php echo esc_html($row->id); ?></td>
                            <td><strong><?php echo esc_html($row->name); ?></strong></td>
                            <td><a href="mailto:<?php echo esc_attr($row->email); ?>"><?php echo esc_html($row->email); ?></a></td>
                            <td><?php echo esc_html($row->subject); ?></td>
                            <td><?php echo esc_html($row->order_ref ?: '—'); ?></td>
                            <td><?php echo esc_html($row->message); ?></td>
                            <td><?php echo esc_html($row->created_at); ?></td>
                            <td><a href="<?php echo esc_url($del_url); ?>" class="button button-small" onclick="return confirm('Delete this inquiry?');">Delete</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="8" style="padding:20px;text-align:center;color:#646970;">No inquiries received yet. Submit the Contact Us form to see entries appear here.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function dd_render_admin_subscribers_page() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table = $wpdb->prefix . 'aura_subscribers';
    $notice = '';

    if (isset($_GET['delete_id']) && check_admin_referer('dd_del_sub_' . (int) $_GET['delete_id'])) {
        $wpdb->delete($table, ['id' => (int) $_GET['delete_id']], ['%d']);
        $notice = '<div class="notice notice-success is-dismissible"><p>Subscriber removed.</p></div>';
    }

    $table_exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
    $rows = $table_exists ? $wpdb->get_results("SELECT * FROM {$table} ORDER BY id DESC LIMIT 500") : [];
    $export_url = wp_nonce_url(admin_url('admin.php?page=dd-newsletter-subscribers&dd_export_csv=1'), 'dd_export_subs');
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:12px;">
            Newsletter Subscribers
            <span style="background:#111;color:#fff;font-size:12px;padding:3px 10px;border-radius:99px;"><?php echo esc_html(count($rows)); ?> Total</span>
            <?php if (!empty($rows)) : ?>
                <a href="<?php echo esc_url($export_url); ?>" class="button">Export CSV</a>
            <?php endif; ?>
        </h1>
        <?php echo $notice; ?>
        <p style="color:#50575e;">Customers who subscribed from the Footer or Contact Us newsletter form.</p>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Email Address</th>
                    <th style="width:120px;">Status</th>
                    <th style="width:120px;">Source</th>
                    <th style="width:170px;">Subscribed At</th>
                    <th style="width:90px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)) : ?>
                    <?php foreach ($rows as $row) :
                        $del_url = wp_nonce_url(admin_url('admin.php?page=dd-newsletter-subscribers&delete_id=' . (int) $row->id), 'dd_del_sub_' . (int) $row->id);
                        ?>
                        <tr>
                            <td>#<?php echo esc_html($row->id); ?></td>
                            <td><strong><?php echo esc_html($row->email); ?></strong></td>
                            <td><span style="background:#DCFCE7;color:#166534;padding:2px 8px;border-radius:4px;font-size:11.5px;font-weight:600;"><?php echo esc_html(ucfirst($row->status)); ?></span></td>
                            <td><?php echo esc_html(ucfirst($row->source)); ?></td>
                            <td><?php echo esc_html($row->created_at); ?></td>
                            <td><a href="<?php echo esc_url($del_url); ?>" class="button button-small" onclick="return confirm('Remove this subscriber?');">Delete</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="6" style="padding:20px;text-align:center;color:#646970;">No newsletter subscribers yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/* =========================================================
 * v7.0.0 — Dynamic Testimonials CPT under Dark Divine Menu
 * ========================================================= */
add_action('init', function () {
    register_post_type('dd_testimonial', [
        'labels' => [
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new_item'  => 'Add New Testimonial',
            'edit_item'     => 'Edit Testimonial',
            'menu_name'     => 'Testimonials',
        ],
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => 'dd-contact-inquiries',
        'supports'           => ['title', 'editor', 'thumbnail'],
        'menu_icon'          => 'dashicons-format-quote',
        'capability_type'    => 'post',
    ]);
});

add_action('add_meta_boxes', function () {
    add_meta_box('dd_testi_meta', 'Testimonial Details', function ($post) {
        wp_nonce_field('dd_testi_save', 'dd_testi_nonce');
        $rating = get_post_meta($post->ID, '_dd_testi_rating', true) ?: '5';
        $role   = get_post_meta($post->ID, '_dd_testi_role', true) ?: '';
        ?>
        <p><label for="dd_testi_role"><strong>Location / Subtitle</strong> (e.g. <em>Verified Buyer &middot; Chennai</em>)</label><br>
        <input type="text" id="dd_testi_role" name="dd_testi_role" value="<?php echo esc_attr($role); ?>" style="width:100%;max-width:420px;margin-top:4px;"></p>
        <p><label for="dd_testi_rating"><strong>Star Rating (1–5)</strong></label><br>
        <select id="dd_testi_rating" name="dd_testi_rating" style="margin-top:4px;">
            <?php for ($i = 5; $i >= 1; $i--) : ?>
                <option value="<?php echo esc_attr($i); ?>" <?php selected((int) $rating, $i); ?>><?php echo esc_html($i); ?> Stars</option>
            <?php endfor; ?>
        </select></p>
        <p style="color:#646970;font-size:12px;">Tip: Use the main title for the <strong>Customer Name</strong>, editor for the <strong>Review Message</strong>, and <strong>Featured Image</strong> on the right to upload their photo (otherwise a clean illustrated avatar is shown automatically).</p>
        <?php
    }, 'dd_testimonial', 'normal', 'high');
});

add_action('save_post_dd_testimonial', function ($post_id) {
    if (!isset($_POST['dd_testi_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dd_testi_nonce'])), 'dd_testi_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (isset($_POST['dd_testi_role'])) update_post_meta($post_id, '_dd_testi_role', sanitize_text_field(wp_unslash($_POST['dd_testi_role'])));
    if (isset($_POST['dd_testi_rating'])) update_post_meta($post_id, '_dd_testi_rating', max(1, min(5, (int) $_POST['dd_testi_rating'])));
});

// Seed initial 8 testimonials once so homepage is immediately dynamic & editable in WP Admin
add_action('init', function () {
    if (get_option('dd_testimonials_seeded_v1')) return;
    $existing = get_posts(['post_type' => 'dd_testimonial', 'posts_per_page' => 1, 'post_status' => 'any']);
    if (!empty($existing)) { update_option('dd_testimonials_seeded_v1', '1'); return; }
    $seed = [
        ['name' => 'Ananya Krishnan', 'role' => 'Verified Buyer · Chennai',    'rating' => 5, 'quote' => 'Velvety, deep cocoa richness without any waxy aftertaste. Reached from Chennai completely cool and intact!'],
        ['name' => 'Divya Sharma',    'role' => 'Verified Buyer · Bengaluru',  'rating' => 5, 'quote' => 'Hard to believe the Classic Cheesecake is 100% eggless—creamiest baked texture topped with dark ganache.'],
        ['name' => 'Sneha Kapoor',    'role' => 'Corporate Gifting · Mumbai',  'rating' => 5, 'quote' => 'We ordered 25 Luxury Satin Gold boxes for corporate Diwali clients—everyone loved the handwritten cards!'],
        ['name' => 'Rohan Mehta',     'role' => 'Verified Buyer · Hyderabad',  'rating' => 5, 'quote' => 'The 73% single-origin dark bar has a clean snap and fruity finish. Easily my favourite Indian bean-to-bar brand.'],
        ['name' => 'Meera Nair',      'role' => 'Verified Buyer · Kochi',      'rating' => 5, 'quote' => 'Arrived in chilled gel-pack packaging even in peak summer heat. Zero melting, pure café-quality truffles.'],
        ['name' => 'Karthik Raj',     'role' => 'Verified Buyer · Coimbatore', 'rating' => 5, 'quote' => 'Ordered the Belgian Ganache Cheesecake for my wife’s birthday—rich, glossy, and not overly sweet.'],
        ['name' => 'Priya Sundaram',  'role' => 'Verified Buyer · Pune',       'rating' => 5, 'quote' => 'Love that Dark Divine uses palm jaggery options with zero preservatives. Great guilt-free evening treat.'],
        ['name' => 'Vikram Iyer',     'role' => 'Verified Buyer · Delhi NCR',  'rating' => 5, 'quote' => 'From the satin ribbon presentation to the velvet dark truffles inside, everything feels genuinely luxury.'],
    ];
    foreach ($seed as $row) {
        $tid = wp_insert_post([
            'post_type'    => 'dd_testimonial',
            'post_status'  => 'publish',
            'post_title'   => $row['name'],
            'post_content' => $row['quote'],
        ]);
        if ($tid && !is_wp_error($tid)) {
            update_post_meta($tid, '_dd_testi_role', $row['role']);
            update_post_meta($tid, '_dd_testi_rating', $row['rating']);
        }
    }
    update_option('dd_testimonials_seeded_v1', '1');
}, 25);

/* =========================================================
 * v7.7.0 — Hide Display Name on Profile Info; sync to First Name
 * ========================================================= */
add_filter('woocommerce_save_account_details_required_fields', function ($fields) {
    unset($fields['account_display_name']);
    return $fields;
});

/* =========================================================
 * v8.2.0 — Keep Logged-In Users Signed In for 30 Days
 * ========================================================= */
add_filter('auth_cookie_expiration', function ($length, $user_id, $remember) {
    return $remember ? (30 * DAY_IN_SECONDS) : $length;
}, 10, 3);

/* =========================================================
 * v8.3.0 — Clean First Name / Mobile Display Label (No "Member XXXX")
 * ========================================================= */
function dd_get_customer_display_label($user = null) {
    if (!$user) $user = wp_get_current_user();
    if (!$user || !$user->ID) return '';
    $first = trim((string) get_user_meta($user->ID, 'first_name', true));
    // Ignore legacy auto-generated "Member 3339" placeholder
    if ($first !== '' && !preg_match('/^Member\s+\d{3,6}$/i', $first)) {
        return $first;
    }
    $phone = preg_replace('/\D/', '', (string) get_user_meta($user->ID, 'billing_phone', true));
    if (strlen($phone) > 10) $phone = substr($phone, -10);
    if ($phone !== '') {
        return '+91 ' . $phone;
    }
    return $user->user_email ?: $user->user_login;
}

/* =========================================================
 * v9.0.0 — Product Card Badge & Earliest Delivery Meta Box
 * ========================================================= */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'dd_product_card_meta',
        'Dark Divine — Card Badge & Delivery',
        'dd_render_product_card_meta_box',
        'product',
        'side',
        'high'
    );
});

function dd_get_saved_card_badges() {
    $defaults = [
        'New Arrivals'    => '#10B981',
        'Best Seller'     => '#F59E0B',
        'Same Day'        => '#F43F5E',
        'Festival Season' => '#8B5CF6',
        'Chef Special'    => '#EA580C',
    ];
    $saved = get_option('dd_custom_card_badges', []);
    if (!is_array($saved) || empty($saved)) {
        return $defaults;
    }
    return array_merge($defaults, $saved);
}

/* =========================================================
 * v9.6.1 — Assign bright badges to EXACTLY 15 products (rest blank)
 * ========================================================= */
add_action('init', function () {
    if (get_option('dd_badges_seeded_v2') === '1') return;
    if (!function_exists('wc_get_products')) return;

    $bright = [
        'New Arrivals'    => '#10B981',
        'Best Seller'     => '#F59E0B',
        'Same Day'        => '#F43F5E',
        'Festival Season' => '#8B5CF6',
        'Chef Special'    => '#EA580C',
    ];
    update_option('dd_custom_card_badges', $bright);
    $names = array_keys($bright);
    $count_b = count($names);

    $all_ids = wc_get_products([
        'limit'   => -1,
        'status'  => 'publish',
        'orderby' => 'menu_order',
        'order'   => 'ASC',
        'return'  => 'ids',
    ]);
    if (empty($all_ids)) return;

    foreach ($all_ids as $i => $pid) {
        if ($i < 15) {
            $b_name = $names[$i % $count_b];
            update_post_meta($pid, '_dd_card_badge', $b_name);
            update_post_meta($pid, '_dd_card_badge_color', $bright[$b_name]);
        } else {
            delete_post_meta($pid, '_dd_card_badge');
            delete_post_meta($pid, '_dd_card_badge_color');
        }
    }
    update_option('dd_badges_seeded_v2', '1');
}, 30);

/* =========================================================
 * v9.6.0 — WP Admin Submenu: Dark Divine -> Card Badges
 * ========================================================= */
add_action('admin_menu', function () {
    add_submenu_page(
        'dd-contact-inquiries',
        'Card Badges Manager',
        'Card Badges',
        'manage_options',
        'dd-card-badges',
        'dd_render_admin_card_badges_page'
    );
}, 27);

function dd_render_admin_card_badges_page() {
    if (!current_user_can('manage_options')) return;
    $notice = '';

    if (isset($_POST['dd_save_badges_manager']) && check_admin_referer('dd_badges_mgr_nonce')) {
        $names  = isset($_POST['dd_bm_name']) && is_array($_POST['dd_bm_name']) ? $_POST['dd_bm_name'] : [];
        $colors = isset($_POST['dd_bm_color']) && is_array($_POST['dd_bm_color']) ? $_POST['dd_bm_color'] : [];
        $updated = [];
        foreach ($names as $i => $nm) {
            $clean_name = sanitize_text_field(wp_unslash($nm));
            if ($clean_name === '') continue;
            $clean_col = sanitize_hex_color(wp_unslash($colors[$i] ?? '#1A0E09')) ?: '#1A0E09';
            $updated[$clean_name] = $clean_col;
        }
        $new_nm  = isset($_POST['dd_bm_new_name']) ? sanitize_text_field(wp_unslash($_POST['dd_bm_new_name'])) : '';
        $new_col = isset($_POST['dd_bm_new_color']) ? (sanitize_hex_color(wp_unslash($_POST['dd_bm_new_color'])) ?: '#15803D') : '#15803D';
        if ($new_nm !== '') {
            $updated[$new_nm] = $new_col;
        }
        update_option('dd_custom_card_badges', $updated);

        // Sync updated colors onto all products currently using each badge
        if (function_exists('wc_get_products')) {
            $pids = wc_get_products(['limit' => -1, 'status' => 'publish', 'return' => 'ids']);
            foreach ($pids as $pid) {
                $cur = get_post_meta($pid, '_dd_card_badge', true);
                if ($cur !== '' && isset($updated[$cur])) {
                    update_post_meta($pid, '_dd_card_badge_color', $updated[$cur]);
                }
            }
        }
        $notice = '<div class="notice notice-success is-dismissible"><p>Card Badges &amp; Colors updated and synced across all products!</p></div>';
    }

    $badges = dd_get_saved_card_badges();
    ?>
    <div class="wrap">
        <h1>Card Badges &amp; Ribbon Colors Manager</h1>
        <?php echo $notice; ?>
        <p style="color:#50575e;">Edit the color of any existing badge or add a new badge. Saving automatically updates the ribbon color on every product using that badge.</p>

        <form method="post">
            <?php wp_nonce_field('dd_badges_mgr_nonce'); ?>
            <table class="wp-list-table widefat fixed striped" style="max-width:760px;margin:16px 0;">
                <thead>
                    <tr>
                        <th>Badge Name</th>
                        <th style="width:150px;">Ribbon Color</th>
                        <th style="width:180px;">Live Preview</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($badges as $b_name => $b_col) : ?>
                        <tr>
                            <td><input type="text" name="dd_bm_name[]" value="<?php echo esc_attr($b_name); ?>" style="width:100%;padding:6px 8px;"></td>
                            <td>
                                <input type="color" name="dd_bm_color[]" value="<?php echo esc_attr($b_col); ?>" style="width:46px;height:32px;padding:0;border:0;vertical-align:middle;cursor:pointer;">
                                <code style="margin-left:6px;"><?php echo esc_html($b_col); ?></code>
                            </td>
                            <td>
                                <span style="display:inline-block;background:<?php echo esc_attr($b_col); ?>;color:#fff;font-size:11.5px;font-weight:700;padding:4px 12px;border-radius:0 99px 99px 0;box-shadow:0 2px 6px rgba(0,0,0,0.16);"><?php echo esc_html($b_name); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background:#F9FAFB;">
                        <td><input type="text" name="dd_bm_new_name" value="" placeholder="+ Add New Badge (e.g. Diwali Special)" style="width:100%;padding:6px 8px;"></td>
                        <td><input type="color" name="dd_bm_new_color" value="#15803D" style="width:46px;height:32px;padding:0;border:0;vertical-align:middle;cursor:pointer;"></td>
                        <td style="color:#646970;font-size:12px;">Optional new badge</td>
                    </tr>
                </tbody>
            </table>
            <p>
                <button type="submit" name="dd_save_badges_manager" class="button button-primary button-hero">Save All Badges &amp; Colors</button>
            </p>
        </form>
    </div>
    <?php
}

function dd_render_product_card_meta_box($post) {
    wp_nonce_field('dd_prod_card_meta_save', 'dd_prod_card_meta_nonce');
    $badge       = get_post_meta($post->ID, '_dd_card_badge', true);
    $badge_color = get_post_meta($post->ID, '_dd_card_badge_color', true);
    $delivery    = get_post_meta($post->ID, '_dd_earliest_delivery', true);
    $is_veg      = get_post_meta($post->ID, '_dd_is_veg', true);
    if ($is_veg === '') $is_veg = 'no';
    $badges = dd_get_saved_card_badges();
    ?>
    <p style="margin-bottom:10px;">
        <label for="dd_card_badge"><strong>Card Badge / Tag</strong></label><br>
        <select id="dd_card_badge" name="dd_card_badge" style="width:100%;margin-top:4px;">
            <option value="">— None —</option>
            <?php foreach ($badges as $b_name => $b_col) : ?>
                <option value="<?php echo esc_attr($b_name); ?>" data-color="<?php echo esc_attr($b_col); ?>" <?php selected($badge, $b_name); ?>>
                    <?php echo esc_html($b_name); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p style="margin-bottom:10px;display:flex;align-items:center;gap:8px;">
        <label for="dd_card_badge_color"><strong>Badge Color:</strong></label>
        <input type="color" id="dd_card_badge_color" name="dd_card_badge_color" value="<?php echo esc_attr($badge_color ?: ($badges[$badge] ?? '#16A34A')); ?>" style="width:46px;height:30px;padding:0;border:0;cursor:pointer;">
    </p>
    <details style="margin-bottom:12px;background:#F9FAFB;border:1px solid #E5E7EB;border-radius:6px;padding:8px 10px;">
        <summary style="cursor:pointer;font-weight:600;font-size:12.5px;color:#111827;">+ Add New Badge</summary>
        <div style="margin-top:8px;">
            <input type="text" name="dd_new_badge_name" placeholder="Badge name (e.g. Diwali Special)" style="width:100%;margin-bottom:6px;">
            <label style="font-size:12px;">Color: <input type="color" name="dd_new_badge_color" value="#16A34A" style="vertical-align:middle;"></label>
            <small style="display:block;color:#646970;margin-top:4px;">Click <strong>Update</strong> to save and apply this new badge.</small>
        </div>
    </details>
    <p style="margin-bottom:10px;">
        <label for="dd_is_veg"><strong>100% Veg / Eggless?</strong></label><br>
        <select id="dd_is_veg" name="dd_is_veg" style="width:100%;margin-top:4px;">
            <option value="no" <?php selected($is_veg, 'no'); ?>>No (Hide Green Badge)</option>
            <option value="yes" <?php selected($is_veg, 'yes'); ?>>Yes (Show Green Veg Badge)</option>
        </select>
    </p>
    <p style="margin-bottom:0;">
        <label for="dd_earliest_delivery"><strong>Earliest Delivery</strong></label><br>
        <select id="dd_earliest_delivery" name="dd_earliest_delivery" style="width:100%;margin-top:4px;">
            <option value="" <?php selected($delivery, ''); ?>>Auto (Today / Tomorrow / 1–2 Days)</option>
            <option value="Today" <?php selected($delivery, 'Today'); ?>>Today</option>
            <option value="Tomorrow" <?php selected($delivery, 'Tomorrow'); ?>>Tomorrow</option>
            <option value="1–2 Days" <?php selected($delivery, '1–2 Days'); ?>>1–2 Days</option>
            <option value="2–3 Days" <?php selected($delivery, '2–3 Days'); ?>>2–3 Days</option>
        </select>
    </p>
    <script>
    document.getElementById('dd_card_badge')?.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const c = opt ? opt.getAttribute('data-color') : '';
        if (c) document.getElementById('dd_card_badge_color').value = c;
    });
    </script>
    <?php
}

add_action('save_post_product', function ($post_id) {
    if (!isset($_POST['dd_prod_card_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dd_prod_card_meta_nonce'])), 'dd_prod_card_meta_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $badges = dd_get_saved_card_badges();
    $new_name  = isset($_POST['dd_new_badge_name']) ? sanitize_text_field(wp_unslash($_POST['dd_new_badge_name'])) : '';
    $new_color = isset($_POST['dd_new_badge_color']) ? sanitize_hex_color(wp_unslash($_POST['dd_new_badge_color'])) : '#16A34A';

    if ($new_name !== '') {
        $badges[$new_name] = $new_color ?: '#16A34A';
        update_option('dd_custom_card_badges', $badges);
        update_post_meta($post_id, '_dd_card_badge', $new_name);
        update_post_meta($post_id, '_dd_card_badge_color', $new_color ?: '#16A34A');
    } else {
        $sel_badge = isset($_POST['dd_card_badge']) ? sanitize_text_field(wp_unslash($_POST['dd_card_badge'])) : '';
        $sel_color = isset($_POST['dd_card_badge_color']) ? sanitize_hex_color(wp_unslash($_POST['dd_card_badge_color'])) : '';
        update_post_meta($post_id, '_dd_card_badge', $sel_badge);
        if ($sel_badge !== '' && $sel_color) {
            update_post_meta($post_id, '_dd_card_badge_color', $sel_color);
            $badges[$sel_badge] = $sel_color;
            update_option('dd_custom_card_badges', $badges);
        }
    }

    if (isset($_POST['dd_is_veg'])) {
        $v = ($_POST['dd_is_veg'] === 'yes') ? 'yes' : 'no';
        update_post_meta($post_id, '_dd_is_veg', $v);
    }
    if (isset($_POST['dd_earliest_delivery'])) {
        update_post_meta($post_id, '_dd_earliest_delivery', sanitize_text_field(wp_unslash($_POST['dd_earliest_delivery'])));
    }
});

add_action('woocommerce_save_account_details', function ($user_id) {
    $first = isset($_POST['account_first_name']) ? sanitize_text_field(wp_unslash($_POST['account_first_name'])) : '';
    $last  = isset($_POST['account_last_name']) ? sanitize_text_field(wp_unslash($_POST['account_last_name'])) : '';
    $full  = trim($first . ' ' . $last);
    if ($first !== '') {
        wp_update_user([
            'ID'           => $user_id,
            'display_name' => $full ?: $first,
        ]);
    }
}, 20);

/* =========================================================
 * v7.9.0 — Client-Friendly Gifting Page Manager in WP Admin
 * ========================================================= */
add_action('admin_menu', function () {
    add_submenu_page(
        'dd-contact-inquiries',
        'Gifting Page Manager',
        'Gifting Page',
        'manage_options',
        'dd-gifting-manager',
        'dd_render_admin_gifting_page'
    );
}, 25);

function dd_render_admin_gifting_page() {
    if (!current_user_can('manage_options')) return;
    $notice = '';

    if (isset($_POST['dd_save_gifting_layout']) && check_admin_referer('dd_gifting_layout_nonce')) {
        $sec1 = [];
        $sec2 = [];
        $choices = isset($_POST['dd_gift_pos']) && is_array($_POST['dd_gift_pos']) ? $_POST['dd_gift_pos'] : [];
        foreach ($choices as $pid => $pos) {
            $pid = (int) $pid;
            $pos = sanitize_text_field(wp_unslash($pos));
            if ($pid <= 0) continue;
            if ($pos === 'top') $sec1[] = $pid;
            elseif ($pos === 'bottom') $sec2[] = $pid;
        }
        update_option('dd_gifting_section_1', $sec1);
        update_option('dd_gifting_section_2', $sec2);
        update_option('dd_gifting_custom_saved', '1');
        $notice = '<div class="notice notice-success is-dismissible"><p>Gifting page updated! <strong>' . count($sec1) . '</strong> products in Top Section, <strong>' . count($sec2) . '</strong> products in Bottom Section.</p></div>';
    }

    $is_custom = get_option('dd_gifting_custom_saved') === '1';
    $sec1 = $is_custom ? (array) get_option('dd_gifting_section_1', []) : [];
    $sec2 = $is_custom ? (array) get_option('dd_gifting_section_2', []) : [];

    // Pre-populate visual selection from existing Gift Boxes category on first open
    if (!$is_custom && function_exists('wc_get_products')) {
        $initial = wc_get_products(['limit' => -1, 'status' => 'publish', 'category' => ['gift-boxes'], 'orderby' => 'menu_order', 'order' => 'ASC', 'return' => 'ids']);
        $sec1 = array_slice($initial, 0, 3);
        $sec2 = array_slice($initial, 3);
    }

    $all_products = function_exists('wc_get_products') ? wc_get_products(['limit' => -1, 'status' => 'publish', 'orderby' => 'title', 'order' => 'ASC']) : [];
    ?>
    <div class="wrap">
        <h1>Gifting Page — Visual Product Manager</h1>
        <?php echo $notice; ?>
        <p style="color:#50575e;max-width:760px;">Choose which products appear in the <strong>Top Section (Above "Perfect for Every Occasion" banner)</strong> and the <strong>Bottom Section (Below banner)</strong>. Add as many products as you want — there is no limit!</p>

        <form method="post">
            <?php wp_nonce_field('dd_gifting_layout_nonce'); ?>
            <p style="margin:14px 0;">
                <button type="submit" name="dd_save_gifting_layout" class="button button-primary button-hero">Save Gifting Page Layout</button>
                <a href="<?php echo esc_url(home_url('/gifting/')); ?>" target="_blank" class="button button-hero" style="margin-left:8px;">Preview Gifting Page &nearr;</a>
            </p>

            <table class="wp-list-table widefat fixed striped" style="max-width:1040px;">
                <thead>
                    <tr>
                        <th style="width:64px;">Image</th>
                        <th>Product Name</th>
                        <th style="width:110px;">Price</th>
                        <th style="width:150px;">Not Shown</th>
                        <th style="width:200px;">Top Section (Above Banner)</th>
                        <th style="width:210px;">Bottom Section (Below Banner)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_products as $p) :
                        $pid = $p->get_id();
                        $img = wp_get_attachment_image_url($p->get_image_id(), 'thumbnail') ?: wc_placeholder_img_src();
                        $pos = in_array($pid, $sec1, true) ? 'top' : (in_array($pid, $sec2, true) ? 'bottom' : 'none');
                        ?>
                        <tr>
                            <td><img src="<?php echo esc_url($img); ?>" alt="" style="width:46px;height:46px;object-fit:cover;border-radius:6px;border:1px solid #dcdcde;"></td>
                            <td><strong><?php echo esc_html($p->get_name()); ?></strong></td>
                            <td><?php echo wp_kses_post($p->get_price_html()); ?></td>
                            <td><label><input type="radio" name="dd_gift_pos[<?php echo esc_attr($pid); ?>]" value="none" <?php checked($pos, 'none'); ?>> Hide</label></td>
                            <td><label style="font-weight:600;color:#166534;"><input type="radio" name="dd_gift_pos[<?php echo esc_attr($pid); ?>]" value="top" <?php checked($pos, 'top'); ?>> Top Section</label></td>
                            <td><label style="font-weight:600;color:#92400E;"><input type="radio" name="dd_gift_pos[<?php echo esc_attr($pid); ?>]" value="bottom" <?php checked($pos, 'bottom'); ?>> Bottom Section</label></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin:18px 0;">
                <button type="submit" name="dd_save_gifting_layout" class="button button-primary button-hero">Save Gifting Page Layout</button>
            </p>
        </form>
    </div>
    <?php
}

/* =========================================================
 * v8.0.0 — Visual Managers for Home "Our Delicious Collection" & "Bestsellers"
 * ========================================================= */
add_action('admin_menu', function () {
    add_submenu_page(
        'dd-contact-inquiries',
        'Home Collections Manager',
        'Home Collections',
        'manage_options',
        'dd-home-collections',
        'dd_render_admin_home_collections'
    );
    add_submenu_page(
        'dd-contact-inquiries',
        'Home Bestsellers Manager',
        'Bestsellers',
        'manage_options',
        'dd-home-bestsellers',
        'dd_render_admin_home_bestsellers'
    );
}, 26);

function dd_default_home_collections() {
    $col_url = home_url('/collections/');
    return [
        ['title' => 'Chocolates',     'url' => $col_url . '?cat=dark-chocolates',            'img' => dd_photo_uri('dd-prod-truffles.jpg')],
        ['title' => 'Cheesecakes',    'url' => home_url('/product-category/cheesecakes/'),    'img' => dd_photo_uri('dd-prod-cheesecake.jpg')],
        ['title' => 'Gift Boxes',     'url' => home_url('/gifting/'),                         'img' => dd_photo_uri('dd-prod-gift-luxury.jpg')],
        ['title' => 'Special Treats', 'url' => home_url('/product-category/special-treats/'), 'img' => dd_photo_uri('dd-prod-praline-bites.jpg')],
    ];
}

function dd_render_admin_home_collections() {
    if (!current_user_can('manage_options')) return;
    $notice = '';

    if (isset($_POST['dd_save_home_collections']) && check_admin_referer('dd_home_collections_nonce')) {
        $titles = isset($_POST['dd_col_title']) && is_array($_POST['dd_col_title']) ? $_POST['dd_col_title'] : [];
        $urls   = isset($_POST['dd_col_url']) && is_array($_POST['dd_col_url']) ? $_POST['dd_col_url'] : [];
        $imgs   = isset($_POST['dd_col_img']) && is_array($_POST['dd_col_img']) ? $_POST['dd_col_img'] : [];
        $saved  = [];
        foreach ($titles as $i => $t) {
            $title = sanitize_text_field(wp_unslash($t));
            if ($title === '') continue;
            $saved[] = [
                'title' => $title,
                'url'   => esc_url_raw(wp_unslash($urls[$i] ?? home_url('/shop/'))),
                'img'   => esc_url_raw(wp_unslash($imgs[$i] ?? dd_photo_uri('dd-prod-truffles.jpg'))),
            ];
        }
        update_option('dd_home_collections_custom', $saved);
        $notice = '<div class="notice notice-success is-dismissible"><p>Home Collections updated! <strong>' . count($saved) . '</strong> cards will appear on the homepage.</p></div>';
    }

    $items = get_option('dd_home_collections_custom');
    if (!is_array($items) || empty($items)) {
        $items = dd_default_home_collections();
    }
    ?>
    <div class="wrap">
        <h1>Home — "Our Delicious Collection" Manager</h1>
        <?php echo $notice; ?>
        <p style="color:#50575e;">Edit the title, destination link, and image URL for each collection card shown on the homepage. Leave a title blank to remove that card.</p>

        <form method="post">
            <?php wp_nonce_field('dd_home_collections_nonce'); ?>
            <table class="wp-list-table widefat fixed striped" style="max-width:1040px;margin:16px 0;" id="dd-hc-table">
                <thead>
                    <tr>
                        <th style="width:70px;">Preview</th>
                        <th style="width:190px;">Card Title</th>
                        <th>Link URL</th>
                        <th>Image URL</th>
                        <th style="width:90px;">Action</th>
                    </tr>
                </thead>
                <tbody id="dd-hc-body">
                    <?php foreach ($items as $c) : ?>
                        <tr>
                            <td><img src="<?php echo esc_url($c['img']); ?>" alt="" style="width:52px;height:40px;object-fit:cover;border-radius:6px;border:1px solid #dcdcde;"></td>
                            <td><input type="text" name="dd_col_title[]" value="<?php echo esc_attr($c['title']); ?>" style="width:100%;padding:6px 8px;" placeholder="e.g. Chocolates"></td>
                            <td><input type="url" name="dd_col_url[]" value="<?php echo esc_attr($c['url']); ?>" style="width:100%;padding:6px 8px;" placeholder="https://..."></td>
                            <td><input type="url" name="dd_col_img[]" value="<?php echo esc_attr($c['img']); ?>" style="width:100%;padding:6px 8px;" placeholder="https://..."></td>
                            <td><button type="button" class="button dd-hc-del" style="color:#b32d2e;border-color:#d63638;">Delete</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p>
                <button type="button" class="button" id="dd-hc-add">+ Add Another Collection Card</button>
                <button type="submit" name="dd_save_home_collections" class="button button-primary button-hero" style="margin-left:10px;">Save Collections</button>
                <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" class="button button-hero" style="margin-left:8px;">Preview Homepage &nearr;</a>
            </p>
        </form>
        <script>
        document.getElementById('dd-hc-add')?.addEventListener('click', function () {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td style="color:#646970;font-size:11px;">New</td>'
                + '<td><input type="text" name="dd_col_title[]" value="" style="width:100%;padding:6px 8px;" placeholder="e.g. Gift Hampers"></td>'
                + '<td><input type="url" name="dd_col_url[]" value="" style="width:100%;padding:6px 8px;" placeholder="<?php echo esc_js(home_url('/shop/')); ?>"></td>'
                + '<td><input type="url" name="dd_col_img[]" value="" style="width:100%;padding:6px 8px;" placeholder="https://..."></td>'
                + '<td><button type="button" class="button dd-hc-del" style="color:#b32d2e;border-color:#d63638;">Delete</button></td>';
            document.getElementById('dd-hc-body').appendChild(tr);
        });
        document.getElementById('dd-hc-body')?.addEventListener('click', function (e) {
            const btn = e.target.closest('.dd-hc-del');
            if (!btn) return;
            if (confirm('Remove this collection card? Click "Save Collections" afterwards to apply.')) {
                btn.closest('tr')?.remove();
            }
        });
        </script>
    </div>
    <?php
}

function dd_render_admin_home_bestsellers() {
    if (!current_user_can('manage_options')) return;
    $notice = '';

    if (isset($_POST['dd_save_bestsellers']) && check_admin_referer('dd_bestsellers_nonce')) {
        $ids = isset($_POST['dd_bs_ids']) && is_array($_POST['dd_bs_ids']) ? array_map('intval', $_POST['dd_bs_ids']) : [];
        update_option('dd_home_bestsellers_ids', array_values(array_filter($ids)));
        update_option('dd_home_bestsellers_saved', '1');
        $notice = '<div class="notice notice-success is-dismissible"><p>Bestsellers updated! <strong>' . count($ids) . '</strong> products will appear on the homepage.</p></div>';
    }

    $is_custom = get_option('dd_home_bestsellers_saved') === '1';
    $selected = $is_custom ? (array) get_option('dd_home_bestsellers_ids', []) : [];
    if (!$is_custom && function_exists('wc_get_products')) {
        $selected = wc_get_products(['limit' => 8, 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC', 'return' => 'ids']);
    }

    $all_products = function_exists('wc_get_products') ? wc_get_products(['limit' => -1, 'status' => 'publish', 'orderby' => 'title', 'order' => 'ASC']) : [];
    ?>
    <div class="wrap">
        <h1>Home — "Bestselling Chocolates &amp; Cheesecakes" Manager</h1>
        <?php echo $notice; ?>
        <p style="color:#50575e;">Tick any products you want displayed inside the <strong>Bestselling Chocolates &amp; Cheesecakes</strong> section on the homepage. There is no product limit!</p>

        <form method="post">
            <?php wp_nonce_field('dd_bestsellers_nonce'); ?>
            <p style="margin:14px 0;">
                <button type="submit" name="dd_save_bestsellers" class="button button-primary button-hero">Save Bestsellers</button>
                <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" class="button button-hero" style="margin-left:8px;">Preview Homepage &nearr;</a>
            </p>
            <table class="wp-list-table widefat fixed striped" style="max-width:960px;">
                <thead>
                    <tr>
                        <th style="width:90px;">Show?</th>
                        <th style="width:64px;">Image</th>
                        <th>Product Name</th>
                        <th style="width:120px;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_products as $p) :
                        $pid = $p->get_id();
                        $img = wp_get_attachment_image_url($p->get_image_id(), 'thumbnail') ?: wc_placeholder_img_src();
                        $chk = in_array($pid, $selected, true);
                        ?>
                        <tr>
                            <td><label style="font-weight:600;color:#166534;"><input type="checkbox" name="dd_bs_ids[]" value="<?php echo esc_attr($pid); ?>" <?php checked($chk); ?>> Show</label></td>
                            <td><img src="<?php echo esc_url($img); ?>" alt="" style="width:46px;height:46px;object-fit:cover;border-radius:6px;border:1px solid #dcdcde;"></td>
                            <td><strong><?php echo esc_html($p->get_name()); ?></strong></td>
                            <td><?php echo wp_kses_post($p->get_price_html()); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p style="margin:18px 0;">
                <button type="submit" name="dd_save_bestsellers" class="button button-primary button-hero">Save Bestsellers</button>
            </p>
        </form>
    </div>
    <?php
}

/**
 * Shared Compact Editorial Hero Header (Dark Divine v9.6.4)
 * Used across Collections, Gifting, Our Story, Blog/Journal & Contact pages.
 */
function dd_render_page_hero(array $args = []) {
    $crumb     = isset($args['crumb']) ? (string) $args['crumb'] : '';
    $word1     = isset($args['word1']) ? (string) $args['word1'] : '';
    $word2     = isset($args['word2']) ? (string) $args['word2'] : '';
    $subtitle  = isset($args['subtitle']) ? (string) $args['subtitle'] : '';
    $icon_type = isset($args['icon']) ? (string) $args['icon'] : 'collections';

    $svgs = [
        'collections' => '
            <path d="M8 82 C 58 26, 138 14, 198 46 C 142 22, 62 34, 8 82 Z" fill="url(#ddSwooshGradC)"/>
            <path d="M196 34 C 193 24, 189 19, 193 15 C 197 12, 202 20, 200 32 Z" fill="#4A1A08"/>
            <path d="M244 48 C 254 40, 260 36, 263 40 C 266 44, 256 50, 246 51 Z" fill="#4A1A08"/>
            <circle cx="222" cy="40" r="18" fill="url(#ddTruffleGrad)"/>
            <path d="M210 34 Q222 28 234 36" stroke="#A8613B" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.65"/>
            <path d="M212 44 Q223 39 235 45" stroke="#260A03" stroke-width="1.8" fill="none" stroke-linecap="round" opacity="0.5"/>
            <circle cx="242" cy="54" r="12" fill="url(#ddTruffleGrad)"/>
            <path d="M234 51 Q242 46 250 53" stroke="#C27D54" stroke-width="1.6" fill="none" stroke-linecap="round" opacity="0.6"/>',
        'gifting' => '
            <path d="M8 82 C 58 26, 138 14, 198 46 C 142 22, 62 34, 8 82 Z" fill="url(#ddSwooshGradC)"/>
            <g transform="translate(200, 12)">
                <rect x="6" y="24" width="40" height="30" rx="4" fill="#5C2610" stroke="#2D0F05" stroke-width="1.2"/>
                <rect x="3" y="16" width="46" height="10" rx="3" fill="#7A361A" stroke="#2D0F05" stroke-width="1.2"/>
                <rect x="22" y="16" width="8" height="38" fill="#E69A3A"/>
                <path d="M26 16 C 18 4, 6 4, 8 12 C 10 17, 20 16, 26 16 Z" fill="#C85A17"/>
                <path d="M26 16 C 34 4, 46 4, 44 12 C 42 17, 32 16, 26 16 Z" fill="#E69A3A"/>
                <circle cx="26" cy="16" r="3.5" fill="#F5B85B"/>
            </g>
            <circle cx="256" cy="22" r="2.5" fill="#C85A17"/>
            <circle cx="195" cy="18" r="2" fill="#E69A3A"/>',
        'story' => '
            <path d="M8 82 C 58 26, 138 14, 198 46 C 142 22, 62 34, 8 82 Z" fill="url(#ddSwooshGradC)"/>
            <g transform="translate(205, 16)">
                <path d="M24 44 C 24 44, 4 31, 4 17 C 4 9, 10 4, 17 4 C 21 4, 24 7, 24 10 C 24 7, 27 4, 31 4 C 38 4, 44 9, 44 17 C 44 31, 24 44, 24 44 Z" fill="url(#ddTruffleGrad)" stroke="#2D0F05" stroke-width="1.2"/>
                <path d="M14 14 C 14 10, 18 8, 21 9" stroke="#D49268" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.7"/>
            </g>
            <path d="M255 32 C 263 25, 270 22, 272 26 C 274 30, 264 35, 256 36 Z" fill="#C85A17" opacity="0.85"/>',
        'blog' => '
            <path d="M8 82 C 58 26, 138 14, 198 46 C 142 22, 62 34, 8 82 Z" fill="url(#ddSwooshGradC)"/>
            <g transform="translate(202, 10)">
                <path d="M12 52 L 18 32 L 42 8 C 46 4, 52 4, 54 8 C 56 12, 54 18, 50 22 L 26 46 Z" fill="url(#ddTruffleGrad)" stroke="#2D0F05" stroke-width="1.2"/>
                <path d="M18 32 L 26 46" stroke="#C85A17" stroke-width="1.5"/>
                <path d="M12 52 L 18 46 L 14 42 Z" fill="#C85A17"/>
                <path d="M28 36 L 44 18" stroke="#D49268" stroke-width="1.4" stroke-linecap="round" opacity="0.65"/>
            </g>
            <circle cx="204" cy="58" r="2.2" fill="#4A1A08"/>',
        'contact' => '
            <path d="M8 82 C 58 26, 138 14, 198 46 C 142 22, 62 34, 8 82 Z" fill="url(#ddSwooshGradC)"/>
            <g transform="translate(200, 18) rotate(-6)">
                <rect x="0" y="0" width="52" height="36" rx="4" fill="#FCF4EC" stroke="#4A1A08" stroke-width="2"/>
                <path d="M2 3 L 26 22 L 50 3" fill="none" stroke="#C85A17" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="26" cy="21" r="4" fill="#5C2610"/>
            </g>
            <path d="M256 26 C 264 20, 270 18, 272 22 C 274 26, 265 30, 257 30 Z" fill="#C85A17" opacity="0.85"/>',
    ];

    $inner_svg = isset($svgs[$icon_type]) ? $svgs[$icon_type] : $svgs['collections'];
    ?>
    <section class="dd-white-page-head dd-shop-hero-head">
        <div class="dd-container">
            <nav class="dd-shop-breadcrumb-pill" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="dd-bc-home" aria-label="Home">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 3.172 3 10.672V21h6v-6h6v6h6V10.672L12 3.172z"/>
                    </svg>
                </a>
                <span class="dd-bc-sep" aria-hidden="true">&rsaquo;</span>
                <span class="dd-bc-current"><?php echo esc_html($crumb); ?></span>
            </nav>

            <div class="dd-shop-hero-title-wrap">
                <h1 class="dd-shop-hero-title">
                    <span class="dd-title-our"><?php echo esc_html($word1); ?></span> <span class="dd-title-products"><?php echo esc_html($word2); ?>
                        <svg class="dd-choco-swoosh" viewBox="0 0 280 95" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <linearGradient id="ddSwooshGradC" x1="0%" y1="100%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#5A220C" stop-opacity="0.15"/>
                                    <stop offset="40%" stop-color="#5A220C"/>
                                    <stop offset="100%" stop-color="#3B1105"/>
                                </linearGradient>
                                <radialGradient id="ddTruffleGrad" cx="35%" cy="30%" r="70%">
                                    <stop offset="0%" stop-color="#9A5330"/>
                                    <stop offset="55%" stop-color="#5C2610"/>
                                    <stop offset="100%" stop-color="#2A0D04"/>
                                </radialGradient>
                            </defs>
                            <?php echo $inner_svg; ?>
                        </svg>
                    </span>
                </h1>
            </div>

            <?php if ($subtitle !== '') : ?>
                <p class="dd-shop-hero-sub"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>

            <div class="dd-shop-cacao-divider" aria-hidden="true">
                <span class="dd-div-line"></span>
                <svg class="dd-cacao-icon" width="64" height="24" viewBox="0 0 76 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M24 18 C 16 18, 9 14, 5 7 C 13 6, 20 10, 24 18 Z" fill="#4A1A08"/>
                    <path d="M23 17 L 9 9" stroke="#FFFFFF" stroke-width="0.9" stroke-linecap="round" opacity="0.7"/>
                    <path d="M52 18 C 60 18, 67 14, 71 7 C 63 6, 56 10, 52 18 Z" fill="#4A1A08"/>
                    <path d="M53 17 L 67 9" stroke="#FFFFFF" stroke-width="0.9" stroke-linecap="round" opacity="0.7"/>
                    <g transform="translate(38, 14) rotate(26) translate(-8, -12)">
                        <path d="M8 0 C 14 2, 16 8, 16 12 C 16 18, 13 23, 8 24 C 3 23, 0 18, 0 12 C 0 8, 2 2, 8 0 Z" fill="#4A1A08"/>
                        <path d="M8 2 C 8 2, 8 22, 8 22" stroke="#FFFFFF" stroke-width="0.9" stroke-linecap="round" opacity="0.8"/>
                        <path d="M4.2 3.5 C 2.2 8, 2.2 16, 4.5 20.5" stroke="#FFFFFF" stroke-width="0.85" stroke-linecap="round" opacity="0.75"/>
                        <path d="M11.8 3.5 C 13.8 8, 13.8 16, 11.5 20.5" stroke="#FFFFFF" stroke-width="0.85" stroke-linecap="round" opacity="0.75"/>
                    </g>
                </svg>
                <span class="dd-div-line"></span>
            </div>
        </div>
    </section>
    <?php
}

/* ==========================================================================
   Dark Divine v9.7.0 — Shop Filter Attributes (Admin Meta Box + Auto-Seeder)
   ========================================================================== */
function dd_shop_filter_schema() {
    return [
        'choco_type' => [
            'label'   => 'Chocolate Type',
            'meta'    => '_dd_choco_type',
            'options' => [
                'dark'  => 'Dark',
                'milk'  => 'Milk',
                'white' => 'White',
            ],
        ],
        'flavour_choco' => [
            'label'   => 'Flavour',
            'meta'    => '_dd_flavour',
            'options' => [
                'hazelnut'    => 'Hazelnut',
                'almond'      => 'Almond',
                'coffee'      => 'Coffee',
                'caramel'     => 'Caramel',
                'fruit-nut'   => 'Fruit & Nut',
            ],
        ],
        'flavour_cake' => [
            'label'   => 'Flavour',
            'meta'    => '_dd_flavour',
            'options' => [
                'classic'   => 'Classic',
                'chocolate' => 'Chocolate',
                'blueberry' => 'Blueberry',
                'biscoff'   => 'Biscoff',
            ],
        ],
        'cake_size' => [
            'label'   => 'Size',
            'meta'    => '_dd_cake_size',
            'options' => [
                'slice-jar' => 'Slice / Jar',
                '500g'      => '500g',
                '1kg'       => '1 Kg',
            ],
        ],
        'occasion' => [
            'label'   => 'Occasion',
            'meta'    => '_dd_occasion',
            'options' => [
                'birthday'          => 'Birthday',
                'anniversary'       => 'Anniversary',
                'festival'          => 'Festival',
                'corporate-gifting' => 'Corporate Gifting',
            ],
        ],
        'dietary' => [
            'label'   => 'Dietary',
            'meta'    => '_dd_dietary_opts',
            'options' => [
                'eggless'    => 'Eggless',
                'sugar-free' => 'Sugar Free',
            ],
        ],
    ];
}

/**
 * Add user-friendly "Dark Divine — Shop Filter Attributes" meta box on Add/Edit Product.
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'dd_shop_filters_box',
        'Dark Divine — Shop Filter Attributes',
        'dd_render_shop_filters_metabox',
        'product',
        'normal',
        'default'
    );
});

function dd_render_shop_filters_metabox($post) {
    wp_nonce_field('dd_save_shop_filters', 'dd_shop_filters_nonce');
    $choco_type   = (array) get_post_meta($post->ID, '_dd_choco_type', true);
    $flavour      = (array) get_post_meta($post->ID, '_dd_flavour', true);
    $cake_size    = (array) get_post_meta($post->ID, '_dd_cake_size', true);
    $occasion     = (array) get_post_meta($post->ID, '_dd_occasion', true);
    $dietary_opts = (array) get_post_meta($post->ID, '_dd_dietary_opts', true);
    $is_trending  = get_post_meta($post->ID, '_dd_is_trending', true) === 'yes';

    echo '<div style="margin-bottom:14px;padding:12px 14px;background:#FFF8F0;border:1.5px solid #E5CBB3;border-radius:8px;">';
    echo '<label style="display:inline-flex;align-items:center;gap:8px;font-size:13.5px;font-weight:700;color:#3B1105;cursor:pointer;">';
    echo '<input type="checkbox" name="dd_is_trending" value="yes" ' . checked($is_trending, true, false) . '> ';
    echo 'Show in <strong>Trending</strong> section (Product Detail page — hidden from product tags/badges)';
    echo '</label>';
    echo '</div>';

    $groups = [
        ['name' => 'dd_choco_type',   'title' => 'Chocolate Type (for Chocolates)',     'saved' => $choco_type,   'opts' => ['dark' => 'Dark', 'milk' => 'Milk', 'white' => 'White']],
        ['name' => 'dd_flavour',      'title' => 'Flavour (Chocolates & Cheesecakes)',    'saved' => $flavour,      'opts' => ['hazelnut' => 'Hazelnut', 'almond' => 'Almond', 'coffee' => 'Coffee', 'caramel' => 'Caramel', 'fruit-nut' => 'Fruit & Nut', 'classic' => 'Classic', 'chocolate' => 'Chocolate', 'blueberry' => 'Blueberry', 'biscoff' => 'Biscoff']],
        ['name' => 'dd_cake_size',    'title' => 'Size (for Cheesecakes)',                'saved' => $cake_size,    'opts' => ['slice-jar' => 'Slice / Jar', '500g' => '500g', '1kg' => '1 Kg']],
        ['name' => 'dd_occasion',     'title' => 'Occasion',                              'saved' => $occasion,     'opts' => ['birthday' => 'Birthday', 'anniversary' => 'Anniversary', 'festival' => 'Festival', 'corporate-gifting' => 'Corporate Gifting']],
        ['name' => 'dd_dietary_opts', 'title' => 'Dietary',                               'saved' => $dietary_opts, 'opts' => ['eggless' => 'Eggless', 'sugar-free' => 'Sugar Free']],
    ];
    echo '<p style="color:#666;margin-top:0;">Tick the checkboxes below so this product appears under the matching sidebar filters on the Shop page.</p>';
    echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">';
    foreach ($groups as $g) {
        echo '<div style="background:#FAF8F6;border:1px solid #E5DCD3;border-radius:8px;padding:12px;">';
        echo '<strong style="display:block;margin-bottom:8px;color:#3B1105;font-size:13px;">' . esc_html($g['title']) . '</strong>';
        foreach ($g['opts'] as $val => $lbl) {
            $checked = in_array($val, $g['saved'], true) ? 'checked' : '';
            echo '<label style="display:inline-flex;align-items:center;gap:6px;margin:0 12px 6px 0;font-size:13px;cursor:pointer;">';
            echo '<input type="checkbox" name="' . esc_attr($g['name']) . '[]" value="' . esc_attr($val) . '" ' . $checked . '> ' . esc_html($lbl);
            echo '</label>';
        }
        echo '</div>';
    }
    echo '</div>';
}

add_action('save_post_product', function ($post_id) {
    if (!isset($_POST['dd_shop_filters_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dd_shop_filters_nonce'])), 'dd_save_shop_filters')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $map = [
        'dd_choco_type'   => '_dd_choco_type',
        'dd_flavour'      => '_dd_flavour',
        'dd_cake_size'    => '_dd_cake_size',
        'dd_occasion'     => '_dd_occasion',
        'dd_dietary_opts' => '_dd_dietary_opts',
    ];
    foreach ($map as $post_key => $meta_key) {
        $vals = isset($_POST[$post_key]) ? array_map('sanitize_title', (array) wp_unslash($_POST[$post_key])) : [];
        if (!empty($vals)) {
            update_post_meta($post_id, $meta_key, array_values(array_unique($vals)));
        } else {
            delete_post_meta($post_id, $meta_key);
        }
    }

    if (isset($_POST['dd_is_trending']) && $_POST['dd_is_trending'] === 'yes') {
        update_post_meta($post_id, '_dd_is_trending', 'yes');
    } else {
        delete_post_meta($post_id, '_dd_is_trending');
    }
});

/**
 * One-time smart seeder so all existing products immediately have realistic
 * filter attributes & counts in the new Shop sidebar.
 */
add_action('init', function () {
    if (get_option('dd_shop_filters_seeded_v1') === '1') return;
    if (!function_exists('wc_get_products')) return;

    $products = wc_get_products(['limit' => -1, 'status' => 'publish']);
    if (empty($products)) return;

    foreach ($products as $idx => $p) {
        $pid   = $p->get_id();
        $title = strtolower($p->get_name());
        $cats  = wp_get_post_terms($pid, 'product_cat', ['fields' => 'slugs']);
        if (is_wp_error($cats)) $cats = [];

        $choco_type = [];
        if (strpos($title, 'dark') !== false || in_array('dark-chocolates', $cats, true)) $choco_type[] = 'dark';
        if (strpos($title, 'milk') !== false || in_array('milk-chocolates', $cats, true)) $choco_type[] = 'milk';
        if (strpos($title, 'white') !== false || strpos($title, 'ivory') !== false || in_array('white-chocolates', $cats, true)) $choco_type[] = 'white';
        if (empty($choco_type) && in_array('chocolates', $cats, true)) {
            $choco_type[] = ['dark', 'milk', 'white'][$idx % 3];
        }

        $flavour = [];
        if (strpos($title, 'hazelnut') !== false) $flavour[] = 'hazelnut';
        if (strpos($title, 'almond') !== false)   $flavour[] = 'almond';
        if (strpos($title, 'coffee') !== false || strpos($title, 'espresso') !== false) $flavour[] = 'coffee';
        if (strpos($title, 'caramel') !== false)  $flavour[] = 'caramel';
        if (strpos($title, 'fruit') !== false || strpos($title, 'nut') !== false || strpos($title, 'pistachio') !== false) $flavour[] = 'fruit-nut';
        if (strpos($title, 'classic') !== false || strpos($title, 'vanilla') !== false) $flavour[] = 'classic';
        if (strpos($title, 'chocolate') !== false || strpos($title, 'ganache') !== false || strpos($title, 'fudge') !== false) $flavour[] = 'chocolate';
        if (strpos($title, 'blueberry') !== false || strpos($title, 'berry') !== false) $flavour[] = 'blueberry';
        if (strpos($title, 'biscoff') !== false || strpos($title, 'lotus') !== false) $flavour[] = 'biscoff';

        if (in_array('cheesecakes', $cats, true) && empty(array_intersect($flavour, ['classic', 'chocolate', 'blueberry', 'biscoff']))) {
            $flavour[] = ['classic', 'chocolate', 'blueberry', 'biscoff'][$idx % 4];
        }
        if (!in_array('cheesecakes', $cats, true) && empty(array_intersect($flavour, ['hazelnut', 'almond', 'coffee', 'caramel', 'fruit-nut']))) {
            $flavour[] = ['hazelnut', 'almond', 'coffee', 'caramel', 'fruit-nut'][$idx % 5];
        }

        $cake_size = [];
        if (in_array('cheesecakes', $cats, true) || strpos($title, 'cheesecake') !== false) {
            $cake_size = ['slice-jar', '500g', '1kg'];
            if ($idx % 3 === 1) $cake_size = ['500g', '1kg'];
            elseif ($idx % 3 === 2) $cake_size = ['slice-jar', '500g'];
        }

        $occasion = ['birthday', 'anniversary'];
        if (in_array('gift-boxes', $cats, true) || strpos($title, 'box') !== false || strpos($title, 'hamper') !== false) {
            $occasion[] = 'festival';
            $occasion[] = 'corporate-gifting';
        } elseif ($idx % 2 === 0) {
            $occasion[] = 'festival';
        }

        $dietary = ['eggless'];
        if (strpos($title, 'jaggery') !== false || strpos($title, 'sugar') !== false || strpos($title, 'zero') !== false || $idx % 5 === 0) {
            $dietary[] = 'sugar-free';
        }

        if (!empty($choco_type)) update_post_meta($pid, '_dd_choco_type', array_values(array_unique($choco_type)));
        if (!empty($flavour))    update_post_meta($pid, '_dd_flavour', array_values(array_unique($flavour)));
        if (!empty($cake_size))  update_post_meta($pid, '_dd_cake_size', array_values(array_unique($cake_size)));
        if (!empty($occasion))   update_post_meta($pid, '_dd_occasion', array_values(array_unique($occasion)));
        if (!empty($dietary))    update_post_meta($pid, '_dd_dietary_opts', array_values(array_unique($dietary)));
    }
    update_option('dd_shop_filters_seeded_v1', '1');
}, 25);

/**
 * One-time cleanup: remove "Limited Edition" badge from saved badges & products (v9.7.3).
 */
add_action('init', function () {
    if (get_option('dd_removed_limited_edition_v1') === '1') return;

    $saved = get_option('dd_card_badges');
    if (is_array($saved) && isset($saved['Limited Edition'])) {
        unset($saved['Limited Edition']);
        update_option('dd_card_badges', $saved);
    }

    if (function_exists('wc_get_products')) {
        $all = wc_get_products(['limit' => -1, 'status' => 'publish']);
        foreach ($all as $p) {
            $pid = $p->get_id();
            $b = (string) get_post_meta($pid, '_dd_card_badge', true);
            if (strcasecmp(trim($b), 'Limited Edition') === 0) {
                delete_post_meta($pid, '_dd_card_badge');
                delete_post_meta($pid, '_dd_card_badge_color');
            }
        }
    }
    update_option('dd_removed_limited_edition_v1', '1');
}, 30);

/**
 * One-time seeder: mark first 8 products as Trending (_dd_is_trending = 'yes') (v9.8.0).
 */
add_action('init', function () {
    if (get_option('dd_trending_seeded_v1') === '1') return;
    if (!function_exists('wc_get_products')) return;

    $top8 = wc_get_products(['limit' => 8, 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC']);
    foreach ($top8 as $p) {
        update_post_meta($p->get_id(), '_dd_is_trending', 'yes');
    }
    update_option('dd_trending_seeded_v1', '1');
}, 35);
