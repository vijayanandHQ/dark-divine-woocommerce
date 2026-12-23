<?php
/**
 * Configure WooCommerce core options, Indian GST tax rates, shipping zones/classes/methods,
 * payment gateways, customer account settings, and transactional email settings.
 */

if (!class_exists('WooCommerce')) {
    fwrite(STDERR, "WooCommerce is not active.\n");
    exit(1);
}

// 1. WordPress core settings
update_option('blogdescription', 'Curated Modern Lifestyle, Tech & Home Essentials');
update_option('timezone_string', 'Asia/Kolkata');
update_option('date_format', 'd M Y');
update_option('time_format', 'h:i a');
update_option('users_can_register', 1);
update_option('default_role', 'customer');
update_option('permalink_structure', '/%postname%/');

// 2. WooCommerce store & currency settings (India / INR)
update_option('woocommerce_coming_soon', 'no');
update_option('woocommerce_store_pages_only', 'no');
update_option('woocommerce_onboarding_profile', ['completed' => true]);
update_option('woocommerce_store_address', '428, 100 Feet Road, Indiranagar');
update_option('woocommerce_store_address_2', 'HAL 2nd Stage');
update_option('woocommerce_store_city', 'Bengaluru');
update_option('woocommerce_default_country', 'IN:KA');
update_option('woocommerce_store_postcode', '560038');
update_option('woocommerce_currency', 'INR');
update_option('woocommerce_currency_pos', 'left');
update_option('woocommerce_price_thousand_sep', ',');
update_option('woocommerce_price_decimal_sep', '.');
update_option('woocommerce_price_num_decimals', '2');

// Selling & shipping locations
update_option('woocommerce_allowed_countries', 'specific');
update_option('woocommerce_specific_allowed_countries', ['IN']);
update_option('woocommerce_ship_to_countries', 'specific');
update_option('woocommerce_specific_ship_to_countries', ['IN']);

// Inventory & reviews
update_option('woocommerce_manage_stock', 'yes');
update_option('woocommerce_notify_low_stock', 'yes');
update_option('woocommerce_notify_no_stock', 'yes');
update_option('woocommerce_notify_low_stock_amount', '5');
update_option('woocommerce_notify_no_stock_amount', '0');
update_option('woocommerce_enable_reviews', 'yes');
update_option('woocommerce_enable_review_rating', 'yes');
update_option('woocommerce_review_rating_required', 'yes');

// Cart & Checkout & Accounts
update_option('woocommerce_enable_coupons', 'yes');
update_option('woocommerce_calc_discounts_sequentially', 'no');
update_option('woocommerce_cart_redirect_after_add', 'no');
update_option('woocommerce_enable_ajax_add_to_cart', 'yes');
update_option('woocommerce_enable_guest_checkout', 'yes');
update_option('woocommerce_enable_checkout_login_reminder', 'yes');
update_option('woocommerce_enable_signup_and_login_from_checkout', 'yes');
update_option('woocommerce_enable_myaccount_registration', 'yes');
update_option('woocommerce_registration_generate_username', 'no');
update_option('woocommerce_registration_generate_password', 'no');

// Email settings
update_option('woocommerce_email_from_name', 'Aura & Co.');
update_option('woocommerce_email_from_address', 'orders@auracostore.test');

// 3. Configure GST Tax settings & rates
update_option('woocommerce_calc_taxes', 'yes');
update_option('woocommerce_prices_include_tax', 'no');
update_option('woocommerce_tax_based_on', 'shipping');
update_option('woocommerce_shipping_tax_class', 'inherit');
update_option('woocommerce_tax_round_at_subtotal', 'no');
update_option('woocommerce_tax_display_shop', 'excl');
update_option('woocommerce_tax_display_cart', 'excl');
update_option('woocommerce_tax_total_display', 'itemized');
update_option('woocommerce_tax_classes', "Reduced Rate (12% GST)\nEssential Rate (5% GST)\nZero Rate");

global $wpdb;
$tax_table = $wpdb->prefix . 'woocommerce_tax_rates';
$existing_taxes = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$tax_table}");
if ($existing_taxes === 0) {
    $rates = [
        ['IN', '', '', '', '18.0000', 'GST (18%)', 1, 0, 1, ''],
        ['IN', '', '', '', '12.0000', 'GST (12%)', 1, 0, 1, 'reduced-rate-12-gst'],
        ['IN', '', '', '', '5.0000',  'GST (5%)',  1, 0, 1, 'essential-rate-5-gst'],
        ['IN', '', '', '', '0.0000',  'GST (0%)',  1, 0, 1, 'zero-rate'],
    ];
    foreach ($rates as $r) {
        $wpdb->insert($tax_table, [
            'tax_rate_country'  => $r[0],
            'tax_rate_state'    => $r[1],
            'tax_rate'          => $r[4],
            'tax_rate_name'     => $r[5],
            'tax_rate_priority' => $r[6],
            'tax_rate_compound' => $r[7],
            'tax_rate_shipping' => $r[8],
            'tax_rate_order'    => 0,
            'tax_rate_class'    => $r[9],
        ]);
    }
}

