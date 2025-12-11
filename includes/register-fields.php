<?php
/**
 * Register ACF Field Groups
 */
function acf_wizard_register_field_groups()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // Hero Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_hero',
        'title' => 'Block: Hero',
        'fields' => array(
            array(
                'key' => 'field_hero_headline',
                'label' => 'Headline',
                'name' => 'headline',
                'type' => 'text',
            ),
            array(
                'key' => 'field_hero_subheadline',
                'label' => 'Subheadline',
                'name' => 'subheadline',
                'type' => 'textarea',
            ),
            array(
                'key' => 'field_hero_cta_text',
                'label' => 'CTA Text',
                'name' => 'cta_text',
                'type' => 'text',
            ),
            array(
                'key' => 'field_hero_cta_link',
                'label' => 'CTA Link',
                'name' => 'cta_link',
                'type' => 'url',
            ),
            array(
                'key' => 'field_hero_bg_image',
                'label' => 'Background Image',
                'name' => 'background_image',
                'type' => 'image',
                'return_format' => 'array',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-hero',
                ),
            ),
        ),
    ));

    // Features Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_features',
        'title' => 'Block: Features',
        'fields' => array(
            array(
                'key' => 'field_features_list',
                'label' => 'Features',
                'name' => 'features',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_feature_icon',
                        'label' => 'Icon/Image',
                        'name' => 'icon',
                        'type' => 'image',
                        'return_format' => 'url',
                    ),
                    array(
                        'key' => 'field_feature_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_feature_desc',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-features',
                ),
            ),
        ),
    ));

    // Split Content Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_split',
        'title' => 'Block: Split Content',
        'fields' => array(
            array(
                'key' => 'field_split_headline',
                'label' => 'Headline',
                'name' => 'headline',
                'type' => 'text',
            ),
            array(
                'key' => 'field_split_content',
                'label' => 'Content',
                'name' => 'content',
                'type' => 'wysiwyg',
            ),
            array(
                'key' => 'field_split_image',
                'label' => 'Image',
                'name' => 'image',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_split_position',
                'label' => 'Image Position',
                'name' => 'image_position',
                'type' => 'select',
                'choices' => array(
                    'left' => 'Left',
                    'right' => 'Right',
                ),
                'default_value' => 'right',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-split-content',
                ),
            ),
        ),
    ));

    // Testimonials Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_testimonials',
        'title' => 'Block: Testimonials',
        'fields' => array(
            array(
                'key' => 'field_testimonials_list',
                'label' => 'Testimonials',
                'name' => 'testimonials',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_testi_quote',
                        'label' => 'Quote',
                        'name' => 'quote',
                        'type' => 'textarea',
                    ),
                    array(
                        'key' => 'field_testi_author',
                        'label' => 'Author',
                        'name' => 'author',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_testi_role',
                        'label' => 'Role',
                        'name' => 'role',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_testi_avatar',
                        'label' => 'Avatar',
                        'name' => 'avatar',
                        'type' => 'image',
                        'return_format' => 'url',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-testimonials',
                ),
            ),
        ),
    ));

    // CTA Banner Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_cta',
        'title' => 'Block: CTA Banner',
        'fields' => array(
            array(
                'key' => 'field_cta_headline',
                'label' => 'Headline',
                'name' => 'headline',
                'type' => 'text',
            ),
            array(
                'key' => 'field_cta_button_text',
                'label' => 'Button Text',
                'name' => 'button_text',
                'type' => 'text',
            ),
            array(
                'key' => 'field_cta_subtext',
                'label' => 'Subtext',
                'name' => 'subtext',
                'type' => 'textarea',
                'rows' => 2,
            ),
            array(
                'key' => 'field_cta_features',
                'label' => 'Features/Trust Indicators',
                'name' => 'features',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Feature',
                'sub_fields' => array(
                    array(
                        'key' => 'field_cta_feature_text',
                        'label' => 'Text',
                        'name' => 'text',
                        'type' => 'text',
                    ),
                ),
            ),
            array(
                'key' => 'field_cta_button_link',
                'label' => 'Button Link',
                'name' => 'button_link',
                'type' => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-cta-banner',
                ),
            ),
        ),
    ));

    // About Intro Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_about_intro',
        'title' => 'Block: About Intro',
        'fields' => array(
            array(
                'key' => 'field_about_profile_image',
                'label' => 'Profile Image',
                'name' => 'profile_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_about_name',
                'label' => 'Name',
                'name' => 'name',
                'type' => 'text',
                'instructions' => 'Leave empty to use site name',
            ),
            array(
                'key' => 'field_about_title',
                'label' => 'Professional Title',
                'name' => 'professional_title',
                'type' => 'text',
            ),
            array(
                'key' => 'field_about_bio',
                'label' => 'Bio',
                'name' => 'bio',
                'type' => 'wysiwyg',
                'toolbar' => 'basic',
            ),
            array(
                'key' => 'field_about_stats',
                'label' => 'Stats/Highlights',
                'name' => 'stats',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => array(
                    array(
                        'key' => 'field_stat_value',
                        'label' => 'Value',
                        'name' => 'value',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_stat_label',
                        'label' => 'Label',
                        'name' => 'label',
                        'type' => 'text',
                    ),
                ),
            ),
            array(
                'key' => 'field_about_primary_cta_text',
                'label' => 'Primary CTA Text',
                'name' => 'primary_cta_text',
                'type' => 'text',
            ),
            array(
                'key' => 'field_about_primary_cta_link',
                'label' => 'Primary CTA Link',
                'name' => 'primary_cta_link',
                'type' => 'url',
            ),
            array(
                'key' => 'field_about_secondary_cta_text',
                'label' => 'Secondary CTA Text',
                'name' => 'secondary_cta_text',
                'type' => 'text',
            ),
            array(
                'key' => 'field_about_secondary_cta_link',
                'label' => 'Secondary CTA Link',
                'name' => 'secondary_cta_link',
                'type' => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-about-intro',
                ),
            ),
        ),
    ));

    // Experience Timeline Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_experience',
        'title' => 'Block: Experience Timeline',
        'fields' => array(
            array(
                'key' => 'field_experience_section_title',
                'label' => 'Section Title',
                'name' => 'section_title',
                'type' => 'text',
            ),
            array(
                'key' => 'field_experience_list',
                'label' => 'Experience Items',
                'name' => 'experiences',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_exp_company_logo',
                        'label' => 'Company Logo',
                        'name' => 'company_logo',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                    array(
                        'key' => 'field_exp_job_title',
                        'label' => 'Job Title',
                        'name' => 'job_title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_exp_company_name',
                        'label' => 'Company Name',
                        'name' => 'company_name',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_exp_start_date',
                        'label' => 'Start Date',
                        'name' => 'start_date',
                        'type' => 'text',
                        'instructions' => 'e.g., "January 2020"',
                    ),
                    array(
                        'key' => 'field_exp_end_date',
                        'label' => 'End Date',
                        'name' => 'end_date',
                        'type' => 'text',
                        'instructions' => 'Leave empty for "Present"',
                    ),
                    array(
                        'key' => 'field_exp_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'wysiwyg',
                        'toolbar' => 'basic',
                    ),
                    array(
                        'key' => 'field_exp_technologies',
                        'label' => 'Technologies',
                        'name' => 'technologies',
                        'type' => 'text',
                        'instructions' => 'Comma-separated list (e.g., "WordPress, PHP, React")',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-experience-timeline',
                ),
            ),
        ),
    ));

    // Featured Posts Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_wizard_featured_posts',
        'title' => 'Block: Featured Posts',
        'fields' => array(
            array(
                'key' => 'field_posts_section_title',
                'label' => 'Section Title',
                'name' => 'section_title',
                'type' => 'text',
            ),
            array(
                'key' => 'field_posts_number',
                'label' => 'Number of Posts',
                'name' => 'number_of_posts',
                'type' => 'number',
                'default_value' => 3,
                'min' => 1,
                'max' => 12,
            ),
            array(
                'key' => 'field_posts_selection',
                'label' => 'Post Selection',
                'name' => 'post_selection',
                'type' => 'select',
                'choices' => array(
                    'latest' => 'Latest Posts',
                    'featured' => 'Featured Posts',
                ),
                'default_value' => 'latest',
            ),
            array(
                'key' => 'field_posts_layout',
                'label' => 'Layout',
                'name' => 'layout',
                'type' => 'select',
                'choices' => array(
                    'grid' => 'Grid',
                    'list' => 'List',
                ),
                'default_value' => 'grid',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/wizard-featured-posts',
                ),
            ),
        ),
    ));

}
add_action('acf/init', 'acf_wizard_register_field_groups');
