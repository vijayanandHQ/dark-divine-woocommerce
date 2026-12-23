<?php
/**
 * Dark Divine v8.3.0 — Professional Two-Column My Account Layout
 * Clean First Name (or Mobile Number only) + My Reviews Menu
 */
defined('ABSPATH') || exit;

if (!is_user_logged_in()) {
    ?>
    <div class="dd-acct-guest-box">
        <span class="dd-ms-kicker">DARK DIVINE</span>
        <h2>Sign in with Your Mobile Number</h2>
        <p>View your live chocolate orders, track deliveries, and manage your saved addresses.</p>
        <button type="button" class="dd-btn dd-btn-black dd-btn-lg" data-dd-open-login="1">Let&rsquo;s Get Started &rarr;</button>
    </div>
    <?php
    return;
}

$cu           = wp_get_current_user();
$raw_phone    = preg_replace('/\D/', '', (string) get_user_meta($cu->ID, 'billing_phone', true));
if (strlen($raw_phone) > 10) $raw_phone = substr($raw_phone, -10);
$display_name = function_exists('dd_get_customer_display_label') ? dd_get_customer_display_label($cu) : ($raw_phone ? '+91 ' . $raw_phone : $cu->user_login);
$has_real_name = (strpos($display_name, '+91') !== 0 && strpos($display_name, '@') === false);
$initial      = $has_real_name ? strtoupper(mb_substr($display_name, 0, 1)) : '';
$member_since = $cu->user_registered ? date_i18n('M Y', strtotime($cu->user_registered)) : '2026';

$member_orders = function_exists('dd_get_member_orders') ? dd_get_member_orders($cu->ID, $raw_phone) : [];
$order_count   = count($member_orders);
$total_spent   = 0.0;
foreach ($member_orders as $mo) {
    $total_spent += (float) $mo->get_total();
}

// Fetch all product reviews written by this customer
$my_reviews = get_comments([
    'user_id' => $cu->ID,
    'type'    => 'review',
    'status'  => 'all',
    'orderby' => 'comment_date_gmt',
    'order'   => 'DESC',
]);
$review_count = count($my_reviews);

$dash_url    = wc_get_page_permalink('myaccount');
$orders_url  = wc_get_account_endpoint_url('orders');
$addr_url    = wc_get_account_endpoint_url('edit-address');
$acct_url    = wc_get_account_endpoint_url('edit-account');
$reviews_url = add_query_arg('dd_tab', 'reviews', $dash_url);
$logout_url  = wc_logout_url(home_url('/'));
$shop_url    = wc_get_page_permalink('shop');

$is_reviews = isset($_GET['dd_tab']) && $_GET['dd_tab'] === 'reviews';
$is_dash    = !$is_reviews && !is_wc_endpoint_url();
$is_orders  = !$is_reviews && (is_wc_endpoint_url('orders') || is_wc_endpoint_url('view-order'));
$is_addr    = !$is_reviews && is_wc_endpoint_url('edit-address');
$is_acct    = !$is_reviews && is_wc_endpoint_url('edit-account');

