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

    // Register blocks using block.json (ACF v3)
    $blocks = [
        'header',
        'hero',
        'features',
        'split-content',
        'testimonials',
        'cta-banner',
        'footer',
        'about-intro',
        'experience-timeline',
        'featured-posts'
    ];

    foreach ($blocks as $block) {
        register_block_type(ACF_WIZARD_PATH . 'blocks/' . $block);
    }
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
