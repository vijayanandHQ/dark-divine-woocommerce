<?php
/**
 * Idempotent Dark Divine Chocolate & Cheesecake Seeder.
 * Can be invoked locally via CLI (`scripts/seed-dark-divine.php`) or live once via theme init.
 */

defined('ABSPATH') || exit;

function dd_import_theme_photo($filename, $title = '') {
    $existing = get_posts([
        'post_type'   => 'attachment',
        'meta_key'    => '_dd_photo_key',
        'meta_value'  => $filename,
        'numberposts' => 1,
    ]);
    if (!empty($existing)) {
        return (int) $existing[0]->ID;
    }

    $src = get_template_directory() . '/assets/images/darkdivine/' . $filename;
    if (!file_exists($src)) {
        $src = ABSPATH . '../assets/darkdivine/' . $filename;
    }
    if (!file_exists($src)) {
        return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $upload_dir = wp_upload_dir();
    $dir = trailingslashit($upload_dir['path']);
    wp_mkdir_p($dir);
    $dest = $dir . sanitize_file_name('dd-' . $filename);
    if (!copy($src, $dest)) {
        return 0;
    }

    $filetype = wp_check_filetype(basename($dest), null);
    $attach_id = wp_insert_attachment([
        'guid'           => trailingslashit($upload_dir['url']) . basename($dest),
        'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
        'post_title'     => $title ?: pathinfo($filename, PATHINFO_FILENAME),
        'post_status'    => 'inherit',
    ], $dest);

    if (is_wp_error($attach_id) || !$attach_id) {
        return 0;
    }

    $meta = wp_generate_attachment_metadata($attach_id, $dest);
    if (!empty($meta)) {
        wp_update_attachment_metadata($attach_id, $meta);
    }
    update_post_meta($attach_id, '_dd_photo_key', $filename);
    return (int) $attach_id;
}

function dd_ensure_product_cat($slug, $name, $desc, $thumb_id = 0, $parent_id = 0) {
    $term = get_term_by('slug', $slug, 'product_cat');
    if (!$term) {
        $res = wp_insert_term($name, 'product_cat', [
            'slug'        => $slug,
            'description' => $desc,
            'parent'      => $parent_id,
        ]);
        if (is_wp_error($res)) return 0;
        $tid = (int) $res['term_id'];
    } else {
        $tid = (int) $term->term_id;
        wp_update_term($tid, 'product_cat', ['name' => $name, 'description' => $desc, 'parent' => $parent_id]);
    }
    if ($thumb_id) {
        update_term_meta($tid, 'thumbnail_id', $thumb_id);
    }
    return $tid;
}

function dd_ensure_attribute($slug, $label, array $terms) {
    if (!function_exists('wc_attribute_taxonomy_id_by_name')) return;
    $tax = 'pa_' . $slug;
    if (!taxonomy_exists($tax)) {
        $attr_id = wc_attribute_taxonomy_id_by_name($slug);
        if (!$attr_id) {
            wc_create_attribute([
                'name'         => $label,
                'slug'         => $slug,
                'type'         => 'select',
                'order_by'     => 'menu_order',
                'has_archives' => true,
            ]);
        }
        register_taxonomy($tax, ['product'], ['hierarchical' => false, 'label' => $label, 'query_var' => true, 'rewrite' => true]);
    }
    foreach ($terms as $t) {
        if (!term_exists($t, $tax)) {
            wp_insert_term($t, $tax);
        }
    }
}

function dd_seed_chocolate_store($purge_non_chocolate = true) {
    if (!class_exists('WooCommerce')) {
        return 'WooCommerce inactive';
    }
    if (function_exists('set_time_limit')) {
        @set_time_limit(180);
    }

    // 1. Update core brand options
    update_option('blogname', 'Dark Divine');
    update_option('blogdescription', 'Handcrafted Artisanal Chocolates, Truffles & Creamy Cheesecakes');
    update_option('woocommerce_email_from_name', 'Dark Divine');
    update_option('woocommerce_currency', 'INR');
    update_option('woocommerce_currency_pos', 'left');
    update_option('woocommerce_default_country', 'IN:TN');
    update_option('woocommerce_store_address', '123 Chocolate Lane, Nungambakkam');
    update_option('woocommerce_store_city', 'Chennai');
    update_option('woocommerce_store_postcode', '600001');

    // 2. Purge previous non-chocolate electronics/homeware products
    if ($purge_non_chocolate) {
        $old_prods = get_posts([
            'post_type'      => ['product', 'product_variation'],
            'posts_per_page' => -1,
            'post_status'    => 'any',
        ]);
        foreach ($old_prods as $op) {
            $is_dd = get_post_meta($op->ID, '_dd_sku_seeded', true);
            if (!$is_dd) {
                wp_delete_post($op->ID, true);
            }
        }
        // Clean legacy non-chocolate categories
        $legacy_cats = ['artisan-homeware', 'desk-ergonomics', 'digital-guides', 'everyday-carry', 'minimalist-lighting', 'workspace-audio', 'best-sellers', 'deals'];
        foreach ($legacy_cats as $lc) {
            $t = get_term_by('slug', $lc, 'product_cat');
            if ($t) wp_delete_term($t->term_id, 'product_cat');
        }
    }

    // 3. Import studio photography into Media Library
    $photos = [
        'truffles'     => dd_import_theme_photo('dd-prod-truffles.jpg', 'Dark Chocolate Truffles'),
        'cheesecake'   => dd_import_theme_photo('dd-prod-cheesecake.jpg', 'Classic Cheesecake'),
        'assorted'     => dd_import_theme_photo('dd-prod-assorted-box.jpg', 'Assorted Chocolate Box'),
        'fudge'        => dd_import_theme_photo('dd-prod-fudge-brownie.jpg', 'Belgian Ganache Cheesecake'),
        'dark_bar'     => dd_import_theme_photo('dd-prod-dark-bar.jpg', 'Single-Origin Dark Chocolate Bar'),
        'milk_bar'     => dd_import_theme_photo('dd-prod-milk-bar.jpg', 'Roasted Hazelnut Milk Bar'),
        'white_truf'   => dd_import_theme_photo('dd-prod-white-truffles.jpg', 'White Chocolate Praline Truffles'),
        'praline'      => dd_import_theme_photo('dd-prod-praline-bites.jpg', 'Roasted Almond Praline Bites'),
        'gift_luxury'  => dd_import_theme_photo('dd-prod-gift-luxury.jpg', 'Luxury Chocolate Gift Box'),
        'gift_cake'    => dd_import_theme_photo('dd-prod-gift-cheesecake.jpg', 'Cheesecake & Truffle Gift Box'),
        'jaggery_bar'  => dd_import_theme_photo('dd-prod-jaggery-bar.jpg', 'Palm Jaggery Dark Chocolate Bar'),
        'orange_dark'  => dd_import_theme_photo('dd-prod-orange-dark.jpg', 'Seville Orange Cinnamon Dark Bar'),
        'mango_chilli' => dd_import_theme_photo('dd-prod-mango-chilli.jpg', 'Alphonso Mango Chilli Dark Bar'),
        'hot_choc'     => dd_import_theme_photo('dd-prod-hot-chocolate.jpg', 'Spiced Couverture Hot Chocolate Mix'),
        'blueberry'    => dd_import_theme_photo('dd-prod-blueberry-cheesecake.jpg', 'Blueberry Dark Cheesecake'),
    ];

    // 4. Categories (Mockup 01, 02, 04, 05)
    $cat_choc  = dd_ensure_product_cat('chocolates', 'Chocolates', 'Hand-tempered single-origin bars, ganache truffles & pralines', $photos['truffles']);
    $cat_dark  = dd_ensure_product_cat('dark-chocolates', 'Dark Chocolates', '64% to 85% intense single-origin Indian & Belgian dark bars & truffles', $photos['dark_bar'], $cat_choc);
    $cat_milk  = dd_ensure_product_cat('milk-chocolates', 'Milk Chocolates', 'Silky 55% roasted nut & caramelized milk confections', $photos['milk_bar'], $cat_choc);
    $cat_white = dd_ensure_product_cat('white-chocolates', 'White Chocolates', 'Velvety Madagascar vanilla bean & almond white chocolates', $photos['white_truf'], $cat_choc);
    $cat_cake  = dd_ensure_product_cat('cheesecakes', 'Cheesecakes', '100% eggless velvety baked cheesecakes finished with dark ganache', $photos['cheesecake']);
    $cat_gift  = dd_ensure_product_cat('gift-boxes', 'Gift Boxes', 'Ribbon-wrapped luxury assortments for birthdays, weddings & corporate gifting', $photos['gift_luxury']);
    $cat_spec  = dd_ensure_product_cat('special-treats', 'Special Treats', 'Spiced hot chocolate, praline bites & limited seasonal infusions', $photos['praline']);

    // 5. Attributes
    dd_ensure_attribute('cacao', 'Cacao %', ['35% White', '55% Mylk', '64% Dark', '70% Organic', '73% Single-Origin', '85% Reserve']);
    dd_ensure_attribute('dietary', 'Dietary', ['100% Eggless', 'Refined-Sugar-Free', 'Vegan / Plant-Based', 'Gluten-Free']);
    dd_ensure_attribute('weight', 'Pack Size', ['55g Bar', '150g Pack', '250g Jar', '500g Cake', 'Box of 9', 'Box of 16']);

    $cat_ids = [
        'chocolates'       => $cat_choc,
        'dark-chocolates'  => $cat_dark,
        'milk-chocolates'  => $cat_milk,
        'white-chocolates' => $cat_white,
        'cheesecakes'      => $cat_cake,
        'gift-boxes'       => $cat_gift,
        'special-treats'   => $cat_spec,
    ];

    // 6. Products catalog (20 handcrafted chocolate & cheesecake products)
    $catalog = [
        [
            'slug'     => 'dark-chocolate-truffles',
            'sku'      => 'DD-TRF-001',
            'name'     => 'Dark Chocolate Truffles',
            'reg'      => '849',
            'sale'     => '699',
            'cats'     => ['chocolates', 'dark-chocolates'],
            'img'      => 'truffles',
            'gallery'  => ['assorted', 'dark_bar', 'praline'],
            'featured' => true,
            'sales'    => 94,
            'weight'   => '0.22',
            'cacao'    => '73% Single-Origin',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 9',
            'short'    => 'Rich and velvety 73% dark chocolate truffles, hand-rolled and dusted with raw roasted cocoa powder.',
            'desc'     => "Handcrafted in small batches using single-origin South Indian cacao butter and velvet cream ganache. Each truffle balances deep roasted cocoa bitterness with a melt-in-the-mouth center.\n\nWeight: 220g (9 pieces) · Servings: 9 · Best before 21 days in cool storage (16–20°C). Shipped in insulated melt-free packs across India.",
        ],
        [
            'slug'     => 'classic-cheesecake',
            'sku'      => 'DD-CAK-002',
            'name'     => 'Classic Baked Cheesecake',
            'reg'      => '1399',
            'sale'     => '1199',
            'cats'     => ['cheesecakes'],
            'img'      => 'cheesecake',
            'gallery'  => ['fudge', 'blueberry', 'gift_cake'],
            'featured' => true,
            'sales'    => 82,
            'weight'   => '0.50',
            'cacao'    => '64% Dark',
            'dietary'  => '100% Eggless',
            'pack'     => '500g Cake',
            'short'    => 'Creamy slow-baked vanilla cheesecake on a toasted butter biscuit base, crowned with glossy dark ganache.',
            'desc'     => "100% eggless artisanal New York style baked cheesecake finished with our signature warm chocolate ganache drip and fresh berry garnish. Crafted daily in our Chennai kitchen with zero artificial stabilizers.",
        ],
        [
            'slug'     => 'assorted-chocolate-box',
            'sku'      => 'DD-GFT-003',
            'name'     => 'Assorted Chocolate Box',
            'reg'      => '1799',
            'sale'     => '1499',
            'cats'     => ['gift-boxes', 'chocolates'],
            'img'      => 'assorted',
            'gallery'  => ['gift_luxury', 'truffles', 'praline'],
            'featured' => true,
            'sales'    => 76,
            'weight'   => '0.28',
            'cacao'    => '64% Dark',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 9',
            'short'    => 'Signature brushed-gold keepsake box of 9 artisanal pralines: salted caramel, pistachio, hazelnut croquant & dark ganache.',
            'desc'     => "Curated celebration assortment combining five signature Dark Divine centers inside a rigid ribbon-free presentation chest. Ideal for dinner hosts, birthdays, and festive sharing.",
        ],
        [
            'slug'     => 'belgian-ganache-cheesecake',
            'sku'      => 'DD-CAK-004',
            'name'     => 'Belgian Chocolate Ganache Cheesecake',
            'reg'      => '1599',
            'sale'     => '1399',
            'cats'     => ['cheesecakes'],
            'img'      => 'fudge',
            'gallery'  => ['cheesecake', 'blueberry'],
            'featured' => true,
            'sales'    => 68,
            'weight'   => '0.50',
            'cacao'    => '73% Single-Origin',
            'dietary'  => '100% Eggless',
            'pack'     => '500g Cake',
            'short'    => 'Double-dark baked cheesecake folded with tempered Belgian couverture and topped with velvety fudge glaze.',
            'desc'     => "For true cocoa purists: whipped cream cheese meets 73% dark chocolate couverture over a dark cocoa cookie crust. Delivered chilled with insulated gel-pack protection.",
        ],
        [
            'slug'     => 'single-origin-godavari-dark-bar',
            'sku'      => 'DD-BAR-005',
            'name'     => '73% Single-Origin Godavari Dark Bar',
            'reg'      => '599',
            'sale'     => '499',
            'cats'     => ['chocolates', 'dark-chocolates'],
            'img'      => 'dark_bar',
            'gallery'  => ['jaggery_bar', 'orange_dark'],
            'featured' => true,
            'sales'    => 64,
            'weight'   => '0.06',
            'cacao'    => '73% Single-Origin',
            'dietary'  => 'Vegan / Plant-Based',
            'pack'     => '55g Bar',
            'short'    => 'Tree-to-bar 73% dark chocolate crafted from Godavari cacao beans with bright plum, toasted nut & espresso notes.',
            'desc'     => "Stone-ground for 48 hours for a glassy snap and lingering caramel finish without bitterness. 100% plant-based, palm-oil-free, and non-GMO.",
        ],
        [
            'slug'     => 'roasted-hazelnut-milk-bar',
            'sku'      => 'DD-BAR-006',
            'name'     => '55% Roasted Hazelnut Milk Bar',
            'reg'      => '499',
            'sale'     => '449',
            'cats'     => ['chocolates', 'milk-chocolates'],
            'img'      => 'milk_bar',
            'gallery'  => ['dark_bar', 'praline'],
            'featured' => false,
            'sales'    => 58,
            'weight'   => '0.06',
            'cacao'    => '55% Mylk',
            'dietary'  => 'Gluten-Free',
            'pack'     => '55g Bar',
            'short'    => 'Velvety 55% caramelized milk chocolate generously studded with slow-roasted Piedmont hazelnuts.',
            'desc'     => "Balances comforting toffee richness with crisp roasted nuts. Zero artificial vanilla or vegetable fats.",
        ],
        [
            'slug'     => 'ivory-vanilla-white-truffles',
            'sku'      => 'DD-TRF-007',
            'name'     => 'Ivory Vanilla Bean White Truffles',
            'reg'      => '749',
            'sale'     => '649',
            'cats'     => ['chocolates', 'white-chocolates'],
            'img'      => 'white_truf',
            'gallery'  => ['assorted', 'praline'],
            'featured' => false,
            'sales'    => 45,
            'weight'   => '0.20',
            'cacao'    => '35% White',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 9',
            'short'    => 'Pure cocoa-butter white chocolate shells infused with whole Madagascar vanilla pods and toasted almond shards.',
            'desc'     => "Silky, delicate, and never cloying—made strictly with real deodorized cocoa butter rather than hydrogenated oils.",
        ],
        [
            'slug'     => 'roasted-almond-praline-bites',
            'sku'      => 'DD-SPC-008',
            'name'     => 'Roasted Almond Praline Bites',
            'reg'      => '629',
            'sale'     => '549',
            'cats'     => ['special-treats', 'chocolates'],
            'img'      => 'praline',
            'gallery'  => ['truffles', 'milk_bar'],
            'featured' => true,
            'sales'    => 52,
            'weight'   => '0.15',
            'cacao'    => '64% Dark',
            'dietary'  => '100% Eggless',
            'pack'     => '150g Pack',
            'short'    => 'Caramelized almond and hazelnut rocher clusters enrobed in crunchy feuilletine and 64% dark couverture.',
            'desc'     => "Crisp nutty crunch meets smooth dark chocolate—our top pick for post-dinner snacking and coffee pairing.",
        ],
        [
            'slug'     => 'luxury-gift-box',
            'sku'      => 'DD-GFT-009',
            'name'     => 'Luxury Satin Gold Gift Box',
            'reg'      => '2599',
            'sale'     => '2299',
            'cats'     => ['gift-boxes'],
            'img'      => 'gift_luxury',
            'gallery'  => ['assorted', 'truffles'],
            'featured' => true,
            'sales'    => 71,
            'weight'   => '0.55',
            'cacao'    => '73% Single-Origin',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 16',
            'short'    => 'Hand-tied satin champagne ribbon hamper holding 16 reserve truffles, 2 single-origin bars & complimentary gold message card.',
            'desc'     => "Designed for milestone birthdays, weddings, and executive corporate gifting across India. Includes complimentary personalized calligraphy gift note.",
        ],
        [
            'slug'     => 'cheesecake-gift-box',
            'sku'      => 'DD-GFT-010',
            'name'     => 'Cheesecake & Truffle Gift Box',
            'reg'      => '2199',
            'sale'     => '1899',
            'cats'     => ['gift-boxes', 'cheesecakes'],
            'img'      => 'gift_cake',
            'gallery'  => ['cheesecake', 'gift_luxury'],
            'featured' => true,
            'sales'    => 49,
            'weight'   => '0.65',
            'cacao'    => '64% Dark',
            'dietary'  => '100% Eggless',
            'pack'     => '500g Cake',
            'short'    => 'Our iconic 100% eggless baked cheesecake paired with 6 cocoa-dusted dark truffles inside an insulated keepsake box.',
            'desc'     => "The best of both worlds—delivered chilled with ribbon presentation and celebration card.",
        ],
        [
            'slug'     => 'premium-chocolate-box',
            'sku'      => 'DD-GFT-011',
            'name'     => 'Premium Chocolate Tasting Box',
            'reg'      => '1799',
            'sale'     => '1599',
            'cats'     => ['gift-boxes', 'chocolates'],
            'img'      => 'assorted',
            'gallery'  => ['truffles', 'white_truf'],
            'featured' => false,
            'sales'    => 42,
            'weight'   => '0.40',
            'cacao'    => '73% Single-Origin',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 16',
            'short'    => '16 handcrafted bonbons spanning Dark Ganache, Sea Salt Caramel, Pistachio Marzipan & Espresso Praline.',
            'desc'     => "Carefully tempered for a crisp acoustic shell snap and silky melt.",
        ],
        [
            'slug'     => 'palm-jaggery-cardamom-dark-bar',
            'sku'      => 'DD-BAR-012',
            'name'     => '70% Palm Jaggery & Cardamom Dark Bar',
            'reg'      => '499',
            'sale'     => '429',
            'cats'     => ['chocolates', 'dark-chocolates'],
            'img'      => 'jaggery_bar',
            'gallery'  => ['dark_bar'],
            'featured' => false,
            'sales'    => 44,
            'weight'   => '0.06',
            'cacao'    => '70% Organic',
            'dietary'  => 'Refined-Sugar-Free',
            'pack'     => '55g Bar',
            'short'    => 'Guilt-free Indian single-origin cacao sweetened naturally with unrefined palm jaggery and crushed Idukki green cardamom.',
            'desc'     => "Zero refined white sugar, zero dairy, and rich natural mineral caramel notes from traditional South Indian Karupatti.",
        ],
        [
            'slug'     => 'seville-orange-cinnamon-dark-bar',
            'sku'      => 'DD-BAR-013',
            'name'     => '64% Seville Orange & Cinnamon Bar',
            'reg'      => '549',
            'sale'     => '479',
            'cats'     => ['chocolates', 'dark-chocolates'],
            'img'      => 'orange_dark',
            'gallery'  => ['dark_bar'],
            'featured' => false,
            'sales'    => 37,
            'weight'   => '0.06',
            'cacao'    => '64% Dark',
            'dietary'  => 'Vegan / Plant-Based',
            'pack'     => '55g Bar',
            'short'    => 'Zesty candied orange peel and warm Ceylon cinnamon bark folded into slow-conched 64% dark couverture.',
            'desc'     => "Inspired by winter evening warmth—bright citrus oils elevate deep roasted cocoa notes.",
        ],
        [
            'slug'     => 'alphonso-mango-chilli-dark-bar',
            'sku'      => 'DD-BAR-014',
            'name'     => 'Godavari Alphonso Mango Chilli Bar',
            'reg'      => '549',
            'sale'     => '499',
            'cats'     => ['chocolates', 'dark-chocolates'],
            'img'      => 'mango_chilli',
            'gallery'  => ['orange_dark'],
            'featured' => false,
            'sales'    => 35,
            'weight'   => '0.06',
            'cacao'    => '55% Mylk',
            'dietary'  => 'Gluten-Free',
            'pack'     => '55g Bar',
            'short'    => 'Sun-dried Ratnagiri Alphonso mango bites paired with a gentle Guntur chilli warmth inside silky 55% dark chocolate.',
            'desc'     => "Sweet orchard fruit opening into a lively spiced finish.",
        ],
        [
            'slug'     => 'wild-blueberry-dark-cheesecake',
            'sku'      => 'DD-CAK-015',
            'name'     => 'Wild Blueberry Dark Cheesecake',
            'reg'      => '1499',
            'sale'     => '1299',
            'cats'     => ['cheesecakes'],
            'img'      => 'blueberry',
            'gallery'  => ['cheesecake', 'fudge'],
            'featured' => false,
            'sales'    => 33,
            'weight'   => '0.50',
            'cacao'    => '64% Dark',
            'dietary'  => '100% Eggless',
            'pack'     => '500g Cake',
            'short'    => 'Velvety vanilla cream-cheese swirl marbled with dark chocolate ganache and wild blueberry compote.',
            'desc'     => "Tangy fruit compote balances rich baked cream cheese and crisp dark biscuit base.",
        ],
        [
            'slug'     => 'spiced-couverture-hot-chocolate',
            'sku'      => 'DD-SPC-016',
            'name'     => 'Spiced Couverture Drinking Chocolate',
            'reg'      => '699',
            'sale'     => '599',
            'cats'     => ['special-treats'],
            'img'      => 'hot_choc',
            'gallery'  => ['dark_bar'],
            'featured' => false,
            'sales'    => 48,
            'weight'   => '0.25',
            'cacao'    => '70% Organic',
            'dietary'  => 'Vegan / Plant-Based',
            'pack'     => '250g Jar',
            'short'    => 'Real shaved 70% dark chocolate curls in a reusable glass apothecary jar—melts smoothly in warm dairy or oat milk.',
            'desc'     => "Zero cocoa-powder fillers or cornstarch. Two tablespoons whisked into hot milk delivers café-grade Parisian sipping chocolate.",
        ],
        [
            'slug'     => 'pure-cacao-85-reserve-bar',
            'sku'      => 'DD-BAR-017',
            'name'     => '85% Pure Cacao Reserve Bar',
            'reg'      => '599',
            'sale'     => '529',
            'cats'     => ['chocolates', 'dark-chocolates'],
            'img'      => 'dark_bar',
            'gallery'  => ['jaggery_bar'],
            'featured' => false,
            'sales'    => 29,
            'weight'   => '0.06',
            'cacao'    => '85% Reserve',
            'dietary'  => 'Refined-Sugar-Free',
            'pack'     => '55g Bar',
            'short'    => 'Intense 85% high-flavanol reserve bar with earthy roasted cacao nib crunch and low unrefined coconut blossom nectar.',
            'desc'     => "Crafted for serious dark chocolate lovers who want deep aroma with gentle low-glycemic sweetness.",
        ],
        [
            'slug'     => 'salted-caramel-gianduja-milk-bar',
            'sku'      => 'DD-BAR-018',
            'name'     => 'Salted Caramel Gianduja Milk Bar',
            'reg'      => '529',
            'sale'     => '469',
            'cats'     => ['chocolates', 'milk-chocolates'],
            'img'      => 'milk_bar',
            'gallery'  => ['praline'],
            'featured' => false,
            'sales'    => 41,
            'weight'   => '0.06',
            'cacao'    => '55% Mylk',
            'dietary'  => '100% Eggless',
            'pack'     => '55g Bar',
            'short'    => 'Whipped roasted hazelnut gianduja swirled with sea-salt butterscotch crunch inside 55% milk chocolate.',
            'desc'     => "Rich, creamy, and lightly salted for an irresistible sweet-savory finish.",
        ],
        [
            'slug'     => 'white-berry-almond-bark',
            'sku'      => 'DD-BAR-019',
            'name'     => 'Belgian White Berry & Almond Bark',
            'reg'      => '649',
            'sale'     => '549',
            'cats'     => ['chocolates', 'white-chocolates', 'special-treats'],
            'img'      => 'white_truf',
            'gallery'  => ['praline'],
            'featured' => false,
            'sales'    => 31,
            'weight'   => '0.15',
            'cacao'    => '35% White',
            'dietary'  => '100% Eggless',
            'pack'     => '150g Pack',
            'short'    => 'Hand-broken slabs of caramelized white chocolate studded with freeze-dried cranberries and roasted slivered almonds.',
            'desc'     => "Bright tart berries cut cleanly through creamy vanilla white chocolate.",
        ],
        [
            'slug'       => 'custom-4-bar-tasting-anthology',
            'sku'        => 'DD-VAR-020',
            'name'       => 'Build Your Custom Tasting Box',
            'type'       => 'variable',
            'cats'       => ['gift-boxes', 'chocolates'],
            'img'        => 'gift_luxury',
            'gallery'    => ['assorted', 'dark_bar', 'milk_bar'],
            'featured'   => true,
            'sales'      => 63,
            'weight'     => '0.35',
            'cacao'      => '73% Single-Origin',
            'dietary'    => '100% Eggless',
            'variations' => [
                ['pack' => 'Box of 9',  'reg' => '1399', 'sale' => '1199', 'sku' => 'DD-VAR-020-4'],
                ['pack' => 'Box of 16', 'reg' => '2399', 'sale' => '1999', 'sku' => 'DD-VAR-020-7'],
            ],
            'short'      => 'Customize your curated tasting pack in either a 9-piece Tasting Set or 16-piece Grand Celebration Box with free gift note.',
            'desc'       => "Select your ideal box size and include your personal message at checkout. Packed in chilled insulation for melt-free doorstep arrival.",
        ],
        [
            'slug'     => 'espresso-hazelnut-milk-truffles',
            'sku'      => 'DD-TRF-021',
            'name'     => 'Espresso Hazelnut Milk Truffles',
            'reg'      => '799',
            'sale'     => '679',
            'cats'     => ['chocolates', 'milk-chocolates'],
            'img'      => 'praline',
            'gallery'  => ['milk_bar', 'truffles'],
            'featured' => false,
            'sales'    => 36,
            'weight'   => '0.20',
            'cacao'    => '55% Mylk',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 9',
            'short'    => 'Silky milk chocolate ganache infused with South Indian filter-coffee espresso and rolled in toasted hazelnut praline.',
            'desc'     => "Smooth roasted coffee meets creamy 55% milk chocolate inside a delicate crisp shell.",
        ],
        [
            'slug'     => 'sea-salt-caramel-milk-squares',
            'sku'      => 'DD-BAR-022',
            'name'     => 'Sea Salt Caramel Milk Bar',
            'reg'      => '499',
            'sale'     => '439',
            'cats'     => ['chocolates', 'milk-chocolates'],
            'img'      => 'milk_bar',
            'gallery'  => ['praline'],
            'featured' => false,
            'sales'    => 44,
            'weight'   => '0.06',
            'cacao'    => '55% Mylk',
            'dietary'  => 'Gluten-Free',
            'pack'     => '55g Bar',
            'short'    => 'Slow-simmered amber caramel crystals folded with flaky sea salt into velvety 55% caramelized milk chocolate.',
            'desc'     => "Comforting toffee sweetness balanced by a crisp mineral salt finish.",
        ],
        [
            'slug'     => 'rose-pistachio-white-bar',
            'sku'      => 'DD-BAR-023',
            'name'     => 'Rose & Pistachio White Chocolate Bar',
            'reg'      => '579',
            'sale'     => '489',
            'cats'     => ['chocolates', 'white-chocolates'],
            'img'      => 'white_truf',
            'gallery'  => ['assorted'],
            'featured' => true,
            'sales'    => 52,
            'weight'   => '0.06',
            'cacao'    => '35% White',
            'dietary'  => '100% Eggless',
            'pack'     => '55g Bar',
            'short'    => 'Fragrant Damascus rose petals and roasted Iranian green pistachios suspended in pure cocoa-butter white chocolate.',
            'desc'     => "Festive floral aroma paired with nutty crunch—no artificial colour or essence.",
        ],
        [
            'slug'     => 'cardamom-honey-white-bonbons',
            'sku'      => 'DD-TRF-024',
            'name'     => 'Cardamom Saffron White Bonbons',
            'reg'      => '849',
            'sale'     => '729',
            'cats'     => ['chocolates', 'white-chocolates', 'special-treats'],
            'img'      => 'white_truf',
            'gallery'  => ['gift_luxury'],
            'featured' => false,
            'sales'    => 28,
            'weight'   => '0.22',
            'cacao'    => '35% White',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 9',
            'short'    => 'Hand-painted ivory shells filled with Kashmir saffron and green cardamom white chocolate ganache.',
            'desc'     => "Inspired by classic Indian mithai reimagined through European chocolatier craft.",
        ],
        [
            'slug'     => 'triple-berry-white-cheesecake',
            'sku'      => 'DD-CAK-025',
            'name'     => 'Triple Berry White Cheesecake',
            'reg'      => '1549',
            'sale'     => '1349',
            'cats'     => ['cheesecakes', 'white-chocolates'],
            'img'      => 'blueberry',
            'gallery'  => ['cheesecake'],
            'featured' => false,
            'sales'    => 38,
            'weight'   => '0.50',
            'cacao'    => '35% White',
            'dietary'  => '100% Eggless',
            'pack'     => '500g Cake',
            'short'    => 'Cloud-light eggless cream cheese layered with Belgian white chocolate mousse and bright raspberry-blueberry compote.',
            'desc'     => "Delivered chilled with insulated gel-pack protection for celebration dinners.",
        ],
        [
            'slug'     => 'salted-dark-biscoff-cheesecake',
            'sku'      => 'DD-CAK-026',
            'name'     => 'Spiced Caramel Dark Cheesecake',
            'reg'      => '1649',
            'sale'     => '1449',
            'cats'     => ['cheesecakes'],
            'img'      => 'fudge',
            'gallery'  => ['cheesecake', 'gift_cake'],
            'featured' => true,
            'sales'    => 47,
            'weight'   => '0.50',
            'cacao'    => '64% Dark',
            'dietary'  => '100% Eggless',
            'pack'     => '500g Cake',
            'short'    => 'Rich caramelized biscuit crust topped with dark ganache swirled cheesecake and warm cinnamon sugar notes.',
            'desc'     => "Our boldest spiced dessert centerpiece, baked fresh daily in Chennai.",
        ],
        [
            'slug'     => 'diwali-royal-celebration-hamper',
            'sku'      => 'DD-GFT-027',
            'name'     => 'Royal Celebration Gift Hamper',
            'reg'      => '2999',
            'sale'     => '2499',
            'cats'     => ['gift-boxes'],
            'img'      => 'gift_luxury',
            'gallery'  => ['assorted', 'dark_bar', 'truffles'],
            'featured' => true,
            'sales'    => 54,
            'weight'   => '0.75',
            'cacao'    => '73% Single-Origin',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 16',
            'short'    => 'Grand festive keepsake chest featuring 16 assorted bonbons, 2 single-origin bars, hot chocolate jar & gold calligraphy card.',
            'desc'     => "Tailored for weddings, Diwali gifting, and executive client appreciation.",
        ],
        [
            'slug'     => 'mini-birthday-truffle-gift-box',
            'sku'      => 'DD-GFT-028',
            'name'     => 'Birthday Truffle & Note Box',
            'reg'      => '1399',
            'sale'     => '1199',
            'cats'     => ['gift-boxes'],
            'img'      => 'gift_cake',
            'gallery'  => ['assorted', 'truffles'],
            'featured' => false,
            'sales'    => 43,
            'weight'   => '0.35',
            'cacao'    => '64% Dark',
            'dietary'  => '100% Eggless',
            'pack'     => 'Box of 9',
            'short'    => 'Festive satin-tied gift box pairing 9 best-selling ganache truffles with a complimentary handwritten birthday card.',
            'desc'     => "Wrapped fresh and dispatched in melt-free chilled insulation across India.",
        ],
        [
            'slug'     => 'dark-cacao-nibs-baking-jar',
            'sku'      => 'DD-SPC-029',
            'name'     => 'Roasted Cacao Nibs & Bark Jar',
            'reg'      => '599',
            'sale'     => '499',
            'cats'     => ['special-treats', 'dark-chocolates'],
            'img'      => 'hot_choc',
            'gallery'  => ['dark_bar'],
            'featured' => false,
            'sales'    => 33,
            'weight'   => '0.25',
            'cacao'    => '85% Reserve',
            'dietary'  => 'Vegan / Plant-Based',
            'pack'     => '250g Jar',
            'short'    => 'Crunchy lightly-roasted Godavari cacao nibs packed in an airtight glass jar for smoothies, baking, and coffee pairing.',
            'desc'     => "Pure unrefined single-origin cacao—zero added sugar, rich in natural antioxidants.",
        ],
        [
            'slug'     => 'double-dark-almond-rocks',
            'sku'      => 'DD-SPC-030',
            'name'     => 'Double Dark Almond Rocks',
            'reg'      => '649',
            'sale'     => '549',
            'cats'     => ['special-treats', 'dark-chocolates'],
            'img'      => 'praline',
            'gallery'  => ['truffles'],
            'featured' => false,
            'sales'    => 46,
            'weight'   => '0.15',
            'cacao'    => '73% Single-Origin',
            'dietary'  => 'Vegan / Plant-Based',
            'pack'     => '150g Pack',
            'short'    => 'Slow-toasted Californian almond slivers tumbled inside crisp 73% dark single-origin couverture clusters.',
            'desc'     => "Crunchy, aromatic, and palm-oil-free—ideal for evening tea or desk snacking.",
        ],
        [
            'slug'     => 'peppermint-dark-infusion-bar',
            'sku'      => 'DD-BAR-031',
            'name'     => '64% Cool Peppermint Dark Bar',
            'reg'      => '529',
            'sale'     => '459',
            'cats'     => ['chocolates', 'dark-chocolates'],
            'img'      => 'orange_dark',
            'gallery'  => ['dark_bar'],
            'featured' => false,
            'sales'    => 31,
            'weight'   => '0.06',
            'cacao'    => '64% Dark',
            'dietary'  => 'Vegan / Plant-Based',
            'pack'     => '55g Bar',
            'short'    => 'Refreshing Himalayan peppermint oil folded cleanly into velvety 64% stone-conched dark chocolate.',
            'desc'     => "Cool herbal finish that pairs wonderfully after rich meals.",
        ],
        [
            'slug'     => 'cinnamon-mocha-sipping-chocolate',
            'sku'      => 'DD-SPC-032',
            'name'     => 'Cinnamon Mocha Sipping Jar',
            'reg'      => '749',
            'sale'     => '629',
            'cats'     => ['special-treats', 'milk-chocolates'],
            'img'      => 'hot_choc',
            'gallery'  => ['milk_bar'],
            'featured' => false,
            'sales'    => 39,
            'weight'   => '0.25',
            'cacao'    => '55% Mylk',
            'dietary'  => '100% Eggless',
            'pack'     => '250g Jar',
            'short'    => 'Real shaved milk & dark couverture blended with freshly ground Arabica espresso and warm Ceylon cinnamon.',
            'desc'     => "Stir two generous spoons into steaming milk for an indulgent café mocha at home.",
        ],
    ];

    $created_ids = [];
    foreach ($catalog as $idx => $item) {
        $existing_id = wc_get_product_id_by_sku($item['sku']);
        $is_var = ($item['type'] ?? 'simple') === 'variable';
        $p = $existing_id ? wc_get_product($existing_id) : ($is_var ? new WC_Product_Variable() : new WC_Product_Simple());
        if (!$p) $p = $is_var ? new WC_Product_Variable() : new WC_Product_Simple();

        $p->set_name($item['name']);
        $p->set_slug($item['slug']);
        $p->set_sku($item['sku']);
        $p->set_status('publish');
        $p->set_featured(!empty($item['featured']));
        $p->set_short_description($item['short']);
        $p->set_description($item['desc']);
        $p->set_manage_stock(true);
        $p->set_stock_quantity(24 + ($idx % 12));
        $p->set_stock_status('instock');
        $p->set_weight($item['weight']);
        $p->set_menu_order($idx + 1);

        $term_ids = [];
        foreach ($item['cats'] as $cslug) {
            if (!empty($cat_ids[$cslug])) $term_ids[] = $cat_ids[$cslug];
        }
        $p->set_category_ids($term_ids);

        if (!empty($photos[$item['img']])) {
            $p->set_image_id($photos[$item['img']]);
        }
        $gal_ids = [];
        foreach ($item['gallery'] as $gkey) {
            if (!empty($photos[$gkey])) $gal_ids[] = $photos[$gkey];
        }
        if ($gal_ids) $p->set_gallery_image_ids($gal_ids);

        // Attributes
        $attrs = [];
        foreach (['cacao' => $item['cacao'], 'dietary' => $item['dietary']] as $ak => $aval) {
            $tax = 'pa_' . $ak;
            $t = get_term_by('name', $aval, $tax);
            if ($t) {
                $att = new WC_Product_Attribute();
                $att->set_id(wc_attribute_taxonomy_id_by_name($ak));
                $att->set_name($tax);
                $att->set_options([$t->term_id]);
                $att->set_visible(true);
                $att->set_variation(false);
                $attrs[] = $att;
            }
        }

        if ($is_var) {
            $pack_tids = [];
            foreach ($item['variations'] as $v) {
                $t = get_term_by('name', $v['pack'], 'pa_weight');
                if ($t) $pack_tids[] = $t->term_id;
            }
            $att = new WC_Product_Attribute();
            $att->set_id(wc_attribute_taxonomy_id_by_name('weight'));
            $att->set_name('pa_weight');
            $att->set_options($pack_tids);
            $att->set_visible(true);
            $att->set_variation(true);
            $attrs[] = $att;
        } else {
            $t = get_term_by('name', $item['pack'], 'pa_weight');
            if ($t) {
                $att = new WC_Product_Attribute();
                $att->set_id(wc_attribute_taxonomy_id_by_name('weight'));
                $att->set_name('pa_weight');
                $att->set_options([$t->term_id]);
                $att->set_visible(true);
                $att->set_variation(false);
                $attrs[] = $att;
            }
            $p->set_regular_price($item['reg']);
            if (!empty($item['sale'])) {
                $p->set_sale_price($item['sale']);
                $p->set_price($item['sale']);
            } else {
                $p->set_price($item['reg']);
            }
        }
        $p->set_attributes($attrs);
        $pid = $p->save();

        update_post_meta($pid, '_dd_sku_seeded', '1');
        update_post_meta($pid, 'total_sales', (int) $item['sales']);

        if ($is_var) {
            foreach ($item['variations'] as $v) {
                $vid = wc_get_product_id_by_sku($v['sku']);
                $var = $vid ? wc_get_product($vid) : new WC_Product_Variation();
                $var->set_parent_id($pid);
                $var->set_sku($v['sku']);
                $var->set_regular_price($v['reg']);
                $var->set_sale_price($v['sale']);
                $var->set_price($v['sale']);
                $var->set_manage_stock(true);
                $var->set_stock_quantity(20);
                $var->set_stock_status('instock');
                $t = get_term_by('name', $v['pack'], 'pa_weight');
                if ($t) $var->set_attributes(['pa_weight' => $t->slug]);
                $saved_vid = $var->save();
                update_post_meta($saved_vid, '_dd_sku_seeded', '1');
            }
            WC_Product_Variable::sync($pid);
        }

        $created_ids[$item['slug']] = $pid;
    }

    // Link upsells/cross-sells cleanly
    if (!empty($created_ids['dark-chocolate-truffles'])) {
        $ups = array_values(array_filter([
            $created_ids['assorted-chocolate-box'] ?? 0,
            $created_ids['single-origin-godavari-dark-bar'] ?? 0,
        ]));
        if ($ups) update_post_meta($created_ids['dark-chocolate-truffles'], '_upsell_ids', $ups);
    }

    // 7. Seed authentic customer reviews on flagship products
    $reviews = [
        ['slug' => 'dark-chocolate-truffles', 'author' => 'Ananya Krishnan', 'rating' => 5, 'text' => 'Velvety, deep cocoa richness without any waxy aftertaste. Reached Chennai to Bengaluru cool and completely intact!'],
        ['slug' => 'dark-chocolate-truffles', 'author' => 'Rohan Mehta', 'rating' => 5, 'text' => 'The 73% ganache center melts effortlessly. Ordered for my anniversary and the handwritten ribbon card was lovely.'],
        ['slug' => 'dark-chocolate-truffles', 'author' => 'Meera Nair', 'rating' => 5, 'text' => 'Best eggless artisanal truffles I have tasted in India. Zero artificial flavouring really shines through.'],
        ['slug' => 'dark-chocolate-truffles', 'author' => 'Karthik Subramanian', 'rating' => 4, 'text' => 'Rich dark finish and clean ingredients. Packaging felt like a luxury boutique gift right out of the box.'],
        ['slug' => 'classic-cheesecake', 'author' => 'Divya Sharma', 'rating' => 5, 'text' => 'Hard to believe it is 100% eggless—creamiest baked cheesecake texture balanced with bittersweet dark ganache drip.'],
        ['slug' => 'classic-cheesecake', 'author' => 'Vikram Rao', 'rating' => 5, 'text' => 'Arrived chilled and fresh for Saturday evening dinner. Our family finished the whole 500g cake in one sitting.'],
        ['slug' => 'luxury-gift-box', 'author' => 'Sneha Kapoor', 'rating' => 5, 'text' => 'We ordered 25 luxury satin ribbon boxes for corporate Diwali clients—everyone praised the single-origin truffles!'],
    ];

    foreach ($reviews as $rv) {
        $pid = $created_ids[$rv['slug']] ?? 0;
        if (!$pid) continue;
        $existing_rev = get_comments(['post_id' => $pid, 'author_email' => sanitize_title($rv['author']) . '@darkdivine-demo.in']);
        if (!empty($existing_rev)) continue;
        $cid = wp_insert_comment([
            'comment_post_ID'      => $pid,
            'comment_author'       => $rv['author'],
            'comment_author_email' => sanitize_title($rv['author']) . '@darkdivine-demo.in',
            'comment_content'      => $rv['text'],
            'comment_type'         => 'review',
            'comment_approved'     => 1,
        ]);
        if ($cid) {
            update_comment_meta($cid, 'rating', $rv['rating']);
            update_comment_meta($cid, 'verified', 1);
        }
    }

    // 8. Seed Journal Blog Posts (for Page 9 Journal tab + single posts)
    $journal_posts = [
        [
            'slug'    => 'tree-to-bar-south-indian-cacao',
            'title'   => 'From Godavari Groves to Stone Conching: Our Tree-to-Bar Craft',
            'excerpt' => 'How single-origin cacao grown under coconut shade transforms into 73% glossy dark chocolate bars without artificial emulsifiers.',
            'content' => '<p>Every Dark Divine chocolate bar begins beneath the sunlit coconut palms of South India. After five days of slow wooden-box fermentation and sun drying, our nibs are roasted gently in small batches before 48 hours of stone conching develops deep notes of roasted almond, dried plum, and warm caramel.</p><p>Unlike mass-market confectionery filled with palm oil and artificial vanillin, our bars use only single-origin cocoa mass, pure cocoa butter, and unrefined cane or palm jaggery sweeteners.</p>',
        ],
        [
            'slug'    => 'eggless-baked-cheesecake-secrets',
            'title'   => 'The Secret Behind Our 100% Eggless Baked Ganache Cheesecake',
            'excerpt' => 'Achieving feather-light creaminess and velvety Belgian couverture drip completely without eggs or synthetic gelatin.',
            'content' => '<p>Baking a classic cheesecake without eggs requires exact temperature patience. We whisk farm-fresh cream cheese slowly at room temperature before water-bath baking for over an hour, then crown the cooled cake with warm 64% Belgian chocolate ganache.</p><p>Each cheesecake travels in insulated thermal sleeves with reusable gel packs so every slice tastes freshly plated.</p>',
        ],
        [
            'slug'    => 'melt-free-shipping-guide',
            'title'   => 'How We Keep Artisan Truffles Melt-Free Across Indian Summers',
            'excerpt' => 'Why we never dispatch perishables on Saturdays and how triple-layer thermal insulation protects delicate cocoa butter.',
            'content' => '<p>Chocolate melts cleanly at body temperature—which makes it magical on the palate, yet fragile in warm courier hubs. That is why Dark Divine pairs food-safe ice blankets with our "No Weekend Hub Transit" schedule: orders placed Friday evening or Saturday ship fresh Monday morning.</p>',
        ],
    ];
    foreach ($journal_posts as $jp) {
        $found = get_page_by_path($jp['slug'], OBJECT, 'post');
        if (!$found) {
            wp_insert_post([
                'post_type'    => 'post',
                'post_status'  => 'publish',
                'post_name'    => $jp['slug'],
                'post_title'   => $jp['title'],
                'post_excerpt' => $jp['excerpt'],
                'post_content' => $jp['content'],
            ]);
        }
    }

    // 9. Ensure all 9 Dark Divine Pages exist cleanly
    $pages = [
        'collections' => ['title' => 'Chocolate Collection', 'content' => 'Discover our handcrafted single-origin dark, milk, white chocolates, and eggless cheesecakes.'],
        'gifting'     => ['title' => 'Gifting', 'content' => 'Share the sweetness of Dark Divine with luxury ribbon boxes, custom chocolate hampers, and corporate gifts.'],
        'our-story'   => ['title' => 'Our Story', 'content' => 'A journey of passion, single-origin South Indian cacao, and eggless patisserie craft.'],
        'contact-us'  => ['title' => 'Contact Us', 'content' => 'We would love to hear from you—explore our FAQ, Chocolate Journal, or send us an inquiry.'],
        'journal'     => ['title' => 'Chocolate Journal', 'content' => 'Stories, pairing notes, and behind-the-scenes craft from the Dark Divine chocolatiers.'],
    ];
    foreach ($pages as $pslug => $pdata) {
        $p = get_page_by_path($pslug, OBJECT, 'page');
        if (!$p) {
            wp_insert_post([
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_name'    => $pslug,
                'post_title'   => $pdata['title'],
                'post_content' => $pdata['content'],
            ]);
        }
    }

    // Sync About Us title to Our Story too if visited
    $about = get_page_by_path('about-us', OBJECT, 'page');
    if ($about) {
        wp_update_post(['ID' => $about->ID, 'post_title' => 'Our Story']);
    }

    // Update coupons for Dark Divine
    $coupons = [
        ['code' => 'WELCOME15', 'type' => 'percent',    'amount' => '15', 'min' => '499'],
        ['code' => 'DIVINE10',  'type' => 'percent',    'amount' => '10', 'min' => '999'],
        ['code' => 'FLAT250',   'type' => 'fixed_cart', 'amount' => '250', 'min' => '1499'],
        ['code' => 'FREESHIP',  'type' => 'percent',    'amount' => '5',  'min' => '799'],
    ];
    foreach ($coupons as $cp) {
        if (!wc_get_coupon_id_by_code($cp['code'])) {
            $c = new WC_Coupon();
            $c->set_code($cp['code']);
            $c->set_discount_type($cp['type']);
            $c->set_amount($cp['amount']);
            $c->set_minimum_amount($cp['min']);
            if ($cp['code'] === 'FREESHIP') $c->set_free_shipping(true);
            $c->save();
        }
    }

    if (function_exists('wc_delete_product_transients')) {
        wc_delete_product_transients();
    }
    flush_rewrite_rules(false);

    return 'Dark Divine catalog seeded: ' . count($created_ids) . ' products, categories, reviews, journal posts & 9 pages.';
}
