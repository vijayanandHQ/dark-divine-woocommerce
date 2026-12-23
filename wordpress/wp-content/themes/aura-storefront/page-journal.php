<?php
/**
 * Template Name: Journal / Blog Page
 * Standalone Modern Editorial Blog with 15 Rich Stories & Scroll-Triggered Skeleton Lazy Load
 */
defined('ABSPATH') || exit;
get_header();

$posts = get_posts([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 24,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

$fallback_photos = [
    'dd-hero-bars.jpg', 'dd-hero-cheesecake.jpg', 'dd-prod-truffles.jpg',
    'dd-prod-jaggery-bar.jpg', 'dd-prod-dark-bar.jpg', 'dd-prod-hot-chocolate.jpg',
    'dd-prod-praline-bites.jpg', 'dd-prod-orange-dark.jpg', 'dd-hero-gifting.jpg',
    'dd-prod-white-truffles.jpg', 'dd-prod-milk-bar.jpg', 'dd-prod-blueberry-cheesecake.jpg',
    'dd-prod-fudge-brownie.jpg', 'dd-prod-assorted-box.jpg', 'dd-prod-mango-chilli.jpg',
];
?>

<?php
dd_render_page_hero([
    'crumb'    => 'Blog',
    'word1'    => 'Chocolate',
    'word2'    => 'Journal',
    'subtitle' => 'Behind-the-scenes craft, South Indian cacao harvests, pairing notes & eggless cheesecake wisdom.',
    'icon'     => 'blog',
]);
?>

<div class="dd-container dd-section">
    <?php if (!empty($posts)) :
        $lead = $posts[0];
        $rest = array_slice($posts, 1);
        $lead_photo_meta = get_post_meta($lead->ID, '_dd_story_photo', true) ?: $fallback_photos[0];
        $lead_img = has_post_thumbnail($lead) ? get_the_post_thumbnail_url($lead, 'large') : dd_photo_uri($lead_photo_meta);
        $lead_tag = get_post_meta($lead->ID, '_dd_story_tag', true) ?: 'BEAN TO BAR';
        ?>
        <!-- Featured Lead Article -->
        <article class="dd-blog-lead">
            <a href="<?php echo esc_url(get_permalink($lead)); ?>" class="dd-blog-lead-img">
                <img src="<?php echo esc_url($lead_img); ?>" alt="<?php echo esc_attr($lead->post_title); ?>">
                <span class="dd-blog-badge">FEATURED STORY</span>
            </a>
            <div class="dd-blog-lead-body">
                <div class="dd-blog-meta">
                    <span><?php echo esc_html($lead_tag); ?></span>
                    <span>&middot;</span>
                    <span><?php echo esc_html(get_the_date('M j, Y', $lead)); ?></span>
                    <span>&middot;</span>
                    <span>4 min read</span>
                </div>
                <h2><a href="<?php echo esc_url(get_permalink($lead)); ?>"><?php echo esc_html($lead->post_title); ?></a></h2>
                <p><?php echo esc_html(wp_trim_words($lead->post_excerpt ?: wp_strip_all_tags($lead->post_content), 36)); ?></p>
                <a href="<?php echo esc_url(get_permalink($lead)); ?>" class="dd-btn dd-btn-black dd-btn-sm">Read Full Story &rarr;</a>
            </div>
        </article>

        <!-- Scroll-Loaded 3-Column Blog Article Grid (Shows 6 initially, lazy-reveals remaining with Shimmer Skeleton) -->
        <?php if (!empty($rest)) : ?>
            <div class="dd-blog-grid" id="dd-blog-grid" data-total="<?php echo esc_attr(count($rest)); ?>">
                <?php foreach ($rest as $i => $bp) :
                    $pmeta = get_post_meta($bp->ID, '_dd_story_photo', true) ?: $fallback_photos[($i + 1) % count($fallback_photos)];
                    $img = has_post_thumbnail($bp) ? get_the_post_thumbnail_url($bp, 'medium_large') : dd_photo_uri($pmeta);
                    $tag = get_post_meta($bp->ID, '_dd_story_tag', true) ?: 'CHOCOLATIER NOTES';
                    $is_hidden = $i >= 6;
                    ?>
                    <article class="dd-blog-card <?php echo $is_hidden ? 'dd-blog-pending' : ''; ?>" <?php echo $is_hidden ? 'hidden' : ''; ?>>
                        <a href="<?php echo esc_url(get_permalink($bp)); ?>" class="dd-blog-card-img">
                            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($bp->post_title); ?>">
                        </a>
                        <div class="dd-blog-card-body">
                            <div class="dd-blog-meta">
                                <span><?php echo esc_html($tag); ?></span>
                                <span>&middot;</span>
                                <span><?php echo esc_html(get_the_date('M j, Y', $bp)); ?></span>
                            </div>
                            <h3><a href="<?php echo esc_url(get_permalink($bp)); ?>"><?php echo esc_html($bp->post_title); ?></a></h3>
                            <p><?php echo esc_html(wp_trim_words($bp->post_excerpt ?: wp_strip_all_tags($bp->post_content), 22)); ?></p>
                            <a href="<?php echo esc_url(get_permalink($bp)); ?>" class="dd-blog-readmore">Read Story &rarr;</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Scroll Skeleton Placeholder + Observer Sentinel -->
            <div class="dd-blog-skeleton" id="dd-blog-skeleton" hidden aria-hidden="true">
                <?php for ($k = 0; $k < 3; $k++) : ?>
                    <div class="dd-skel-card dd-skel-blog-card">
                        <div class="dd-skel-img dd-skel-blog-img dd-shimmer"></div>
                        <div class="dd-skel-line dd-skel-w40 dd-shimmer"></div>
                        <div class="dd-skel-line dd-skel-w75 dd-shimmer"></div>
                        <div class="dd-skel-line dd-skel-w75 dd-shimmer"></div>
                    </div>
                <?php endfor; ?>
            </div>
            <div id="dd-blog-sentinel" aria-hidden="true"></div>
        <?php endif; ?>
    <?php else : ?>
        <p>Fresh stories from our chocolate kitchen are coming soon.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
