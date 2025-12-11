<?php
/**
 * CTA Banner Block Template.
 */

// Support custom classes/ID
$className = 'acf-wizard-cta-banner';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}

$headline = get_field('headline');
$subtext = get_field('subtext') ?: 'I\'m currently open to new opportunities and would love to discuss how I can help your team succeed.';
$button_text = get_field('button_text');
$button_link = get_field('button_link');
$features = get_field('features');

// Default features if none provided
if (!$features) {
    $features = array(
        array('text' => 'Remote Friendly'),
        array('text' => 'Available for Contract'),
        array('text' => 'Full-time Opportunities'),
    );
}
?>

<div class="<?php echo esc_attr($className); ?>">
    <div class="acf-wizard-cta-container">
        <?php if ($headline): ?>
            <h2 class="acf-wizard-cta-headline" <?php echo acf_inline_text_editing_attrs('headline'); ?>>
                <?php echo esc_html($headline); ?></h2>
        <?php endif; ?>

        <p class="acf-wizard-cta-subtext" <?php echo acf_inline_text_editing_attrs('subtext'); ?>>
            <?php echo esc_html($subtext); ?></p>

        <?php if ($button_text && $button_link): ?>
            <a href="<?php echo esc_url($button_link); ?>" class="acf-wizard-cta-button">
                <span <?php echo acf_inline_text_editing_attrs('button_text'); ?>><?php echo esc_html($button_text); ?></span>
            </a>
        <?php endif; ?>

        <?php if ($features): ?>
            <div class="acf-wizard-cta-features">
                <?php foreach ($features as $feature): ?>
                    <div class="acf-wizard-cta-feature"><?php echo esc_html($feature['text']); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>