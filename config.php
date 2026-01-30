<?php
/**
 * ACF Bulk Product Updater - Configuration
 * 
 * This file contains configuration settings for the plugin.
 * You can modify these settings to customize the plugin behavior.
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Field Mapping Configuration
 * 
 * Maps CSV column names to ACF field names
 * Format: 'csv_column' => 'acf_field_name'
 */
return array(
    
    /**
     * Simple Fields
     * These are basic text, textarea, wysiwyg, and boolean fields
     */
    'simple_fields' => array(
        'switch_to_new_layout' => array(
            'acf_key' => 'switch_to_new_layout',
            'type' => 'true_false',
            'sanitize' => 'boolean'
        ),
        'info_items' => array(
            'acf_key' => 'info_items',
            'type' => 'textarea',
            'sanitize' => 'textarea'
        ),
        'additional_info_text' => array(
            'acf_key' => 'additional_info_text',
            'type' => 'text',
            'sanitize' => 'text'
        ),
        'certificate_tab_content' => array(
            'acf_key' => 'certificate_tab_content',
            'type' => 'wysiwyg',
            'sanitize' => 'wysiwyg'
        ),
        'why_section_content' => array(
            'acf_key' => 'why_section_content',
            'type' => 'wysiwyg',
            'sanitize' => 'wysiwyg'
        ),
        'comparison_content' => array(
            'acf_key' => 'comparison_content',
            'type' => 'wysiwyg',
            'sanitize' => 'wysiwyg'
        )
    ),
    
    /**
     * Image Fields
     * Fields that handle image uploads
     */
    'image_fields' => array(
        'faq_image' => array(
            'acf_key' => 'faq_image',
            'return_format' => 'array'
        )
    ),
    
    /**
     * Repeater Fields
     * Complex repeater field structures
     */
    'repeater_fields' => array(
        'product_benefits' => array(
            'acf_key' => 'product_benefits',
            'sub_fields' => array(
                'icons' => 'image',
                'benefits' => 'text'
            ),
            'json_mapping' => array(
                'icon' => 'icons',
                'benefit' => 'benefits'
            )
        ),
        'comparison_items' => array(
            'acf_key' => 'comparison_items',
            'sub_fields' => array(
                'label' => 'text',
                'our' => 'text',
                'other' => 'text'
            ),
            'json_mapping' => array(
                'label' => 'label',
                'our' => 'our',
                'other' => 'other'
            )
        ),
        'kratom_effects' => array(
            'acf_key' => 'kratom_effects',
            'sub_fields' => array(
                'icons' => 'image',
                'title' => 'text',
                'content' => 'wysiwyg'
            ),
            'json_mapping' => array(
                'icon' => 'icons',
                'title' => 'title',
                'content' => 'content'
            )
        ),
        'product_faqs' => array(
            'acf_key' => 'product_faqs',
            'sub_fields' => array(
                'question' => 'text',
                'answers' => 'wysiwyg'
            ),
            'json_mapping' => array(
                'question' => 'question',
                'answer' => 'answers'
            )
        )
    ),
    
    /**
     * Import Settings
     */
    'import_settings' => array(
        'max_file_size' => 10 * 1024 * 1024, // 10MB
        'allowed_file_types' => array('csv'),
        'batch_size' => 50, // Process 50 products at a time
        'timeout' => 300, // 5 minutes max execution time
        'memory_limit' => '256M'
    ),
    
    /**
     * Image Upload Settings
     */
    'image_settings' => array(
        'download_external' => true, // Download images from external URLs
        'allowed_mime_types' => array(
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/svg+xml',
            'image/webp'
        ),
        'max_image_size' => 5 * 1024 * 1024, // 5MB per image
    ),
    
    /**
     * Validation Rules
     */
    'validation' => array(
        'require_product_identifier' => true,
        'allow_empty_values' => false, // Skip empty values instead of clearing fields
        'validate_json' => true, // Validate JSON before processing
        'strict_mode' => false // Set to true to stop on first error
    ),
    
    /**
     * Logging Settings
     */
    'logging' => array(
        'enabled' => true,
        'log_file' => 'acf-bulk-updater.log',
        'log_level' => 'error', // 'error', 'warning', 'info', 'debug'
    )
);
