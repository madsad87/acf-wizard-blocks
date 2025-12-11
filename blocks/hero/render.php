<?php
/**
 * Hero Block Template.
 */

$headline = get_field('headline') ?: 'Sales Engineer | Tech Enthusiast | Cloud Computing Specialist';
$subheadline = get_field('subheadline') ?: 'Exploring the intersection of sales engineering, emerging AI technologies, and cloud infrastructure. Sharing insights on WordPress, SaaS, and the evolving tech landscape.';
$cta_text = get_field('cta_text') ?: 'View My Work';
$cta_link = get_field('cta_link') ?: '#about';
$bg_image = get_field('background_image');

$bg_style = '';
if ($bg_image) {
    $bg_style = 'background-image: url(' . esc_url($bg_image['url']) . ');';
}

// Support custom classes/ID
$className = 'acf-wizard-hero';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}
?>

<div class="<?php echo esc_attr($className); ?>" style="<?php echo esc_attr($bg_style); ?>" <?php echo acf_inline_toolbar_editing_attrs(['background_image']); ?>>
    <div class="acf-wizard-hero-content">
        <h1 class="acf-wizard-hero-headline" <?php echo acf_inline_text_editing_attrs('headline'); ?>>
            <?php echo esc_html($headline); ?></h1>
        <p class="acf-wizard-hero-subheadline" <?php echo acf_inline_text_editing_attrs('subheadline'); ?>>
            <?php echo esc_html($subheadline); ?></p>
        <a href="<?php echo esc_url($cta_link); ?>" class="acf-wizard-hero-cta">
            <span <?php echo acf_inline_text_editing_attrs('cta_text'); ?>><?php echo esc_html($cta_text); ?></span>
        </a>
    </div>
</div>