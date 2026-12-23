<?php
defined('ABSPATH') || exit;

class WC_Gateway_Aura_Sandbox extends WC_Payment_Gateway {
    public function __construct() {
        $this->id                 = 'aura_sandbox';
        $this->icon               = '';
        $this->has_fields         = true;
        $this->method_title       = 'UPI / Cards / Netbanking (Sandbox Test Gateway)';
        $this->method_description = 'Built-in sandbox gateway simulating Indian UPI, Credit/Debit Cards, and Netbanking for safe automated testing without live credentials.';
        $this->supports           = ['products', 'refunds'];

        $this->init_form_fields();
        $this->init_settings();

        $this->title       = $this->get_option('title', 'UPI / Cards / Netbanking (Sandbox Test)');
        $this->description = $this->get_option('description', 'Test-mode Indian payment gateway supporting UPI, Visa/Mastercard/RuPay test cards, and Netbanking.');
        $this->enabled     = $this->get_option('enabled', 'yes');

        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
    }

    public function init_form_fields() {
        $this->form_fields = [
            'enabled' => [
                'title'   => 'Enable/Disable',
                'type'    => 'checkbox',
                'label'   => 'Enable Aura Sandbox UPI / Card / Netbanking Gateway',
                'default' => 'yes',
            ],
            'title' => [
                'title'   => 'Title',
                'type'    => 'text',
                'default' => 'UPI / Cards / Netbanking (Sandbox Test)',
            ],
            'description' => [
                'title'   => 'Description',
                'type'    => 'textarea',
                'default' => 'Sandbox mode active: simulate UPI, Card, or Netbanking payments without real charges.',
            ],
        ];
    }

    public function payment_fields() {
        echo '<div class="aura-sandbox-gateway">';
        echo '<div class="aura-sandbox-badge">SANDBOX TEST MODE — NO REAL MONEY CHARGED</div>';
        if ($this->description) {
            echo '<p class="aura-sandbox-desc">' . esc_html($this->description) . '</p>';
        }
        ?>
        <div class="aura-sandbox-rails">
            <label class="aura-rail-option">
                <input type="radio" name="aura_sandbox_rail" value="upi" checked>
                <span>UPI (GPay / PhonePe / BHIM)</span>
            </label>
            <label class="aura-rail-option">
                <input type="radio" name="aura_sandbox_rail" value="card">
                <span>Credit / Debit Card</span>
            </label>
            <label class="aura-rail-option">
                <input type="radio" name="aura_sandbox_rail" value="netbanking">
                <span>Netbanking</span>
            </label>
        </div>
        <div class="aura-rail-panel" data-rail="upi">
            <label for="aura_upi_id">Test UPI ID</label>
            <input type="text" id="aura_upi_id" name="aura_upi_id" value="success@razorpay" placeholder="yourname@okaxis">
        </div>
        <div class="aura-rail-panel" data-rail="card" style="display:none;">
            <label for="aura_card_last4">Test Card Reference (Last 4 Digits)</label>
            <input type="text" id="aura_card_last4" name="aura_card_last4" maxlength="4" value="4242" placeholder="4242">
        </div>
        <div class="aura-rail-panel" data-rail="netbanking" style="display:none;">
            <label for="aura_bank_code">Select Test Bank</label>
            <select id="aura_bank_code" name="aura_bank_code">
                <option value="HDFC">HDFC Bank (Test)</option>
                <option value="ICIC">ICICI Bank (Test)</option>
                <option value="SBIN">State Bank of India (Test)</option>
                <option value="UTIB">Axis Bank (Test)</option>
            </select>
        </div>
        <?php
        echo '</div>';
    }

    public function validate_fields() {
        $rail = isset($_POST['aura_sandbox_rail']) ? sanitize_key(wp_unslash($_POST['aura_sandbox_rail'])) : 'upi';
        if ($rail === 'upi') {
            $upi = isset($_POST['aura_upi_id']) ? sanitize_text_field(wp_unslash($_POST['aura_upi_id'])) : '';
            if (!preg_match('/^[a-zA-Z0-9._-]{2,}@[a-zA-Z0-9.-]{2,}$/', $upi)) {
                wc_add_notice('Please enter a valid test UPI ID (e.g. success@razorpay).', 'error');
                return false;
            }
        } elseif ($rail === 'card') {
            $last4 = isset($_POST['aura_card_last4']) ? sanitize_text_field(wp_unslash($_POST['aura_card_last4'])) : '';
            if (!preg_match('/^\d{4}$/', $last4)) {
                wc_add_notice('Please enter 4 test card digits (e.g. 4242).', 'error');
                return false;
            }
        }
        return true;
    }

    public function process_payment($order_id) {
        $order = wc_get_order($order_id);
        if (!$order) {
            return ['result' => 'fail'];
        }

        $rail = isset($_POST['aura_sandbox_rail']) ? sanitize_key(wp_unslash($_POST['aura_sandbox_rail'])) : 'upi';
        $txn_id = 'AURA_SBX_' . strtoupper($rail) . '_' . wp_generate_password(10, false, false);

        $detail = '';
        if ($rail === 'upi') {
            $detail = 'UPI: ' . sanitize_text_field(wp_unslash($_POST['aura_upi_id'] ?? 'success@razorpay'));
        } elseif ($rail === 'card') {
            $detail = 'Card ending ****' . sanitize_text_field(wp_unslash($_POST['aura_card_last4'] ?? '4242'));
        } else {
            $detail = 'Netbanking: ' . sanitize_text_field(wp_unslash($_POST['aura_bank_code'] ?? 'HDFC'));
        }

        $order->update_meta_data('_aura_sandbox_rail', $rail);
        $order->update_meta_data('_aura_sandbox_detail', $detail);
        $order->payment_complete($txn_id);
        $order->add_order_note(sprintf('Sandbox payment completed (%s). Reference: %s', $detail, $txn_id));
        $order->save();

        WC()->cart->empty_cart();

        return [
            'result'   => 'success',
            'redirect' => $this->get_return_url($order),
        ];
    }

    public function process_refund($order_id, $amount = null, $reason = '') {
        $order = wc_get_order($order_id);
        if (!$order) {
            return new WP_Error('invalid_order', 'Order not found.');
        }
        $order->add_order_note(sprintf('Sandbox refund of ₹%s processed. Reason: %s', wc_format_decimal($amount), $reason ?: 'Customer request'));
        return true;
    }
}
