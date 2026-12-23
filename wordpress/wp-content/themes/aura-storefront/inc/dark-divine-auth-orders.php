<?php
/**
 * Dark Divine v7.3.0 — Google OAuth 2.0, Customer Logins DB, Customer Orders DB,
 * Mandatory Mobile Verification Gate & Confirm Email API.
 */
defined('ABSPATH') || exit;

define('DD_GOOGLE_CLIENT_ID_DEFAULT', '31526212087-4c216cfklskl925rk05531vrnkafqic3.apps.googleusercontent.com');
define('DD_GOOGLE_CLIENT_SECRET_DEFAULT', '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');

function dd_get_google_client_id() {
    $v = trim((string) get_option('dd_google_client_id', ''));
    return $v !== '' ? $v : DD_GOOGLE_CLIENT_ID_DEFAULT;
}

function dd_get_google_client_secret() {
    $v = trim((string) get_option('dd_google_client_secret', ''));
    return $v !== '' ? $v : DD_GOOGLE_CLIENT_SECRET_DEFAULT;
}

function dd_get_google_redirect_uri() {
    return admin_url('admin-ajax.php?action=dd_google_oauth_callback');
}

/* =========================================================
 * 1. Custom DB Tables: dd_customer_logins & dd_customer_orders
 * ========================================================= */
add_action('init', function () {
    if (get_option('dd_auth_tables_v1') === '1') return;
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();

    $logins_table = $wpdb->prefix . 'dd_customer_logins';
    $sql_logins = "CREATE TABLE {$logins_table} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
        login_method VARCHAR(32) NOT NULL DEFAULT 'mobile',
        name VARCHAR(160) DEFAULT '',
        phone VARCHAR(32) DEFAULT '',
        email VARCHAR(190) DEFAULT '',
        last_login_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY user_id (user_id),
        KEY phone (phone),
        KEY email (email)
    ) {$charset};";

    $orders_table = $wpdb->prefix . 'dd_customer_orders';
    $sql_orders = "CREATE TABLE {$orders_table} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        wc_order_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
        user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
        customer_name VARCHAR(160) DEFAULT '',
        phone VARCHAR(32) DEFAULT '',
        email VARCHAR(190) DEFAULT '',
        items_summary TEXT,
        order_total VARCHAR(64) DEFAULT '',
        status VARCHAR(40) DEFAULT 'pending',
        billing_address TEXT,
        shipping_address TEXT,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY wc_order_id (wc_order_id),
        KEY phone (phone),
        KEY user_id (user_id)
    ) {$charset};";

    dbDelta($sql_logins);
    dbDelta($sql_orders);
    update_option('dd_auth_tables_v1', '1');
}, 15);

/* =========================================================
 * 2. Helpers: Record Login, Verify Mobile & Check Real Email
 * ========================================================= */
function dd_is_placeholder_email($email) {
    $email = strtolower(trim((string) $email));
    if ($email === '' || !is_email($email)) return true;
    return strpos($email, '@mobile.darkdivine.in') !== false;
}

function dd_user_has_real_email($user_id = 0) {
    if (!$user_id) $user_id = get_current_user_id();
    if (!$user_id) return false;
    $user = get_user_by('id', $user_id);
    if (!$user) return false;
    if (!dd_is_placeholder_email($user->user_email)) return true;
    $billing_email = get_user_meta($user_id, 'billing_email', true);
    return !dd_is_placeholder_email($billing_email);
}

function dd_user_has_verified_mobile($user_id = 0) {
    if (!$user_id) $user_id = get_current_user_id();
    if (!$user_id) return false;
    $phone = preg_replace('/\D/', '', (string) get_user_meta($user_id, 'billing_phone', true));
    return strlen($phone) >= 10;
}

/**
 * Retrieve ALL WooCommerce orders matching the logged-in user ID OR their 10-digit mobile number.
 * Ensures newly completed orders appear immediately inside My Account!
 */