function dd_render_member_order_card($order) {
    $status = $order->get_status();
    $status_label = wc_get_order_status_name($status);
    $date_str = $order->get_date_created() ? wc_format_datetime($order->get_date_created(), 'M j, Y · g:i A') : '';
    $items = $order->get_items();
    $bill_addr = trim(implode(', ', array_filter([$order->get_billing_address_1(), $order->get_billing_city(), $order->get_billing_postcode()])));
    $ship_addr = trim(implode(', ', array_filter([$order->get_shipping_address_1(), $order->get_shipping_city(), $order->get_shipping_postcode()])));
    ?>
    <article class="dd-ms-order-card">
        <div class="dd-ms-oc-head">
            <div>
                <span class="dd-ms-oc-num">Order #<?php echo esc_html($order->get_order_number()); ?></span>
                <span class="dd-ms-oc-date"><?php echo esc_html($date_str); ?></span>
            </div>
            <div class="dd-ms-oc-right">
                <span class="dd-ms-status dd-st-<?php echo esc_attr($status); ?>"><?php echo esc_html($status_label); ?></span>
                <strong class="dd-ms-oc-total"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
            </div>
        </div>
        <div class="dd-ms-oc-items">
            <?php foreach ($items as $item) :
                $prod = $item->get_product();
                $pid = $prod ? $prod->get_id() : 0;
                $img = $prod ? (wp_get_attachment_image_url($prod->get_image_id(), 'woocommerce_thumbnail') ?: wc_placeholder_img_src()) : wc_placeholder_img_src();
                $already_reviewed = false;
                if ($pid && is_user_logged_in()) {
                    $already_reviewed = (bool) get_comments([
                        'user_id' => get_current_user_id(),
                        'post_id' => $pid,
                        'type'    => 'review',
                        'count'   => true,
                    ]);
                }
                ?>
                <div class="dd-ms-item-row">
                    <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($item->get_name()); ?>">
                    <div style="flex:1;">
                        <strong><?php echo esc_html($item->get_name()); ?></strong>
                        <span>Qty: <?php echo esc_html($item->get_quantity()); ?> &middot; <?php echo wp_kses_post(wc_price($order->get_line_subtotal($item))); ?></span>
                    </div>
                    <?php if ($pid) : ?>
                        <?php if ($already_reviewed) : ?>
                            <a href="<?php echo esc_url(get_permalink($pid) . '#dd-bf-reviews'); ?>" class="dd-ms-rev-done">&#10003; Reviewed</a>
                        <?php else : ?>
                            <a href="<?php echo esc_url(get_permalink($pid) . '#dd-your-review-box'); ?>" class="dd-ms-rev-btn">&#9733; Write a Review</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($bill_addr || $ship_addr) : ?>
            <div class="dd-ms-oc-addrs">
                <?php if ($bill_addr) : ?><span><strong>Billing:</strong> <?php echo esc_html($bill_addr); ?></span><?php endif; ?>
                <?php if ($ship_addr && $ship_addr !== $bill_addr) : ?><span><strong>Shipping:</strong> <?php echo esc_html($ship_addr); ?></span><?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="dd-ms-oc-foot">
            <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="dd-btn dd-btn-outline dd-btn-sm">View Details</a>
            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="dd-btn dd-btn-black dd-btn-sm">Order Again</a>
        </div>
    </article>
    <?php
}
?>

