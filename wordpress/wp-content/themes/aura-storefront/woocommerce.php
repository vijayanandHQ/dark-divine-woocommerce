<?php
/**
 * Dark Divine 2. Shop / All Products + Product Category Archive + WooCommerce wrapper (Pure White)
 */
defined('ABSPATH') || exit;
get_header();

$is_archive = is_shop() || is_product_category() || is_product_tag() || is_search();
$shop_url   = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$current_url = is_product_category() ? get_term_link(get_queried_object()) : $shop_url;
if (is_wp_error($current_url)) $current_url = $shop_url;

$selected_cat     = isset($_GET['filter_cat']) ? sanitize_title(wp_unslash($_GET['filter_cat'])) : (isset($_GET['product_cat']) ? sanitize_title(wp_unslash($_GET['product_cat'])) : '');
$selected_cacao   = isset($_GET['filter_cacao']) ? sanitize_title(wp_unslash($_GET['filter_cacao'])) : '';
$selected_dietary = isset($_GET['filter_dietary']) ? sanitize_title(wp_unslash($_GET['filter_dietary'])) : '';
$min_price        = isset($_GET['min_price']) ? sanitize_text_field(wp_unslash($_GET['min_price'])) : '';
$max_price        = isset($_GET['max_price']) ? sanitize_text_field(wp_unslash($_GET['max_price'])) : '';
$search_q         = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';

function dd_shop_link(array $params, $base_url) {
    $keep = [];
    foreach (['s', 'post_type', 'filter_cat', 'product_cat', 'filter_cacao', 'filter_dietary', 'min_price', 'max_price', 'orderby'] as $k) {
        if (isset($_GET[$k]) && $_GET[$k] !== '') {
            $keep[$k] = sanitize_text_field(wp_unslash($_GET[$k]));
        }
    }
    foreach ($params as $k => $v) {
        if ($v === null || $v === '') unset($keep[$k]);
        else $keep[$k] = $v;
    }
    return add_query_arg($keep, $base_url);
}
?>

