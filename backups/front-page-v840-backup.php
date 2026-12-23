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

$custom_cols = get_option('dd_home_collections_custom');
if (is_array($custom_cols) && !empty($custom_cols)) {
    $collections = $custom_cols;
} else {
    $collections = [
        ['title' => 'Chocolates',     'url' => $col_url . '?cat=dark-chocolates',            'img' => dd_photo_uri('dd-prod-truffles.jpg')],
        ['title' => 'Cheesecakes',    'url' => home_url('/product-category/cheesecakes/'),    'img' => dd_photo_uri('dd-prod-cheesecake.jpg')],
        ['title' => 'Gift Boxes',     'url' => home_url('/gifting/'),                         'img' => dd_photo_uri('dd-prod-gift-luxury.jpg')],
        ['title' => 'Special Treats', 'url' => home_url('/product-category/special-treats/'), 'img' => dd_photo_uri('dd-prod-praline-bites.jpg')],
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
        'limit'   => 8,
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
    $testimonials[] = [
        'name'   => $tp->post_title,
        'role'   => get_post_meta($tp->ID, '_dd_testi_role', true) ?: 'Verified Buyer',
        'rating' => max(1, min(5, (int) (get_post_meta($tp->ID, '_dd_testi_rating', true) ?: 5))),
        'quote'  => wp_strip_all_tags($tp->post_content),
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

<!-- 3. Our Delicious Collection — 4 Category Cards -->
<section class="dd-section">
    <div class="dd-container">
        <div class="dd-ornate-heading">
            <span class="dd-line"></span>
            <h2>Our Delicious Collection</h2>
            <span class="dd-line"></span>
        </div>

        <div class="dd-cat-grid-4 dd-cat-grid-float">
            <?php foreach ($collections as $cat) : ?>
                <a href="<?php echo esc_url($cat['url']); ?>" class="dd-cat-card dd-cat-card-float">
                    <div class="dd-cat-photo">
                        <img src="<?php echo esc_url($cat['img']); ?>" alt="<?php echo esc_attr($cat['title']); ?>">
                    </div>
                    <div class="dd-cat-float-pill">
                        <span><?php echo esc_html($cat['title']); ?></span>
                        <span class="dd-cat-arrow" aria-hidden="true">&rarr;</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. Bestselling Chocolates & Cheesecakes — 2 Rows (8 Products) -->
<?php if (!empty($featured_products)) : ?>
<section class="dd-section dd-section-hairline">
    <div class="dd-container">
        <div class="dd-sec-flex">
            <div>
                <h2 class="dd-serif-h2">Bestselling Chocolates &amp; Cheesecakes</h2>
                <p class="dd-sec-sub">Small-batch truffles, stone-conched single-origin bars &amp; eggless cheesecakes</p>
            </div>
            <a href="<?php echo esc_url($shop_url); ?>" class="dd-link-cocoa">View All 20 Creations &rarr;</a>
        </div>
        <div class="dd-grid-4">
            <?php foreach ($featured_products as $fp) {
                dd_render_product_card($fp, 'black');
            } ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. Redesigned Warm Linen Editorial Craft Section (Refined contrast without dark slab) -->
<section class="dd-section dd-craft-band-warm">
    <div class="dd-container">
        <div class="dd-craft-panel-v2">
            <div class="dd-craft-v2-left">
                <span class="dd-showcase-kicker">CLEAN-LABEL ARTISANAL CRAFT</span>
                <h2 class="dd-serif-h2">Crafted Without Compromises</h2>
                <p>Inspired by traditional Indian tree-to-bar chocolatiers, we conche South Indian cacao beans for 48 hours and pair them with pure cocoa butter, palm jaggery options, and 100% eggless cream cheese.</p>
                <div class="dd-cacao-pills dd-cacao-pills-v2">
                    <a href="<?php echo esc_url($shop_url . '?filter_cacao=73-single-origin'); ?>">73% Single-Origin</a>
                    <a href="<?php echo esc_url($shop_url . '?filter_cacao=64-dark'); ?>">64% Citrus &amp; Spice</a>
                    <a href="<?php echo esc_url($shop_url . '?filter_cacao=55-mylk'); ?>">55% Hazelnut Mylk</a>
                    <a href="<?php echo esc_url($shop_url . '?filter_dietary=refined-sugar-free'); ?>">Palm Jaggery / Sugar-Free</a>
                    <a href="<?php echo esc_url($shop_url . '?filter_dietary=vegan-plant-based'); ?>">Vegan / Plant-Based</a>
                    <a href="<?php echo esc_url($shop_url . '?filter_dietary=100-eggless'); ?>">100% Eggless</a>
                </div>
            </div>
            <div class="dd-craft-v2-right">
                <div class="dd-craft-v2-photo">
                    <img src="<?php echo esc_url(dd_photo_uri('dd-prod-dark-bar.jpg')); ?>" alt="73% Single-Origin Stone-Conched Dark Chocolate">
                </div>
                <div class="dd-craft-stats-v2">
                    <div class="dd-stat-tile-v2">
                        <strong>48 hrs</strong>
                        <span>Stone Conching</span>
                    </div>
                    <div class="dd-stat-tile-v2">
                        <strong>0%</strong>
                        <span>Palm Oil / Fillers</span>
                    </div>
                    <div class="dd-stat-tile-v2">
                        <strong>100%</strong>
                        <span>Eggless Studio</span>
                    </div>
                    <div class="dd-stat-tile-v2">
                        <strong>Chilled</strong>
                        <span>Gel-Pack Dispatch</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Loved by Chocolate Purists — Auto-Sliding 8-Testimonial Carousel with Avatars -->
<section class="dd-section dd-section-hairline">
    <div class="dd-container">
        <div class="dd-ornate-heading">
            <span class="dd-line"></span>
            <h2>Loved by Chocolate Purists</h2>
            <span class="dd-line"></span>
        </div>

        <div class="dd-testi-carousel" id="dd-testi-carousel" aria-label="Customer Testimonials">
            <button type="button" class="dd-testi-arrow dd-testi-prev" aria-label="Previous testimonials">&lsaquo;</button>
            <div class="dd-testi-viewport">
                <div class="dd-testi-track" id="dd-testi-track">
                    <?php foreach ($testimonials as $t) :
                        $t_stars = str_repeat('★', $t['rating']) . str_repeat('☆', max(0, 5 - $t['rating']));
                        ?>
                        <blockquote class="dd-quote-card dd-testi-slide">
                            <div class="dd-stars"><?php echo esc_html($t_stars); ?></div>
                            <p>"<?php echo esc_html($t['quote']); ?>"</p>
                            <footer class="dd-testi-author">
                                <?php if (!empty($t['photo'])) : ?>
                                    <img src="<?php echo esc_url($t['photo']); ?>" alt="<?php echo esc_attr($t['name']); ?>" class="dd-avatar-svg" style="object-fit:cover;">
                                <?php else : ?>
                                    <?php echo dd_avatar_svg($t); ?>
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo esc_html($t['name']); ?></strong>
                                    <span><?php echo esc_html($t['role']); ?></span>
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

<!-- 7. NEW Section: A Gift for Every Celebration (Exact match to uploaded screenshot 1) -->
<section class="dd-section dd-section-hairline">
    <div class="dd-container">
        <div class="dd-showcase-card">
            <div class="dd-showcase-head">
                <span class="dd-showcase-kicker">GIFTING STUDIO</span>
                <h2>A Gift for Every Celebration</h2>
                <p>Handcrafted boxes, a handwritten card, and melt-free delivery.</p>
            </div>

            <div class="dd-gift-occ-grid">
                <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-gift-occ-card">
                    <span class="dd-gift-occ-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5.8 11.3 2 22l10.7-3.79"/><path d="M4 3h.01"/><path d="M22 8h.01"/><path d="M15 2h.01"/><path d="M22 20h.01"/><path d="m22 2-2.24.75a2.9 2.9 0 0 0-1.96 3.12c.1.86-.57 1.63-1.45 1.63h-.38c-.86 0-1.6.6-1.76 1.44L14 10"/><path d="m22 13-.82-.33c-.86-.34-1.82.2-1.98 1.11c-.11.7-.72 1.22-1.43 1.22H17"/><path d="m11 2 .33.82c.34.86-.2 1.82-1.11 1.98C9.52 4.9 9 5.52 9 6.23V7"/><path d="M11 13c1.93 1.93 2.83 4.17 2 5-.83.83-3.07-.07-5-2-1.93-1.93-2.83-4.17-2-5 .83-.83 3.07.07 5 2Z"/></svg>
                    </span>
                    <strong>Festive &amp; Diwali</strong>
                    <span>From ₹899</span>
                </a>
                <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-gift-occ-card">
                    <span class="dd-gift-occ-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    </span>
                    <strong>Weddings &amp; Anniversaries</strong>
                    <span>From ₹1,499</span>
                </a>
                <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="dd-gift-occ-card">
                    <span class="dd-gift-occ-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/><path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/><path d="M2 21h20"/><path d="M7 8v3"/><path d="M12 8v3"/><path d="M17 8v3"/><path d="M7 4h.01"/><path d="M12 4h.01"/><path d="M17 4h.01"/></svg>
                    </span>
                    <strong>Birthdays</strong>
                    <span>From ₹1,199</span>
                </a>
                <a href="<?php echo esc_url(home_url('/contact-us/?tab=contact')); ?>" class="dd-gift-occ-card">
                    <span class="dd-gift-occ-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    </span>
                    <strong>Corporate &amp; Bulk</strong>
                    <span>25+ boxes</span>
                </a>
            </div>

            <div class="dd-bulk-cta-bar">
                <div>
                    <strong>Ordering for your team or clients?</strong>
                    <span>Custom branding, handwritten cards and a dedicated gifting advisor.</span>
                </div>
                <a href="<?php echo esc_url(home_url('/contact-us/?tab=contact')); ?>" class="dd-btn dd-btn-gold dd-bulk-btn">Get a Bulk Quote</a>
            </div>
        </div>
    </div>
</section>

<!-- 8. NEW Section: From Our Kitchen to Your Door, Perfectly Cool (Exact match to uploaded screenshot 2) -->
<section class="dd-section dd-section-hairline">
    <div class="dd-container">
        <div class="dd-showcase-card">
            <div class="dd-showcase-head">
                <span class="dd-showcase-kicker">THE MELT-FREE PROMISE</span>
                <h2>From Our Kitchen to Your Door, Perfectly Cool</h2>
                <p>Chocolate and cheesecake need care while travelling. Here is how we handle it.</p>
            </div>

            <div class="dd-melt-steps">
                <div class="dd-melt-step">
                    <span class="dd-melt-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" x2="18" y1="17" y2="17"/></svg>
                    </span>
                    <span class="dd-melt-lbl">STEP 1</span>
                    <strong>Made fresh to order</strong>
                    <p>Small batches, crafted in Chennai</p>
                </div>
                <div class="dd-melt-step">
                    <span class="dd-melt-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="2" x2="22" y1="12" y2="12"/><line x1="12" x2="12" y1="2" y2="22"/><path d="m20 16-4-4 4-4"/><path d="m4 8 4 4-4 4"/><path d="m16 4-4 4-4-4"/><path d="m8 20 4-4 4 4"/></svg>
                    </span>
                    <span class="dd-melt-lbl">STEP 2</span>
                    <strong>Chilled and sealed</strong>
                    <p>Set to the right temperature</p>
                </div>
                <div class="dd-melt-step">
                    <span class="dd-melt-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                    </span>
                    <span class="dd-melt-lbl">STEP 3</span>
                    <strong>Gel-pack packaging</strong>
                    <p>Insulated box keeps it cool</p>
                </div>
                <div class="dd-melt-step">
                    <span class="dd-melt-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
                    </span>
                    <span class="dd-melt-lbl">STEP 4</span>
                    <strong>Delivered intact</strong>
                    <p>Fast dispatch across India</p>
                </div>
            </div>

            <div class="dd-melt-trust-bar">
                <div><?php echo aura_icon('shield', 'aura-icon-sm'); ?> <span>Arrived melted? Free replacement</span></div>
                <div>
                    <svg class="aura-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Live order tracking</span>
                </div>
                <div><?php echo aura_icon('truck', 'aura-icon-sm'); ?> <span>Free shipping above ₹999</span></div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
