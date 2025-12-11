<?php
/**
 * Register Block Patterns
 */

function acf_wizard_register_patterns()
{
    if (!function_exists('register_block_pattern_category')) {
        return;
    }

    // Register Pattern Category
    register_block_pattern_category(
        'acf-wizard',
        array('label' => __('ACF Wizard', 'acf-wizard-blocks'))
    );

    // Register Resume Page Pattern
    register_block_pattern(
        'acf-wizard/resume-page',
        array(
            'title' => __('Resume Page', 'acf-wizard-blocks'),
            'description' => _x('A full resume page layout with intro, experience, and skills.', 'Block pattern description', 'acf-wizard-blocks'),
            'categories' => array('acf-wizard'),
            'content' => '<!-- wp:acf/wizard-header {"name":"acf/wizard-header","mode":"preview"} /-->

<!-- wp:acf/wizard-about-intro {"name":"acf/wizard-about-intro","data":{"field_about_name":"Madison Sadler","field_about_title":"Sales Engineer","field_about_bio":"Experienced Sales Engineer with a passion for connecting technology with business needs. Expert in cloud computing, AI, and WordPress solutions.","field_about_primary_cta_text":"Download Resume","field_about_primary_cta_link":"#","field_about_secondary_cta_text":"Contact Me","field_about_secondary_cta_link":"#contact"},"mode":"preview"} /-->

<!-- wp:acf/wizard-experience-timeline {"name":"acf/wizard-experience-timeline","data":{"field_experience_section_title":"Professional Experience","field_experience_list_0_field_exp_job_title":"Technical Sales Engineer","field_experience_list_0_field_exp_company_name":"WP Engine","field_experience_list_0_field_exp_start_date":"Jul 2024","field_experience_list_0_field_exp_end_date":"","field_experience_list_0_field_exp_description":"Austin, Texas, United States · Hybrid","field_experience_list_0_field_exp_technologies":"WordPress, Sales Engineering","field_experience_list_1_field_exp_job_title":"SE Training and Enablement Lead","field_experience_list_1_field_exp_company_name":"Extend","field_experience_list_1_field_exp_start_date":"Dec 2021","field_experience_list_1_field_exp_end_date":"Jul 2024","field_experience_list_1_field_exp_description":"Technical Demonstrations, Active Listening and +25 skills. Austin, Texas, United States.","field_experience_list_1_field_exp_technologies":"Training, Enablement, Technical Demos","field_experience_list_2_field_exp_job_title":"Solutions Engineer II","field_experience_list_2_field_exp_company_name":"Extend","field_experience_list_2_field_exp_start_date":"Feb 2023","field_experience_list_2_field_exp_end_date":"Jan 2024","field_experience_list_2_field_exp_description":"Remote.","field_experience_list_2_field_exp_technologies":"Solutions Engineering","field_experience_list_3_field_exp_job_title":"Technical Sales Engineer","field_experience_list_3_field_exp_company_name":"WP Engine","field_experience_list_3_field_exp_start_date":"Mar 2021","field_experience_list_3_field_exp_end_date":"Dec 2021","field_experience_list_3_field_exp_description":"Technical Demonstrations, Presales and +31 skills. Austin, Texas, United States.","field_experience_list_3_field_exp_technologies":"Presales, WordPress","field_experience_list_4_field_exp_job_title":"L2 Technical Support Specialist","field_experience_list_4_field_exp_company_name":"WP Engine","field_experience_list_4_field_exp_start_date":"Oct 2019","field_experience_list_4_field_exp_end_date":"Jul 2020","field_experience_list_4_field_exp_description":"Technical Demonstrations, Active Listening and +20 skills. Austin, Texas Area.","field_experience_list_4_field_exp_technologies":"Technical Support, WordPress","field_experience_list_5_field_exp_job_title":"L1","field_experience_list_5_field_exp_company_name":"WP Engine","field_experience_list_5_field_exp_start_date":"Jul 2018","field_experience_list_5_field_exp_end_date":"Aug 2019","field_experience_list_5_field_exp_description":"I fix your WordPress websites and support all aspects of your digital experience on our platform. Technical Demonstrations, Active Listening and +12 skills. Austin, Texas Area.","field_experience_list_5_field_exp_technologies":"WordPress, Customer Support"},"mode":"preview"} /-->

<!-- wp:acf/wizard-features {"name":"acf/wizard-features","data":{"field_features_list_0_field_feature_title":"Cloud Architecture","field_features_list_0_field_feature_desc":"Expertise in designing and deploying scalable cloud solutions on AWS and Azure.","field_features_list_1_field_feature_title":"Technical Sales","field_features_list_1_field_feature_desc":"Proven track record of closing enterprise deals through technical consultation.","field_features_list_2_field_feature_title":"WordPress Development","field_features_list_2_field_feature_desc":"Deep understanding of the WordPress ecosystem, themes, and plugins."},"mode":"preview"} /-->

<!-- wp:acf/wizard-cta-banner {"name":"acf/wizard-cta-banner","data":{"field_cta_headline":"Ready to work together?","field_cta_subtext":"I\'m currently open to new opportunities and would love to discuss how I can help your team succeed.","field_cta_button_text":"Get in Touch","field_cta_button_link":"#contact","field_cta_features_0_field_cta_feature_text":"Remote Friendly","field_cta_features_1_field_cta_feature_text":"Available for Contract","field_cta_features_2_field_cta_feature_text":"Full-time Opportunities"},"mode":"preview"} /-->

<!-- wp:acf/wizard-footer {"name":"acf/wizard-footer","mode":"preview"} /-->',
        )
    );
}
add_action('init', 'acf_wizard_register_patterns');