function dd_get_member_orders($user_id = 0, $phone = '') {
    if (!function_exists('wc_get_orders')) return [];
    if (!$user_id) $user_id = get_current_user_id();
    $clean_phone = preg_replace('/\D/', '', (string) $phone);
    if (strlen($clean_phone) > 10) $clean_phone = substr($clean_phone, -10);

    $orders_map = [];
    if ($user_id > 0) {
        $by_user = wc_get_orders([
            'customer' => $user_id,
            'limit'    => 50,
            'orderby'  => 'date',
            'order'    => 'DESC',
        ]);
        foreach ($by_user as $o) $orders_map[$o->get_id()] = $o;
    }
    if (strlen($clean_phone) === 10) {
        $by_phone = wc_get_orders([
            'billing_phone' => $clean_phone,
            'limit'         => 50,
            'orderby'       => 'date',
            'order'         => 'DESC',
        ]);
        foreach ($by_phone as $o) $orders_map[$o->get_id()] = $o;
    }
    if (!empty($orders_map)) {
        krsort($orders_map);
    }
    return array_values($orders_map);
}

function dd_record_customer_login($user_id, $method = 'mobile', $phone = '', $email = '', $name = '') {
    global $wpdb;
    $table = $wpdb->prefix . 'dd_customer_logins';
    $user_id = (int) $user_id;
    $clean_phone = preg_replace('/\D/', '', (string) $phone);
    if (strlen($clean_phone) > 10) $clean_phone = substr($clean_phone, -10);
    $clean_email = dd_is_placeholder_email($email) ? '' : sanitize_email($email);
    $clean_name  = sanitize_text_field($name);
    $now = current_time('mysql');

    $existing_id = 0;
    if ($user_id > 0) {
        $existing_id = (int) $wpdb->get_var($wpdb->prepare("SELECT id FROM {$table} WHERE user_id = %d ORDER BY id DESC LIMIT 1", $user_id));
    }
    if (!$existing_id && $clean_phone !== '') {
        $existing_id = (int) $wpdb->get_var($wpdb->prepare("SELECT id FROM {$table} WHERE phone = %s ORDER BY id DESC LIMIT 1", $clean_phone));
    }
    if (!$existing_id && $clean_email !== '') {
        $existing_id = (int) $wpdb->get_var($wpdb->prepare("SELECT id FROM {$table} WHERE email = %s ORDER BY id DESC LIMIT 1", $clean_email));
    }

    if ($existing_id > 0) {
        $prev = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE id = %d", $existing_id));
        $wpdb->update(
            $table,
            [
                'user_id'       => $user_id ?: ($prev ? $prev->user_id : 0),
                'login_method'  => sanitize_text_field($method),
                'name'          => $clean_name !== '' ? $clean_name : ($prev ? $prev->name : ''),
                'phone'         => $clean_phone !== '' ? $clean_phone : ($prev ? $prev->phone : ''),
                'email'         => $clean_email !== '' ? $clean_email : ($prev ? $prev->email : ''),
                'last_login_at' => $now,
            ],
            ['id' => $existing_id],
            ['%d', '%s', '%s', '%s', '%s', '%s'],
            ['%d']
        );
    } else {
        $wpdb->insert(
            $table,
            [
                'user_id'       => $user_id,
                'login_method'  => sanitize_text_field($method),
                'name'          => $clean_name,
                'phone'         => $clean_phone,
                'email'         => $clean_email,
                'last_login_at' => $now,
                'created_at'    => $now,
            ],
            ['%d', '%s', '%s', '%s', '%s', '%s', '%s']
        );
    }
}

/* =========================================================
 * 3. Real Server-Side Google OAuth 2.0 Flow
 * ========================================================= */
