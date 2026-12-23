<?php
/**
 * Dark Divine 1. Home Page — Pure Gallery White (#FFFFFF) Layout
 * Includes: Full-width 62s Hero Video, Marquee Strip, 4 Collections, 8 Bestsellers (2 rows),
 * Craft Panel, Auto-Sliding 8-Testimonial Carousel with Avatars,
 * "A Gift for Every Celebration", and "From Our Kitchen to Your Door, Perfectly Cool".
 */
defined('ABSPATH') || exit;
get_header();

$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$col_url  = home_url('/collections/');

$all_wc_cats = get_terms([
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
    'exclude'    => [get_option('default_product_cat')],
    'orderby'    => 'name',
    'order'      => 'ASC',
]);
$collections = [];
if (!is_wp_error($all_wc_cats) && !empty($all_wc_cats)) {
    foreach ($all_wc_cats as $wc_cat) {
        $thumb_id = get_term_meta($wc_cat->term_id, 'thumbnail_id', true);
        $img_url  = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'medium_large') : '';
        if (!$img_url) {
            $slug = strtolower($wc_cat->slug);
            if (strpos($slug, 'cheese') !== false) $img_url = dd_photo_uri('dd-prod-cheesecake.jpg');
            elseif (strpos($slug, 'gift') !== false) $img_url = dd_photo_uri('dd-prod-gift-luxury.jpg');
            elseif (strpos($slug, 'special') !== false) $img_url = dd_photo_uri('dd-prod-praline-bites.jpg');
            elseif (strpos($slug, 'white') !== false) $img_url = dd_photo_uri('dd-prod-white-truffles.jpg');
            elseif (strpos($slug, 'milk') !== false) $img_url = dd_photo_uri('dd-prod-milk-bar.jpg');
            else $img_url = dd_photo_uri('dd-prod-truffles.jpg');
        }
        $collections[] = [
            'title' => $wc_cat->name,
            'url'   => add_query_arg('filter_cat', $wc_cat->slug, $shop_url),
            'img'   => $img_url,
        ];
    }
}
if (empty($collections)) {
    $collections = [
        ['title' => 'Chocolates',     'url' => add_query_arg('filter_cat', 'chocolates', $shop_url),     'img' => dd_photo_uri('dd-prod-truffles.jpg')],
        ['title' => 'Cheesecakes',    'url' => add_query_arg('filter_cat', 'cheesecakes', $shop_url),    'img' => dd_photo_uri('dd-prod-cheesecake.jpg')],
        ['title' => 'Gift Boxes',     'url' => add_query_arg('filter_cat', 'gift-boxes', $shop_url),     'img' => dd_photo_uri('dd-prod-gift-luxury.jpg')],
        ['title' => 'Special Treats', 'url' => add_query_arg('filter_cat', 'special-treats', $shop_url), 'img' => dd_photo_uri('dd-prod-praline-bites.jpg')],
    ];
}

$featured_products = [];
if (get_option('dd_home_bestsellers_saved') === '1' && function_exists('wc_get_product')) {
    foreach ((array) get_option('dd_home_bestsellers_ids', []) as $bs_id) {
        $bs_p = wc_get_product((int) $bs_id);
        if ($bs_p && $bs_p->get_status() === 'publish') $featured_products[] = $bs_p;
    }
} elseif (function_exists('wc_get_products')) {
    $featured_products = wc_get_products([
        'limit'   => 20,
        'status'  => 'publish',
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ]);
}

$marquee_items = [
    '100% EGGLESS & GELATIN-FREE',
    'SINGLE-ORIGIN SOUTH INDIAN CACAO',
    'MELT-FREE INSULATED DISPATCH',
    'FREE SHIPPING ABOVE ₹999',
    'USE CODE WELCOME15 FOR 15% OFF',
    'ZERO PALM OIL & PRESERVATIVES',
    'HANDCRAFTED DAILY IN CHENNAI',
    'COMPLIMENTARY CALLIGRAPHY GIFT CARD',
];

