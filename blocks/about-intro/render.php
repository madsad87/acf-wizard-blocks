<?php
/**
 * About Intro Block Template.
 * Professional introduction with photo, title, and bio.
 */

$profile_image = get_field('profile_image');
$name = get_field('name') ?: get_bloginfo('name');
$title = get_field('professional_title') ?: 'Sales Engineer';
$bio = get_field('bio') ?: 'Passionate about technology, cloud computing, and helping businesses succeed with innovative solutions.';
$stats = get_field('stats');
$primary_cta_text = get_field('primary_cta_text') ?: 'Download Resume';
$primary_cta_link = get_field('primary_cta_link') ?: '#resume';
$secondary_cta_text = get_field('secondary_cta_text') ?: 'Contact Me';
$secondary_cta_link = get_field('secondary_cta_link') ?: '#contact';

$className = 'acf-wizard-about-intro';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!$profile_image) {
    $className .= ' acf-wizard-about-intro-no-image';
}
?>

<section class="<?php echo esc_attr($className); ?>" id="about">
    <div class="acf-wizard-container">
        <div class="acf-wizard-about-intro-content">
            <!-- Profile Image -->
            <?php if ($profile_image): ?>
                <div class="acf-wizard-about-intro-image">
                    <img src="<?php echo esc_url($profile_image['url']); ?>"
                        alt="<?php echo esc_attr($profile_image['alt'] ?: $name); ?>" <?php echo acf_inline_toolbar_editing_attrs(['profile_image']); ?> />
                </div>
            <?php endif; ?>

            <!-- Text Content -->
            <div class="acf-wizard-about-intro-text">
                <h2 class="acf-wizard-about-intro-name" <?php echo acf_inline_text_editing_attrs('name'); ?>>
                    <?php echo esc_html($name); ?></h2>
                <p class="acf-wizard-about-intro-title" <?php echo acf_inline_text_editing_attrs('professional_title'); ?>><?php echo esc_html($title); ?></p>

                <div class="acf-wizard-about-intro-bio">
                    <?php echo wp_kses_post($bio); ?>
                </div>

                <!-- Stats -->
                <?php if ($stats): ?>
                    <div class="acf-wizard-about-intro-stats">
                        <?php foreach ($stats as $stat): ?>
                            <div class="acf-wizard-about-intro-stat">
                                <span class="acf-wizard-about-intro-stat-value" <?php echo acf_inline_text_editing_attrs('value'); ?>>
                                    <?php echo esc_html($stat['value']); ?>
                                </span>
                                <span class="acf-wizard-about-intro-stat-label" <?php echo acf_inline_text_editing_attrs('label'); ?>>
                                    <?php echo esc_html($stat['label']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- CTAs -->
                <div class="acf-wizard-about-intro-actions">
                    <a href="<?php echo esc_url($primary_cta_link); ?>"
                        class="acf-wizard-button acf-wizard-button-primary">
                        <span <?php echo acf_inline_text_editing_attrs('primary_cta_text'); ?>><?php echo esc_html($primary_cta_text); ?></span>
                    </a>
                    <a href="<?php echo esc_url($secondary_cta_link); ?>"
                        class="acf-wizard-button acf-wizard-button-secondary">
                        <span <?php echo acf_inline_text_editing_attrs('secondary_cta_text'); ?>><?php echo esc_html($secondary_cta_text); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>