<?php if ($is_archive) : ?>
    <!-- Custom Editorial Shop Header -->
    <section class="dd-white-page-head dd-shop-hero-head">
        <div class="dd-container">
            <nav class="dd-shop-breadcrumb-pill" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="dd-bc-home" aria-label="Home">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 3.172 3 10.672V21h6v-6h6v6h6V10.672L12 3.172z"/>
                    </svg>
                </a>
                <span class="dd-bc-sep" aria-hidden="true">&rsaquo;</span>
                <span class="dd-bc-current"><?php echo is_product_category() ? esc_html(single_cat_title('', false)) : 'All Products'; ?></span>
            </nav>

            <div class="dd-shop-hero-title-wrap">
                <h1 class="dd-shop-hero-title">
                    <?php if (is_product_category()) : ?>
                        <?php echo esc_html(single_cat_title('', false)); ?>
                    <?php elseif ($search_q) : ?>
                        Search: &ldquo;<?php echo esc_html($search_q); ?>&rdquo;
                    <?php else : ?>
                        <span class="dd-title-our">Our</span> <span class="dd-title-products">Products
                            <svg class="dd-choco-swoosh" viewBox="0 0 280 95" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <defs>
                                    <linearGradient id="ddBarGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#8B4A2B"/>
                                        <stop offset="35%" stop-color="#5C2610"/>
                                        <stop offset="100%" stop-color="#2D0F05"/>
                                    </linearGradient>
                                    <linearGradient id="ddBarBevel1" x1="0%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#A8613B"/>
                                        <stop offset="100%" stop-color="#4A1D0B"/>
                                    </linearGradient>
                                    <linearGradient id="ddSwooshGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#5A220C" stop-opacity="0.15"/>
                                        <stop offset="40%" stop-color="#5A220C"/>
                                        <stop offset="100%" stop-color="#3B1105"/>
                                    </linearGradient>
                                </defs>
                                <!-- Curved chocolate arc -->
                                <path d="M8 82 C 58 26, 138 14, 198 46 C 142 22, 62 34, 8 82 Z" fill="url(#ddSwooshGrad)"/>
                                <!-- Splash droplets left -->
                                <path d="M196 34 C 193 24, 189 19, 193 15 C 197 12, 202 20, 200 32 Z" fill="#4A1A08"/>
                                <!-- Splash droplets right -->
                                <path d="M244 48 C 254 40, 260 36, 263 40 C 266 44, 256 50, 246 51 Z" fill="#4A1A08"/>
                                <path d="M248 63 C 257 60, 264 59, 266 64 C 268 68, 258 70, 248 66 Z" fill="#4A1A08"/>
                                <circle cx="240" cy="70" r="2.2" fill="#4A1A08"/>
                                <!-- Rear chocolate square -->
                                <g transform="translate(212, 28) rotate(-4)">
                                    <rect x="0" y="0" width="32" height="36" rx="3.5" fill="url(#ddBarGrad1)" stroke="#260A03" stroke-width="1"/>
                                    <rect x="4" y="4" width="24" height="28" rx="2" fill="url(#ddBarBevel1)" opacity="0.55"/>
                                    <path d="M4 4 L28 4 L24 8 L8 8 Z" fill="#C27D54" opacity="0.45"/>
                                </g>
                                <!-- Front tilted chocolate square -->
                                <g transform="translate(202, 5) rotate(22)">
                                    <rect x="0" y="0" width="32" height="40" rx="3.5" fill="url(#ddBarGrad1)" stroke="#240902" stroke-width="1"/>
                                    <rect x="4" y="4" width="24" height="32" rx="2" fill="url(#ddBarBevel1)" opacity="0.65"/>
                                    <path d="M4 4 L28 4 L24 8 L8 8 Z" fill="#D49268" opacity="0.5"/>
                                    <path d="M4 36 L28 36 L24 32 L8 32 Z" fill="#1F0702" opacity="0.55"/>
                                </g>
                            </svg>
                        </span>
                    <?php endif; ?>
                </h1>
            </div>

            <p class="dd-shop-hero-sub">A delightful range of handcrafted chocolates, truffles, and 100% eggless cheesecakes</p>

            <div class="dd-shop-cacao-divider" aria-hidden="true">
                <span class="dd-div-line"></span>
                <svg class="dd-cacao-icon" width="76" height="28" viewBox="0 0 76 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Left leaf -->
                    <path d="M24 18 C 16 18, 9 14, 5 7 C 13 6, 20 10, 24 18 Z" fill="#4A1A08"/>
                    <path d="M23 17 L 9 9" stroke="#FFFFFF" stroke-width="0.9" stroke-linecap="round" opacity="0.7"/>
                    <!-- Right leaf -->
                    <path d="M52 18 C 60 18, 67 14, 71 7 C 63 6, 56 10, 52 18 Z" fill="#4A1A08"/>
                    <path d="M53 17 L 67 9" stroke="#FFFFFF" stroke-width="0.9" stroke-linecap="round" opacity="0.7"/>
                    <!-- Cacao pod -->
                    <g transform="translate(38, 14) rotate(26) translate(-8, -12)">
                        <path d="M8 0 C 14 2, 16 8, 16 12 C 16 18, 13 23, 8 24 C 3 23, 0 18, 0 12 C 0 8, 2 2, 8 0 Z" fill="#4A1A08"/>
                        <path d="M8 2 C 8 2, 8 22, 8 22" stroke="#FFFFFF" stroke-width="0.9" stroke-linecap="round" opacity="0.8"/>
                        <path d="M4.2 3.5 C 2.2 8, 2.2 16, 4.5 20.5" stroke="#FFFFFF" stroke-width="0.85" stroke-linecap="round" opacity="0.75"/>
                        <path d="M11.8 3.5 C 13.8 8, 13.8 16, 11.5 20.5" stroke="#FFFFFF" stroke-width="0.85" stroke-linecap="round" opacity="0.75"/>
                    </g>
                </svg>
                <span class="dd-div-line"></span>
            </div>
        </div>
    </section>

    <?php
    // ── Compute Real Catalog Data & Counts for v9.7.0 Sidebar Filters ──
    $all_shop_products = function_exists('wc_get_products') ? wc_get_products(['limit' => -1, 'status' => 'publish']) : [];
    $f_choco_type = isset($_GET['choco_type']) ? sanitize_title(wp_unslash($_GET['choco_type'])) : '';
    $f_flavour    = isset($_GET['flavour'])    ? sanitize_title(wp_unslash($_GET['flavour']))    : '';
    $f_cake_size  = isset($_GET['cake_size'])  ? sanitize_title(wp_unslash($_GET['cake_size']))  : '';
    $f_occasion   = isset($_GET['occasion'])   ? sanitize_title(wp_unslash($_GET['occasion']))   : '';
    $f_dietary    = isset($_GET['dietary'])    ? sanitize_title(wp_unslash($_GET['dietary']))    : '';
    $f_orderby    = isset($_GET['orderby'])    ? sanitize_title(wp_unslash($_GET['orderby']))    : '';

    $active_cat_slug = $selected_cat ?: (is_product_category() ? get_queried_object()->slug : '');

    // Price range defaults (200 to 2800 matching screenshot)
    $slider_min = $min_price !== '' ? max(200, min(2800, (int) $min_price)) : 200;
    $slider_max = $max_price !== '' ? max(200, min(2800, (int) $max_price)) : 2800;
    if ($slider_min > $slider_max) { $t = $slider_min; $slider_min = $slider_max; $slider_max = $t; }

    // Count buckets
    $cat_counts = ['all' => 0, 'chocolates' => 0, 'cheesecakes' => 0, 'gift-boxes' => 0, 'special-treats' => 0];
    $cnt_choco_type = ['dark' => 0, 'milk' => 0, 'white' => 0];
    $cnt_flavour    = ['hazelnut' => 0, 'almond' => 0, 'coffee' => 0, 'caramel' => 0, 'fruit-nut' => 0, 'classic' => 0, 'chocolate' => 0, 'blueberry' => 0, 'biscoff' => 0];
    $cnt_cake_size  = ['slice-jar' => 0, '500g' => 0, '1kg' => 0];
    $cnt_occasion   = ['birthday' => 0, 'anniversary' => 0, 'festival' => 0, 'corporate-gifting' => 0];
    $cnt_dietary    = ['eggless' => 0, 'sugar-free' => 0];

    // 7 Histogram bins across 200..2800
    $bins = [
        [200, 500, 0],
        [500, 900, 0],
        [900, 1300, 0],
        [1300, 1700, 0],
        [1700, 2100, 0],
        [2100, 2500, 0],
        [2500, 99999, 0],
    ];

    $filtered_products = [];
    foreach ($all_shop_products as $sp) {
        $pid   = $sp->get_id();
        $price = (float) $sp->get_price();
        $slugs = wp_get_post_terms($pid, 'product_cat', ['fields' => 'slugs']);
        if (is_wp_error($slugs)) $slugs = [];

        $m_ct = (array) get_post_meta($pid, '_dd_choco_type', true);
        $m_fl = (array) get_post_meta($pid, '_dd_flavour', true);
        $m_sz = (array) get_post_meta($pid, '_dd_cake_size', true);
        $m_oc = (array) get_post_meta($pid, '_dd_occasion', true);
        $m_di = (array) get_post_meta($pid, '_dd_dietary_opts', true);

        $cat_counts['all']++;
        foreach (['chocolates', 'cheesecakes', 'gift-boxes', 'special-treats'] as $ck) {
            if (in_array($ck, $slugs, true)) $cat_counts[$ck]++;
        }
        foreach ($cnt_choco_type as $k => $v) { if (in_array($k, $m_ct, true)) $cnt_choco_type[$k]++; }
        foreach ($cnt_flavour as $k => $v)    { if (in_array($k, $m_fl, true)) $cnt_flavour[$k]++; }
        foreach ($cnt_cake_size as $k => $v)  { if (in_array($k, $m_sz, true)) $cnt_cake_size[$k]++; }
        foreach ($cnt_occasion as $k => $v)   { if (in_array($k, $m_oc, true)) $cnt_occasion[$k]++; }
        foreach ($cnt_dietary as $k => $v)    { if (in_array($k, $m_di, true)) $cnt_dietary[$k]++; }

        foreach ($bins as &$b) {
            if ($price >= $b[0] && ($b[1] === 99999 || $price < $b[1])) { $b[2]++; break; }
        }
        unset($b);

        // Apply active filters
        if ($search_q !== '' && stripos($sp->get_name(), $search_q) === false && stripos($sp->get_short_description(), $search_q) === false) continue;
        if ($active_cat_slug !== '' && !in_array($active_cat_slug, $slugs, true)) continue;
        if ($price < $slider_min || ($slider_max < 2800 && $price > $slider_max)) continue;
        if ($f_choco_type !== '' && !in_array($f_choco_type, $m_ct, true)) continue;
        if ($f_flavour !== '' && !in_array($f_flavour, $m_fl, true)) continue;
        if ($f_cake_size !== '' && !in_array($f_cake_size, $m_sz, true)) continue;
        if ($f_occasion !== '' && !in_array($f_occasion, $m_oc, true)) continue;
        if ($f_dietary !== '' && !in_array($f_dietary, $m_di, true)) continue;

        $filtered_products[] = $sp;
    }

    // Sorting
    if ($f_orderby === '' || $f_orderby === 'popularity') {
        usort($filtered_products, function ($a, $b) {
            $sa = (int) get_post_meta($a->get_id(), 'total_sales', true);
            $sb = (int) get_post_meta($b->get_id(), 'total_sales', true);
            if ($sb !== $sa) return $sb <=> $sa;
            return (float) $b->get_average_rating() <=> (float) $a->get_average_rating();
        });
    } elseif ($f_orderby === 'price') {
        usort($filtered_products, function ($a, $b) { return (float) $a->get_price() <=> (float) $b->get_price(); });
    } elseif ($f_orderby === 'price-desc') {
        usort($filtered_products, function ($a, $b) { return (float) $b->get_price() <=> (float) $a->get_price(); });
    } elseif ($f_orderby === 'date') {
        usort($filtered_products, function ($a, $b) { return $b->get_id() <=> $a->get_id(); });
    }

    $max_bin = max(1, max(array_column($bins, 2)));
    $total_filtered = count($filtered_products);

    $dd_filter_link = function (array $overrides) use ($shop_url) {
        $keep = [];
        foreach (['s', 'post_type', 'filter_cat', 'min_price', 'max_price', 'choco_type', 'flavour', 'cake_size', 'occasion', 'dietary', 'orderby'] as $k) {
            if (isset($_GET[$k]) && $_GET[$k] !== '') $keep[$k] = sanitize_text_field(wp_unslash($_GET[$k]));
        }
        foreach ($overrides as $k => $v) {
            if ($v === null || $v === '') unset($keep[$k]);
            else $keep[$k] = $v;
        }
        return add_query_arg($keep, $shop_url);
    };

    $show_choco_subs = ($active_cat_slug === 'chocolates' || $active_cat_slug === 'dark-chocolates' || $active_cat_slug === 'milk-chocolates' || $active_cat_slug === 'white-chocolates');
    $show_cake_subs  = ($active_cat_slug === 'cheesecakes');
    ?>

    <div class="dd-container dd-shop-layout dd-shop-layout-v2">
        <!-- Modern Bright Accordion Sidebar -->
        <aside class="dd-shop-sidebar dd-sidebar-modern" aria-label="Product Filters">
            <div class="dd-sb-head">
                <span class="dd-sb-title">FILTERS</span>
                <a href="<?php echo esc_url($shop_url); ?>" class="dd-sb-reset">Reset</a>
            </div>

            <!-- 1. Category [OPEN] -->
            <div class="dd-sb-acc is-open">
                <button type="button" class="dd-sb-acc-btn" aria-expanded="true">
                    <span>Category</span>
                    <span class="dd-sb-toggle-ico"></span>
                </button>
                <div class="dd-sb-acc-body">
                    <ul class="dd-sb-list">
                        <?php
                        $main_cats = [
                            ''               => ['All Products',   $cat_counts['all']],
                            'chocolates'     => ['Chocolates',     $cat_counts['chocolates']],
                            'cheesecakes'    => ['Cheesecakes',    $cat_counts['cheesecakes']],
                            'gift-boxes'     => ['Gift Boxes',     $cat_counts['gift-boxes']],
                            'special-treats' => ['Special Treats', $cat_counts['special-treats']],
                        ];
                        foreach ($main_cats as $slug => $info) :
                            $is_act = ($active_cat_slug === $slug);
                            $href   = $dd_filter_link(['filter_cat' => $slug === '' ? null : $slug, 'choco_type' => null, 'flavour' => null, 'cake_size' => null]);
                            ?>
                            <li>
                                <a href="<?php echo esc_url($href); ?>" class="dd-sb-item <?php echo $is_act ? 'is-active' : ''; ?>">
                                    <span class="dd-sb-check"></span>
                                    <span class="dd-sb-lbl"><?php echo esc_html($info[0]); ?></span>
                                    <span class="dd-sb-cnt">(<?php echo (int) $info[1]; ?>)</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- 2. Price [OPEN] — Histogram Slider (Screenshot 3 style) -->
            <div class="dd-sb-acc is-open">
                <button type="button" class="dd-sb-acc-btn" aria-expanded="true">
                    <span>Price</span>
                    <span class="dd-sb-toggle-ico"></span>
                </button>
                <div class="dd-sb-acc-body">
                    <form method="get" action="<?php echo esc_url($shop_url); ?>" class="dd-price-hist-form" id="dd-price-slider-form">
                        <?php
                        foreach (['s', 'post_type', 'filter_cat', 'choco_type', 'flavour', 'cake_size', 'occasion', 'dietary', 'orderby'] as $hk) {
                            if (isset($_GET[$hk]) && $_GET[$hk] !== '') {
                                echo '<input type="hidden" name="' . esc_attr($hk) . '" value="' . esc_attr(sanitize_text_field(wp_unslash($_GET[$hk]))) . '">';
                            }
                        }
                        ?>
                        <input type="hidden" name="min_price" id="dd-hidden-min" value="<?php echo esc_attr($slider_min); ?>">
                        <input type="hidden" name="max_price" id="dd-hidden-max" value="<?php echo esc_attr($slider_max); ?>">

                        <div class="dd-hist-badge" id="dd-hist-badge">
                            <strong id="dd-range-label">₹<?php echo esc_html(number_format($slider_min)); ?> – ₹<?php echo esc_html(number_format($slider_max)); ?><?php echo $slider_max >= 2800 ? '+' : ''; ?></strong>
                            <span id="dd-hist-count"><?php echo (int) $total_filtered; ?> products</span>
                        </div>

                        <div class="dd-hist-bars" aria-label="Click a bar to filter by price range">
                            <?php foreach ($bins as $b) :
                                $pct = max(24, round(($b[2] / $max_bin) * 100));
                                $in_range = ($b[1] > $slider_min && $b[0] < $slider_max);
                                $b_max_val = $b[1] === 99999 ? 2800 : $b[1];
                                $b_label = '₹' . $b[0] . ($b[1] === 99999 ? '+' : ' – ₹' . $b[1]) . ' (' . $b[2] . ')';
                                ?>
                                <button type="button" class="dd-hist-bar <?php echo $in_range ? 'is-in-range' : ''; ?>" style="height: <?php echo (int) $pct; ?>%;" data-min="<?php echo (int) $b[0]; ?>" data-max="<?php echo (int) $b_max_val; ?>" title="<?php echo esc_attr($b_label); ?>" aria-label="Filter <?php echo esc_attr($b_label); ?>"></button>
                            <?php endforeach; ?>
                        </div>

                        <div class="dd-hist-ends">
                            <span>₹ 200</span>
                            <span>₹ 2800+</span>
                        </div>

                        <div class="dd-range-wrap dd-hist-range" data-min="200" data-max="2800">
                            <div class="dd-range-track"></div>
                            <div class="dd-range-fill dd-hist-fill" id="dd-range-fill"></div>
                            <input type="range" id="dd-range-min" min="200" max="2800" step="50" value="<?php echo esc_attr($slider_min); ?>" aria-label="Minimum Price">
                            <input type="range" id="dd-range-max" min="200" max="2800" step="50" value="<?php echo esc_attr($slider_max); ?>" aria-label="Maximum Price">
                        </div>
                    </form>
                </div>
            </div>

            <!-- 3a. Chocolates-specific filters -->
            <?php if ($show_choco_subs) : ?>
                <div class="dd-sb-acc <?php echo $f_choco_type !== '' ? 'is-open' : ''; ?>">
                    <button type="button" class="dd-sb-acc-btn" aria-expanded="<?php echo $f_choco_type !== '' ? 'true' : 'false'; ?>">
                        <span>Chocolate Type</span>
                        <span class="dd-sb-toggle-ico"></span>
                    </button>
                    <div class="dd-sb-acc-body">
                        <ul class="dd-sb-list">
                            <?php foreach (['dark' => 'Dark', 'milk' => 'Milk', 'white' => 'White'] as $k => $lbl) :
                                $is_act = ($f_choco_type === $k);
                                ?>
                                <li>
                                    <a href="<?php echo esc_url($dd_filter_link(['choco_type' => $is_act ? null : $k])); ?>" class="dd-sb-item <?php echo $is_act ? 'is-active' : ''; ?>">
                                        <span class="dd-sb-check"></span>
                                        <span class="dd-sb-lbl"><?php echo esc_html($lbl); ?></span>
                                        <span class="dd-sb-cnt">(<?php echo (int) $cnt_choco_type[$k]; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="dd-sb-acc <?php echo $f_flavour !== '' ? 'is-open' : ''; ?>">
                    <button type="button" class="dd-sb-acc-btn" aria-expanded="<?php echo $f_flavour !== '' ? 'true' : 'false'; ?>">
                        <span>Flavour</span>
                        <span class="dd-sb-toggle-ico"></span>
                    </button>
                    <div class="dd-sb-acc-body">
                        <ul class="dd-sb-list">
                            <?php foreach (['hazelnut' => 'Hazelnut', 'almond' => 'Almond', 'coffee' => 'Coffee', 'caramel' => 'Caramel', 'fruit-nut' => 'Fruit & Nut'] as $k => $lbl) :
                                $is_act = ($f_flavour === $k);
                                ?>
                                <li>
                                    <a href="<?php echo esc_url($dd_filter_link(['flavour' => $is_act ? null : $k])); ?>" class="dd-sb-item <?php echo $is_act ? 'is-active' : ''; ?>">
                                        <span class="dd-sb-check"></span>
                                        <span class="dd-sb-lbl"><?php echo esc_html($lbl); ?></span>
                                        <span class="dd-sb-cnt">(<?php echo (int) $cnt_flavour[$k]; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 3b. Cheesecakes-specific filters -->
            <?php if ($show_cake_subs) : ?>
                <div class="dd-sb-acc <?php echo $f_flavour !== '' ? 'is-open' : ''; ?>">
                    <button type="button" class="dd-sb-acc-btn" aria-expanded="<?php echo $f_flavour !== '' ? 'true' : 'false'; ?>">
                        <span>Flavour</span>
                        <span class="dd-sb-toggle-ico"></span>
                    </button>
                    <div class="dd-sb-acc-body">
                        <ul class="dd-sb-list">
                            <?php foreach (['classic' => 'Classic', 'chocolate' => 'Chocolate', 'blueberry' => 'Blueberry', 'biscoff' => 'Biscoff'] as $k => $lbl) :
                                $is_act = ($f_flavour === $k);
                                ?>
                                <li>
                                    <a href="<?php echo esc_url($dd_filter_link(['flavour' => $is_act ? null : $k])); ?>" class="dd-sb-item <?php echo $is_act ? 'is-active' : ''; ?>">
                                        <span class="dd-sb-check"></span>
                                        <span class="dd-sb-lbl"><?php echo esc_html($lbl); ?></span>
                                        <span class="dd-sb-cnt">(<?php echo (int) $cnt_flavour[$k]; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="dd-sb-acc <?php echo $f_cake_size !== '' ? 'is-open' : ''; ?>">
                    <button type="button" class="dd-sb-acc-btn" aria-expanded="<?php echo $f_cake_size !== '' ? 'true' : 'false'; ?>">
                        <span>Size</span>
                        <span class="dd-sb-toggle-ico"></span>
                    </button>
                    <div class="dd-sb-acc-body">
                        <ul class="dd-sb-list">
                            <?php foreach (['slice-jar' => 'Slice / Jar', '500g' => '500g', '1kg' => '1 Kg'] as $k => $lbl) :
                                $is_act = ($f_cake_size === $k);
                                ?>
                                <li>
                                    <a href="<?php echo esc_url($dd_filter_link(['cake_size' => $is_act ? null : $k])); ?>" class="dd-sb-item <?php echo $is_act ? 'is-active' : ''; ?>">
                                        <span class="dd-sb-check"></span>
                                        <span class="dd-sb-lbl"><?php echo esc_html($lbl); ?></span>
                                        <span class="dd-sb-cnt">(<?php echo (int) $cnt_cake_size[$k]; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 4. Occasion [+] -->
            <div class="dd-sb-acc <?php echo $f_occasion !== '' ? 'is-open' : ''; ?>">
                <button type="button" class="dd-sb-acc-btn" aria-expanded="<?php echo $f_occasion !== '' ? 'true' : 'false'; ?>">
                    <span>Occasion</span>
                    <span class="dd-sb-toggle-ico"></span>
                </button>
                <div class="dd-sb-acc-body">
                    <ul class="dd-sb-list">
                        <?php foreach (['birthday' => 'Birthday', 'anniversary' => 'Anniversary', 'festival' => 'Festival', 'corporate-gifting' => 'Corporate Gifting'] as $k => $lbl) :
                            $is_act = ($f_occasion === $k);
                            ?>
                            <li>
                                <a href="<?php echo esc_url($dd_filter_link(['occasion' => $is_act ? null : $k])); ?>" class="dd-sb-item <?php echo $is_act ? 'is-active' : ''; ?>">
                                    <span class="dd-sb-check"></span>
                                    <span class="dd-sb-lbl"><?php echo esc_html($lbl); ?></span>
                                    <span class="dd-sb-cnt">(<?php echo (int) $cnt_occasion[$k]; ?>)</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- 5. Dietary [+] -->
            <div class="dd-sb-acc <?php echo $f_dietary !== '' ? 'is-open' : ''; ?>">
                <button type="button" class="dd-sb-acc-btn" aria-expanded="<?php echo $f_dietary !== '' ? 'true' : 'false'; ?>">
                    <span>Dietary</span>
                    <span class="dd-sb-toggle-ico"></span>
                </button>
                <div class="dd-sb-acc-body">
                    <ul class="dd-sb-list">
                        <?php foreach (['eggless' => 'Eggless', 'sugar-free' => 'Sugar Free'] as $k => $lbl) :
                            $is_act = ($f_dietary === $k);
                            ?>
                            <li>
                                <a href="<?php echo esc_url($dd_filter_link(['dietary' => $is_act ? null : $k])); ?>" class="dd-sb-item <?php echo $is_act ? 'is-active' : ''; ?>">
                                    <span class="dd-sb-check"></span>
                                    <span class="dd-sb-lbl"><?php echo esc_html($lbl); ?></span>
                                    <span class="dd-sb-cnt">(<?php echo (int) $cnt_dietary[$k]; ?>)</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- Right Product Area — Exact Home Page Card Design -->
        <div class="dd-shop-main">
            <div class="dd-shop-topbar">
                <div class="dd-shop-sort-row">
                    <span class="dd-shop-result-count">Showing <?php echo (int) $total_filtered; ?> product<?php echo $total_filtered === 1 ? '' : 's'; ?></span>
                    <form method="get" action="<?php echo esc_url($shop_url); ?>" class="dd-shop-sort-form">
                        <?php
                        foreach (['s', 'post_type', 'filter_cat', 'min_price', 'max_price', 'choco_type', 'flavour', 'cake_size', 'occasion', 'dietary'] as $hk) {
                            if (isset($_GET[$hk]) && $_GET[$hk] !== '') {
                                echo '<input type="hidden" name="' . esc_attr($hk) . '" value="' . esc_attr(sanitize_text_field(wp_unslash($_GET[$hk]))) . '">';
                            }
                        }
                        ?>
                        <select name="orderby" onchange="this.form.submit()" aria-label="Sort products">
                            <option value="popularity" <?php selected($f_orderby === '' ? 'popularity' : $f_orderby, 'popularity'); ?>>Popularity</option>
                            <option value="default" <?php selected($f_orderby, 'default'); ?>>Default sorting</option>
                            <option value="price" <?php selected($f_orderby, 'price'); ?>>Price: Low to High</option>
                            <option value="price-desc" <?php selected($f_orderby, 'price-desc'); ?>>Price: High to Low</option>
                            <option value="date" <?php selected($f_orderby, 'date'); ?>>Newest First</option>
                        </select>
                    </form>
                </div>
            </div>

            <?php if (!empty($filtered_products)) : ?>
                <div class="dd-fa-grid dd-shop-fa-grid">
                    <?php foreach ($filtered_products as $idx => $fp) {
                        if (function_exists('dd_render_fa_card')) {
                            dd_render_fa_card($fp, $idx);
                        }
                    } ?>
                </div>
            <?php else : ?>
                <div class="dd-no-results-center">
                    <div class="dd-nr-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            <line x1="8" y1="11" x2="14" y2="11"/>
                        </svg>
                    </div>
                    <h3>No products found</h3>
                    <p>Try adjusting your price range or clearing a filter to see more treats.</p>
                    <a href="<?php echo esc_url($shop_url); ?>" class="dd-nr-clear-btn">&times; Clear all filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    (function () {
        var sb = document.querySelector('.dd-sidebar-modern');
        if (sb && !sb.dataset.ddBound) {
            sb.dataset.ddBound = '1';
            sb.addEventListener('click', function (e) {
                var btn = e.target.closest('.dd-sb-acc-btn');
                if (btn) {
                    e.preventDefault();
                    e.stopPropagation();
                    var acc = btn.closest('.dd-sb-acc');
                    if (acc) {
                        var isOpen = acc.classList.toggle('is-open');
                        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    }
                    return;
                }
                var bar = e.target.closest('.dd-hist-bar');
                if (bar) {
                    e.preventDefault();
                    var form = document.getElementById('dd-price-slider-form');
                    var hMin = document.getElementById('dd-hidden-min');
                    var hMax = document.getElementById('dd-hidden-max');
                    if (form && hMin && hMax) {
                        hMin.value = bar.getAttribute('data-min');
                        hMax.value = bar.getAttribute('data-max');
                        form.submit();
                    }
                }
            });
        }

        var minI = document.getElementById('dd-range-min');
        var maxI = document.getElementById('dd-range-max');
        var bars = document.querySelectorAll('.dd-hist-bar');
        function syncHistBars() {
            if (!minI || !maxI) return;
            var lo = parseInt(minI.value, 10), hi = parseInt(maxI.value, 10);
            if (lo > hi) { var t = lo; lo = hi; hi = t; }
            bars.forEach(function (bar) {
                var bm = parseInt(bar.getAttribute('data-min'), 10);
                var bx = parseInt(bar.getAttribute('data-max'), 10);
                bar.classList.toggle('is-in-range', bx > lo && bm < hi);
            });
        }
        if (minI) minI.addEventListener('input', syncHistBars);
        if (maxI) maxI.addEventListener('input', syncHistBars);
    })();
    </script>

<?php else : ?>
    <div class="dd-container dd-pdp-shell">
        <div class="dd-breadcrumbs">
            <?php woocommerce_breadcrumb(['delimiter' => ' <span class="dd-crumb-sep">&rsaquo;</span> ']); ?>
        </div>
        <?php woocommerce_content(); ?>
    </div>
<?php endif; ?>

<?php get_footer(); ?>
