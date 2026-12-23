<?php
/**
 * Template Name: Gifting Page
 * Dark Divine 5. Gifting Page — Unlimited Dynamic Products (Managed in WP Admin -> Dark Divine -> Gifting Page)
 */
defined('ABSPATH') || exit;
get_header();

$top_products = [];
$bot_products = [];
$is_custom = get_option('dd_gifting_custom_saved') === '1';

if ($is_custom && function_exists('wc_get_product')) {
    foreach ((array) get_option('dd_gifting_section_1', []) as $pid) {
        $p = wc_get_product((int) $pid);
        if ($p && $p->get_status() === 'publish') $top_products[] = $p;
    }
    foreach ((array) get_option('dd_gifting_section_2', []) as $pid) {
        $p = wc_get_product((int) $pid);
        if ($p && $p->get_status() === 'publish') $bot_products[] = $p;
    }
} elseif (function_exists('wc_get_products')) {
    $all_gifts = wc_get_products([
        'limit'    => -1,
        'status'   => 'publish',
        'category' => ['gift-boxes'],
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);
    $top_products = array_slice($all_gifts, 0, 3);
    $bot_products = array_slice($all_gifts, 3);
}
?>

<?php
dd_render_page_hero([
    'crumb'    => 'Gifting',
    'word1'    => 'Luxury',
    'word2'    => 'Gifting',
    'subtitle' => 'Share the sweetness of Dark Divine with luxury ribbon boxes & handwritten calligraphy gift notes.',
    'icon'     => 'gifting',
]);
?>

<div class="dd-container dd-section">
    <?php if (!empty($top_products)) :
        $top_cls = count($top_products) === 2 ? 'dd-fa-grid dd-grid-2' : 'dd-fa-grid dd-grid-3';
        ?>
        <div class="<?php echo esc_attr($top_cls); ?>">
            <?php foreach ($top_products as $gi => $gp) {
                if (function_exists('dd_render_fa_card')) {
                    dd_render_fa_card($gp, $gi);
                }
            } ?>
        </div>
    <?php endif; ?>

    <div class="dd-occasion-banner">
        <div class="dd-occasion-ornament">❦</div>
        <h2>Perfect for Every Occasion</h2>
        <p>Birthdays &middot; Anniversaries &middot; Festivals &amp; More</p>
        <div class="dd-occasion-pills">
            <span>Custom Calligraphy Gift Card Included</span>
            <span>Ribbon-Tied Rigid Presentation Chest</span>
            <span>Melt-Free Insulated Pan-India Delivery</span>
        </div>
    </div>

    <?php if (!empty($bot_products)) :
        $extra_cls = count($bot_products) === 2 ? 'dd-fa-grid dd-grid-2' : 'dd-fa-grid dd-grid-3';
        ?>
        <div class="<?php echo esc_attr($extra_cls); ?>" style="margin-top: 28px;">
            <?php foreach ($bot_products as $gi => $gp) {
                if (function_exists('dd_render_fa_card')) {
                    dd_render_fa_card($gp, $gi);
                }
            } ?>
        </div>
    <?php endif; ?>

    <section class="dd-corp-box">
        <div class="dd-corp-copy">
            <span class="dd-pill-tag">CORPORATE &amp; WEDDING HAMPERS</span>
            <h2 class="dd-serif-h2">Curated Hampers for Teams, Clients &amp; Celebrations</h2>
            <p>Flexible MOQs starting from 15 boxes, custom satin ribbon sleeves, company-logo keepsake cards, GST invoicing, and multi-address dispatch across 20+ Indian cities.</p>
            <div class="dd-corp-actions">
                <a href="<?php echo esc_url(home_url('/contact-us/?tab=contact')); ?>" class="dd-btn dd-btn-black">Request Bulk Quote &rarr;</a>
                <a href="<?php echo esc_url(home_url('/product/custom-4-bar-tasting-anthology/')); ?>" class="dd-btn dd-btn-outline">Build Custom Tasting Box</a>
            </div>
        </div>
        <div class="dd-corp-metrics">
            <div><strong>50+</strong><span>Business Partners</span></div>
            <div><strong>10,000+</strong><span>Gift Boxes Delivered</span></div>
            <div><strong>100%</strong><span>Eggless &amp; GST Invoiced</span></div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