add_action('wp_ajax_nopriv_dd_google_oauth_start', 'dd_google_oauth_start');
add_action('wp_ajax_dd_google_oauth_start', 'dd_google_oauth_start');
function dd_google_oauth_start() {
    $return_url = isset($_GET['redirect']) ? esc_url_raw(wp_unslash($_GET['redirect'])) : home_url('/my-account/');
    if (strpos($return_url, home_url()) !== 0) {
        $return_url = home_url('/my-account/');
    }
    $state = wp_generate_password(24, false);
    set_transient('dd_goauth_' . $state, [
        'return'  => $return_url,
        'link_id' => get_current_user_id(),
    ], 10 * MINUTE_IN_SECONDS);

    $params = [
        'client_id'     => dd_get_google_client_id(),
        'redirect_uri'  => dd_get_google_redirect_uri(),
        'response_type' => 'code',
        'scope'         => 'openid email profile',
        'state'         => $state,
        'access_type'   => 'online',
        'prompt'        => 'select_account',
    ];
    wp_redirect('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
    exit;
}

add_action('wp_ajax_nopriv_dd_google_oauth_callback', 'dd_google_oauth_callback');
add_action('wp_ajax_dd_google_oauth_callback', 'dd_google_oauth_callback');
function dd_google_oauth_callback() {
    $code  = isset($_GET['code']) ? sanitize_text_field(wp_unslash($_GET['code'])) : '';
    $state = isset($_GET['state']) ? sanitize_text_field(wp_unslash($_GET['state'])) : '';

    $saved = $state ? get_transient('dd_goauth_' . $state) : null;
    if ($state) delete_transient('dd_goauth_' . $state);
    $return_url = (!empty($saved['return'])) ? $saved['return'] : home_url('/my-account/');
    $link_uid   = (!empty($saved['link_id'])) ? (int) $saved['link_id'] : 0;

    if (!$code || !$saved) {
        wp_safe_redirect(add_query_arg('dd_auth_err', 'google_cancelled', $return_url));
        exit;
    }

    $token_res = wp_remote_post('https://oauth2.googleapis.com/token', [
        'timeout' => 20,
        'body'    => [
            'code'          => $code,
            'client_id'     => dd_get_google_client_id(),
            'client_secret' => dd_get_google_client_secret(),
            'redirect_uri'  => dd_get_google_redirect_uri(),
            'grant_type'    => 'authorization_code',
        ],
    ]);
    if (is_wp_error($token_res)) {
        wp_safe_redirect(add_query_arg('dd_auth_err', 'google_token_fail', $return_url));
        exit;
    }
    $token_body = json_decode(wp_remote_retrieve_body($token_res), true);
    $access_token = $token_body['access_token'] ?? '';
    if (!$access_token) {
        wp_safe_redirect(add_query_arg('dd_auth_err', 'google_no_token', $return_url));
        exit;
    }

    $info_res = wp_remote_get('https://www.googleapis.com/oauth2/v3/userinfo', [
        'timeout' => 20,
        'headers' => ['Authorization' => 'Bearer ' . $access_token],
    ]);
    if (is_wp_error($info_res)) {
        wp_safe_redirect(add_query_arg('dd_auth_err', 'google_profile_fail', $return_url));
        exit;
    }
    $profile = json_decode(wp_remote_retrieve_body($info_res), true);
    $g_email = sanitize_email($profile['email'] ?? '');
    $g_name  = sanitize_text_field($profile['name'] ?? '');
    $g_pic   = esc_url_raw($profile['picture'] ?? '');

    if (!$g_email || !is_email($g_email)) {
        wp_safe_redirect(add_query_arg('dd_auth_err', 'google_no_email', $return_url));
        exit;
    }

    // Case A: User was already logged in (e.g. mobile OTP) and clicked "Confirm with Google"
    if ($link_uid > 0 && ($linked_user = get_user_by('id', $link_uid))) {
        $owner = get_user_by('email', $g_email);
        if (!$owner || (int) $owner->ID === $link_uid) {
            wp_update_user(['ID' => $link_uid, 'user_email' => $g_email, 'display_name' => $g_name ?: $linked_user->display_name]);
            update_user_meta($link_uid, 'billing_email', $g_email);
            if ($g_pic) update_user_meta($link_uid, 'dd_avatar_url', $g_pic);
            $phone = (string) get_user_meta($link_uid, 'billing_phone', true);
            dd_record_customer_login($link_uid, 'google', $phone, $g_email, $g_name ?: $linked_user->display_name);
            wp_safe_redirect(add_query_arg('dd_email_verified', '1', $return_url));
            exit;
        }
    }

    // Case B: Regular Google Sign-In / Sign-Up
    $user = get_user_by('email', $g_email);
    if (!$user) {
        $base = sanitize_user(current(explode('@', $g_email)), true) ?: 'dd_user';
        $login = $base;
        $i = 1;
        while (username_exists($login)) { $login = $base . $i; $i++; }
        $uid = wp_create_user($login, wp_generate_password(24, true), $g_email);
        if (is_wp_error($uid)) {
            wp_safe_redirect(add_query_arg('dd_auth_err', 'create_fail', $return_url));
            exit;
        }
        $user = get_user_by('id', $uid);
        $user->set_role('customer');
        $parts = explode(' ', $g_name, 2);
        update_user_meta($uid, 'first_name', $parts[0] ?: $login);
        if (!empty($parts[1])) update_user_meta($uid, 'last_name', $parts[1]);
        update_user_meta($uid, 'billing_email', $g_email);
        wp_update_user(['ID' => $uid, 'display_name' => $g_name ?: $login]);
    }
    if ($g_pic) update_user_meta($user->ID, 'dd_avatar_url', $g_pic);
    $phone = (string) get_user_meta($user->ID, 'billing_phone', true);
    dd_record_customer_login($user->ID, 'google', $phone, $g_email, $g_name ?: $user->display_name);

    wp_clear_auth_cookie();
    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, true);
    do_action('wp_login', $user->user_login, $user);

    wp_safe_redirect($return_url);
    exit;
}

