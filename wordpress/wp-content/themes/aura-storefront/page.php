<?php
/**
 * Generic Page Wrapper (powers Cart, Checkout, My Account, Wishlist, Compare, Track Order, Policies)
 */
defined('ABSPATH') || exit;
get_header();
$is_commerce_flow = function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page());
?>

<div class="dd-container dd-page-shell <?php echo $is_commerce_flow ? 'dd-commerce-shell' : ''; ?>">
    <?php while (have_posts()) : the_post(); ?>
        <?php if (!function_exists('is_cart') || !is_cart()) : ?>
            <header class="dd-page-head-clean">
                <div class="dd-breadcrumbs">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                    <span class="dd-crumb-sep">&rsaquo;</span>
                    <span><?php the_title(); ?></span>
                </div>
                <h1 class="dd-serif-h1"><?php the_title(); ?></h1>
            </header>
        <?php endif; ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('dd-page-article'); ?>>
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
