<?php
defined('ABSPATH') || exit;

class Aura_Wishlist {
    const COOKIE_NAME = 'aura_wishlist';

    public static function init() {
        add_action('wp_ajax_aura_toggle_wishlist', [__CLASS__, 'ajax_toggle']);
        add_action('wp_ajax_nopriv_aura_toggle_wishlist', [__CLASS__, 'ajax_toggle']);
        add_action('wp_login', [__CLASS__, 'merge_guest_wishlist'], 10, 2);
        add_shortcode('aura_wishlist', [__CLASS__, 'render_shortcode']);
    }

    public static function get_items($user_id = 0) {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        if ($user_id) {
            $items = get_user_meta($user_id, '_aura_wishlist', true);
            $items = is_array($items) ? $items : [];
        } else {
            $raw = isset($_COOKIE[self::COOKIE_NAME]) ? sanitize_text_field(wp_unslash($_COOKIE[self::COOKIE_NAME])) : '';
            $decoded = json_decode($raw, true);
            $items = is_array($decoded) ? $decoded : [];
        }
        return array_values(array_unique(array_filter(array_map('absint', $items))));
    }

    public static function save_items(array $items, $user_id = 0) {
        $items = array_values(array_unique(array_filter(array_map('absint', $items))));
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        if ($user_id) {
            update_user_meta($user_id, '_aura_wishlist', $items);
        }
        setcookie(
            self::COOKIE_NAME,
            wp_json_encode($items),
            time() + (30 * DAY_IN_SECONDS),
            COOKIEPATH ?: '/',
            COOKIE_DOMAIN,
            is_ssl(),
            false
        );
        $_COOKIE[self::COOKIE_NAME] = wp_json_encode($items);
        return $items;
    }

    public static function merge_guest_wishlist($user_login, $user) {
        $raw = isset($_COOKIE[self::COOKIE_NAME]) ? sanitize_text_field(wp_unslash($_COOKIE[self::COOKIE_NAME])) : '';
        $guest_items = json_decode($raw, true);
        if (is_array($guest_items) && !empty($guest_items)) {
            $user_items = self::get_items($user->ID);
            $merged = array_values(array_unique(array_merge($user_items, array_map('absint', $guest_items))));
            self::save_items($merged, $user->ID);
        }
    }

    public static function is_in_wishlist($product_id) {
        return in_array(absint($product_id), self::get_items(), true);
    }

    public static function ajax_toggle() {
        check_ajax_referer('aura_nonce', 'nonce');
        $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        if (!$product_id || !wc_get_product($product_id)) {
            wp_send_json_error(['message' => 'Invalid product.'], 400);
        }

        $items = self::get_items();
        if (in_array($product_id, $items, true)) {
            $items = array_values(array_diff($items, [$product_id]));
            $added = false;
        } else {
            $items[] = $product_id;
            $added = true;
        }
        $items = self::save_items($items);

        wp_send_json_success([
            'added' => $added,
            'count' => count($items),
            'items' => $items,
            'message' => $added ? 'Added to your wishlist.' : 'Removed from your wishlist.',
        ]);
    }

    public static function render_shortcode() {
        $items = self::get_items();
        ob_start();
        echo '<div class="dd-wish-wrap">';
        if (empty($items)) {
            echo '<div class="dd-empty-state">';
            echo '<div class="dd-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg></div>';
            echo '<h3>Your wishlist is empty</h3>';
            echo '<p>Hover over any chocolate or cheesecake and tap the heart icon to save your favourites right here.</p>';
            echo '<div class="dd-empty-actions"><a class="dd-btn dd-btn-black" href="' . esc_url(wc_get_page_permalink('shop')) . '">Explore Chocolates</a></div>';
            echo '</div>';
        } else {
            echo '<div class="dd-grid-4 dd-wish-grid">';
            foreach ($items as $product_id) {
                $product = wc_get_product($product_id);
                if (!$product || !$product->is_visible()) continue;
                $permalink = $product->get_permalink();
                $in_stock  = $product->is_in_stock();
                ?>
                <article class="dd-prod-card aura-wishlist-card" data-product-id="<?php echo esc_attr($product_id); ?>">
                    <div class="dd-prod-thumb-wrap">
                        <a href="<?php echo esc_url($permalink); ?>" class="dd-prod-thumb">
                            <?php echo $product->get_image('woocommerce_thumbnail'); ?>
                        </a>
                        <button type="button" class="dd-card-wish aura-wishlist-toggle is-active" data-product-id="<?php echo esc_attr($product_id); ?>" aria-label="Remove from wishlist" title="Remove">
                            <svg class="aura-icon-sm" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        </button>
                    </div>
                    <div class="dd-prod-body">
                        <h3><a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
                        <div class="dd-card-price"><?php echo wp_kses_post($product->get_price_html()); ?></div>
                        <div class="dd-card-actions">
                            <?php if ($product->is_type('simple') && $in_stock) : ?>
                                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>"
                                   data-quantity="1"
                                   data-product_id="<?php echo esc_attr($product_id); ?>"
                                   class="dd-btn dd-btn-black dd-card-atc add_to_cart_button ajax_add_to_cart">Add to cart</a>
                            <?php else : ?>
                                <a href="<?php echo esc_url($permalink); ?>" class="dd-btn dd-btn-black dd-card-atc">Select Options</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php
            }
            echo '</div>';
        }
        echo '</div>';
        return ob_get_clean();
    }
}
