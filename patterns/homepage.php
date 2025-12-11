<?php
/**
 * Title: Wizard Homepage
 * Slug: acf-wizard/homepage
 * Categories: acf-wizard
 * Description: A full homepage layout using ACF Wizard blocks.
 */

return array(
    'title' => __('Wizard Homepage', 'acf-wizard-blocks'),
    'categories' => array('acf-wizard'),
    'content' => '<!-- wp:acf/acf-wizard-hero {
    "id": "block_hero_1",
    "name": "acf-wizard/hero",
    "data": {
        "headline": "Welcome to Your New Site",
        "subheadline": "This is a modern homepage built with ACF Wizard blocks.",
        "cta_text": "Get Started",
        "cta_link": "#",
        "_headline": "field_hero_headline",
        "_subheadline": "field_hero_subheadline",
        "_cta_text": "field_hero_cta_text",
        "_cta_link": "field_hero_cta_link"
    },
    "align": "full",
    "mode": "preview"
} /-->

<!-- wp:acf/acf-wizard-features {
    "id": "block_features_1",
    "name": "acf-wizard/features",
    "data": {
        "features_0_title": "Speed",
        "features_0_description": "Optimized for fast loading times.",
        "_features_0_title": "field_feature_title",
        "_features_0_description": "field_feature_desc",
        "features_0_icon": "' . esc_url(ACF_WIZARD_URL . 'assets/images/feature-icon-1.png') . '",
        "_features_0_icon": "field_feature_icon",
        "features_1_title": "Design",
        "features_1_description": "Modern and clean aesthetic.",
        "_features_1_title": "field_feature_title",
        "_features_1_description": "field_feature_desc",
        "features_1_icon": "' . esc_url(ACF_WIZARD_URL . 'assets/images/feature-icon-2.png') . '",
        "_features_1_icon": "field_feature_icon",
        "features_2_title": "Security",
        "features_2_description": "Built with security in mind.",
        "_features_2_title": "field_feature_title",
        "_features_2_description": "field_feature_desc",
        "features_2_icon": "' . esc_url(ACF_WIZARD_URL . 'assets/images/feature-icon-3.png') . '",
        "_features_2_icon": "field_feature_icon",
        "features": 3,
        "_features": "field_features_list"
    },
    "align": "wide",
    "mode": "preview"
} /-->

<!-- wp:acf/acf-wizard-split-content {
    "id": "block_split_1",
    "name": "acf-wizard/split-content",
    "data": {
        "headline": "Beautifully Crafted",
        "content": "We pay attention to every detail to ensure your site looks perfect on all devices.",
        "image_position": "right",
        "_headline": "field_split_headline",
        "_content": "field_split_content",
        "_image_position": "field_split_position",
        "image": 1, 
        "_image": "field_split_image"
    },
    "align": "wide",
    "mode": "preview"
} /-->

<!-- wp:acf/acf-wizard-testimonials {
    "id": "block_testi_1",
    "name": "acf-wizard/testimonials",
    "data": {
        "testimonials_0_quote": "This is the best service I have ever used!",
        "testimonials_0_author": "Jane Doe",
        "testimonials_0_role": "CEO, TechCorp",
        "_testimonials_0_quote": "field_testi_quote",
        "_testimonials_0_author": "field_testi_author",
        "_testimonials_0_role": "field_testi_role",
        "testimonials_0_avatar": "' . esc_url(ACF_WIZARD_URL . 'assets/images/avatar-1.png') . '",
        "_testimonials_0_avatar": "field_testi_avatar",
        "testimonials_1_quote": "Amazing quality and support.",
        "testimonials_1_author": "John Smith",
        "testimonials_1_role": "Designer",
        "_testimonials_1_quote": "field_testi_quote",
        "_testimonials_1_author": "field_testi_author",
        "_testimonials_1_role": "field_testi_role",
        "testimonials_1_avatar": "' . esc_url(ACF_WIZARD_URL . 'assets/images/avatar-2.png') . '",
        "_testimonials_1_avatar": "field_testi_avatar",
        "testimonials_2_quote": "Highly recommended for everyone.",
        "testimonials_2_author": "Sarah Wilson",
        "testimonials_2_role": "Developer",
        "_testimonials_2_quote": "field_testi_quote",
        "_testimonials_2_author": "field_testi_author",
        "_testimonials_2_role": "field_testi_role",
        "testimonials_2_avatar": "' . esc_url(ACF_WIZARD_URL . 'assets/images/avatar-3.png') . '",
        "_testimonials_2_avatar": "field_testi_avatar",
        "testimonials": 3,
        "_testimonials": "field_testimonials_list"
    },
    "align": "wide",
    "mode": "preview"
} /-->

<!-- wp:acf/acf-wizard-cta-banner {
    "id": "block_cta_1",
    "name": "acf-wizard/cta-banner",
    "data": {
        "headline": "Ready to Get Started?",
        "button_text": "Join Now",
        "button_link": "#",
        "_headline": "field_cta_headline",
        "_button_text": "field_cta_button_text",
        "_button_link": "field_cta_button_link"
    },
    "align": "full",
    "mode": "preview"
} /-->',
);