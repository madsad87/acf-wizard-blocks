<?php
/**
 * Features Block Template.
 */

// Support custom classes/ID
$className = 'acf-wizard-features';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}
?>

<div class="<?php echo esc_attr($className); ?>">
    <div class="acf-wizard-features-container">
        <div class="acf-wizard-features-grid">
            <?php
            if (have_rows('features')):
                while (have_rows('features')):
                    the_row();
                    $icon = get_sub_field('icon');
                    $title = get_sub_field('title');
                    $desc = get_sub_field('description');
                    ?>
                    <div class="acf-wizard-feature-card">
                        <?php if ($icon): ?>
                            <div class="acf-wizard-feature-icon-wrapper">
                                <img src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($title); ?>"
                                    class="acf-wizard-feature-icon" <?php echo acf_inline_toolbar_editing_attrs(['icon']); ?>>
                            </div>
                        <?php endif; ?>
                        <h3 class="acf-wizard-feature-title" <?php echo acf_inline_text_editing_attrs('title'); ?>>
                            <?php echo esc_html($title); ?></h3>
                        <p class="acf-wizard-feature-description" <?php echo acf_inline_text_editing_attrs('description'); ?>>
                            <?php echo esc_html($desc); ?></p>
                    </div>
                    <?php
                endwhile;
            else:
                // Fallback for preview
                echo '<p>Add features via the block settings.</p>';
            endif;
            ?>
        </div>
    </div>
</div>