$testi_posts = get_posts([
    'post_type'      => 'dd_testimonial',
    'post_status'    => 'publish',
    'posts_per_page' => 20,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);
$avatar_palettes = [
    ['bg' => '#E8D5C4', 'fg' => '#4A2511', 'hair' => '#2B140C', 'skin' => '#D4A373'],
    ['bg' => '#F3E5D8', 'fg' => '#5C2C16', 'hair' => '#1F1410', 'skin' => '#E0B08A'],
    ['bg' => '#E6DDD5', 'fg' => '#3D1E10', 'hair' => '#2E1A12', 'skin' => '#DCAA82'],
    ['bg' => '#EAE0D5', 'fg' => '#4A2511', 'hair' => '#1A120F', 'skin' => '#C9956B'],
];
$testimonials = [];
foreach ($testi_posts as $idx => $tp) {
    $pal = $avatar_palettes[$idx % count($avatar_palettes)];
    $q_txt = wp_strip_all_tags($tp->post_content);
    $r_txt = get_post_meta($tp->ID, '_dd_testi_role', true) ?: 'Verified Buyer';
    $cat = (stripos($q_txt, 'cheesecake') !== false || stripos($q_txt, 'cake') !== false || stripos($q_txt, 'ganache') !== false) ? 'cake' : 'chocolate';
    $testimonials[] = [
        'name'   => $tp->post_title,
        'role'   => $r_txt,
        'cat'    => $cat,
        'rating' => max(1, min(5, (int) (get_post_meta($tp->ID, '_dd_testi_rating', true) ?: 5))),
        'quote'  => $q_txt,
        'photo'  => has_post_thumbnail($tp->ID) ? get_the_post_thumbnail_url($tp->ID, 'thumbnail') : '',
        'bg'     => $pal['bg'],
        'fg'     => $pal['fg'],
        'hair'   => $pal['hair'],
        'skin'   => $pal['skin'],
    ];
}
if (empty($testimonials)) {
    $testimonials = [
        ['name' => 'Ananya Krishnan', 'role' => 'Verified Buyer · Chennai', 'rating' => 5, 'photo' => '', 'bg' => '#E8D5C4', 'fg' => '#4A2511', 'hair' => '#2B140C', 'skin' => '#D4A373', 'quote' => 'Velvety, deep cocoa richness without any waxy aftertaste. Reached from Chennai completely cool and intact!'],
    ];
}

function dd_avatar_svg($t) {
    $skin = esc_attr($t['skin']);
    $hair = esc_attr($t['hair']);
    $fg   = esc_attr($t['fg']);
    $bg   = esc_attr($t['bg']);
    return '<svg class="dd-avatar-svg" viewBox="0 0 64 64" aria-hidden="true">'
        . '<circle cx="32" cy="32" r="32" fill="' . $bg . '"/>'
        . '<path d="M12 64c2-13 11-20 20-20s18 7 20 20H12z" fill="' . $fg . '"/>'
        . '<circle cx="32" cy="24" r="14" fill="' . $hair . '"/>'
        . '<circle cx="32" cy="27" r="11" fill="' . $skin . '"/>'
        . '<path d="M21 25c2-6 8-9 11-9 5 0 9 3 11 9-3-3-7-4-11-4s-8 1-11 4z" fill="' . $hair . '"/>'
        . '<circle cx="28" cy="27" r="1.4" fill="#2B140C"/>'
        . '<circle cx="36" cy="27" r="1.4" fill="#2B140C"/>'
        . '<path d="M28 32c1.5 2 6.5 2 8 0" fill="none" stroke="#5A2E1B" stroke-width="1.5" stroke-linecap="round"/>'
        . '</svg>';
}
?>

<!-- 1. Full-Width 62-Second Cinematic Video Hero (Matches Bon Fiction Full-Bleed Video Style) -->
<section class="dd-hero-full" aria-label="Dark Divine Artisanal Chocolate &amp; Cheesecake Film">
    <video class="dd-hero-full-video" autoplay muted loop playsinline preload="auto" poster="<?php echo esc_url(dd_photo_uri('dd-hero-cheesecake.jpg')); ?>">
        <source src="<?php echo esc_url(dd_photo_uri('dd-hero-film.mp4')); ?>" type="video/mp4">
        <img src="<?php echo esc_url(dd_photo_uri('dd-hero-cheesecake.jpg')); ?>" alt="Dark Divine Artisanal Chocolate &amp; Cheesecake">
    </video>
    <div class="dd-hero-full-scrim"></div>
    <div class="dd-container dd-hero-full-content">
        <span class="dd-hero-full-kicker">SOUTH INDIAN SINGLE-ORIGIN CACAO &amp; EGGLESS PATISSERIE</span>
        <h1>Indulge in <em class="dd-hero-full-em">Pure Bliss</em></h1>
        <p>Handcrafted bean-to-bar chocolates, velvety dark truffles, and 100% eggless baked cheesecakes — delivered melt-free across India.</p>
        <div class="dd-hero-cta-row">
            <a href="<?php echo esc_url($shop_url); ?>" class="dd-btn dd-btn-gold dd-btn-lg">Shop Now &rarr;</a>
            <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-btn dd-btn-hero-outline dd-btn-lg">Explore Gifting</a>
        </div>
    </div>
</section>

<!-- 1b. Infinite Scrolling Marquee Strip (Inspired by thychocolates.com) -->
<div class="dd-marquee" aria-label="Dark Divine Highlights">
    <div class="dd-marquee-track">
        <?php for ($loop = 0; $loop < 2; $loop++) : ?>
            <div class="dd-marquee-group" <?php echo $loop === 1 ? 'aria-hidden="true"' : ''; ?>>
                <?php foreach ($marquee_items as $mitem) : ?>
                    <span class="dd-marquee-item"><?php echo esc_html($mitem); ?></span>
                    <span class="dd-marquee-dot" aria-hidden="true">&#10022;</span>
                <?php endforeach; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>

<!-- 2. 4-Column Trust Pillars Strip on Pure White -->
<section class="dd-trust-band">
    <div class="dd-container dd-trust-grid">
        <div class="dd-trust-card">
            <span class="dd-trust-ico"><?php echo aura_icon('award', 'aura-icon'); ?></span>
            <span>Premium Quality<br>Ingredients</span>
        </div>
        <div class="dd-trust-card">
            <span class="dd-trust-ico"><?php echo aura_icon('heart', 'aura-icon'); ?></span>
            <span>Handcrafted<br>with Love</span>
        </div>
        <div class="dd-trust-card">
            <span class="dd-trust-ico"><?php echo aura_icon('sparkles', 'aura-icon'); ?></span>
            <span>100% Eggless &amp;<br>Freshly Made</span>
        </div>
        <div class="dd-trust-card">
            <span class="dd-trust-ico"><?php echo aura_icon('shield', 'aura-icon'); ?></span>
            <span>Melt-Free &amp;<br>Secure Payments</span>
        </div>
    </div>
</section>

<!-- 3. Our Delicious Collection — Luxury Chocolate Banner & All Categories -->
<section class="dd-section dd-col-showcase-sec">
    <div class="dd-container">
        <div class="dd-col-sc-head">
            <div class="dd-col-sc-line-row">
                <span class="dd-col-sc-line"></span>
                <span class="dd-col-sc-eyebrow">Our Delicious</span>
                <span class="dd-col-sc-line"></span>
            </div>
            <h2>Collection</h2>
            <p class="dd-col-sc-sub">Indulge in the finest chocolates and delightful treats</p>
            <div class="dd-col-sc-heart-row" aria-hidden="true">
                <span class="dd-col-sc-line-sm"></span>
                <span>&#9829;</span>
                <span class="dd-col-sc-line-sm"></span>
            </div>
        </div>

        <div class="dd-col-sc-grid">
            <?php
            $col_taglines = [
                'Chocolates'     => 'Rich Taste. Pure Happiness.',
                'Cheesecakes'    => 'Creamy. Dreamy. Delicious.',
                'Gift Boxes'     => 'Share the Sweetness.',
                'Special Treats' => 'Little Bites. Big Joy.',
            ];
            foreach ($collections as $c_idx => $cat) :
                $c_title = $cat['title'];
                $c_sub = $col_taglines[$c_title] ?? 'Handcrafted with Pure Cacao.';
                $is_accent = ($c_idx % 4 === 1);
                ?>
                <a href="<?php echo esc_url($cat['url']); ?>" class="dd-col-sc-card">
                    <div class="dd-col-sc-photo">
                        <img src="<?php echo esc_url($cat['img']); ?>" alt="<?php echo esc_attr($c_title); ?>">
                    </div>
                    <div class="dd-col-sc-wave">
                        <div class="dd-col-sc-info">
                            <span class="dd-col-sc-ico" aria-hidden="true"><?php echo aura_icon($c_idx % 4 === 2 ? 'bag' : ($c_idx % 4 === 3 ? 'star' : 'sparkles'), 'aura-icon'); ?></span>
                            <div>
                                <strong><?php echo esc_html($c_title); ?></strong>
                                <small><?php echo esc_html($c_sub); ?></small>
                            </div>
                        </div>
                        <span class="dd-col-sc-btn <?php echo $is_accent ? 'is-accent' : ''; ?>">Explore &rarr;</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. Bestselling Chocolates & Cheesecakes — Category Filter Pills + Hover-Gallery Cards -->
<?php if (!empty($featured_products)) :
    $bs_cats = get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'exclude'    => [get_option('default_product_cat')],
        'number'     => 8,
    ]);
    ?>