/* =========================================================
 * 4. AJAX: Confirm Email Address on My Account -> My Orders
 * ========================================================= */
add_action('wp_ajax_dd_confirm_customer_email', 'dd_ajax_confirm_customer_email');
function dd_ajax_confirm_customer_email() {
    check_ajax_referer('aura_nonce', 'nonce');
    if (!is_user_logged_in()) wp_send_json_error(['message' => 'Please login first.'], 401);
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if (!$email || !is_email($email) || dd_is_placeholder_email($email)) {
        wp_send_json_error(['message' => 'Please enter a valid email address.'], 400);
    }
    $uid = get_current_user_id();
    $existing = get_user_by('email', $email);
    if ($existing && (int) $existing->ID !== $uid) {
        wp_send_json_error(['message' => 'This email is already linked to another account.'], 409);
    }
    wp_update_user(['ID' => $uid, 'user_email' => $email]);
    update_user_meta($uid, 'billing_email', $email);
    $cu = wp_get_current_user();
    $phone = (string) get_user_meta($uid, 'billing_phone', true);
    dd_record_customer_login($uid, 'email', $phone, $email, $cu->display_name);
    wp_send_json_success(['message' => 'Email confirmed and saved!', 'email' => $email]);
}

/* =========================================================
 * 5. Sync WooCommerce Orders into dd_customer_orders Table
 * ========================================================= */
function dd_sync_order_to_custom_table($order_id) {
    if (!function_exists('wc_get_order')) return;
    $order = wc_get_order($order_id);
    if (!$order) return;
    global $wpdb;
    $table = $wpdb->prefix . 'dd_customer_orders';

    $items_arr = [];
    foreach ($order->get_items() as $it) {
        $items_arr[] = $it->get_name() . ' × ' . $it->get_quantity();
    }
    $billing_parts = array_filter([
        $order->get_billing_address_1(),
        $order->get_billing_address_2(),
        $order->get_billing_city(),
        $order->get_billing_state(),
        $order->get_billing_postcode(),
    ]);
    $shipping_parts = array_filter([
        $order->get_shipping_address_1(),
        $order->get_shipping_address_2(),
        $order->get_shipping_city(),
        $order->get_shipping_state(),
        $order->get_shipping_postcode(),
    ]);
    $phone = preg_replace('/\D/', '', (string) $order->get_billing_phone());
    if (strlen($phone) > 10) $phone = substr($phone, -10);
    $email = $order->get_billing_email();
    $name  = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());
    $uid   = (int) $order->get_customer_id();

    $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$table} WHERE wc_order_id = %d", $order->get_id()));
    $data = [
        'wc_order_id'      => $order->get_id(),
        'user_id'          => $uid,
        'customer_name'    => $name,
        'phone'            => $phone,
        'email'            => dd_is_placeholder_email($email) ? '' : $email,
        'items_summary'    => implode(', ', $items_arr),
        'order_total'      => wp_strip_all_tags($order->get_formatted_order_total()),
        'status'           => $order->get_status(),
        'billing_address'  => implode(', ', $billing_parts),
        'shipping_address' => implode(', ', $shipping_parts ?: $billing_parts),
    ];
    if ($exists) {
        $wpdb->update($table, $data, ['wc_order_id' => $order->get_id()]);
    } else {
        $data['created_at'] = $order->get_date_created() ? $order->get_date_created()->date('Y-m-d H:i:s') : current_time('mysql');
        $wpdb->insert($table, $data);
    }
    if ($uid > 0 && $phone !== '') {
        dd_record_customer_login($uid, 'mobile', $phone, $email, $name);
    }
}
add_action('woocommerce_checkout_order_processed', 'dd_sync_order_to_custom_table', 20);
add_action('woocommerce_order_status_changed', 'dd_sync_order_to_custom_table', 20);

/* =========================================================
 * 6. Mandatory Mobile OTP Gate on Direct /checkout/ Access
 * ========================================================= */