// 4. Shipping Classes
$shipping_classes = [
    'heavy-goods'  => ['name' => 'Heavy & Furniture', 'description' => 'Bulky home and workspace items with protective handling'],
    'express-tech' => ['name' => 'Express Fragile Tech', 'description' => 'Insured priority packaging for audio and electronics'],
];
foreach ($shipping_classes as $slug => $sc) {
    if (!term_exists($slug, 'product_shipping_class')) {
        wp_insert_term($sc['name'], 'product_shipping_class', [
            'slug'        => $slug,
            'description' => $sc['description'],
        ]);
    }
}

// 5. Shipping Zones & Methods (idempotent setup)
$existing_zones = WC_Shipping_Zones::get_zones();
if (empty($existing_zones)) {
    // Zone 1: Metro States (Karnataka, Maharashtra, Delhi, Tamil Nadu, Telangana, West Bengal)
    $zone_metro = new WC_Shipping_Zone();
    $zone_metro->set_zone_name('Metro Cities & Hubs (India)');
    $zone_metro->set_zone_order(1);
    $zone_metro->add_location('IN:KA', 'state');
    $zone_metro->add_location('IN:MH', 'state');
    $zone_metro->add_location('IN:DL', 'state');
    $zone_metro->add_location('IN:TN', 'state');
    $zone_metro->add_location('IN:TS', 'state');
    $zone_metro->add_location('IN:WB', 'state');
    $zone_metro->save();

    $free_id = $zone_metro->add_shipping_method('free_shipping');
    update_option("woocommerce_free_shipping_{$free_id}_settings", [
        'title'       => 'Free Pan-India Shipping',
        'requires'    => 'min_amount_or_coupon',
        'min_amount'  => '1999',
        'ignore_discounts' => 'no',
    ]);

    $flat_id = $zone_metro->add_shipping_method('flat_rate');
    $heavy_term = get_term_by('slug', 'heavy-goods', 'product_shipping_class');
    $tech_term  = get_term_by('slug', 'express-tech', 'product_shipping_class');
    $flat_settings = [
        'title'      => 'Standard Metro Delivery (2-4 Days)',
        'tax_status' => 'taxable',
        'cost'       => '79',
    ];
    if ($heavy_term) {
        $flat_settings['class_cost_' . $heavy_term->term_id] = '199';
    }
    if ($tech_term) {
        $flat_settings['class_cost_' . $tech_term->term_id] = '119';
    }
    update_option("woocommerce_flat_rate_{$flat_id}_settings", $flat_settings);

    $pickup_id = $zone_metro->add_shipping_method('local_pickup');
    update_option("woocommerce_local_pickup_{$pickup_id}_settings", [
        'title'      => 'Bengaluru Flagship Store Pickup (Indiranagar)',
        'tax_status' => 'none',
        'cost'       => '0',
    ]);

    // Zone 2: Rest of India
    $zone_roi = new WC_Shipping_Zone();
    $zone_roi->set_zone_name('Rest of India');
    $zone_roi->set_zone_order(2);
    $zone_roi->add_location('IN', 'country');
    $zone_roi->save();

    $roi_free_id = $zone_roi->add_shipping_method('free_shipping');
    update_option("woocommerce_free_shipping_{$roi_free_id}_settings", [
        'title'      => 'Free National Shipping',
        'requires'   => 'min_amount_or_coupon',
        'min_amount' => '2499',
        'ignore_discounts' => 'no',
    ]);

    $roi_flat_id = $zone_roi->add_shipping_method('flat_rate');
    update_option("woocommerce_flat_rate_{$roi_flat_id}_settings", [
        'title'      => 'Standard National Courier (4-7 Days)',
        'tax_status' => 'taxable',
        'cost'       => '129',
    ]);
}

// 6. Payment Gateways
// Enable Aura Sandbox (UPI / Cards / Netbanking Test Gateway)
update_option('woocommerce_aura_sandbox_settings', [
    'enabled'     => 'yes',
    'title'       => 'UPI / Cards / Netbanking (Sandbox Test Mode)',
    'description' => 'Pay securely using UPI (GPay, PhonePe, BHIM), Credit/Debit Card, or Netbanking in Sandbox Test Mode.',
]);

// Enable Cash on Delivery (COD)
update_option('woocommerce_cod_settings', [
    'enabled'            => 'yes',
    'title'              => 'Cash on Delivery (COD)',
    'description'        => 'Pay with cash or UPI upon delivery at your doorstep.',
    'instructions'       => 'Please keep exact change or a UPI app ready at the time of delivery.',
    'enable_for_methods' => [],
    'enable_for_virtual' => 'no',
]);

// Configure Razorpay plugin cleanly without fabricated keys (disabled until user supplies rzp_test_ / rzp_live_ keys)
$rzp_settings = get_option('woocommerce_razorpay_settings', []);
if (!is_array($rzp_settings)) {
    $rzp_settings = [];
}
$rzp_settings['enabled'] = 'no';
$rzp_settings['key_id'] = $rzp_settings['key_id'] ?? '';
$rzp_settings['key_secret'] = $rzp_settings['key_secret'] ?? '';
$rzp_settings['title'] = 'Razorpay (UPI, Cards, Wallets & Netbanking)';
$rzp_settings['description'] = 'Pay securely via Razorpay (requires Razorpay Test/Live Key ID & Secret in WooCommerce Payments settings).';
update_option('woocommerce_razorpay_settings', $rzp_settings);

// Ensure WooCommerce pages exist
WC_Install::create_pages();
flush_rewrite_rules();

echo "WooCommerce configuration completed successfully.\n";