<section class="dd-section dd-section-hairline" id="dd-bs-section">
    <div class="dd-container">
        <div class="dd-sec-flex">
            <div>
                <h2 class="dd-serif-h2">Bestselling Chocolates &amp; Cheesecakes</h2>
                <p class="dd-sec-sub">Small-batch truffles, stone-conched single-origin bars &amp; eggless cheesecakes</p>
            </div>
            <a href="<?php echo esc_url($shop_url); ?>" class="dd-link-cocoa">View All Creations &rarr;</a>
        </div>

        <?php if (!is_wp_error($bs_cats) && !empty($bs_cats)) : ?>
            <div class="dd-fa-cat-bar" id="dd-fa-cat-bar" role="tablist" aria-label="Filter Bestsellers by Category">
                <button type="button" class="dd-fa-cat-pill is-active" data-cat="all">All</button>
                <?php foreach ($bs_cats as $bc) : ?>
                    <button type="button" class="dd-fa-cat-pill" data-cat="<?php echo esc_attr($bc->slug); ?>"><?php echo esc_html($bc->name); ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="dd-fa-grid" id="dd-fa-bs-grid">
            <?php foreach ($featured_products as $fp_idx => $fp) {
                dd_render_fa_card($fp, $fp_idx);
            } ?>
        </div>

        <div class="dd-fa-skel-grid" id="dd-fa-bs-skel" hidden aria-hidden="true">
            <?php for ($sk = 0; $sk < 4; $sk++) : ?>
                <div class="dd-skel-card">
                    <div class="dd-skel-img dd-shimmer"></div>
                    <div class="dd-skel-line dd-skel-w75 dd-shimmer"></div>
                    <div class="dd-skel-line dd-skel-w40 dd-shimmer"></div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. Made with Care. Crafted to Delight. (Real HTML Content + Seamless Blended Cheesecake/Truffles Artwork) -->
