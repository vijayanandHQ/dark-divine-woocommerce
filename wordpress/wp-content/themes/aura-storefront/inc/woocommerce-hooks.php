<?php
defined('ABSPATH') || exit;

// Cart header badge live fragment
add_filter('woocommerce_add_to_cart_fragments', 'aura_cart_count_fragment');
function aura_cart_count_fragment($fragments) {
    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    ob_start();
    ?>
    <span class="dd-badge aura-cart-count" data-count="<?php echo esc_attr($count); ?>"><?php echo esc_html($count); ?></span>
    <?php
    $fragments['span.aura-cart-count'] = ob_get_clean();
    return $fragments;
}

add_filter('loop_shop_per_page', function () { return 9; }, 20);
add_filter('loop_shop_columns', function () { return 3; }, 20);

remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);

// Redirect "Buy Now" straight to Checkout
add_filter('woocommerce_add_to_cart_redirect', function ($url) {
    if (!empty($_REQUEST['aura_buy_now'])) {
        return wc_get_checkout_url();
    }
    return $url;
});

// Persist complimentary calligraphy gift message from PDP / Gifting into Cart & Order
add_filter('woocommerce_add_cart_item_data', function ($cart_item_data) {
    if (!empty($_POST['dd_gift_note'])) {
        $note = sanitize_text_field(wp_unslash($_POST['dd_gift_note']));
        if ($note !== '') {
            $cart_item_data['dd_gift_note'] = $note;
        }
    }
    return $cart_item_data;
});

add_filter('woocommerce_get_item_data', function ($item_data, $cart_item) {
    if (!empty($cart_item['dd_gift_note'])) {
        $item_data[] = [
            'key'   => __('Gift Note', 'aura-storefront'),
            'value' => $cart_item['dd_gift_note'],
        ];
    }
    return $item_data;
}, 10, 2);

add_action('woocommerce_checkout_create_order_line_item', function ($item, $cart_item_key, $values) {
    if (!empty($values['dd_gift_note'])) {
        $item->add_meta_data(__('Gift Note', 'aura-storefront'), $values['dd_gift_note']);
    }
}, 10, 3);

// Sort dropdown options matching Mockup 02
add_filter('woocommerce_catalog_orderby', function () {
    return [
        'menu_order' => __('Default sorting', 'aura-storefront'),
        'popularity' => __('Sort by popularity', 'aura-storefront'),
        'rating'     => __('Sort by average rating', 'aura-storefront'),
        'date'       => __('Sort by latest', 'aura-storefront'),
        'price'      => __('Sort by price: low to high', 'aura-storefront'),
        'price-desc' => __('Sort by price: high to low', 'aura-storefront'),
    ];
});

// Shop Loop Card Details (Mockup 02: image -> title -> price -> Golden Pill "Add to cart")
add_action('woocommerce_before_shop_loop_item_title', 'aura_amz_loop_badge', 9);
function aura_amz_loop_badge() {
    global $product;
    if (!$product) return;
    $disc = aura_get_discount_percent($product);
    if ($disc >= 15) {
        echo '<span class="dd-tag dd-tag-gold">-' . esc_html($disc) . '% OFF</span>';
    } elseif ($product->is_featured()) {
        echo '<span class="dd-tag dd-tag-cocoa">Chef Pick</span>';
    }
    $in_wish = class_exists('Aura_Wishlist') && Aura_Wishlist::is_in_wishlist($product->get_id());
    echo '<button type="button" class="dd-card-wish aura-wishlist-toggle ' . ($in_wish ? 'is-active' : '') . '" data-product-id="' . esc_attr($product->get_id()) . '" aria-label="Save to wishlist" title="' . ($in_wish ? 'Remove from wishlist' : 'Add to wishlist') . '">'
        . aura_icon('heart', 'aura-icon-sm')
        . '</button>';
}

