<?php
/**
 * Testimonials Block Template.
 */

// Support custom classes/ID
$className = 'acf-wizard-testimonials';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}
?>

<div class="<?php echo esc_attr($className); ?>">
    <div class="acf-wizard-testimonials-container">
        <div class="acf-wizard-testimonials-header">
            <h2 class="acf-wizard-testimonials-title">What Our Clients Say</h2>
            <p class="acf-wizard-testimonials-subtitle">Trusted by small businesses across the country</p>
        </div>
        <div class="acf-wizard-testimonials-grid">
            <?php
            if (have_rows('testimonials')):
                while (have_rows('testimonials')):
                    the_row();
                    $quote = get_sub_field('quote');
                    $author = get_sub_field('author');
                    $role = get_sub_field('role');
                    $avatar = get_sub_field('avatar');
                    ?>
                    <div class="acf-wizard-testimonial-card">
                        <div class="acf-wizard-testimonial-stars"></div>
                        <p class="acf-wizard-testimonial-quote" <?php echo acf_inline_text_editing_attrs('quote'); ?>><?php echo esc_html($quote); ?></p>
                        <div class="acf-wizard-testimonial-author-wrapper">
                            <?php if ($avatar): ?>
                                <img src="<?php echo esc_url($avatar); ?>" alt="<?php echo esc_attr($author); ?>"
                                    class="acf-wizard-testimonial-avatar" <?php echo acf_inline_toolbar_editing_attrs(['avatar']); ?>>
                            <?php endif; ?>
                            <div class="acf-wizard-testimonial-author-info">
                                <div class="acf-wizard-testimonial-author" <?php echo acf_inline_text_editing_attrs('author'); ?>><?php echo esc_html($author); ?></div>
                                <div class="acf-wizard-testimonial-role" <?php echo acf_inline_text_editing_attrs('role'); ?>><?php echo esc_html($role); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
            else:
                echo '<p>Add testimonials via the block settings.</p>';
            endif;
            ?>
        </div>
    </div>
</div>