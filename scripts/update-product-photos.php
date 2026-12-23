<?php
/**
 * Imports real studio product photos from e:\antigravity\woo_commerce\assets\product-photos\
 * into WordPress Media Library, assigns them to all 22 WooCommerce products and 6 categories,
 * and cleans up "[Demo] " title prefixes for a production storefront presentation.
 */

if (!class_exists('WooCommerce')) {
    fwrite(STDERR, "WooCommerce not active.\n");
    exit(1);
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$photo_dir = 'e:/antigravity/woo_commerce/assets/product-photos/';

function aura_import_real_photo($source_path, $title) {
    if (!file_exists($source_path)) {
        return 0;
    }
    $upload_dir = wp_upload_dir();
    $dest_dir   = trailingslashit($upload_dir['path']);
    $dest_url   = trailingslashit($upload_dir['url']);
    wp_mkdir_p($dest_dir);

    $basename = basename($source_path);
    $slug_key = 'real-' . sanitize_title(pathinfo($basename, PATHINFO_FILENAME));

    $existing = get_posts([
        'post_type'   => 'attachment',
        'meta_key'    => '_aura_real_photo_key',
        'meta_value'  => $slug_key,
        'numberposts' => 1,
    ]);
    if (!empty($existing)) {
        $existing_file = get_attached_file($existing[0]->ID);
        if ($existing_file && file_exists($existing_file)) {
            return $existing[0]->ID;
        }
        wp_delete_attachment($existing[0]->ID, true);
    }

    $target_filename = wp_unique_filename($dest_dir, 'aura-real-' . strtolower($basename));
    $target_path = $dest_dir . $target_filename;
    if (!copy($source_path, $target_path)) {
        return 0;
    }

    $filetype = wp_check_filetype($target_filename, null);
    $attachment = [
        'guid'           => $dest_url . $target_filename,
        'post_mime_type' => $filetype['type'] ?: 'image/png',
        'post_title'     => $title,
        'post_content'   => '',
        'post_status'    => 'inherit',
    ];
    $attach_id = wp_insert_attachment($attachment, $target_path);
    $attach_data = wp_generate_attachment_metadata($attach_id, $target_path);
    wp_update_attachment_metadata($attach_id, $attach_data);
    update_post_meta($attach_id, '_aura_real_photo_key', $slug_key);
    return $attach_id;
}

$products = wc_get_products(['limit' => -1, 'status' => 'publish']);
$updated = 0;
$sku_attach_map = [];

foreach ($products as $product) {
    $sku = $product->get_sku();
    if (!$sku) {
        continue;
    }
    // Clean title prefix
    $clean_name = preg_replace('/^\[Demo\]\s*/i', '', $product->get_name());
    if ($clean_name !== $product->get_name()) {
        $product->set_name($clean_name);
    }

    $candidates = [
        $photo_dir . $sku . '.png',
        $photo_dir . strtolower($sku) . '.png',
        $photo_dir . $sku . '.jpg',
        $photo_dir . $sku . '.webp',
    ];
    $found = '';
    foreach ($candidates as $c) {
        if (file_exists($c)) {
            $found = $c;
            break;
        }
    }
    if ($found) {
        $attach_id = aura_import_real_photo($found, $clean_name);
        if ($attach_id) {
            $product->set_image_id($attach_id);
            $sku_attach_map[$sku] = $attach_id;
            $updated++;
        }
    }
    $product->save();
}

// Update category thumbnails to use matching real product studio photos
$cat_sku_map = [
    'workspace-audio'     => 'AURA-AUD-001',
    'minimalist-lighting' => 'AURA-LMP-001',
    'desk-ergonomics'     => 'AURA-DSK-001',
    'artisan-homeware'    => 'AURA-HOM-001',
    'everyday-carry'      => 'AURA-VAR-003',
    'digital-guides'      => 'AURA-DIG-001',
];
foreach ($cat_sku_map as $cat_slug => $rep_sku) {
    $term = get_term_by('slug', $cat_slug, 'product_cat');
    if ($term && !empty($sku_attach_map[$rep_sku])) {
        update_term_meta($term->term_id, 'thumbnail_id', $sku_attach_map[$rep_sku]);
    }
}

wc_delete_product_transients();
echo "Updated {$updated} products with real studio photographs.\n";