add_action('wp_footer', function () {
    if (!function_exists('is_checkout') || !is_checkout() || is_wc_endpoint_url('order-received')) return;
    if (is_user_logged_in()) return;
    ?>
    <div class="dd-login-modal dd-chk-mobile-gate" id="dd-chk-mobile-gate" role="dialog" aria-modal="true" aria-label="Verify Mobile Number">
        <div class="dd-lm-backdrop" id="dd-cmg-backdrop"></div>
        <div class="dd-chk-mg-card">
            <button type="button" class="dd-lm-close dd-cmg-close" id="dd-cmg-close" aria-label="Close popup">&times;</button>
            <span class="dd-cd-gate-kicker">REQUIRED FOR CHECKOUT</span>
            <h2>Verify Your Mobile Number</h2>
            <p>Please verify your 10-digit Indian mobile number to proceed with your order.</p>

            <form id="dd-cmg-phone-form" novalidate>
                <div class="dd-lm-phone-box">
                    <span class="dd-lm-flag" aria-hidden="true">
                        <svg width="22" height="15" viewBox="0 0 22 15"><rect width="22" height="5" fill="#FF9933"/><rect y="5" width="22" height="5" fill="#FFFFFF"/><rect y="10" width="22" height="5" fill="#138808"/><circle cx="11" cy="7.5" r="1.8" fill="none" stroke="#000080" stroke-width="0.6"/></svg>
                    </span>
                    <span class="dd-lm-code">+91</span>
                    <input type="tel" id="dd-cmg-phone" maxlength="10" inputmode="numeric" placeholder="Enter 10-digit mobile number">
                </div>
                <p class="dd-lm-auto-hint">OTP will be sent automatically once you enter 10 digits</p>
                <div class="dd-lm-feedback" id="dd-cmg-phone-fb"></div>
                <button type="submit" class="dd-lm-continue-btn">SEND OTP</button>
            </form>

            <form id="dd-cmg-otp-form" hidden novalidate>
                <p class="dd-lm-otp-hint">Enter the 4-digit OTP sent to <strong id="dd-cmg-otp-phone"></strong></p>
                <div class="dd-otp-boxes" id="dd-cmg-otp-boxes">
                    <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="0">
                    <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="1">
                    <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="2">
                    <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="3">
                </div>
                <div class="dd-demo-otp-pill">Demo OTP: <strong id="dd-cmg-demo-otp-code">----</strong></div>
                <div class="dd-lm-feedback" id="dd-cmg-otp-fb"></div>
                <button type="submit" class="dd-lm-continue-btn">VERIFY &amp; CONTINUE</button>
            </form>
        </div>
    </div>
    <?php
}, 30);

/* =========================================================
 * 7. WP Admin Submenus: Customer Logins & Customer Orders
 * ========================================================= */
add_action('admin_menu', function () {
    add_submenu_page(
        'dd-contact-inquiries',
        'Customer Logins',
        'Customer Logins',
        'manage_options',
        'dd-customer-logins',
        'dd_render_admin_logins_page'
    );
    add_submenu_page(
        'dd-contact-inquiries',
        'Customer Orders',
        'Customer Orders',
        'manage_options',
        'dd-customer-orders',
        'dd_render_admin_orders_page'
    );
}, 20);