add_action('woocommerce_after_shop_loop_item_title', 'aura_amz_loop_details', 10);
function aura_amz_loop_details() {
    global $product;
    if (!$product) return;
    $pid       = $product->get_id();
    $cur_price = (float) $product->get_price();
    ?>
    <div class="dd-card-price"><?php echo $cur_price > 0 ? wp_kses_post(wc_price($cur_price)) : wp_kses_post($product->get_price_html()); ?></div>
    <div class="dd-card-actions">
        <?php if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) : ?>
            <a href="<?php echo esc_url($product->add_to_cart_url()); ?>"
               data-quantity="1"
               data-product_id="<?php echo esc_attr($pid); ?>"
               data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
               class="dd-btn dd-btn-black dd-card-atc add_to_cart_button ajax_add_to_cart">Add to cart</a>
        <?php else : ?>
            <a href="<?php echo esc_url($product->get_permalink()); ?>" class="dd-btn dd-btn-black dd-card-atc">View options</a>
        <?php endif; ?>
    </div>
    <?php
}

// Cart Page Pure White Editorial Header (Zero Dark Banner)
add_action('woocommerce_before_cart', function () {
    ?>
    <section class="dd-white-page-head dd-white-page-head-tight">
        <div class="dd-breadcrumbs">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> &rsaquo;
            <span>Your Cart</span>
        </div>
        <h1>Your Cart</h1>
        <p>Review your handcrafted treats and proceed to checkout</p>
    </section>
    <?php
}, 4);

add_action('woocommerce_after_cart_table', function () {
    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
    echo '<div class="dd-cart-continue-row"><a href="' . esc_url($shop_url) . '" class="dd-btn dd-btn-outline">&larr; Continue Shopping</a></div>';
}, 5);

// Checkout Step Accordion Headings matching Mockup 08
add_action('woocommerce_before_checkout_billing_form', function () {
    echo '<div class="dd-chk-step-head"><span class="dd-chk-num">1</span> Billing Details</div>';
}, 1);

add_action('woocommerce_before_checkout_shipping_form', function () {
    echo '<div class="dd-chk-step-head dd-chk-step-mt"><span class="dd-chk-num">2</span> Shipping Details</div>';
}, 1);

add_action('woocommerce_review_order_before_payment', function () {
    echo '<div class="dd-chk-step-head dd-chk-step-mt"><span class="dd-chk-num">3</span> Payment Method</div>';
}, 5);

add_action('woocommerce_review_order_after_submit', function () {
    echo '<div class="dd-chk-secure">' . aura_icon('lock', 'aura-icon-sm') . ' Your information is safe and secure · Melt-Free Insulated Packaging</div>';
}, 20);

add_filter('woocommerce_order_button_text', function () {
    return __('Place Order →', 'aura-storefront');
});