<section class="dd-section dd-mwc-sec">
    <div class="dd-container">
        <div class="dd-mwc-seamless">
            <div class="dd-mwc-bg-img" style="background-image:url('<?php echo esc_url(dd_photo_uri('dd-mwc-visual.jpg')); ?>');" aria-hidden="true"></div>
            <div class="dd-mwc-fg">
                <div class="dd-mwc-kicker">
                    <span></span>
                    <strong>OUR CRAFT &amp; QUALITY</strong>
                    <span></span>
                </div>
                <h2>Made with Care.<br><em>Crafted to Delight.</em></h2>
                <p>Thoughtfully crafted chocolates and 100% eggless cheesecakes, made in small batches.</p>
                <div class="dd-mwc-grid">
                    <div class="dd-mwc-tile">
                        <span class="dd-mwc-ico" aria-hidden="true"><?php echo aura_icon('sparkles', 'aura-icon'); ?></span>
                        <span>48-hour<br>stone conching</span>
                    </div>
                    <div class="dd-mwc-tile">
                        <span class="dd-mwc-ico" aria-hidden="true"><?php echo aura_icon('heart', 'aura-icon'); ?></span>
                        <span>100% eggless<br>cheesecakes</span>
                    </div>
                    <div class="dd-mwc-tile">
                        <span class="dd-mwc-ico" aria-hidden="true"><?php echo aura_icon('award', 'aura-icon'); ?></span>
                        <span>South Indian<br>cacao</span>
                    </div>
                    <div class="dd-mwc-tile">
                        <span class="dd-mwc-ico" aria-hidden="true"><?php echo aura_icon('shield', 'aura-icon'); ?></span>
                        <span>No palm oil<br>or fillers</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Loved by our customers — Modern Testimonial Carousel (No Tabs, All Scroll One-by-One) -->
