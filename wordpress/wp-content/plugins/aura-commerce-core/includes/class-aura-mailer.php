<?php
defined('ABSPATH') || exit;

class Aura_Mailer {
    public static function init() {
        add_action('phpmailer_init', [__CLASS__, 'configure_mailer'], 20);
        add_filter('wp_mail_from', [__CLASS__, 'default_from_email']);
        add_filter('wp_mail_from_name', [__CLASS__, 'default_from_name']);
    }

    public static function configure_mailer($phpmailer) {
        // 1. Use saved Admin SMTP Settings first (Gmail / Brevo / SendGrid)
        $smtp_host = trim((string) get_option('dd_smtp_host', ''));
        $smtp_user = trim((string) get_option('dd_smtp_user', ''));
        $smtp_pass = (string) get_option('dd_smtp_pass', '');
        $smtp_port = (int) get_option('dd_smtp_port', 587);
        $smtp_enc  = (string) get_option('dd_smtp_encryption', 'tls');

        if ($smtp_host !== '' && $smtp_user !== '' && $smtp_pass !== '') {
            $phpmailer->isSMTP();
            $phpmailer->Host       = $smtp_host;
            $phpmailer->Port       = $smtp_port > 0 ? $smtp_port : 587;
            $phpmailer->SMTPAuth   = true;
            $phpmailer->Username   = $smtp_user;
            $phpmailer->Password   = $smtp_pass;
            $phpmailer->SMTPSecure = ($smtp_enc === 'none') ? '' : $smtp_enc;
            $phpmailer->From       = $smtp_user;
            $phpmailer->FromName   = 'Dark Divine';
            return;
        }

        // 2. Only route to local Mailpit when running on localhost dev machine
        $http_host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $is_local  = ($http_host === 'localhost' || $http_host === '127.0.0.1' || strpos($http_host, 'localhost:') === 0 || strpos($http_host, '127.0.0.1:') === 0);
        if (defined('AURA_MAILPIT_ENABLED') && AURA_MAILPIT_ENABLED && $is_local) {
            $phpmailer->isSMTP();
            $phpmailer->Host        = '127.0.0.1';
            $phpmailer->Port        = 1025;
            $phpmailer->SMTPAuth    = false;
            $phpmailer->SMTPSecure  = '';
            $phpmailer->SMTPAutoTLS = false;
        }
    }

    public static function default_from_email($email) {
        $smtp_user = trim((string) get_option('dd_smtp_user', ''));
        if ($smtp_user !== '' && is_email($smtp_user)) {
            return $smtp_user;
        }
        if (empty($email) || strpos($email, 'wordpress@') === 0) {
            return 'hello@darkdivine.in';
        }
        return $email;
    }

    public static function default_from_name($name) {
        if (empty($name) || $name === 'WordPress') {
            return 'Dark Divine';
        }
        return $name;
    }
}
