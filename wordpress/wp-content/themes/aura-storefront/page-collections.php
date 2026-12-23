<?php
/**
 * Template Name: Chocolate Collection Page
 * Dark Divine 4. Collection / Category Page — Instant AJAX Tab Switching with Shimmer Skeleton
 */
defined('ABSPATH') || exit;
get_header();

$active_cat = isset($_GET['cat']) ? sanitize_title(wp_unslash($_GET['cat'])) : 'all';

$tabs = [
    'all'              => 'All',
    'dark-chocolates'  => 'Dark Chocolates',
    'milk-chocolates'  => 'Milk Chocolates',
    'white-chocolates' => 'White Chocolates',
    'cheesecakes'      => 'Cheesecakes',
    'gift-boxes'       => 'Gift Boxes',
    'special-treats'   => 'Special Treats',
];

$args = [
    'limit'   => 36,
    'status'  => 'publish',
    'orderby' => 'menu_order',
    'order'   => 'ASC',
];
if ($active_cat !== 'all' && isset($tabs[$active_cat])) {
    $args['category'] = [$active_cat];
}
$items = function_exists('wc_get_products') ? wc_get_products($args) : [];
?>

<?php
dd_render_page_hero([
    'crumb'    => 'Collections',
    'word1'    => 'Chocolate',
    'word2'    => 'Collection',
    'subtitle' => 'Discover our handcrafted single-origin dark, milk, white chocolates & artisanal cheesecakes.',
    'icon'     => 'collections',
]);
?>

<div class="dd-container dd-section">
    <div class="dd-col-tabs" id="dd-col-tabs" role="navigation" aria-label="Collection Filters">
        <?php foreach ($tabs as $slug => $label) :
            $url = $slug === 'all' ? home_url('/collections/') : add_query_arg('cat', $slug, home_url('/collections/'));
            ?>
            <a href="<?php echo esc_url($url); ?>" data-cat="<?php echo esc_attr($slug); ?>" class="dd-col-tab <?php echo $active_cat === $slug ? 'is-active' : ''; ?>">
                <?php echo esc_html($label); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div id="dd-col-grid-wrap">
        <div class="dd-fa-grid dd-pdp-fa-grid">
            <?php if (!empty($items)) :
                foreach ($items as $ci => $p) {
                    if (function_exists('dd_render_fa_card')) {
                        dd_render_fa_card($p, $ci);
                    }
                }
            else : ?>
                <p>No creations found in this collection.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