function dd_render_admin_logins_page() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table = $wpdb->prefix . 'dd_customer_logins';
    $notice = '';
    if (isset($_GET['delete_id']) && check_admin_referer('dd_del_login_' . (int) $_GET['delete_id'])) {
        $wpdb->delete($table, ['id' => (int) $_GET['delete_id']], ['%d']);
        $notice = '<div class="notice notice-success is-dismissible"><p>Login record deleted.</p></div>';
    }
    $exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
    $rows = $exists ? $wpdb->get_results("SELECT * FROM {$table} ORDER BY last_login_at DESC LIMIT 300") : [];
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:12px;">
            Customer Logins (Mobile / Google / Email)
            <span style="background:#111;color:#fff;font-size:12px;padding:3px 10px;border-radius:99px;"><?php echo esc_html(count($rows)); ?> Total</span>
        </h1>
        <?php echo $notice; ?>
        <p style="color:#50575e;">Every customer who logs in via Mobile OTP, Google OAuth, or Email is saved here automatically.</p>

        <div style="background:#FAF8F5;border:1px solid #EAE2D7;border-left:4px solid #C89236;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:12.5px;">
            <strong>Google OAuth Redirect URI (Add in Google Cloud Console):</strong>
            <code><?php echo esc_html(dd_get_google_redirect_uri()); ?></code>
        </div>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:52px;">ID</th>
                    <th style="width:95px;">Method</th>
                    <th style="width:160px;">Name</th>
                    <th style="width:130px;">Mobile</th>
                    <th style="width:220px;">Email</th>
                    <th style="width:85px;">User ID</th>
                    <th style="width:155px;">Last Login</th>
                    <th style="width:76px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)) : foreach ($rows as $r) :
                    $m = strtolower($r->login_method);
                    $bg = $m === 'google' ? '#DBEAFE' : ($m === 'mobile' ? '#DCFCE7' : '#FEF3C7');
                    $fg = $m === 'google' ? '#1E40AF' : ($m === 'mobile' ? '#166534' : '#92400E');
                    $del_url = wp_nonce_url(admin_url('admin.php?page=dd-customer-logins&delete_id=' . (int) $r->id), 'dd_del_login_' . (int) $r->id);
                    ?>
                    <tr>
                        <td>#<?php echo esc_html($r->id); ?></td>
                        <td><span style="background:<?php echo $bg; ?>;color:<?php echo $fg; ?>;padding:2px 9px;border-radius:99px;font-size:11.5px;font-weight:700;text-transform:uppercase;"><?php echo esc_html($r->login_method); ?></span></td>
                        <td><strong><?php echo esc_html($r->name ?: '—'); ?></strong></td>
                        <td><?php echo esc_html($r->phone ? '+91 ' . $r->phone : '—'); ?></td>
                        <td><?php echo esc_html($r->email ?: '—'); ?></td>
                        <td>#<?php echo esc_html($r->user_id); ?></td>
                        <td><?php echo esc_html($r->last_login_at); ?></td>
                        <td><a href="<?php echo esc_url($del_url); ?>" class="button button-small" onclick="return confirm('Delete this login record?');">Delete</a></td>
                    </tr>
                <?php endforeach; else : ?>
                    <tr><td colspan="8" style="padding:20px;text-align:center;color:#646970;">No customer logins recorded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function dd_render_admin_orders_page() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table = $wpdb->prefix . 'dd_customer_orders';
    $exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
    $rows = $exists ? $wpdb->get_results("SELECT * FROM {$table} ORDER BY id DESC LIMIT 200") : [];
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:12px;">
            Customer Orders Snapshot
            <span style="background:#111;color:#fff;font-size:12px;padding:3px 10px;border-radius:99px;"><?php echo esc_html(count($rows)); ?> Orders</span>
        </h1>
        <p style="color:#50575e;">Purchase details captured with verified mobile number, email, billing &amp; shipping address.</p>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:70px;">Order #</th>
                    <th style="width:130px;">Customer</th>
                    <th style="width:115px;">Mobile</th>
                    <th style="width:170px;">Email</th>
                    <th>Items</th>
                    <th style="width:90px;">Total</th>
                    <th style="width:90px;">Status</th>
                    <th style="width:170px;">Billing / Shipping</th>
                    <th style="width:130px;">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)) : foreach ($rows as $r) : ?>
                    <tr>
                        <td><strong>#<?php echo esc_html($r->wc_order_id); ?></strong></td>
                        <td><?php echo esc_html($r->customer_name ?: '—'); ?></td>
                        <td><?php echo esc_html($r->phone ? '+91 ' . $r->phone : '—'); ?></td>
                        <td><?php echo esc_html($r->email ?: '—'); ?></td>
                        <td><?php echo esc_html($r->items_summary ?: '—'); ?></td>
                        <td><strong><?php echo esc_html($r->order_total); ?></strong></td>
                        <td><span style="background:#F3F4F6;padding:2px 8px;border-radius:4px;font-size:11.5px;font-weight:600;"><?php echo esc_html(ucfirst($r->status)); ?></span></td>
                        <td style="font-size:12px;"><strong>Bill:</strong> <?php echo esc_html($r->billing_address ?: '—'); ?><br><strong>Ship:</strong> <?php echo esc_html($r->shipping_address ?: '—'); ?></td>
                        <td><?php echo esc_html($r->created_at); ?></td>
                    </tr>
                <?php endforeach; else : ?>
                    <tr><td colspan="9" style="padding:20px;text-align:center;color:#646970;">No orders recorded yet. Complete a checkout to see purchase details appear here.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}
