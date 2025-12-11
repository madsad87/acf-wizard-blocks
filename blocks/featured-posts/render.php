<?php
/**
 * Featured Posts Block Template.
 * Display latest or featured blog posts.
 */

$section_title = get_field('section_title') ?: 'Latest from the Blog';
$number_of_posts = get_field('number_of_posts') ?: 3;
$post_selection = get_field('post_selection') ?: 'latest';
$layout = get_field('layout') ?: 'grid';

$className = 'acf-wizard-featured-posts';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
$className .= ' acf-wizard-featured-posts-' . $layout;

// Query posts
$args = array(
    'post_type' => 'post',
    'posts_per_page' => $number_of_posts,
    'post_status' => 'publish',
);

// Handle post selection
if ($post_selection === 'featured') {
    $args['meta_query'] = array(
        array(
            'key' => 'featured_post',
            'value' => '1',
            'compare' => '='
        )
    );
}

$query = new WP_Query($args);
?>

<section class="<?php echo esc_attr($className); ?>">
    <div class="acf-wizard-container">
        <h2 class="acf-wizard-featured-posts-heading"><?php echo esc_html($section_title); ?></h2>

        <?php if ($query->have_posts()): ?>
            <div class="acf-wizard-featured-posts-grid">
                <?php while ($query->have_posts()):
                    $query->the_post(); ?>
                    <article class="acf-wizard-featured-posts-card">
                        <?php if (has_post_thumbnail()): ?>
                            <div class="acf-wizard-featured-posts-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('large'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="acf-wizard-featured-posts-content">
                            <!-- Meta -->
                            <div class="acf-wizard-featured-posts-meta">
                                <span class="acf-wizard-featured-posts-date">
                                    <?php echo get_the_date(); ?>
                                </span>
                                <?php
                                $categories = get_the_category();
                                if (!empty($categories)):
                                    ?>
                                    <span class="acf-wizard-featured-posts-category">
                                        <?php echo esc_html($categories[0]->name); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Title -->
                            <h3 class="acf-wizard-featured-posts-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <!-- Excerpt -->
                            <div class="acf-wizard-featured-posts-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                            </div>

                            <!-- Read More -->
                            <a href="<?php the_permalink(); ?>" class="acf-wizard-featured-posts-link">
                                Read More
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="acf-wizard-featured-posts-empty">No posts found. Start writing to see them here!</p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </div>
</section>