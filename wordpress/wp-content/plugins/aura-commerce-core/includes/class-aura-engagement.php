<?php
defined('ABSPATH') || exit;

class Aura_Engagement {
    public static function init() {
        add_action('wp_ajax_aura_subscribe_newsletter', [__CLASS__, 'ajax_newsletter']);
        add_action('wp_ajax_nopriv_aura_subscribe_newsletter', [__CLASS__, 'ajax_newsletter']);

        add_action('wp_ajax_aura_submit_contact', [__CLASS__, 'ajax_contact']);
        add_action('wp_ajax_nopriv_aura_submit_contact', [__CLASS__, 'ajax_contact']);

        add_action('wp_ajax_aura_live_search', [__CLASS__, 'ajax_live_search']);
        add_action('wp_ajax_nopriv_aura_live_search', [__CLASS__, 'ajax_live_search']);

        add_action('wp_ajax_aura_set_pincode', [__CLASS__, 'ajax_set_pincode']);
        add_action('wp_ajax_nopriv_aura_set_pincode', [__CLASS__, 'ajax_set_pincode']);

        add_shortcode('aura_contact_form', [__CLASS__, 'render_contact_form']);
        add_shortcode('aura_faq', [__CLASS__, 'render_faq']);
    }

    public static function get_delivery_location() {
        $pincode = isset($_COOKIE['aura_pincode']) ? sanitize_text_field(wp_unslash($_COOKIE['aura_pincode'])) : '560038';
        if (!preg_match('/^\d{6}$/', $pincode)) {
            $pincode = '560038';
        }
        $city_map = [
            '11' => 'New Delhi',
            '40' => 'Mumbai',
            '50' => 'Hyderabad',
            '56' => 'Bengaluru',
            '60' => 'Chennai',
            '70' => 'Kolkata',
        ];
        $prefix = substr($pincode, 0, 2);
        $city = $city_map[$prefix] ?? 'India';
        $is_metro = isset($city_map[$prefix]);
        $eta_days = $is_metro ? 2 : 5;
        $eta_date = gmdate('l, j M', strtotime("+{$eta_days} days"));
        return [
            'pincode'  => $pincode,
            'city'     => $city,
            'is_metro' => $is_metro,
            'eta'      => $eta_date,
        ];
    }

    public static function ajax_set_pincode() {
        check_ajax_referer('aura_nonce', 'nonce');
        $pincode = isset($_POST['pincode']) ? preg_replace('/\D/', '', sanitize_text_field(wp_unslash($_POST['pincode']))) : '';
        if (!preg_match('/^\d{6}$/', $pincode)) {
            wp_send_json_error(['message' => 'Please enter a valid 6-digit Indian PIN code.'], 400);
        }
        setcookie('aura_pincode', $pincode, time() + (30 * DAY_IN_SECONDS), COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), false);
        $_COOKIE['aura_pincode'] = $pincode;

        if (function_exists('WC') && WC()->customer) {
            WC()->customer->set_shipping_postcode($pincode);
            WC()->customer->set_shipping_country('IN');
            WC()->customer->save();
        }

