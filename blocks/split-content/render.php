<?php
/**
 * Split Content Block Template.
 */

// Support custom classes/ID
$className = 'acf-wizard-split-content';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}

$headline = get_field('headline');
$content = get_field('content');
$image = get_field('image');
$image_position = get_field('image_position') ?: 'right';
?>

<div class="<?php echo esc_attr($className); ?>">
    <div class="acf-wizard-split-container">
        <div class="acf-wizard-split-grid <?php echo $image_position === 'left' ? 'image-left' : ''; ?>">
            <div class="acf-wizard-split-content-wrapper">
                <?php if ($headline): ?>
                    <h2 class="acf-wizard-split-headline" <?php echo acf_inline_text_editing_attrs('headline'); ?>>
                        <?php echo esc_html($headline); ?></h2>
                <?php endif; ?>
                <?php if ($content): ?>
                    <div class="acf-wizard-split-text"><?php echo wp_kses_post($content); ?></div>
                <?php endif; ?>
            </div>
            <div class="acf-wizard-split-image-wrapper">
                <?php if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>"
                        alt="<?php echo esc_attr($image['alt'] ?: $headline); ?>" class="acf-wizard-split-image" <?php echo acf_inline_toolbar_editing_attrs(['image']); ?>>
                <?php else: ?>
                    <img src="<?php echo ACF_WIZARD_URL; ?>assets/images/split-image.png"
                        alt="<?php echo esc_attr($headline); ?>" class="acf-wizard-split-image">
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>