<section class="dd-section dd-testi-v2-sec">
    <div class="dd-container">
        <div class="dd-testi-v2-head">
            <h2>Loved by our customers</h2>
            <p>Real stories. Sweet happiness.</p>
        </div>

        <div class="dd-testi-carousel" id="dd-testi-carousel" aria-label="Customer Testimonials">
            <button type="button" class="dd-testi-arrow dd-testi-prev" aria-label="Previous testimonials">&lsaquo;</button>
            <div class="dd-testi-viewport">
                <div class="dd-testi-track" id="dd-testi-track">
                    <?php foreach ($testimonials as $t) :
                        $t_stars = str_repeat('★', $t['rating']) . str_repeat('☆', max(0, 5 - $t['rating']));
                        ?>
                        <blockquote class="dd-quote-card dd-testi-slide dd-testi-v2-card">
                            <div class="dd-tv2-top">
                                <div class="dd-tv2-stars" aria-label="<?php echo esc_attr($t['rating']); ?> out of 5 stars"><?php echo esc_html($t_stars); ?></div>
                                <span class="dd-tv2-qmark" aria-hidden="true">&ldquo;</span>
                            </div>
                            <p class="dd-tv2-quote"><?php echo esc_html($t['quote']); ?></p>
                            <footer class="dd-testi-author dd-tv2-author">
                                <?php if (!empty($t['photo'])) : ?>
                                    <img src="<?php echo esc_url($t['photo']); ?>" alt="<?php echo esc_attr($t['name']); ?>" class="dd-avatar-svg" style="object-fit:cover;">
                                <?php else : ?>
                                    <?php echo dd_avatar_svg($t); ?>
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo esc_html($t['name']); ?></strong>
                                    <span class="dd-tv2-badge">&#10003; <?php echo esc_html($t['role']); ?></span>
                                </div>
                            </footer>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="button" class="dd-testi-arrow dd-testi-next" aria-label="Next testimonials">&rsaquo;</button>
        </div>
        <div class="dd-testi-dots" id="dd-testi-dots" role="tablist" aria-label="Testimonial slides"></div>
    </div>
</section>

<!-- 7. Make Every Moment Sweeter (Matches uploaded Screenshot 3 top section) -->
<section class="dd-section dd-mms-sec">
    <div class="dd-container">
        <div class="dd-mms-head">
            <div class="dd-mms-title-row">
                <span class="dd-mms-line"></span>
                <h2>Make Every <em>Moment Sweeter.</em></h2>
                <span class="dd-mms-line"></span>
            </div>
            <p>Thoughtful chocolate and cheesecake gifts for the moments worth celebrating.</p>
        </div>

        <div class="dd-mms-grid">
            <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-mms-card">
                <div class="dd-mms-img"><img src="<?php echo esc_url(dd_photo_uri('dd-prod-gift-luxury.jpg')); ?>" alt="Birthdays"></div>
                <div class="dd-mms-lbl"><?php echo aura_icon('sparkles', 'aura-icon-sm'); ?><span>Birthdays</span></div>
            </a>
            <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-mms-card">
                <div class="dd-mms-img"><img src="<?php echo esc_url(dd_photo_uri('dd-prod-cheesecake.jpg')); ?>" alt="Weddings &amp; Anniversaries"></div>
                <div class="dd-mms-lbl"><?php echo aura_icon('heart', 'aura-icon-sm'); ?><span>Weddings &amp; Anniversaries</span></div>
            </a>
            <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-mms-card">
                <div class="dd-mms-img"><img src="<?php echo esc_url(dd_photo_uri('dd-prod-assorted-box.jpg')); ?>" alt="Festive Gifting"></div>
                <div class="dd-mms-lbl"><?php echo aura_icon('award', 'aura-icon-sm'); ?><span>Festive Gifting</span></div>
            </a>
            <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="dd-mms-card">
                <div class="dd-mms-img"><img src="<?php echo esc_url(dd_photo_uri('dd-hero-gifting.jpg')); ?>" alt="Corporate Gifts"></div>
                <div class="dd-mms-lbl"><?php echo aura_icon('bag', 'aura-icon-sm'); ?><span>Corporate Gifts</span></div>
            </a>
        </div>

        <div class="dd-mms-cta-row">
            <span class="dd-mms-line"></span>
            <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-mms-cta-btn">Explore Gifting &rarr;</a>
            <span class="dd-mms-line"></span>
        </div>
    </div>
