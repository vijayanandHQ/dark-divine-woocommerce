<?php
defined('ABSPATH') || exit;

class Aura_Compare {
    const COOKIE_NAME = 'aura_compare';
    const MAX_ITEMS   = 4;

    public static function init() {
        add_action('wp_ajax_aura_toggle_compare', [__CLASS__, 'ajax_toggle']);
        add_action('wp_ajax_nopriv_aura_toggle_compare', [__CLASS__, 'ajax_toggle']);
        add_action('wp_ajax_aura_clear_compare', [__CLASS__, 'ajax_clear']);
        add_action('wp_ajax_nopriv_aura_clear_compare', [__CLASS__, 'ajax_clear']);
        add_shortcode('aura_compare', [__CLASS__, 'render_shortcode']);
    }

    public static function get_items() {
        $raw = isset($_COOKIE[self::COOKIE_NAME]) ? sanitize_text_field(wp_unslash($_COOKIE[self::COOKIE_NAME])) : '';
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        return array_slice(array_values(array_unique(array_filter(array_map('absint', $decoded)))), 0, self::MAX_ITEMS);
    }

    public static function save_items(array $items) {
        $items = array_slice(array_values(array_unique(array_filter(array_map('absint', $items)))), 0, self::MAX_ITEMS);
        setcookie(
            self::COOKIE_NAME,
            wp_json_encode($items),
            time() + (7 * DAY_IN_SECONDS),
            COOKIEPATH ?: '/',
            COOKIE_DOMAIN,
            is_ssl(),
            false
        );
        $_COOKIE[self::COOKIE_NAME] = wp_json_encode($items);
        return $items;
    }

    public static function is_in_compare($product_id) {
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
            if (count($items) >= self::MAX_ITEMS) {
                wp_send_json_error(['message' => 'You can compare up to 4 products at a time. Remove one first.'], 400);
            }
            $items[] = $product_id;
            $added = true;
        }
        $items = self::save_items($items);

        wp_send_json_success([
            'added'   => $added,
            'count'   => count($items),
            'items'   => $items,
            'message' => $added ? 'Added to comparison.' : 'Removed from comparison.',
        ]);
    }

    public static function ajax_clear() {
        check_ajax_referer('aura_nonce', 'nonce');
        self::save_items([]);
        wp_send_json_success(['count' => 0, 'items' => []]);
    }

    public static function render_shortcode() {
        $ids = self::get_items();
        $products = [];
        foreach ($ids as $id) {
            $p = wc_get_product($id);
            if ($p && $p->is_visible()) {
                $products[] = $p;
            }
        }

        ob_start();
        echo '<div class="aura-compare-wrap">';
        if (empty($products)) {
            echo '<div class="aura-empty-state">';
            echo '<h3>No products selected for comparison</h3>';
            echo '<p>Click the Compare icon on any product card to compare specifications, pricing, and availability side by side.</p>';
            echo '<a class="aura-btn aura-btn-primary" href="' . esc_url(wc_get_page_permalink('shop')) . '">Browse Catalog</a>';
            echo '</div>';
            echo '</div>';
            return ob_get_clean();
        }

        // Collect all attribute names across compared products
        $all_attrs = [];
        foreach ($products as $p) {
            foreach ($p->get_attributes() as $attr_key => $attr) {
                $label = wc_attribute_label($attr->get_name(), $p);
                $all_attrs[$attr->get_name()] = $label;
            }
        }

        echo '<div class="aura-compare-toolbar"><button type="button" class="aura-btn aura-btn-outline aura-compare-clear">Clear Comparison</button></div>';
        echo '<div class="aura-table-scroll"><table class="aura-compare-table"><thead><tr><th>Specification</th>';
        foreach ($products as $p) {
            echo '<th>';
            echo '<a href="' . esc_url($p->get_permalink()) . '" class="aura-compare-thumb">' . $p->get_image('woocommerce_thumbnail') . '</a>';
            echo '<a href="' . esc_url($p->get_permalink()) . '" class="aura-compare-title">' . esc_html($p->get_name()) . '</a>';
            echo '<button type="button" class="aura-compare-remove aura-compare-toggle" data-product-id="' . esc_attr($p->get_id()) . '">Remove</button>';
            echo '</th>';
        }
        echo '</tr></thead><tbody>';

        $rows = [
            'Price' => function ($p) {
                return wp_kses_post($p->get_price_html());
            },
            'Rating' => function ($p) {
                $avg = (float) $p->get_average_rating();
                $cnt = (int) $p->get_review_count();
                return $cnt > 0 ? sprintf('%.1f / 5 (%d reviews)', $avg, $cnt) : 'No reviews yet';
            },
            'Availability' => function ($p) {
                return $p->is_in_stock() ? '<span class="aura-stock-pill in-stock">In Stock</span>' : '<span class="aura-stock-pill out-of-stock">Out of Stock</span>';
            },
            'SKU' => function ($p) {
                return esc_html($p->get_sku() ?: '—');
            },
            'Category' => function ($p) {
                return wp_strip_all_tags(wc_get_product_category_list($p->get_id(), ', ')) ?: '—';
            },
            'Weight' => function ($p) {
                return $p->has_weight() ? esc_html(wc_format_weight($p->get_weight())) : '—';
            },
            'Summary' => function ($p) {
                return wp_kses_post($p->get_short_description() ?: wp_trim_words($p->get_description(), 18));
            },
        ];

        foreach ($rows as $label => $callback) {
            echo '<tr><td class="aura-compare-label">' . esc_html($label) . '</td>';
            foreach ($products as $p) {
                echo '<td>' . $callback($p) . '</td>';
            }
            echo '</tr>';
        }

        foreach ($all_attrs as $attr_name => $attr_label) {
            echo '<tr><td class="aura-compare-label">' . esc_html($attr_label) . '</td>';
            foreach ($products as $p) {
                $val = $p->get_attribute($attr_name);
                echo '<td>' . esc_html($val ?: '—') . '</td>';
            }
            echo '</tr>';
        }

        echo '<tr><td class="aura-compare-label">Action</td>';
        foreach ($products as $p) {
            echo '<td>';
            if ($p->is_type('simple') && $p->is_in_stock()) {
                echo '<a href="' . esc_url($p->add_to_cart_url()) . '" data-quantity="1" data-product_id="' . esc_attr($p->get_id()) . '" class="aura-btn aura-btn-primary add_to_cart_button ajax_add_to_cart">Add to Cart</a>';
            } else {
                echo '<a href="' . esc_url($p->get_permalink()) . '" class="aura-btn aura-btn-primary">View Product</a>';
            }
            echo '</td>';
        }
        echo '</tr></tbody></table></div></div>';
        return ob_get_clean();
    }
}
