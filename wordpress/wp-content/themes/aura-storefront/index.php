<?php
defined('ABSPATH') || exit;
get_header();
?>

<div class="aura-container aura-page-shell">
    <?php if (have_posts()) : ?>
        <div class="aura-post-list">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('aura-post-card'); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="aura-post-excerpt"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <div class="aura-empty-state">
            <h2>Nothing found</h2>
            <p>No content matched your query. Try exploring our shop catalog.</p>
            <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/')); ?>" class="aura-btn aura-btn-primary">Visit Shop</a>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