<div class="dd-ma-layout">
    <!-- Left Sticky Sidebar Menu -->
    <aside class="dd-ma-sidebar" aria-label="Account Navigation">
        <div class="dd-ma-profile">
            <span class="dd-ma-avatar" aria-hidden="true">
                <?php echo $initial ? esc_html($initial) : aura_icon('user', 'aura-icon-sm'); ?>
            </span>
            <div class="dd-ma-pinfo">
                <strong><?php echo esc_html($display_name); ?></strong>
                <?php if ($has_real_name && $raw_phone) : ?>
                    <span class="dd-ma-verified">&#10003; +91 <?php echo esc_html($raw_phone); ?></span>
                <?php elseif ($raw_phone) : ?>
                    <span class="dd-ma-verified">&#10003; Verified Mobile</span>
                <?php endif; ?>
            </div>
        </div>

        <nav class="dd-ma-nav">
            <a href="<?php echo esc_url($dash_url); ?>" class="dd-acct-link dd-ma-link <?php echo $is_dash ? 'is-active' : ''; ?>">
                <?php echo aura_icon('award', 'aura-icon-sm'); ?>
                <span>Overview</span>
            </a>
            <a href="<?php echo esc_url($orders_url); ?>" class="dd-acct-link dd-ma-link <?php echo $is_orders ? 'is-active' : ''; ?>">
                <?php echo aura_icon('bag', 'aura-icon-sm'); ?>
                <span>Purchase History</span>
                <em class="dd-ma-pill"><?php echo esc_html($order_count); ?></em>
            </a>
            <a href="<?php echo esc_url($reviews_url); ?>" class="dd-acct-link dd-ma-link <?php echo $is_reviews ? 'is-active' : ''; ?>">
                <?php echo aura_icon('star', 'aura-icon-sm'); ?>
                <span>My Reviews</span>
                <?php if ($review_count > 0) : ?>
                    <em class="dd-ma-pill"><?php echo esc_html($review_count); ?></em>
                <?php endif; ?>
            </a>
            <a href="<?php echo esc_url($addr_url); ?>" class="dd-acct-link dd-ma-link <?php echo $is_addr ? 'is-active' : ''; ?>">
                <?php echo aura_icon('truck', 'aura-icon-sm'); ?>
                <span>Delivery Addresses</span>
            </a>
            <a href="<?php echo esc_url($acct_url); ?>" class="dd-acct-link dd-ma-link <?php echo $is_acct ? 'is-active' : ''; ?>">
                <?php echo aura_icon('user', 'aura-icon-sm'); ?>
                <span>Profile Info</span>
            </a>
            <a href="<?php echo esc_url($logout_url); ?>" class="dd-acct-link dd-ma-link dd-ma-logout">
                <?php echo aura_icon('arrow', 'aura-icon-sm'); ?>
                <span>Sign Out</span>
            </a>
        </nav>
    </aside>

    <!-- Right Content Panel -->
    <section class="dd-ma-content">
        <?php if ($is_dash) :
            $bill_str = WC()->customer ? trim(implode(', ', array_filter([WC()->customer->get_billing_address_1(), WC()->customer->get_billing_city(), WC()->customer->get_billing_state(), WC()->customer->get_billing_postcode()]))) : '';
            $ship_str = WC()->customer ? trim(implode(', ', array_filter([WC()->customer->get_shipping_address_1(), WC()->customer->get_shipping_city(), WC()->customer->get_shipping_state(), WC()->customer->get_shipping_postcode()]))) : '';
            ?>
            <div class="dd-ma-head">
                <span class="dd-ms-kicker">MY ACCOUNT</span>
                <h1>Welcome back, <?php echo esc_html($display_name); ?></h1>
            </div>

            <div class="dd-ma-kpis">
                <div class="dd-ma-kpi">
                    <strong><?php echo esc_html($order_count); ?></strong>
                    <span>Total Orders</span>
                </div>
                <div class="dd-ma-kpi">
                    <strong><?php echo wp_kses_post(wc_price($total_spent, ['decimals' => 0])); ?></strong>
                    <span>Total Spent</span>
                </div>
                <div class="dd-ma-kpi">
                    <strong><?php echo esc_html($member_since); ?></strong>
                    <span>Joined</span>
                </div>
            </div>

            <div class="dd-ms-sec-head">
                <h2>Recent Chocolate Orders</h2>
                <?php if ($order_count > 2) : ?>
                    <a href="<?php echo esc_url($orders_url); ?>" class="dd-ms-link">View All <?php echo esc_html($order_count); ?> &rarr;</a>
                <?php endif; ?>
            </div>

            <?php if (!empty($member_orders)) : ?>
                <div class="dd-ms-orders-list">
                    <?php foreach (array_slice($member_orders, 0, 2) as $ord) dd_render_member_order_card($ord); ?>
                </div>
            <?php else : ?>
                <div class="dd-ms-empty">
                    <p>No purchases yet for <strong><?php echo $raw_phone ? '+91 ' . esc_html($raw_phone) : 'your account'; ?></strong>. Orders appear here immediately after checkout.</p>
                    <a href="<?php echo esc_url($shop_url); ?>" class="dd-btn dd-btn-black">Explore Chocolates &rarr;</a>
                </div>
            <?php endif; ?>

            <div class="dd-ms-addr-grid">
                <div class="dd-ms-addr-card">
                    <div class="dd-ms-ac-top">
                        <strong>Billing Address</strong>
                        <a href="<?php echo esc_url($addr_url); ?>">Edit</a>
                    </div>
                    <p><?php echo $bill_str ? esc_html($bill_str) : 'Saved automatically after your first checkout.'; ?></p>
                </div>
                <div class="dd-ms-addr-card">
                    <div class="dd-ms-ac-top">
                        <strong>Shipping Address</strong>
                        <a href="<?php echo esc_url($addr_url); ?>">Edit</a>
                    </div>
                    <p><?php echo $ship_str ? esc_html($ship_str) : ($bill_str ? esc_html($bill_str) : 'Add your preferred delivery address anytime.'); ?></p>
                </div>
            </div>

        <?php elseif ($is_reviews) : ?>
            <div class="dd-ma-head">
                <span class="dd-ms-kicker">CUSTOMER FEEDBACK</span>
                <h1>My Reviews</h1>
                <p class="dd-ma-sub">Every review you have shared on Dark Divine creations.</p>
            </div>
            <?php if (!empty($my_reviews)) : ?>
                <div class="dd-myrev-list">
                    <?php foreach ($my_reviews as $rev) :
                        $prod_id = (int) $rev->comment_post_ID;
                        $prod = function_exists('wc_get_product') ? wc_get_product($prod_id) : null;
                        $prod_title = $prod ? $prod->get_name() : get_the_title($prod_id);
                        $prod_url = get_permalink($prod_id) . '#dd-bf-reviews';
                        $prod_img = $prod ? (wp_get_attachment_image_url($prod->get_image_id(), 'woocommerce_thumbnail') ?: wc_placeholder_img_src()) : wc_placeholder_img_src();
                        $rating = max(1, min(5, (int) get_comment_meta($rev->comment_ID, 'rating', true) ?: 5));
                        $is_approved = ($rev->comment_approved === '1' || $rev->comment_approved === 'approve');
                        ?>
                        <article class="dd-myrev-card">
                            <a href="<?php echo esc_url($prod_url); ?>" class="dd-myrev-thumb">
                                <img src="<?php echo esc_url($prod_img); ?>" alt="<?php echo esc_attr($prod_title); ?>">
                            </a>
                            <div class="dd-myrev-body">
                                <div class="dd-myrev-top">
                                    <div>
                                        <h3><a href="<?php echo esc_url($prod_url); ?>"><?php echo esc_html($prod_title); ?></a></h3>
                                        <span class="dd-myrev-date"><?php echo esc_html(get_comment_date('M j, Y', $rev)); ?></span>
                                    </div>
                                    <div class="dd-myrev-badges">
                                        <span class="dd-myrev-stars"><?php echo esc_html(str_repeat('★', $rating) . str_repeat('☆', 5 - $rating)); ?></span>
                                        <span class="dd-myrev-status <?php echo $is_approved ? 'is-live' : 'is-wait'; ?>">
                                            <?php echo $is_approved ? 'Published' : 'Pending'; ?>
                                        </span>
                                    </div>
                                </div>
                                <p class="dd-myrev-text"><?php echo esc_html(wp_strip_all_tags($rev->comment_content)); ?></p>
                                <a href="<?php echo esc_url($prod_url); ?>" class="dd-myrev-link">View Review on Product Page &rarr;</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="dd-ms-empty">
                    <p>You haven&rsquo;t written any product reviews yet. After purchasing a creation, open its product page to share your review.</p>
                    <a href="<?php echo esc_url($orders_url); ?>" class="dd-btn dd-btn-black">Go to Purchase History &rarr;</a>
                </div>
            <?php endif; ?>

        <?php elseif (is_wc_endpoint_url('orders')) : ?>
            <div class="dd-ma-head">
                <span class="dd-ms-kicker">ORDER ARCHIVE</span>
                <h1>Purchase History</h1>
                <p class="dd-ma-sub">All orders linked to <?php echo $raw_phone ? '+91 ' . esc_html($raw_phone) : esc_html($cu->user_email); ?></p>
            </div>
            <?php if (!empty($member_orders)) : ?>
                <div class="dd-ms-orders-list">
                    <?php foreach ($member_orders as $ord) dd_render_member_order_card($ord); ?>
                </div>
            <?php else : ?>
                <div class="dd-ms-empty">
                    <p>You haven&rsquo;t placed an order yet with this mobile number.</p>
                    <a href="<?php echo esc_url($shop_url); ?>" class="dd-btn dd-btn-black">Shop Chocolates &rarr;</a>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <div class="dd-acct-main" style="border:0;padding:0;">
                <div class="woocommerce-MyAccount-content">
                    <?php do_action('woocommerce_account_content'); ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
</div>