// Shop Filtering (Categories, Price, Cacao %, Dietary)
add_action('woocommerce_product_query', 'aura_apply_shop_filters');
function aura_apply_shop_filters($query) {
    if (is_admin() || !$query->is_main_query()) return;

    $meta_query = (array) $query->get('meta_query');
    $min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? floatval($_GET['min_price']) : null;
    $max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? floatval($_GET['max_price']) : null;

    if ($min_price !== null && $max_price !== null) {
        $meta_query[] = ['key' => '_price', 'value' => [$min_price, $max_price], 'compare' => 'BETWEEN', 'type' => 'NUMERIC'];
    } elseif ($min_price !== null) {
        $meta_query[] = ['key' => '_price', 'value' => $min_price, 'compare' => '>=', 'type' => 'NUMERIC'];
    } elseif ($max_price !== null) {
        $meta_query[] = ['key' => '_price', 'value' => $max_price, 'compare' => '<=', 'type' => 'NUMERIC'];
    }
    if (!empty($_GET['in_stock'])) {
        $meta_query[] = ['key' => '_stock_status', 'value' => 'instock'];
    }
    if (!empty($meta_query)) {
        $query->set('meta_query', $meta_query);
    }

    $tax_query = (array) $query->get('tax_query');
    $cat_slug = !empty($_GET['filter_cat']) ? sanitize_title(wp_unslash($_GET['filter_cat'])) : (!empty($_GET['product_cat']) ? sanitize_title(wp_unslash($_GET['product_cat'])) : '');
    if (!empty($cat_slug) && !is_product_category()) {
        $tax_query[] = ['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => [$cat_slug]];
    }
    foreach (['pa_cacao', 'pa_dietary', 'pa_weight'] as $tax) {
        $param = 'filter_' . str_replace('pa_', '', $tax);
        if (!empty($_GET[$param]) && taxonomy_exists($tax)) {
            $tax_query[] = ['taxonomy' => $tax, 'field' => 'slug', 'terms' => [sanitize_title(wp_unslash($_GET[$param]))]];
        }
    }
    if (!empty($tax_query)) {
        $query->set('tax_query', $tax_query);
    }
}

function aura_get_discount_percent($product) {
    if (!$product || !$product->is_on_sale()) return 0;
    if ($product->is_type('variable')) {
        $prices = $product->get_variation_prices(true);
        $max_pct = 0;
        if (!empty($prices['regular_price']) && !empty($prices['sale_price'])) {
            foreach ($prices['regular_price'] as $vid => $reg) {
                $sale = $prices['sale_price'][$vid] ?? $reg;
                if ($reg > 0 && $sale < $reg) {
                    $pct = (int) round((($reg - $sale) / $reg) * 100);
                    if ($pct > $max_pct) $max_pct = $pct;
                }
            }
        }
        return $max_pct;
    }
    $reg  = (float) $product->get_regular_price();
    $sale = (float) $product->get_sale_price();
    if ($reg > 0 && $sale > 0 && $sale < $reg) {
        return (int) round((($reg - $sale) / $reg) * 100);
    }
    return 0;
}

function aura_render_stars($rating) {
    $full = (int) floor($rating);
    $half = ($rating - $full) >= 0.4 ? 1 : 0;
    $out  = str_repeat('★', $full);
    if ($half) $out .= '★';
    $out .= str_repeat('☆', max(0, 5 - ($full + $half)));
    return '<span class="dd-stars" aria-label="' . esc_attr(number_format($rating, 1) . ' out of 5 stars') . '">' . $out . '</span>';
}

function aura_get_rating_breakdown($product_id) {
    $counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
    $comments = get_comments(['post_id' => $product_id, 'status' => 'approve', 'type' => 'review']);
    $total = 0;
    foreach ($comments as $c) {
        $r = (int) get_comment_meta($c->comment_ID, 'rating', true);
        if ($r >= 1 && $r <= 5) {
            $counts[$r]++;
            $total++;
        }
    }
    $pcts = [];
    foreach ($counts as $star => $cnt) {
        $pcts[$star] = $total > 0 ? (int) round(($cnt / $total) * 100) : 0;
    }
    return ['total' => $total, 'counts' => $counts, 'pcts' => $pcts];
}

/**
 * Reusable Dark Divine Product Card (used across Collection, Gifting & Home Featured).
 */
function dd_render_product_card($product, $btn_style = 'espresso') {
    if (!$product || !$product->is_visible()) return;
    $pid       = $product->get_id();
    $permalink = $product->get_permalink();
    $cur_price = (float) $product->get_price();
    $cacao     = $product->get_attribute('pa_cacao');
    $btn_cls   = $btn_style === 'gold' ? 'dd-btn dd-btn-gold' : ($btn_style === 'black' ? 'dd-btn dd-btn-black' : 'dd-btn dd-btn-espresso');
    $in_wish   = class_exists('Aura_Wishlist') && Aura_Wishlist::is_in_wishlist($pid);
    ?>
    <article class="dd-prod-card" data-product-id="<?php echo esc_attr($pid); ?>">
        <div class="dd-prod-thumb-wrap">
            <a href="<?php echo esc_url($permalink); ?>" class="dd-prod-thumb">
                <?php echo $product->get_image('woocommerce_thumbnail'); ?>
                <?php if ($cacao) : ?>
                    <span class="dd-prod-chip"><?php echo esc_html($cacao); ?></span>
                <?php endif; ?>
            </a>
            <button type="button" class="dd-card-wish aura-wishlist-toggle <?php echo $in_wish ? 'is-active' : ''; ?>" data-product-id="<?php echo esc_attr($pid); ?>" aria-label="Save to wishlist" title="<?php echo $in_wish ? 'Remove from wishlist' : 'Add to wishlist'; ?>">
                <?php echo aura_icon('heart', 'aura-icon-sm'); ?>
            </button>
        </div>
        <div class="dd-prod-body">
            <h3><a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
            <div class="dd-card-price"><?php echo $cur_price > 0 ? wp_kses_post(wc_price($cur_price)) : wp_kses_post($product->get_price_html()); ?></div>
            <div class="dd-card-actions">
                <?php if ($product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) : ?>
                    <a href="<?php echo esc_url($product->add_to_cart_url()); ?>"
                       data-quantity="1"
                       data-product_id="<?php echo esc_attr($pid); ?>"
                       data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                       class="<?php echo esc_attr($btn_cls); ?> dd-card-atc add_to_cart_button ajax_add_to_cart">Add to cart</a>
                <?php else : ?>
                    <a href="<?php echo esc_url($permalink); ?>" class="<?php echo esc_attr($btn_cls); ?> dd-card-atc">Select Box</a>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php
}

function aura_render_product_card($product) {
    dd_render_product_card($product, 'gold');
}

/**
 * v9.0.0 — Modern Hover-Gallery Card (Custom Admin Badge, Veg Icon, Discount, Rating, Earliest Delivery)
 * Used on Home Page Bestselling Chocolates & Cheesecakes.
 */
function dd_render_fa_card($product, $index = 0) {
    if (!$product || !$product->is_visible()) return;
    $pid         = $product->get_id();
    $permalink   = $product->get_permalink();
    $badge       = trim((string) get_post_meta($pid, '_dd_card_badge', true));
    $badge_color = trim((string) get_post_meta($pid, '_dd_card_badge_color', true));
    $delivery    = trim((string) get_post_meta($pid, '_dd_earliest_delivery', true));
    $is_veg      = get_post_meta($pid, '_dd_is_veg', true) === 'yes';

    // Split default delivery evenly into 3 groups: Today, Tomorrow, 1–2 Days
    if ($delivery === '' || $delivery === '2–3 Days') {
        $slots = ['Today', 'Tomorrow', '1–2 Days'];
        $delivery = $slots[$index % 3];
    }

    if ($badge !== '' && $badge_color === '' && function_exists('dd_get_saved_card_badges')) {
        $all_badges = dd_get_saved_card_badges();
        $badge_color = $all_badges[$badge] ?? '#1A0E09';
    }
    $badge_style = $badge_color !== '' ? ' style="background:' . esc_attr($badge_color) . ';"' : '';

    // Collect main image + gallery images for hover auto-sliding
    $img_urls = [];
    $main_id = $product->get_image_id();
    if ($main_id) {
        $u = wp_get_attachment_image_url($main_id, 'woocommerce_thumbnail');
        if ($u) $img_urls[] = $u;
    }
    foreach ((array) $product->get_gallery_image_ids() as $gid) {
        $u = wp_get_attachment_image_url($gid, 'woocommerce_thumbnail');
        if ($u && !in_array($u, $img_urls, true)) $img_urls[] = $u;
    }
    if (empty($img_urls)) $img_urls[] = wc_placeholder_img_src();
    $img_count = count($img_urls);

    $reg_price = (float) $product->get_regular_price();
    $cur_price = (float) $product->get_price();
    $disc      = aura_get_discount_percent($product);
    $avg       = (float) $product->get_average_rating();
    $rev_count = (int) $product->get_review_count();
    $in_wish   = class_exists('Aura_Wishlist') && Aura_Wishlist::is_in_wishlist($pid);

    $cat_slugs = wc_get_product_term_ids($pid, 'product_cat');
    $cat_names = [];
    foreach ($cat_slugs as $tid) {
        $t = get_term($tid, 'product_cat');
        if ($t && !is_wp_error($t)) $cat_names[] = $t->slug;
    }
    ?>
    <article class="dd-fa-card" data-product-id="<?php echo esc_attr($pid); ?>" data-cats="<?php echo esc_attr(implode(',', $cat_names)); ?>" data-images="<?php echo esc_attr(wp_json_encode($img_urls)); ?>">
        <div class="dd-fa-img-wrap">
            <a href="<?php echo esc_url($permalink); ?>" class="dd-fa-img-link">
                <img src="<?php echo esc_url($img_urls[0]); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="dd-fa-img">
            </a>

            <?php if ($badge !== '') : ?>
                <span class="dd-fa-badge"<?php echo $badge_style; ?>><?php echo esc_html($badge); ?></span>
            <?php endif; ?>

            <button type="button" class="dd-fa-wish aura-wishlist-toggle <?php echo $in_wish ? 'is-active' : ''; ?>" data-product-id="<?php echo esc_attr($pid); ?>" aria-label="Save to wishlist" title="<?php echo $in_wish ? 'Remove from wishlist' : 'Add to wishlist'; ?>">
                <?php echo aura_icon('heart', 'aura-icon-sm'); ?>
            </button>

            <?php if ($is_veg) : ?>
                <span class="dd-fa-veg-pill" title="100% Pure Veg / Eggless" aria-label="100% Pure Veg">
                    <span class="dd-fa-veg-dot"></span> Veg
                </span>
            <?php endif; ?>

            <?php if ($img_count > 1) : ?>
                <div class="dd-fa-dots" aria-hidden="true">
                    <?php for ($d = 0; $d < min(5, $img_count); $d++) : ?>
                        <span class="dd-fa-dot <?php echo $d === 0 ? 'is-active' : ''; ?>"></span>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>

        <a href="<?php echo esc_url($permalink); ?>" class="dd-fa-body">
            <h3 class="dd-fa-title"><?php echo esc_html($product->get_name()); ?></h3>
            <div class="dd-fa-price-row">
                <span class="dd-fa-price">&#8377; <?php echo esc_html(number_format($cur_price, 0)); ?></span>
                <?php if ($reg_price > $cur_price && $disc > 0) : ?>
                    <del class="dd-fa-mrp">&#8377; <?php echo esc_html(number_format($reg_price, 0)); ?></del>
                    <span class="dd-fa-off"><?php echo esc_html($disc); ?>% OFF</span>
                <?php endif; ?>
            </div>
            <?php if ($rev_count > 0) : ?>
                <div class="dd-fa-rating-row">
                    <span class="dd-fa-rating-pill">&#9733; <?php echo esc_html(number_format($avg, 1)); ?></span>
                    <span class="dd-fa-rev-cnt">&middot; (<?php echo esc_html($rev_count); ?>)</span>
                </div>
            <?php endif; ?>
            <div class="dd-fa-delivery">
                <span>Earliest Delivery: <strong><?php echo esc_html($delivery); ?></strong></span>
            </div>
        </a>
    </article>
    <?php
}

/**
 * Interactive Dummy Payment Demo Modal on Checkout (UPI QR, GPay/PhonePe/Paytm, Cards, Netbanking, Wallets, COD).
 */
add_action('wp_footer', 'dd_render_demo_payment_modal');
function dd_render_demo_payment_modal() {
    if (!function_exists('is_checkout') || !is_checkout() || is_wc_endpoint_url('order-received')) {
        return;
    }
    $total_html = function_exists('WC') && WC()->cart ? wp_strip_all_tags(WC()->cart->get_total()) : '₹0.00';
    ?>
    <div class="dd-pay-modal" id="dd-pay-modal" hidden role="dialog" aria-modal="true" aria-labelledby="dd-pay-title">
        <div class="dd-pay-backdrop" id="dd-pay-backdrop"></div>
        <div class="dd-pay-dialog">
            <div class="dd-pay-head">
                <div>
                    <span class="dd-pay-demo-pill">DEMO PAYMENT GATEWAY</span>
                    <h2 id="dd-pay-title">Complete Payment</h2>
                </div>
                <div class="dd-pay-amount-wrap">
                    <small>Total Payable</small>
                    <strong id="dd-pay-amount"><?php echo esc_html($total_html); ?></strong>
                </div>
                <button type="button" class="dd-pay-close" id="dd-pay-close" aria-label="Close payment window">&times;</button>
            </div>

            <div class="dd-pay-body" id="dd-pay-body">
                <div class="dd-pay-tabs" role="tablist">
                    <button type="button" class="dd-pay-tab is-active" data-pay="upi">UPI / QR Code</button>
                    <button type="button" class="dd-pay-tab" data-pay="card">Cards</button>
                    <button type="button" class="dd-pay-tab" data-pay="netbanking">Net Banking</button>
                    <button type="button" class="dd-pay-tab" data-pay="wallet">Wallets</button>
                    <button type="button" class="dd-pay-tab" data-pay="cod">COD</button>
                </div>

                <div class="dd-pay-panels">
                    <!-- UPI / QR Code Panel -->
                    <div class="dd-pay-pane is-active" data-pane="upi">
                        <div class="dd-upi-grid">
                            <div class="dd-qr-box">
                                <svg class="dd-qr-svg" viewBox="0 0 120 120" aria-label="Demo UPI QR Code">
                                    <rect width="120" height="120" fill="#FFFFFF" rx="6"/>
                                    <rect x="8" y="8" width="32" height="32" fill="none" stroke="#111111" stroke-width="5"/>
                                    <rect x="16" y="16" width="16" height="16" fill="#111111"/>
                                    <rect x="80" y="8" width="32" height="32" fill="none" stroke="#111111" stroke-width="5"/>
                                    <rect x="88" y="16" width="16" height="16" fill="#111111"/>
                                    <rect x="8" y="80" width="32" height="32" fill="none" stroke="#111111" stroke-width="5"/>
                                    <rect x="16" y="88" width="16" height="16" fill="#111111"/>
                                    <path d="M50 10h6v6h-6zM62 10h6v12h-6zM50 24h12v6H50zM10 50h12v6H10zM30 50h6v18h-6zM44 44h12v12H44zM62 44h12v6H62zM82 50h6v12h-6zM96 44h14v6H96zM50 64h18v6H50zM74 64h6v18h-6zM88 68h18v6H88zM50 78h6v18h-6zM62 84h6v12h-6zM84 82h12v6H84zM100 82h10v24h-10zM50 102h24v6H50zM80 96h12v12H80z" fill="#111111"/>
                                </svg>
                                <span class="dd-qr-timer">Scan &amp; Pay · <strong id="dd-qr-timer">04:59</strong></span>
                            </div>
                            <div class="dd-upi-right">
                                <p class="dd-upi-hint">Pay instantly using any UPI app on mobile:</p>
                                <div class="dd-upi-apps">
                                    <button type="button" class="dd-upi-app is-selected" data-app="GPay">Google Pay</button>
                                    <button type="button" class="dd-upi-app" data-app="PhonePe">PhonePe</button>
                                    <button type="button" class="dd-upi-app" data-app="Paytm">Paytm</button>
                                    <button type="button" class="dd-upi-app" data-app="BHIM">BHIM UPI</button>
                                </div>
                                <div class="dd-pay-field">
                                    <label for="dd-upi-id">Or enter UPI ID (Optional)</label>
                                    <input type="text" id="dd-upi-id" placeholder="yourname@okaxis" value="demo.buyer@okaxis">
                                </div>
                                <div class="dd-pay-note">Demo mode only — no real money will be charged.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Panel -->
                    <div class="dd-pay-pane" data-pane="card">
                        <div class="dd-card-brands">
                            <span>Visa</span><span>Mastercard</span><span>RuPay</span><span>Amex</span>
                        </div>
                        <div class="dd-pay-field">
                            <label for="dd-card-num">Card Number</label>
                            <input type="text" id="dd-card-num" maxlength="19" placeholder="4532 8910 2345 6789" value="4532 8910 2345 6789">
                        </div>
                        <div class="dd-pay-row-2">
                            <div class="dd-pay-field">
                                <label for="dd-card-exp">Expiry (MM/YY)</label>
                                <input type="text" id="dd-card-exp" maxlength="5" placeholder="12/28" value="12/28">
                            </div>
                            <div class="dd-pay-field">
                                <label for="dd-card-cvv">CVV</label>
                                <input type="password" id="dd-card-cvv" maxlength="4" placeholder="123" value="123">
                            </div>
                        </div>
                        <div class="dd-pay-field">
                            <label for="dd-card-name">Cardholder Name</label>
                            <input type="text" id="dd-card-name" placeholder="Name on Card" value="Dark Divine Demo">
                        </div>
                    </div>

                    <!-- Net Banking Panel -->
                    <div class="dd-pay-pane" data-pane="netbanking">
                        <p class="dd-upi-hint">Select your bank to simulate Net Banking:</p>
                        <div class="dd-bank-grid">
                            <button type="button" class="dd-bank-btn is-selected" data-bank="HDFC Bank">HDFC Bank</button>
                            <button type="button" class="dd-bank-btn" data-bank="ICICI Bank">ICICI Bank</button>
                            <button type="button" class="dd-bank-btn" data-bank="State Bank of India">SBI</button>
                            <button type="button" class="dd-bank-btn" data-bank="Axis Bank">Axis Bank</button>
                            <button type="button" class="dd-bank-btn" data-bank="Kotak Mahindra">Kotak Bank</button>
                            <button type="button" class="dd-bank-btn" data-bank="Indian Bank">Indian Bank</button>
                        </div>
                    </div>

                    <!-- Wallets Panel -->
                    <div class="dd-pay-pane" data-pane="wallet">
                        <p class="dd-upi-hint">Choose a wallet for instant demo checkout:</p>
                        <div class="dd-bank-grid">
                            <button type="button" class="dd-bank-btn is-selected" data-bank="Paytm Wallet">Paytm Wallet</button>
                            <button type="button" class="dd-bank-btn" data-bank="Amazon Pay">Amazon Pay</button>
                            <button type="button" class="dd-bank-btn" data-bank="Mobikwik">Mobikwik</button>
                            <button type="button" class="dd-bank-btn" data-bank="Freecharge">Freecharge</button>
                        </div>
                    </div>

                    <!-- COD Panel -->
                    <div class="dd-pay-pane" data-pane="cod">
                        <div class="dd-cod-box">
                            <strong>Cash / UPI on Delivery</strong>
                            <p>Pay with cash or scan the delivery partner’s QR code when your chilled Dark Divine box arrives at your doorstep.</p>
                        </div>
                    </div>
                </div>

                <div class="dd-pay-footer">
                    <button type="button" class="dd-btn dd-btn-gold dd-pay-submit" id="dd-pay-now-btn">Pay Now (Demo) &rarr;</button>
                    <small>Demo Simulation · Encrypted &amp; Safe for Client Presentation</small>
                </div>
            </div>

            <!-- Processing / Success States -->
            <div class="dd-pay-state" id="dd-pay-processing" hidden>
                <div class="dd-pay-spinner"></div>
                <h3>Processing Payment...</h3>
                <p>Connecting securely to demo gateway. Please wait a moment.</p>
            </div>

            <div class="dd-pay-state" id="dd-pay-success" hidden>
                <div class="dd-pay-check">&#10003;</div>
                <h3>Payment Successful!</h3>
                <p id="dd-pay-receipt-msg">Your demo payment has been verified.</p>
                <div class="dd-pay-receipt">
                    <div><span>Transaction ID</span><strong id="dd-pay-txn">DD-DEMO-000000</strong></div>
                    <div><span>Method</span><strong id="dd-pay-method-lbl">UPI (Google Pay)</strong></div>
                    <div><span>Amount Paid</span><strong id="dd-pay-paid-lbl"><?php echo esc_html($total_html); ?></strong></div>
                </div>
                <button type="button" class="dd-btn dd-btn-black dd-pay-submit" id="dd-pay-complete-order">Confirm &amp; Place Order &rarr;</button>
            </div>
        </div>
    </div>
    <?php
}
