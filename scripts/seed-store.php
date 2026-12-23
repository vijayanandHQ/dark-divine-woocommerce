<?php
/**
 * Idempotent seed script for Aura & Co.:
 * - Generates clean studio PNG product & category images
 * - Creates 6 product categories, attributes (Color, Material, Size)
 * - Creates 22 demo products (Simple, Variable, Grouped, Virtual, Downloadable)
 * - Creates all required pages & menus
 * - Creates 4 WooCommerce coupons
 * - Creates 3 demo customers, 4 sample orders, and 12 product reviews
 */

if (!class_exists('WooCommerce')) {
    fwrite(STDERR, "WooCommerce not active.\n");
    exit(1);
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

/**
 * Generate a crisp studio-style product PNG using GD and attach it to WP Media Library.
 */
function aura_seed_image($slug, $title, $subtitle, $accent_hex = '#1D4ED8', $shape = 'box') {
    $existing = get_posts([
        'post_type'   => 'attachment',
        'meta_key'    => '_aura_seed_slug',
        'meta_value'  => $slug,
        'numberposts' => 1,
    ]);
    if (!empty($existing)) {
        return $existing[0]->ID;
    }

    $upload_dir = wp_upload_dir();
    $dir = trailingslashit($upload_dir['path']);
    wp_mkdir_p($dir);
    $filename = sanitize_file_name($slug . '.png');
    $filepath = $dir . $filename;

    $w = 800;
    $h = 800;
    $im = imagecreatetruecolor($w, $h);
    imageantialias($im, true);

    $bg      = imagecolorallocate($im, 250, 250, 250); // #FAFAFA
    $card    = imagecolorallocate($im, 245, 245, 245); // #F5F5F5
    $border  = imagecolorallocate($im, 229, 231, 235); // #E5E7EB
    $dark    = imagecolorallocate($im, 23, 23, 23);    // #171717
    $muted   = imagecolorallocate($im, 102, 102, 102); // #666666
    $white   = imagecolorallocate($im, 255, 255, 255);

    list($r, $g, $b) = sscanf($accent_hex, '#%02x%02x%02x');
    $accent = imagecolorallocate($im, $r, $g, $b);

    imagefill($im, 0, 0, $bg);
    imagefilledrectangle($im, 60, 60, 740, 740, $card);
    imagerectangle($im, 60, 60, 740, 740, $border);

    // Draw clean minimalist studio illustration by product category shape
    if ($shape === 'audio') {
        imagefilledellipse($im, 400, 350, 260, 260, $dark);
        imagefilledellipse($im, 400, 350, 170, 170, $card);
        imagefilledellipse($im, 400, 350, 90, 90, $accent);
        imagefilledrectangle($im, 250, 310, 290, 420, $dark);
        imagefilledrectangle($im, 510, 310, 550, 420, $dark);
    } elseif ($shape === 'lamp') {
        imagefilledrectangle($im, 320, 500, 480, 524, $dark);
        imagefilledrectangle($im, 392, 300, 408, 500, $dark);
        imagefilledpolygon($im, [300, 300, 500, 300, 455, 210, 345, 210], $accent);
        imagefilledellipse($im, 400, 312, 48, 22, $white);
    } elseif ($shape === 'ceramic') {
        imagefilledrectangle($im, 310, 270, 490, 480, $white);
        imagerectangle($im, 310, 270, 490, 480, $dark);
        imagefilledrectangle($im, 310, 430, 490, 480, $accent);
        imagearc($im, 500, 370, 80, 110, -90, 90, $dark);
    } elseif ($shape === 'carry') {
        imagefilledrectangle($im, 280, 250, 520, 490, $dark);
        imagefilledrectangle($im, 305, 280, 495, 360, $accent);
        imagearc($im, 400, 250, 120, 110, 180, 360, $dark);
    } elseif ($shape === 'digital') {
        imagefilledrectangle($im, 240, 230, 560, 460, $dark);
        imagefilledrectangle($im, 258, 248, 542, 442, $white);
        imagefilledrectangle($im, 280, 280, 420, 305, $accent);
        imagefilledrectangle($im, 280, 325, 510, 340, $border);
        imagefilledrectangle($im, 280, 355, 480, 370, $border);
        imagefilledrectangle($im, 340, 460, 460, 490, $muted);
    } else {
        imagefilledrectangle($im, 250, 260, 550, 470, $white);
        imagerectangle($im, 250, 260, 550, 470, $dark);
        imagefilledrectangle($im, 275, 285, 525, 330, $accent);
        imagefilledrectangle($im, 275, 350, 460, 372, $border);
        imagefilledrectangle($im, 275, 390, 410, 412, $border);
    }

    // Crisp studio typography label
    imagestring($im, 5, 95, 590, substr($title, 0, 42), $dark);
    imagestring($im, 4, 95, 622, substr($subtitle, 0, 48), $muted);
    imagestring($im, 3, 95, 665, 'AURA & CO. STUDIO EDITION', $accent);

    imagepng($im, $filepath);
    imagedestroy($im);

    $attachment = [
        'guid'           => trailingslashit($upload_dir['url']) . $filename,
        'post_mime_type' => 'image/png',
        'post_title'     => $title,
        'post_content'   => '',
        'post_status'    => 'inherit',
    ];
    $attach_id = wp_insert_attachment($attachment, $filepath);
    $attach_data = wp_generate_attachment_metadata($attach_id, $filepath);
    wp_update_attachment_metadata($attach_id, $attach_data);
    update_post_meta($attach_id, '_aura_seed_slug', $slug);
    return $attach_id;
}

// 1. Create Product Categories (6 categories)
$categories_def = [
    'workspace-audio'     => ['name' => 'Workspace Audio',     'desc' => 'Studio headphones, speakers, and acoustic accessories.', 'shape' => 'audio',   'color' => '#1D4ED8'],
    'minimalist-lighting' => ['name' => 'Minimalist Lighting', 'desc' => 'Architectural LED desk lamps and ambient studio lights.', 'shape' => 'lamp',    'color' => '#1E40AF'],
    'desk-ergonomics'     => ['name' => 'Desk & Ergonomics',   'desc' => 'Risers, desk mats, keyboards, and posture tools.', 'shape' => 'box',     'color' => '#171717'],
    'artisan-homeware'    => ['name' => 'Artisan Homeware',    'desc' => 'Hand-glazed stoneware, carafes, and tabletop objects.', 'shape' => 'ceramic', 'color' => '#0F766E'],
    'everyday-carry'      => ['name' => 'Everyday Carry',      'desc' => 'Minimalist sleeves, slings, and travel organizers.', 'shape' => 'carry',   'color' => '#334155'],
    'digital-guides'      => ['name' => 'Digital Guides',      'desc' => 'Instant downloadable workspace kits, presets, and sessions.', 'shape' => 'digital', 'color' => '#1D4ED8'],
];

$cat_ids = [];
foreach ($categories_def as $slug => $c) {
    $term = get_term_by('slug', $slug, 'product_cat');
    if (!$term) {
        $res = wp_insert_term($c['name'], 'product_cat', ['slug' => $slug, 'description' => $c['desc']]);
        $term_id = is_wp_error($res) ? 0 : $res['term_id'];
    } else {
        $term_id = $term->term_id;
    }
    if ($term_id) {
        $cat_ids[$slug] = $term_id;
        $img_id = aura_seed_image('cat-' . $slug, $c['name'], 'Curated Collection', $c['color'], $c['shape']);
        update_term_meta($term_id, 'thumbnail_id', $img_id);
    }
}

// 2. Create WooCommerce Attributes (Color, Material, Size)
function aura_ensure_attribute($slug, $name, array $terms) {
    $tax = 'pa_' . $slug;
    if (!taxonomy_exists($tax)) {
        wc_create_attribute([
            'name'         => $name,
            'slug'         => $slug,
            'type'         => 'select',
            'order_by'     => 'menu_order',
            'has_archives' => false,
        ]);
        register_taxonomy($tax, ['product'], ['hierarchical' => false, 'label' => $name]);
    }
    foreach ($terms as $t) {
        if (!term_exists($t, $tax)) {
            wp_insert_term($t, $tax);
        }
    }
}

aura_ensure_attribute('color', 'Color', ['Matte Black', 'Warm Silver', 'Sand Stone', 'Deep Cobalt']);
aura_ensure_attribute('material', 'Material', ['Anodized Aluminum', 'Stoneware Ceramic', 'Solid Walnut', 'Vegan Leather']);
aura_ensure_attribute('size', 'Size', ['Compact', 'Standard', 'Studio Large']);

// Create downloadable sample files
$dl_dir = wp_upload_dir()['basedir'] . '/woocommerce_uploads';
wp_mkdir_p($dl_dir);
$guide_file = $dl_dir . '/aura-workspace-blueprint-v1.txt';
file_put_contents($guide_file, "AURA & CO. MINIMALIST WORKSPACE BLUEPRINT\n===========================================\n1. Lighting placement: 45-degree overhead offset to avoid screen glare.\n2. Ergonomics: Top of monitor aligned with eye level.\n3. Acoustic dampening: Desk mat + soft fabric surfaces.\nThank you for your purchase!\n");
$audio_file = $dl_dir . '/aura-acoustic-calibration-notes.txt';
file_put_contents($audio_file, "AURA & CO. ACOUSTIC CALIBRATION SUITE\n====================================\nReference frequencies: 60Hz, 250Hz, 1kHz, 4kHz, 12kHz.\nRecommended room RT60: 0.35s - 0.45s.\n");

// Helper to attach attributes cleanly
function aura_set_product_attributes($product_id, array $attrs, $for_variations = false) {
    $product_attributes = [];
    $pos = 0;
    foreach ($attrs as $tax => $values) {
        wp_set_object_terms($product_id, $values, $tax);
        $attr = new WC_Product_Attribute();
        $attr->set_id(wc_attribute_taxonomy_id_by_name($tax));
        $attr->set_name($tax);
        $attr->set_options(array_map(function ($v) use ($tax) {
            $t = get_term_by('name', $v, $tax);
            return $t ? $t->term_id : 0;
        }, $values));
        $attr->set_position($pos++);
        $attr->set_visible(true);
        $attr->set_variation($for_variations);
        $product_attributes[] = $attr;
    }
    $product = wc_get_product($product_id);
    $product->set_attributes($product_attributes);
    $product->save();
}

$heavy_sc = get_term_by('slug', 'heavy-goods', 'product_shipping_class');
$tech_sc  = get_term_by('slug', 'express-tech', 'product_shipping_class');

// 3. Seed 22 Demo Products
$simple_specs = [
    ['sku' => 'AURA-AUD-001', 'name' => '[Demo] Studio ANC Wireless Headphones', 'cat' => 'workspace-audio', 'price' => 11999, 'sale' => 9499, 'stock' => 24, 'featured' => true, 'sales' => 42, 'shape' => 'audio', 'color' => 'Matte Black', 'mat' => 'Anodized Aluminum', 'weight' => '0.32', 'sc' => $tech_sc ? $tech_sc->term_id : 0, 'desc' => 'Active noise-canceling over-ear wireless headphones tuned for flat studio clarity and 45-hour battery life.'],
    ['sku' => 'AURA-AUD-002', 'name' => '[Demo] Monolith Desktop DAC & Amp', 'cat' => 'workspace-audio', 'price' => 8499, 'sale' => null, 'stock' => 15, 'featured' => false, 'sales' => 19, 'shape' => 'audio', 'color' => 'Warm Silver', 'mat' => 'Anodized Aluminum', 'weight' => '0.68', 'sc' => $tech_sc ? $tech_sc->term_id : 0, 'desc' => 'CNC-milled aluminum USB-C desktop DAC delivering ultra-low-distortion headphone amplification.'],
    ['sku' => 'AURA-AUD-003', 'name' => '[Demo] Compact Nearfield Studio Speaker', 'cat' => 'workspace-audio', 'price' => 14499, 'sale' => 12999, 'stock' => 11, 'featured' => true, 'sales' => 28, 'shape' => 'audio', 'color' => 'Matte Black', 'mat' => 'Solid Walnut', 'weight' => '2.4', 'sc' => $tech_sc ? $tech_sc->term_id : 0, 'desc' => 'Balanced desktop bookshelf speaker with acoustic waveguide and Bluetooth 5.3 + USB-C audio input.'],
    ['sku' => 'AURA-LMP-001', 'name' => '[Demo] Linear Architectural Desk Lamp', 'cat' => 'minimalist-lighting', 'price' => 5499, 'sale' => 4699, 'stock' => 30, 'featured' => true, 'sales' => 51, 'shape' => 'lamp', 'color' => 'Matte Black', 'mat' => 'Anodized Aluminum', 'weight' => '1.35', 'sc' => 0, 'desc' => 'CRI 97+ flicker-free LED task lamp with stepless dimming and 2700K–5000K color temperature control.'],
    ['sku' => 'AURA-LMP-002', 'name' => '[Demo] Halo Monitor Light Bar', 'cat' => 'minimalist-lighting', 'price' => 3499, 'sale' => null, 'stock' => 38, 'featured' => false, 'sales' => 33, 'shape' => 'lamp', 'color' => 'Warm Silver', 'mat' => 'Anodized Aluminum', 'weight' => '0.55', 'sc' => 0, 'desc' => 'Asymmetric optical light bar that illuminates your desk cleanly without casting glare onto your display.'],
    ['sku' => 'AURA-LMP-003', 'name' => '[Demo] Alabaster Ambient Table Lantern', 'cat' => 'minimalist-lighting', 'price' => 4299, 'sale' => 3799, 'stock' => 18, 'featured' => false, 'sales' => 16, 'shape' => 'lamp', 'color' => 'Sand Stone', 'mat' => 'Stoneware Ceramic', 'weight' => '1.1', 'sc' => 0, 'desc' => 'Cordless rechargeable warm-glow table lamp with soft diffuser and brass touch dimmer.'],
    ['sku' => 'AURA-DSK-001', 'name' => '[Demo] Walnut Dual-Monitor Desk Shelf', 'cat' => 'desk-ergonomics', 'price' => 6999, 'sale' => 5999, 'stock' => 14, 'featured' => true, 'sales' => 37, 'shape' => 'box', 'color' => 'Matte Black', 'mat' => 'Solid Walnut', 'weight' => '3.8', 'sc' => $heavy_sc ? $heavy_sc->term_id : 0, 'desc' => 'Ergonomic solid walnut riser elevating monitors to eye level with hidden under-shelf tray storage.'],
    ['sku' => 'AURA-DSK-002', 'name' => '[Demo] Tactile Low-Profile Mechanical Keyboard', 'cat' => 'desk-ergonomics', 'price' => 7999, 'sale' => null, 'stock' => 22, 'featured' => false, 'sales' => 29, 'shape' => 'box', 'color' => 'Warm Silver', 'mat' => 'Anodized Aluminum', 'weight' => '0.82', 'sc' => $tech_sc ? $tech_sc->term_id : 0, 'desc' => 'Hot-swappable tri-mode wireless mechanical keyboard with PBT keycaps and quiet tactile switches.'],
    ['sku' => 'AURA-DSK-003', 'name' => '[Demo] Precision Ergonomic Desk Tray', 'cat' => 'desk-ergonomics', 'price' => 1899, 'sale' => 1499, 'stock' => 45, 'featured' => false, 'sales' => 24, 'shape' => 'box', 'color' => 'Sand Stone', 'mat' => 'Solid Walnut', 'weight' => '0.45', 'sc' => 0, 'desc' => 'Milled catch-all organizer tray for pens, earbuds, SSDs, and daily desk tools.'],
    ['sku' => 'AURA-HOM-001', 'name' => '[Demo] Hand-Glazed Stoneware Pour-Over Carafe', 'cat' => 'artisan-homeware', 'price' => 2499, 'sale' => 2099, 'stock' => 27, 'featured' => false, 'sales' => 31, 'shape' => 'ceramic', 'color' => 'Sand Stone', 'mat' => 'Stoneware Ceramic', 'weight' => '0.78', 'sc' => 0, 'desc' => 'Wheel-thrown 600ml stoneware coffee dripper and server with matte mineral glaze.'],
    ['sku' => 'AURA-HOM-002', 'name' => '[Demo] Matte Ceramic Studio Mug Set (Pair)', 'cat' => 'artisan-homeware', 'price' => 1499, 'sale' => null, 'stock' => 50, 'featured' => false, 'sales' => 44, 'shape' => 'ceramic', 'color' => 'Sand Stone', 'mat' => 'Stoneware Ceramic', 'weight' => '0.62', 'sc' => 0, 'desc' => 'Set of two 300ml heat-retaining stoneware mugs crafted for morning espresso or pour-over coffee.'],
    ['sku' => 'AURA-HOM-003', 'name' => '[Demo] Insulated Double-Wall Carafe Flask', 'cat' => 'artisan-homeware', 'price' => 2199, 'sale' => 1799, 'stock' => 32, 'featured' => false, 'sales' => 21, 'shape' => 'ceramic', 'color' => 'Matte Black', 'mat' => 'Anodized Aluminum', 'weight' => '0.54', 'sc' => 0, 'desc' => '1-liter vacuum-insulated thermal carafe keeping beverages hot for 12 hours or chilled for 24 hours.'],
    ['sku' => 'AURA-CRY-001', 'name' => '[Demo] Structured Tech Organizer Pouch', 'cat' => 'everyday-carry', 'price' => 1999, 'sale' => null, 'stock' => 40, 'featured' => false, 'sales' => 27, 'shape' => 'carry', 'color' => 'Deep Cobalt', 'mat' => 'Vegan Leather', 'weight' => '0.28', 'sc' => 0, 'desc' => 'Water-resistant accordion organizer for GaN chargers, cables, power banks, and travel adapters.'],
    ['sku' => 'AURA-CRY-002', 'name' => '[Demo] Minimalist 14-inch Laptop Sleeve', 'cat' => 'everyday-carry', 'price' => 2799, 'sale' => 2399, 'stock' => 26, 'featured' => false, 'sales' => 22, 'shape' => 'carry', 'color' => 'Matte Black', 'mat' => 'Vegan Leather', 'weight' => '0.35', 'sc' => 0, 'desc' => 'Microfiber-lined protective sleeve with magnetic closure and slim document pocket.'],
];

$created_ids = [];
foreach ($simple_specs as $sp) {
    $existing_id = wc_get_product_id_by_sku($sp['sku']);
    if ($existing_id) {
        $created_ids[$sp['sku']] = $existing_id;
        continue;
    }
    $product = new WC_Product_Simple();
    $product->set_name($sp['name']);
    $product->set_status('publish');
    $product->set_sku($sp['sku']);
    $product->set_regular_price((string) $sp['price']);
    if ($sp['sale']) {
        $product->set_sale_price((string) $sp['sale']);
    }
    $product->set_manage_stock(true);
    $product->set_stock_quantity($sp['stock']);
    $product->set_stock_status('instock');
    $product->set_featured($sp['featured']);
    $product->set_weight($sp['weight']);
    $product->set_short_description($sp['desc']);
    $product->set_description($sp['desc'] . ' Backed by Aura & Co. 1-year studio warranty, GST invoicing, and 7-day easy pan-India returns.');
    $product->set_category_ids([$cat_ids[$sp['cat']]]);
    if (!empty($sp['sc'])) {
        $product->set_shipping_class_id($sp['sc']);
    }
    $main_img = aura_seed_image(strtolower($sp['sku']) . '-main', $sp['name'], 'INR ' . number_format($sp['sale'] ?: $sp['price']), '#1D4ED8', $sp['shape']);
    $gal_img  = aura_seed_image(strtolower($sp['sku']) . '-detail', $sp['name'] . ' — Detail', $sp['mat'] . ' · ' . $sp['color'], '#171717', $sp['shape']);
    $product->set_image_id($main_img);
    $product->set_gallery_image_ids([$gal_img]);
    $pid = $product->save();
    update_post_meta($pid, 'total_sales', $sp['sales']);
    aura_set_product_attributes($pid, [
        'pa_color'    => [$sp['color']],
        'pa_material' => [$sp['mat']],
    ], false);
    wp_set_object_terms($pid, ['studio', 'minimalist', 'demo'], 'product_tag');
    $created_ids[$sp['sku']] = $pid;
}

// 4. Variable Products (4 products with real variations!)
$variable_specs = [
    [
        'sku' => 'AURA-VAR-001',
        'name' => '[Demo] Merino Wool & Leather Desk Mat',
        'cat' => 'desk-ergonomics',
        'shape' => 'box',
        'desc' => 'Premium acoustic desk mat crafted from merino felt and vegan leather backing.',
        'attrs' => ['pa_color' => ['Matte Black', 'Sand Stone'], 'pa_size' => ['Compact', 'Studio Large']],
        'variations' => [
            ['color' => 'Matte Black', 'size' => 'Compact', 'price' => 2299, 'sale' => 1999, 'stock' => 18],
            ['color' => 'Matte Black', 'size' => 'Studio Large', 'price' => 2999, 'sale' => 2599, 'stock' => 14],
            ['color' => 'Sand Stone',  'size' => 'Compact', 'price' => 2299, 'sale' => null, 'stock' => 12],
            ['color' => 'Sand Stone',  'size' => 'Studio Large', 'price' => 2999, 'sale' => null, 'stock' => 10],
        ],
    ],
    [
        'sku' => 'AURA-VAR-002',
        'name' => '[Demo] Precision Aluminum Laptop Stand',
        'cat' => 'desk-ergonomics',
        'shape' => 'box',
        'desc' => 'Machined anodized aluminum laptop riser with silicone grip pads and cable pass-through.',
        'attrs' => ['pa_color' => ['Warm Silver', 'Matte Black']],
        'variations' => [
            ['color' => 'Warm Silver', 'price' => 3299, 'sale' => 2899, 'stock' => 20],
            ['color' => 'Matte Black', 'price' => 3499, 'sale' => null, 'stock' => 16],
        ],
    ],
    [
        'sku' => 'AURA-VAR-003',
        'name' => '[Demo] Everyday Commuter Sling Bag',
        'cat' => 'everyday-carry',
        'shape' => 'carry',
        'desc' => 'Weatherproof 6L–9L modular crossbody sling with Fidlock magnetic buckle.',
        'attrs' => ['pa_color' => ['Matte Black', 'Deep Cobalt'], 'pa_size' => ['Compact', 'Standard']],
        'variations' => [
            ['color' => 'Matte Black', 'size' => 'Compact', 'price' => 3999, 'sale' => null, 'stock' => 15],
            ['color' => 'Matte Black', 'size' => 'Standard', 'price' => 4599, 'sale' => 4199, 'stock' => 12],
            ['color' => 'Deep Cobalt', 'size' => 'Compact', 'price' => 3999, 'sale' => null, 'stock' => 9],
            ['color' => 'Deep Cobalt', 'size' => 'Standard', 'price' => 4599, 'sale' => null, 'stock' => 8],
        ],
    ],
    [
        'sku' => 'AURA-VAR-004',
        'name' => '[Demo] Braided USB-C Acoustic Interconnect Cable',
        'cat' => 'workspace-audio',
        'shape' => 'audio',
        'desc' => 'Shielded OFC braided USB-C cable engineered for zero-hum desktop audio setups.',
        'attrs' => ['pa_color' => ['Matte Black', 'Warm Silver'], 'pa_size' => ['Compact', 'Studio Large']],
        'variations' => [
            ['color' => 'Matte Black', 'size' => 'Compact', 'price' => 899, 'sale' => null, 'stock' => 40],
            ['color' => 'Matte Black', 'size' => 'Studio Large', 'price' => 1299, 'sale' => 1099, 'stock' => 25],
            ['color' => 'Warm Silver', 'size' => 'Compact', 'price' => 899, 'sale' => null, 'stock' => 30],
        ],
    ],
];

foreach ($variable_specs as $vs) {
    $existing_id = wc_get_product_id_by_sku($vs['sku']);
    if ($existing_id) {
        $created_ids[$vs['sku']] = $existing_id;
        continue;
    }
    $vp = new WC_Product_Variable();
    $vp->set_name($vs['name']);
    $vp->set_status('publish');
    $vp->set_sku($vs['sku']);
    $vp->set_short_description($vs['desc']);
    $vp->set_description($vs['desc'] . ' Choose your preferred finish and size below.');
    $vp->set_category_ids([$cat_ids[$vs['cat']]]);
    $vp->set_featured(true);
    $img_id = aura_seed_image(strtolower($vs['sku']), $vs['name'], 'Multiple Variants Available', '#1D4ED8', $vs['shape']);
    $vp->set_image_id($img_id);
    $vid_parent = $vp->save();
    aura_set_product_attributes($vid_parent, $vs['attrs'], true);

    foreach ($vs['variations'] as $idx => $var) {
        $variation = new WC_Product_Variation();
        $variation->set_parent_id($vid_parent);
        $variation->set_sku($vs['sku'] . '-V' . ($idx + 1));
        $variation->set_regular_price((string) $var['price']);
        if (!empty($var['sale'])) {
            $variation->set_sale_price((string) $var['sale']);
        }
        $variation->set_manage_stock(true);
        $variation->set_stock_quantity($var['stock']);
        $variation->set_stock_status('instock');

        $v_attrs = [];
        if (!empty($var['color'])) {
            $t = get_term_by('name', $var['color'], 'pa_color');
            $v_attrs['pa_color'] = $t ? $t->slug : sanitize_title($var['color']);
        }
        if (!empty($var['size'])) {
            $t = get_term_by('name', $var['size'], 'pa_size');
            $v_attrs['pa_size'] = $t ? $t->slug : sanitize_title($var['size']);
        }
        $variation->set_attributes($v_attrs);
        $variation->save();
    }
    WC_Product_Variable::sync($vid_parent);
    $created_ids[$vs['sku']] = $vid_parent;
}

// 5. Grouped Product (1 product)
if (!wc_get_product_id_by_sku('AURA-GRP-001')) {
    $gp = new WC_Product_Grouped();
    $gp->set_name('[Demo] Complete Studio Desk Starter Bundle');
    $gp->set_status('publish');
    $gp->set_sku('AURA-GRP-001');
    $gp->set_short_description('Bundle our Linear Desk Lamp, Monitor Light Bar, and Matte Ceramic Mug Set together.');
    $gp->set_description('Build a cohesive calm workspace by selecting individual pieces from our flagship studio collection.');
    $gp->set_category_ids([$cat_ids['desk-ergonomics'], $cat_ids['minimalist-lighting']]);
    $gp->set_children(array_filter([
        $created_ids['AURA-LMP-001'] ?? 0,
        $created_ids['AURA-LMP-002'] ?? 0,
        $created_ids['AURA-HOM-002'] ?? 0,
    ]));
    $gp->set_image_id(aura_seed_image('aura-grp-001', 'Studio Desk Starter Bundle', 'Grouped Curated Set', '#1E40AF', 'box'));
    $created_ids['AURA-GRP-001'] = $gp->save();
}

// 6. Virtual Product (1 product)
if (!wc_get_product_id_by_sku('AURA-VRT-001')) {
    $virt = new WC_Product_Simple();
    $virt->set_name('[Demo] 1-on-1 Ergonomic Desk & Lighting Consultation');
    $virt->set_status('publish');
    $virt->set_sku('AURA-VRT-001');
    $virt->set_virtual(true);
    $virt->set_regular_price('1499');
    $virt->set_sale_price('999');
    $virt->set_short_description('45-minute live video consultation with an Aura & Co. industrial designer for your home studio.');
    $virt->set_description('Virtual session with zero shipping charges. Includes custom lighting and ergonomic layout plan.');
    $virt->set_category_ids([$cat_ids['digital-guides']]);
    $virt->set_image_id(aura_seed_image('aura-vrt-001', '1-on-1 Desk Consultation', 'Virtual Studio Session', '#1D4ED8', 'digital'));
    $created_ids['AURA-VRT-001'] = $virt->save();
}

// 7. Downloadable Products (2 products)
$dl_specs = [
    ['sku' => 'AURA-DIG-001', 'name' => '[Demo] Minimalist Workspace Blueprint & Notion Kit', 'price' => 799, 'sale' => 499, 'file' => $guide_file, 'fname' => 'Aura Workspace Blueprint.txt'],
    ['sku' => 'AURA-DIG-002', 'name' => '[Demo] Studio Acoustic Calibration & Room EQ Pack', 'price' => 599, 'sale' => null, 'file' => $audio_file, 'fname' => 'Acoustic Calibration Notes.txt'],
];
foreach ($dl_specs as $ds) {
    if (wc_get_product_id_by_sku($ds['sku'])) {
        continue;
    }
    $dp = new WC_Product_Simple();
    $dp->set_name($ds['name']);
    $dp->set_status('publish');
    $dp->set_sku($ds['sku']);
    $dp->set_virtual(true);
    $dp->set_downloadable(true);
    $dp->set_regular_price((string) $ds['price']);
    if ($ds['sale']) {
        $dp->set_sale_price((string) $ds['sale']);
    }
    $dp->set_short_description('Instant digital download delivered immediately upon checkout completion.');
    $dp->set_description('Downloadable studio resource kit with unlimited access from My Account → Downloads.');
    $dp->set_category_ids([$cat_ids['digital-guides']]);
    $dl_obj = new WC_Product_Download();
    $dl_obj->set_id(wp_generate_uuid4());
    $dl_obj->set_name($ds['fname']);
    $dl_obj->set_file(str_replace(ABSPATH, home_url('/'), $ds['file']));
    $dp->set_downloads([$dl_obj]);
    $dp->set_download_limit(5);
    $dp->set_download_expiry(365);
    $dp->set_image_id(aura_seed_image(strtolower($ds['sku']), $ds['name'], 'Instant Digital Download', '#1D4ED8', 'digital'));
    $created_ids[$ds['sku']] = $dp->save();
}

// Link Upsells & Cross-sells on flagship product
if (!empty($created_ids['AURA-AUD-001'])) {
    $flagship = wc_get_product($created_ids['AURA-AUD-001']);
    $flagship->set_upsell_ids(array_filter([$created_ids['AURA-AUD-002'] ?? 0, $created_ids['AURA-AUD-003'] ?? 0]));
    $flagship->set_cross_sell_ids(array_filter([$created_ids['AURA-VAR-004'] ?? 0, $created_ids['AURA-CRY-001'] ?? 0]));
    $flagship->save();
}

// 8. Ensure Cart & Checkout use Classic Shortcodes so all Indian gateways & custom rails render natively
foreach (['cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]', 'myaccount' => '[woocommerce_my_account]'] as $key => $sc) {
    $pid = wc_get_page_id($key);
    if ($pid > 0) {
        wp_update_post(['ID' => $pid, 'post_content' => $sc]);
    }
}

// 9. Create all remaining required pages
function aura_ensure_page($slug, $title, $content) {
    $existing = get_page_by_path($slug);
    if ($existing) {
        wp_update_post(['ID' => $existing->ID, 'post_title' => $title, 'post_content' => $content, 'post_status' => 'publish']);
        return $existing->ID;
    }
    return wp_insert_post([
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_content' => $content,
    ]);
}

$home_id = aura_ensure_page('home', 'Home', '');
update_option('show_on_front', 'page');
update_option('page_on_front', $home_id);

aura_ensure_page('wishlist', 'Wishlist', '[aura_wishlist]');
aura_ensure_page('compare', 'Compare Products', '[aura_compare]');
aura_ensure_page('track-order', 'Track Your Order', '<p>Enter your Order ID and the Billing Email used during checkout to view real-time dispatch and delivery status.</p>[woocommerce_order_tracking]');

aura_ensure_page('about-us', 'About Us', '
<h2>Crafted for Focused Living</h2>
<p>Founded in Bengaluru, <strong>Aura &amp; Co.</strong> designs minimal, durable everyday objects across acoustic audio, architectural lighting, desk ergonomics, and artisan stoneware.</p>
<h3>Our Philosophy</h3>
<p>Every piece in our studio catalog is evaluated for tactile longevity, repairability, and quiet visual clarity—free from disposable plastic clutter.</p>
<h3>Pan-India Fulfillment &amp; Support</h3>
<p>Orders ship directly from our Indiranagar fulfillment hub with protective plastic-free packaging, GST-compliant invoicing, and responsive customer support.</p>
');

aura_ensure_page('contact-us', 'Contact Us', '
<p>Have a question about product specifications, bulk studio orders, GST invoicing, or an existing shipment? Reach our Bengaluru team below.</p>
<p><strong>Studio Address:</strong> 428, 100 Feet Road, Indiranagar, Bengaluru, KA 560038<br>
<strong>Support Email:</strong> orders@auracostore.test<br>
<strong>Hours:</strong> Monday – Saturday, 10:00 AM to 7:00 PM IST</p>
[aura_contact_form]
');

aura_ensure_page('faq', 'Frequently Asked Questions', '<p>Quick answers about payments, GST invoicing, pan-India delivery timelines, and returns.</p>[aura_faq]');

$privacy_id = aura_ensure_page('privacy-policy', 'Privacy Policy', '
<h2>Information We Collect</h2>
<p>Aura &amp; Co. collects only the personal information necessary to process your orders, calculate shipping and GST taxes, provide account access, and deliver transactional updates.</p>
<h2>Payment Security</h2>
<p>Payments are processed through PCI-DSS compliant gateways (Razorpay / UPI / Sandbox Test Mode). We never store raw card numbers or CVV codes on our servers.</p>
<h2>Your Rights</h2>
<p>You may request access, correction, or deletion of your account data anytime by contacting orders@auracostore.test.</p>
');
update_option('wp_page_for_privacy_policy', $privacy_id);

$terms_id = aura_ensure_page('terms-and-conditions', 'Terms and Conditions', '
<h2>Use of Storefront</h2>
<p>By placing an order on Aura &amp; Co., you confirm that the billing and shipping details provided are accurate and complete.</p>
<h2>Pricing &amp; GST</h2>
<p>All product prices are listed in Indian Rupees (INR / ₹). Applicable GST (5%, 12%, or 18% depending on product category) and shipping charges are displayed clearly at checkout prior to payment.</p>
<h2>Warranty</h2>
<p>Hardware and lighting products include a 1-year studio manufacturing warranty from the date of delivery.</p>
');
update_option('woocommerce_terms_page_id', $terms_id);

aura_ensure_page('shipping-policy', 'Shipping Policy', '
<h2>Dispatch &amp; Delivery Timelines</h2>
<p>In-stock orders placed before 2:00 PM IST are dispatched the same business day from Bengaluru.</p>
<ul>
<li><strong>Metro Cities (Bengaluru, Mumbai, Delhi NCR, Chennai, Hyderabad, Kolkata):</strong> 2–4 business days. Flat rate ₹79 (Free over ₹1,999).</li>
<li><strong>Rest of India:</strong> 4–7 business days. Flat rate ₹129 (Free over ₹2,499).</li>
<li><strong>Flagship Store Pickup:</strong> Ready within 4 hours at Indiranagar, Bengaluru (₹0).</li>
</ul>
');

aura_ensure_page('return-and-refund-policy', 'Return and Refund Policy', '
<h2>7-Day Easy Returns</h2>
<p>Unused items in original packaging with all accessories and tags intact may be returned within 7 days of delivery.</p>
<h2>Refund Processing</h2>
<p>Once the returned item passes quality inspection, refunds are initiated within 48 hours to your original UPI, Card, or Bank account (5–7 business days to reflect). COD refunds are issued via bank transfer/UPI.</p>
');

// 10. Create Navigation Menus
function aura_create_menu($name, $location, array $items) {
    $menu = wp_get_nav_menu_object($name);
    if ($menu) {
        wp_delete_nav_menu($menu->term_id);
    }
    $menu_id = wp_create_nav_menu($name);
    foreach ($items as $item) {
        $parent_id = wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title'  => $item['title'],
            'menu-item-url'    => $item['url'],
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom',
        ]);
        if (!empty($item['children']) && !is_wp_error($parent_id)) {
            foreach ($item['children'] as $child) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title'     => $child['title'],
                    'menu-item-url'       => $child['url'],
                    'menu-item-parent-id' => $parent_id,
                    'menu-item-status'    => 'publish',
                    'menu-item-type'      => 'custom',
                ]);
            }
        }
    }
    $locs = get_theme_mod('nav_menu_locations', []);
    $locs[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locs);
}

$shop_url = wc_get_page_permalink('shop');
$cat_children = [];
foreach ($categories_def as $slug => $c) {
    $term = get_term_by('slug', $slug, 'product_cat');
    if ($term) {
        $cat_children[] = ['title' => $c['name'], 'url' => get_term_link($term)];
    }
}

aura_create_menu('Primary Navigation', 'primary', [
    ['title' => 'Home', 'url' => home_url('/')],
    ['title' => 'Shop', 'url' => $shop_url],
    ['title' => 'Categories', 'url' => $shop_url, 'children' => $cat_children],
    ['title' => 'Offers', 'url' => add_query_arg('on_sale', '1', $shop_url)],
    ['title' => 'Compare', 'url' => home_url('/compare/')],
    ['title' => 'About', 'url' => home_url('/about-us/')],
    ['title' => 'Contact', 'url' => home_url('/contact-us/')],
]);

aura_create_menu('Footer Shop', 'footer_shop', [
    ['title' => 'All Products', 'url' => $shop_url],
    ['title' => 'New Arrivals', 'url' => add_query_arg('orderby', 'date', $shop_url)],
    ['title' => 'Special Offers', 'url' => add_query_arg('on_sale', '1', $shop_url)],
    ['title' => 'Wishlist', 'url' => home_url('/wishlist/')],
    ['title' => 'Compare Products', 'url' => home_url('/compare/')],
]);

aura_create_menu('Footer Support', 'footer_support', [
    ['title' => 'My Account', 'url' => wc_get_page_permalink('myaccount')],
    ['title' => 'Track Order', 'url' => home_url('/track-order/')],
    ['title' => 'FAQ', 'url' => home_url('/faq/')],
    ['title' => 'About Us', 'url' => home_url('/about-us/')],
    ['title' => 'Contact Us', 'url' => home_url('/contact-us/')],
]);

aura_create_menu('Footer Legal', 'footer_legal', [
    ['title' => 'Shipping Policy', 'url' => home_url('/shipping-policy/')],
    ['title' => 'Return & Refund Policy', 'url' => home_url('/return-and-refund-policy/')],
    ['title' => 'Privacy Policy', 'url' => home_url('/privacy-policy/')],
    ['title' => 'Terms & Conditions', 'url' => home_url('/terms-and-conditions/')],
]);

// 11. Create Coupons (Percentage, Fixed Cart, Fixed Product, Free Shipping)
$coupons = [
    ['code' => 'WELCOME15', 'type' => 'percent', 'amount' => '15', 'min' => '999', 'ind' => false, 'free_ship' => false, 'cats' => [], 'desc' => '15% off first order above ₹999'],
    ['code' => 'FLAT500',   'type' => 'fixed_cart', 'amount' => '500', 'min' => '2999', 'ind' => true, 'free_ship' => false, 'cats' => [], 'desc' => '₹500 off orders above ₹2,999 (individual use)'],
    ['code' => 'AUDIO300',  'type' => 'fixed_product', 'amount' => '300', 'min' => '0', 'ind' => false, 'free_ship' => false, 'cats' => [$cat_ids['workspace-audio']], 'desc' => '₹300 off Workspace Audio items'],
    ['code' => 'FREESHIP',  'type' => 'fixed_cart', 'amount' => '0', 'min' => '499', 'ind' => false, 'free_ship' => true, 'cats' => [], 'desc' => 'Complimentary Pan-India shipping'],
];
foreach ($coupons as $cp) {
    if (wc_get_coupon_id_by_code($cp['code'])) {
        continue;
    }
    $coupon = new WC_Coupon();
    $coupon->set_code($cp['code']);
    $coupon->set_discount_type($cp['type']);
    $coupon->set_amount($cp['amount']);
    $coupon->set_minimum_amount($cp['min']);
    $coupon->set_individual_use($cp['ind']);
    $coupon->set_free_shipping($cp['free_ship']);
    if (!empty($cp['cats'])) {
        $coupon->set_product_categories($cp['cats']);
    }
    $coupon->set_description($cp['desc']);
    $coupon->set_date_expires(strtotime('+180 days'));
    $coupon->set_usage_limit_per_user(5);
    $coupon->save();
}

// 12. Create Demo Customers
$customers_def = [
    ['username' => 'demo_customer', 'email' => 'customer@auracostore.test', 'pass' => 'DemoCustomer#2026!', 'first' => 'Aarav', 'last' => 'Sharma', 'city' => 'Bengaluru', 'state' => 'KA', 'pin' => '560038', 'phone' => '9876543210'],
    ['username' => 'priya_menon',   'email' => 'priya.menon@auracostore.test', 'pass' => 'DemoCustomer#2026!', 'first' => 'Priya', 'last' => 'Menon',  'city' => 'Mumbai',    'state' => 'MH', 'pin' => '400001', 'phone' => '9820123456'],
    ['username' => 'vikram_joshi',  'email' => 'vikram.joshi@auracostore.test', 'pass' => 'DemoCustomer#2026!', 'first' => 'Vikram', 'last' => 'Joshi', 'city' => 'New Delhi', 'state' => 'DL', 'pin' => '110001', 'phone' => '9811223344'],
];
$customer_ids = [];
foreach ($customers_def as $cd) {
    $u = get_user_by('email', $cd['email']);
    if (!$u) {
        $uid = wc_create_new_customer($cd['email'], $cd['username'], $cd['pass']);
        if (!is_wp_error($uid)) {
            wp_update_user(['ID' => $uid, 'first_name' => $cd['first'], 'last_name' => $cd['last'], 'display_name' => $cd['first'] . ' ' . $cd['last']]);
            foreach (['billing', 'shipping'] as $prefix) {
                update_user_meta($uid, "{$prefix}_first_name", $cd['first']);
                update_user_meta($uid, "{$prefix}_last_name", $cd['last']);
                update_user_meta($uid, "{$prefix}_address_1", '24 Studio Enclave, MG Road');
                update_user_meta($uid, "{$prefix}_city", $cd['city']);
                update_user_meta($uid, "{$prefix}_state", $cd['state']);
                update_user_meta($uid, "{$prefix}_postcode", $cd['pin']);
                update_user_meta($uid, "{$prefix}_country", 'IN');
            }
            update_user_meta($uid, 'billing_email', $cd['email']);
            update_user_meta($uid, 'billing_phone', $cd['phone']);
            $customer_ids[] = $uid;
        }
    } else {
        $customer_ids[] = $u->ID;
    }
}

// 13. Create Sample Orders (only if fewer than 3 orders exist)
$existing_orders = wc_get_orders(['limit' => 5]);
if (count($existing_orders) < 3 && !empty($customer_ids)) {
    $order_specs = [
        ['cid' => $customer_ids[0], 'sku' => 'AURA-AUD-001', 'status' => 'completed', 'method' => 'aura_sandbox', 'title' => 'UPI / Cards / Netbanking (Sandbox Test Mode)'],
        ['cid' => $customer_ids[0], 'sku' => 'AURA-LMP-001', 'status' => 'processing', 'method' => 'cod', 'title' => 'Cash on Delivery (COD)'],
        ['cid' => $customer_ids[1] ?? $customer_ids[0], 'sku' => 'AURA-DSK-001', 'status' => 'completed', 'method' => 'aura_sandbox', 'title' => 'UPI / Cards / Netbanking (Sandbox Test Mode)'],
    ];
    foreach ($order_specs as $os) {
        $pid = $created_ids[$os['sku']] ?? 0;
        $prod = $pid ? wc_get_product($pid) : null;
        if (!$prod) {
            continue;
        }
        $order = wc_create_order(['customer_id' => $os['cid']]);
        $order->add_product($prod, 1);
        $u = get_userdata($os['cid']);
        $order->set_address([
            'first_name' => $u->first_name,
            'last_name'  => $u->last_name,
            'email'      => $u->user_email,
            'phone'      => get_user_meta($os['cid'], 'billing_phone', true),
            'address_1'  => get_user_meta($os['cid'], 'billing_address_1', true),
            'city'       => get_user_meta($os['cid'], 'billing_city', true),
            'state'      => get_user_meta($os['cid'], 'billing_state', true),
            'postcode'   => get_user_meta($os['cid'], 'billing_postcode', true),
            'country'    => 'IN',
        ], 'billing');
        $order->set_address($order->get_address('billing'), 'shipping');
        $order->set_payment_method($os['method']);
        $order->set_payment_method_title($os['title']);
        $order->calculate_totals();
        $order->set_status($os['status'], 'Seeded demo order for verification.');
        $order->save();
    }
}

// 14. Seed Product Reviews
$review_texts = [
    ['sku' => 'AURA-AUD-001', 'author' => 'Rohan K.', 'rating' => 5, 'body' => 'Remarkably clear soundstage and comfortable ear cushions for 8-hour workdays.'],
    ['sku' => 'AURA-AUD-001', 'author' => 'Ananya S.', 'rating' => 5, 'body' => 'Noise cancellation handles city traffic effortlessly. Fast delivery to Bengaluru.'],
    ['sku' => 'AURA-LMP-001', 'author' => 'Karthik R.', 'rating' => 5, 'body' => 'Zero glare, heavy solid base, and crisp warm-to-cool dimming dial.'],
    ['sku' => 'AURA-DSK-001', 'author' => 'Meera N.', 'rating' => 4, 'body' => 'Beautiful walnut finish. Fits my 27-inch monitor and MacBook cleanly.'],
    ['sku' => 'AURA-HOM-001', 'author' => 'Siddharth V.', 'rating' => 5, 'body' => 'Holds heat wonderfully and looks sculptural on our kitchen counter.'],
    ['sku' => 'AURA-VAR-001', 'author' => 'Neha P.', 'rating' => 5, 'body' => 'The Studio Large Matte Black desk mat sits completely flat out of the box.'],
];
foreach ($review_texts as $rv) {
    $pid = $created_ids[$rv['sku']] ?? 0;
    if (!$pid) {
        continue;
    }
    $existing_comments = get_comments(['post_id' => $pid, 'author__in' => [], 'search' => $rv['body']]);
    if (!empty($existing_comments)) {
        continue;
    }
    $cid = wp_insert_comment([
        'comment_post_ID'      => $pid,
        'comment_author'       => $rv['author'],
        'comment_author_email' => sanitize_title($rv['author']) . '@auracostore.test',
        'comment_content'      => $rv['body'],
        'comment_type'         => 'review',
        'comment_approved'     => 1,
    ]);
    if ($cid) {
        update_comment_meta($cid, 'rating', $rv['rating']);
    }
}

flush_rewrite_rules();
echo "Seed completed successfully. Total products seeded: " . count(wc_get_products(['limit' => -1])) . "\n";
