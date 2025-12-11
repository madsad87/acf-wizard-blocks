<?php
/**
 * Plugin Name: ACF Wizard Blocks
 * Description: A suite of modern, stylish ACF blocks for building versatile homepages.
 * Version: 1.0.0
 * Author: ACF Wizard
 * Text Domain: acf-wizard-blocks
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ACF_WIZARD_PATH', plugin_dir_path(__FILE__));
define('ACF_WIZARD_URL', plugin_dir_url(__FILE__));

/**
 * Register Custom Block Category
 */
function acf_wizard_block_category($categories, $post)
{
    return array_merge(
        $categories,
        array(
            array(
                'slug' => 'acf-wizard',
                'title' => __('ACF Wizard', 'acf-wizard-blocks'),
            ),
        )
    );
}
add_filter('block_categories_all', 'acf_wizard_block_category', 10, 2);

/**
 * Register ACF Blocks
 */
function acf_wizard_register_blocks()
{
    // Check if ACF function exists
    if (!function_exists('acf_register_block_type')) {
        return;
    }

    // Header Block
    acf_register_block_type(array(
        'name' => 'wizard-header',
        'title' => __('Wizard Header'),
        'description' => __('Professional header with navigation and CTA.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/header/render.php',
        'category' => 'acf-wizard',
        'icon' => 'admin-site-alt3',
        'keywords' => array('header', 'navigation', 'menu'),
        'supports' => array(
            'align' => array('full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/header/style.css',
    ));

    // Hero Block
    acf_register_block_type(array(
        'name' => 'wizard-hero',
        'title' => __('Wizard Hero'),
        'description' => __('A modern full-width hero section with background image and CTA.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/hero/render.php',
        'category' => 'acf-wizard',
        'icon' => 'cover-image',
        'keywords' => array('hero', 'banner', 'cover'),
        'supports' => array(
            'align' => array('full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/hero/style.css',
    ));

    // Features Block
    acf_register_block_type(array(
        'name' => 'wizard-features',
        'title' => __('Wizard Features'),
        'description' => __('Display features in a responsive grid.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/features/render.php',
        'category' => 'acf-wizard',
        'icon' => 'grid-view',
        'keywords' => array('features', 'grid', 'services'),
        'supports' => array(
            'align' => array('wide', 'full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/features/style.css',
    ));

    // Split Content Block
    acf_register_block_type(array(
        'name' => 'wizard-split-content',
        'title' => __('Wizard Split Content'),
        'description' => __('50/50 layout with image and content.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/split-content/render.php',
        'category' => 'acf-wizard',
        'icon' => 'align-pull-left',
        'keywords' => array('split', 'content', 'image'),
        'supports' => array(
            'align' => array('wide', 'full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/split-content/style.css',
    ));

    // Testimonials Block
    acf_register_block_type(array(
        'name' => 'wizard-testimonials',
        'title' => __('Wizard Testimonials'),
        'description' => __('Display customer testimonials.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/testimonials/render.php',
        'category' => 'acf-wizard',
        'icon' => 'format-quote',
        'keywords' => array('testimonials', 'reviews', 'quotes'),
        'supports' => array(
            'align' => array('wide', 'full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/testimonials/style.css',
    ));

    // CTA Banner Block
    acf_register_block_type(array(
        'name' => 'wizard-cta-banner',
        'title' => __('Wizard CTA Banner'),
        'description' => __('A bold call-to-action banner.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/cta-banner/render.php',
        'category' => 'acf-wizard',
        'icon' => 'megaphone',
        'keywords' => array('cta', 'call to action', 'banner'),
        'supports' => array(
            'align' => array('full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/cta-banner/style.css',
    ));

    // Footer Block
    acf_register_block_type(array(
        'name' => 'wizard-footer',
        'title' => __('Wizard Footer'),
        'description' => __('Professional footer with links and social media.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/footer/render.php',
        'category' => 'acf-wizard',
        'icon' => 'admin-page',
        'keywords' => array('footer', 'links', 'social'),
        'supports' => array(
            'align' => array('full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/footer/style.css',
    ));

    // About Intro Block
    acf_register_block_type(array(
        'name' => 'wizard-about-intro',
        'title' => __('Wizard About Intro'),
        'description' => __('Professional introduction with photo, title, and bio.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/about-intro/render.php',
        'category' => 'acf-wizard',
        'icon' => 'id',
        'keywords' => array('about', 'intro', 'profile', 'bio'),
        'supports' => array(
            'align' => array('wide', 'full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/about-intro/style.css',
    ));

    // Experience Timeline Block
    acf_register_block_type(array(
        'name' => 'wizard-experience-timeline',
        'title' => __('Wizard Experience Timeline'),
        'description' => __('Display career history in a visual timeline.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/experience-timeline/render.php',
        'category' => 'acf-wizard',
        'icon' => 'list-view',
        'keywords' => array('experience', 'timeline', 'career', 'resume'),
        'supports' => array(
            'align' => array('wide', 'full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/experience-timeline/style.css',
    ));

    // Featured Posts Block
    acf_register_block_type(array(
        'name' => 'wizard-featured-posts',
        'title' => __('Wizard Featured Posts'),
        'description' => __('Display latest or featured blog posts.'),
        'render_template' => ACF_WIZARD_PATH . 'blocks/featured-posts/render.php',
        'category' => 'acf-wizard',
        'icon' => 'admin-post',
        'keywords' => array('posts', 'blog', 'featured', 'articles'),
        'supports' => array(
            'align' => array('wide', 'full'),
        ),
        'enqueue_style' => ACF_WIZARD_URL . 'blocks/featured-posts/style.css',
    ));
}
add_action('acf/init', 'acf_wizard_register_blocks');

/**
 * Load ACF Fields
 */
require_once ACF_WIZARD_PATH . 'includes/register-fields.php';
require_once ACF_WIZARD_PATH . 'includes/register-patterns.php';

/**
 * Enqueue Global Styles
 */
function acf_wizard_enqueue_assets()
{
    wp_enqueue_style(
        'acf-wizard-global',
        ACF_WIZARD_URL . 'assets/css/global.css',
        array(),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'acf_wizard_enqueue_assets');