</section>

<!-- 8. Freshly Made. Carefully Packed. Delivered with Care. (Real HTML/CSS + 4 Cropped Studio Illustrations) -->
<section class="dd-section dd-fm-v2-sec">
    <div class="dd-container">
        <div class="dd-fm-v2-top-divider">
            <span class="dd-fm-v2-line"></span>
            <span class="dd-fm-v2-pill"><?php echo aura_icon('sparkles', 'aura-icon-sm'); ?> Freshness &amp; Care</span>
            <span class="dd-fm-v2-line"></span>
        </div>

        <div class="dd-fm-v2-head">
            <h2>Freshly Made. <em>Carefully Packed.</em> Delivered with Care.</h2>
            <p>Special care for chocolates and cheesecakes, from our Chennai kitchen to your doorstep.</p>
        </div>

        <div class="dd-fm-v2-steps">
            <div class="dd-fm-v2-step">
                <span class="dd-fm-v2-num">1</span>
                <div class="dd-fm-v2-img"><img src="<?php echo esc_url(dd_photo_uri('dd-step-1.jpg')); ?>" alt="Made fresh in small batches"></div>
                <div class="dd-fm-v2-lbl">1. Made fresh<br>in small batches</div>
            </div>
            <span class="dd-fm-v2-arrow" aria-hidden="true">&rarr;</span>
            <div class="dd-fm-v2-step">
                <span class="dd-fm-v2-num">2</span>
                <div class="dd-fm-v2-img"><img src="<?php echo esc_url(dd_photo_uri('dd-step-2.jpg')); ?>" alt="Chilled and prepared"></div>
                <div class="dd-fm-v2-lbl">2. Chilled and<br>prepared</div>
            </div>
            <span class="dd-fm-v2-arrow" aria-hidden="true">&rarr;</span>
            <div class="dd-fm-v2-step">
                <span class="dd-fm-v2-num">3</span>
                <div class="dd-fm-v2-img"><img src="<?php echo esc_url(dd_photo_uri('dd-step-3.jpg')); ?>" alt="Insulated gel-pack packaging"></div>
                <div class="dd-fm-v2-lbl">3. Insulated, gel-pack<br>packaging</div>
            </div>
            <span class="dd-fm-v2-arrow" aria-hidden="true">&rarr;</span>
            <div class="dd-fm-v2-step">
                <span class="dd-fm-v2-num">4</span>
                <div class="dd-fm-v2-img"><img src="<?php echo esc_url(dd_photo_uri('dd-step-4.jpg')); ?>" alt="Delivered with care"></div>
                <div class="dd-fm-v2-lbl">4. Delivered with care</div>
            </div>
        </div>

        <div class="dd-fm-v2-trust">
            <div><?php echo aura_icon('sparkles', 'aura-icon-sm'); ?><span>Melt-free<br>Packaging</span></div>
            <span class="dd-fm-v2-sep">|</span>
            <div><?php echo aura_icon('shield', 'aura-icon-sm'); ?><span>Secure Checkout</span></div>
            <span class="dd-fm-v2-sep">|</span>
            <div><?php echo aura_icon('truck', 'aura-icon-sm'); ?><span>Order Tracking</span></div>
        </div>

        <div class="dd-fm-v2-tagline">
            <span class="dd-fm-v2-line"></span>
            <em>Indulge in Happiness</em>
            <span class="dd-fm-v2-line"></span>
        </div>
    </div>
</section>

<?php get_footer(); ?>
