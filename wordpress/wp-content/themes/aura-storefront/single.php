<?php
/**
 * Single Journal Article Template — Full Width, Rich Studio Imagery & Correct Back Link to /journal/
 */
defined('ABSPATH') || exit;
get_header();

$journal_url = home_url('/journal/');
?>

<section class="dd-white-page-head">
    <div class="dd-container">
        <div class="dd-ed-kicker">
            <span>CHOCOLATE JOURNAL</span>
            <span class="dd-ed-kicker-line"></span>
        </div>
        <h1><?php the_title(); ?></h1>
        <div class="dd-single-meta-row">
            <p class="dd-single-meta-text">Published <?php echo esc_html(get_the_date('M j, Y')); ?> &middot; Dark Divine Chocolatiers &middot; 4 min read</p>
            <a href="<?php echo esc_url($journal_url); ?>" class="dd-single-goback" aria-label="Go back to Blog">
                <span aria-hidden="true">&larr;</span> Go Back
            </a>
        </div>
    </div>
</section>

<div class="dd-container dd-section">
    <?php while (have_posts()) : the_post();
        $pid = get_the_ID();
        $pmeta = get_post_meta($pid, '_dd_story_photo', true) ?: 'dd-hero-bars.jpg';
        $hero_img = has_post_thumbnail($pid) ? get_the_post_thumbnail_url($pid, 'full') : dd_photo_uri($pmeta);
        $tag = get_post_meta($pid, '_dd_story_tag', true) ?: 'BEAN TO BAR';
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('dd-article-full'); ?>>
            <div class="dd-breadcrumbs">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> &rsaquo;
                <a href="<?php echo esc_url($journal_url); ?>">Blog</a> &rsaquo;
                <span><?php the_title(); ?></span>
            </div>

            <div class="dd-art-hero-img">
                <img src="<?php echo esc_url($hero_img); ?>" alt="<?php the_title_attribute(); ?>">
                <span class="dd-blog-badge"><?php echo esc_html($tag); ?></span>
            </div>

            <div class="dd-article-body dd-article-body-full">
                <?php the_content(); ?>
            </div>

            <div class="dd-art-footer-nav">
                <a href="<?php echo esc_url($journal_url); ?>" class="dd-btn dd-btn-outline">&larr; Back to Chocolate Journal</a>
                <a href="<?php echo esc_url(home_url('/shop/')); ?>" class="dd-btn dd-btn-black">Explore Chocolates &rarr;</a>
            </div>
        </article>

        <!-- More Stories Grid -->
        <?php
        $more = get_posts([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'post__not_in'   => [$pid],
            'orderby'        => 'rand',
        ]);
        if (!empty($more)) : ?>
            <section class="dd-more-stories">
                <div class="dd-ornate-heading">
                    <span class="dd-line"></span>
                    <h2>More From Our Journal</h2>
                    <span class="dd-line"></span>
                </div>
                <div class="dd-blog-grid">
                    <?php foreach ($more as $mp) :
                        $mp_photo = get_post_meta($mp->ID, '_dd_story_photo', true) ?: 'dd-prod-truffles.jpg';
                        $mp_img = has_post_thumbnail($mp) ? get_the_post_thumbnail_url($mp, 'medium_large') : dd_photo_uri($mp_photo);
                        $mp_tag = get_post_meta($mp->ID, '_dd_story_tag', true) ?: 'CRAFT NOTES';
                        ?>
                        <article class="dd-blog-card">
                            <a href="<?php echo esc_url(get_permalink($mp)); ?>" class="dd-blog-card-img">
                                <img src="<?php echo esc_url($mp_img); ?>" alt="<?php echo esc_attr($mp->post_title); ?>">
                            </a>
                            <div class="dd-blog-card-body">
                                <div class="dd-blog-meta">
                                    <span><?php echo esc_html($mp_tag); ?></span>
                                    <span>&middot;</span>
                                    <span><?php echo esc_html(get_the_date('M j, Y', $mp)); ?></span>
                                </div>
                                <h3><a href="<?php echo esc_url(get_permalink($mp)); ?>"><?php echo esc_html($mp->post_title); ?></a></h3>
                                <a href="<?php echo esc_url(get_permalink($mp)); ?>" class="dd-blog-readmore">Read Story &rarr;</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
