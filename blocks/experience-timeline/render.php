<?php
/**
 * Experience Timeline Block Template.
 * Display career history in a visual timeline.
 */

$section_title = get_field('section_title') ?: 'Professional Experience';
$experiences = get_field('experiences');

$className = 'acf-wizard-experience-timeline';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
?>

<section class="<?php echo esc_attr($className); ?>" id="experience">
    <div class="acf-wizard-container">
        <h2 class="acf-wizard-experience-timeline-heading" <?php echo acf_inline_text_editing_attrs('section_title'); ?>><?php echo esc_html($section_title); ?></h2>

        <?php if ($experiences): ?>
            <div class="acf-wizard-experience-timeline-list">
                <?php foreach ($experiences as $index => $experience): ?>
                    <div class="acf-wizard-experience-timeline-item">
                        <!-- Timeline Connector -->
                        <div class="acf-wizard-experience-timeline-connector">
                            <div class="acf-wizard-experience-timeline-dot"></div>
                            <?php if ($index < count($experiences) - 1): ?>
                                <div class="acf-wizard-experience-timeline-line"></div>
                            <?php endif; ?>
                        </div>

                        <!-- Content -->
                        <div class="acf-wizard-experience-timeline-content">
                            <!-- Header -->
                            <div class="acf-wizard-experience-timeline-header">
                                <?php if (!empty($experience['company_logo'])): ?>
                                    <div class="acf-wizard-experience-timeline-logo">
                                        <img src="<?php echo esc_url($experience['company_logo']['url']); ?>"
                                            alt="<?php echo esc_attr($experience['company_name']); ?>" <?php echo acf_inline_toolbar_editing_attrs(['company_logo']); ?> />
                                    </div>
                                <?php endif; ?>

                                <div class="acf-wizard-experience-timeline-meta">
                                    <h3 class="acf-wizard-experience-timeline-title" <?php echo acf_inline_text_editing_attrs('job_title'); ?>>
                                        <?php echo esc_html($experience['job_title']); ?>
                                    </h3>
                                    <p class="acf-wizard-experience-timeline-company" <?php echo acf_inline_text_editing_attrs('company_name'); ?>>
                                        <?php echo esc_html($experience['company_name']); ?>
                                    </p>
                                    <p class="acf-wizard-experience-timeline-dates">
                                        <span <?php echo acf_inline_text_editing_attrs('start_date'); ?>><?php echo esc_html($experience['start_date']); ?></span> -
                                        <span <?php echo acf_inline_text_editing_attrs('end_date'); ?>><?php echo esc_html($experience['end_date'] ?: 'Present'); ?></span>
                                    </p>
                                </div>
                            </div>

                            <!-- Description -->
                            <?php if (!empty($experience['description'])): ?>
                                <div class="acf-wizard-experience-timeline-description">
                                    <?php echo wp_kses_post($experience['description']); ?>
                                </div>
                            <?php endif; ?>

                            <!-- Technologies -->
                            <?php if (!empty($experience['technologies'])): ?>
                                <div class="acf-wizard-experience-timeline-technologies" <?php echo acf_inline_text_editing_attrs('technologies'); ?>>
                                    <?php
                                    $techs = array_map('trim', explode(',', $experience['technologies']));
                                    foreach ($techs as $tech):
                                        ?>
                                        <span class="acf-wizard-experience-timeline-tech-tag">
                                            <?php echo esc_html($tech); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="acf-wizard-experience-timeline-empty">No experience added yet. Add your work history through the block
                editor.</p>
        <?php endif; ?>
    </div>
</section>