        $loc = self::get_delivery_location();
        wp_send_json_success($loc);
    }

    public static function ajax_newsletter() {
        check_ajax_referer('aura_nonce', 'nonce');
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        if (!is_email($email)) {
            wp_send_json_error(['message' => 'Please enter a valid email address.'], 400);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'aura_subscribers';
        $existing = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$table} WHERE email = %s", $email));
        if ($existing) {
            wp_send_json_success(['message' => 'You are already subscribed! Use code WELCOME15 at checkout for 15% off.']);
        }

        $inserted = $wpdb->insert(
            $table,
            [
                'email'  => $email,
                'status' => 'subscribed',
                'source' => 'storefront',
            ],
            ['%s', '%s', '%s']
        );

        if ($inserted === false) {
            wp_send_json_error(['message' => 'Could not save subscription. Please try again.'], 500);
        }

        $subject = 'Welcome to Dark Divine — Here is 15% off your first order';
        $body = "Thank you for joining Dark Divine!\n\nUse coupon code WELCOME15 at checkout to enjoy 15% off your next order (minimum spend ₹999).\n\nShop now: " . home_url('/shop/') . "\n\nWarm regards,\nDark Divine — Chocolate & Cheesecake";
        wp_mail($email, $subject, $body);

        wp_send_json_success(['message' => 'Subscribed! Check your inbox for your WELCOME15 coupon code.']);
    }

    public static function ajax_contact() {
        check_ajax_referer('aura_nonce', 'nonce');
        $name      = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $email     = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $subject   = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : '';
        $order_ref = isset($_POST['order_ref']) ? sanitize_text_field(wp_unslash($_POST['order_ref'])) : '';
        $message   = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

        if (strlen($name) < 2 || !is_email($email) || strlen($subject) < 3 || strlen($message) < 10) {
            wp_send_json_error(['message' => 'Please complete all required fields with a valid email and message (at least 10 characters).'], 400);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'aura_contact_messages';
        $wpdb->insert(
            $table,
            [
                'name'      => $name,
                'email'     => $email,
                'subject'   => $subject,
                'order_ref' => $order_ref,
                'message'   => $message,
                'ip_hash'   => hash('sha256', isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : ''),
            ],
            ['%s', '%s', '%s', '%s', '%s', '%s']
        );

        $configured_email = get_option('dd_contact_recipient_email', '');
        $admin_email = is_email($configured_email) ? $configured_email : get_option('admin_email');
        $mail_subject = '[Dark Divine Inquiry] ' . $subject;
        $date_str = current_time('M j, Y · g:i A');
        $mail_body = '<!DOCTYPE html><html><body style="margin:0;padding:24px;background:#FAF8F5;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;color:#222222;">'
            . '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #EAE2D7;border-radius:12px;overflow:hidden;">'
            . '<tr><td style="background:#1A0E09;padding:24px 28px;text-align:center;border-bottom:3px solid #C89236;">'
            . '<div style="font-family:Georgia,serif;font-size:24px;font-weight:700;letter-spacing:1.4px;color:#FFFFFF;">DARK DIVINE</div>'
            . '<div style="font-size:12px;color:#E8B968;letter-spacing:1px;margin-top:4px;">NEW WEBSITE ENQUIRY</div>'
            . '</td></tr>'
            . '<tr><td style="padding:28px;">'
            . '<p style="margin:0 0 18px;font-size:14.5px;color:#4A4A4A;">You have received a new message from the <strong>Dark Divine Contact Us</strong> page on ' . esc_html($date_str) . '.</p>'
            . '<table cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;margin-bottom:20px;font-size:14px;">'
            . '<tr><td style="padding:10px 12px;background:#FAF8F5;border:1px solid #ECE4D8;width:140px;font-weight:700;color:#2A160B;">Customer Name</td><td style="padding:10px 12px;border:1px solid #ECE4D8;">' . esc_html($name) . '</td></tr>'
            . '<tr><td style="padding:10px 12px;background:#FAF8F5;border:1px solid #ECE4D8;font-weight:700;color:#2A160B;">Email Address</td><td style="padding:10px 12px;border:1px solid #ECE4D8;"><a href="mailto:' . esc_attr($email) . '" style="color:#9C6924;">' . esc_html($email) . '</a></td></tr>'
            . '<tr><td style="padding:10px 12px;background:#FAF8F5;border:1px solid #ECE4D8;font-weight:700;color:#2A160B;">Phone / Ref</td><td style="padding:10px 12px;border:1px solid #ECE4D8;">' . esc_html($order_ref ?: 'Not provided') . '</td></tr>'
            . '<tr><td style="padding:10px 12px;background:#FAF8F5;border:1px solid #ECE4D8;font-weight:700;color:#2A160B;">Subject</td><td style="padding:10px 12px;border:1px solid #ECE4D8;">' . esc_html($subject) . '</td></tr>'
            . '</table>'
            . '<div style="background:#FAF8F5;border-left:4px solid #C89236;border-radius:6px;padding:16px 18px;">'
            . '<div style="font-size:11.5px;font-weight:700;letter-spacing:1px;color:#9C6924;text-transform:uppercase;margin-bottom:6px;">Message</div>'
            . '<div style="font-size:14.5px;line-height:1.65;color:#2B2B2B;">' . nl2br(esc_html($message)) . '</div>'
            . '</div>'
            . '<p style="margin:22px 0 0;font-size:12.5px;color:#767676;">Reply directly to this email to respond to <strong>' . esc_html($name) . '</strong>.</p>'
            . '</td></tr>'
            . '<tr><td style="background:#F7F4EE;padding:14px 28px;text-align:center;font-size:11.5px;color:#7A6E63;border-top:1px solid #EAE2D7;">'
            . 'Dark Divine — Chocolate &amp; Cheesecake Studio · Chennai, India'
            . '</td></tr></table></body></html>';

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'Reply-To: ' . $name . ' <' . $email . '>',
        ];
        wp_mail($admin_email, $mail_subject, $mail_body, $headers);

        wp_send_json_success(['message' => 'Your enquiry has been sent successfully!']);
    }

    public static function ajax_live_search() {
        check_ajax_referer('aura_nonce', 'nonce');
        $term = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
        $cat  = isset($_GET['cat']) ? sanitize_title(wp_unslash($_GET['cat'])) : '';
        if (strlen($term) < 2 || !class_exists('WooCommerce')) {
            wp_send_json_success(['results' => []]);
        }

        $args = [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            's'              => $term,
            'posts_per_page' => 6,
        ];
        if (!empty($cat)) {
            $args['tax_query'] = [[
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => [$cat],
            ]];
        }
        $query = new WP_Query($args);

        $results = [];
        foreach ($query->posts as $post) {
            $product = wc_get_product($post->ID);
            if (!$product || !$product->is_visible()) {
                continue;
            }
            $results[] = [
                'id'    => $product->get_id(),
                'title' => $product->get_name(),
                'url'   => $product->get_permalink(),
                'price' => wp_strip_all_tags($product->get_price_html()),
                'image' => wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_thumbnail') ?: wc_placeholder_img_src(),
                'sku'   => $product->get_sku(),
            ];
        }

        wp_send_json_success(['results' => $results]);
    }

    public static function render_contact_form() {
        ob_start();
        ?>
        <form id="aura-contact-form" class="aura-form" novalidate>
            <div class="aura-form-grid">
                <div class="aura-field">
                    <label for="aura-c-name">Full Name *</label>
                    <input type="text" id="aura-c-name" name="name" required placeholder="Aarav Sharma">
                </div>
                <div class="aura-field">
                    <label for="aura-c-email">Email Address *</label>
                    <input type="email" id="aura-c-email" name="email" required placeholder="aarav@example.com">
                </div>
                <div class="aura-field">
                    <label for="aura-c-subject">Subject *</label>
                    <input type="text" id="aura-c-subject" name="subject" required placeholder="Product inquiry or order help">
                </div>
                <div class="aura-field">
                    <label for="aura-c-order">Order Number (Optional)</label>
                    <input type="text" id="aura-c-order" name="order_ref" placeholder="#1042">
                </div>
            </div>
            <div class="aura-field">
                <label for="aura-c-message">Message *</label>
                <textarea id="aura-c-message" name="message" rows="5" required placeholder="How can we help you today?"></textarea>
            </div>
            <button type="submit" class="aura-btn aura-btn-primary">Send Message</button>
            <div class="aura-form-feedback" aria-live="polite"></div>
        </form>
        <?php
        return ob_get_clean();
    }

    public static function render_faq() {
        $faqs = [
            ['What payment methods do you accept?', 'We accept UPI (Google Pay, PhonePe, BHIM), Debit & Credit Cards, Netbanking via Razorpay/Sandbox Checkout, and Cash on Delivery (COD) across eligible Indian pincodes.'],
            ['How long does shipping take across India?', 'Metro cities receive orders within 2–4 business days. Rest of India delivery takes 4–7 business days. Free shipping applies automatically on orders over ₹1,999.'],
            ['What is your return and refund policy?', 'You may request a return or exchange within 7 days of delivery for unused items in original packaging. Refunds are processed to the original payment method within 5–7 business days.'],
            ['How do I track my order?', 'Visit our Order Tracking page and enter your Order ID and Billing Email, or view real-time status directly inside My Account → Orders.'],
            ['Do your prices include GST invoicing?', 'Yes. All prices are shown clearly in INR (₹) with GST calculated transparently at checkout and included in your downloadable order invoice.'],
            ['Can I apply discount coupons on sale items?', 'Unless a coupon specifies "Exclude sale items" or "Individual use only", eligible coupons can be applied on the Cart or Checkout page before completing payment.'],
        ];
        ob_start();
        echo '<div class="aura-faq-list">';
        foreach ($faqs as $idx => $item) {
            echo '<details class="aura-faq-item"' . ($idx === 0 ? ' open' : '') . '>';
            echo '<summary>' . esc_html($item[0]) . '</summary>';
            echo '<div class="aura-faq-answer"><p>' . esc_html($item[1]) . '</p></div>';
            echo '</details>';
        }
        echo '</div>';
        return ob_get_clean();
    }
}
