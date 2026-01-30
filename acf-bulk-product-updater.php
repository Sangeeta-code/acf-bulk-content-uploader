<?php
/**
 * Plugin Name: ACF Bulk Product Updater
 * Plugin URI: https://yoursite.com
 * Description: Bulk populate ACF fields for WooCommerce products using CSV upload
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yoursite.com
 * License: GPL v2 or later
 * Text Domain: acf-bulk-updater
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('ACF_BULK_UPDATER_VERSION', '1.0.0');
define('ACF_BULK_UPDATER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ACF_BULK_UPDATER_PLUGIN_URL', plugin_dir_url(__FILE__));

class ACF_Bulk_Product_Updater {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_acf_bulk_process_csv', array($this, 'ajax_process_csv'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_submenu_page(
            'edit.php?post_type=product',
            __('Bulk Update ACF Fields', 'acf-bulk-updater'),
            __('Bulk Update ACF', 'acf-bulk-updater'),
            'manage_woocommerce',
            'acf-bulk-updater',
            array($this, 'render_admin_page')
        );
    }
    
    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_scripts($hook) {
        if ('product_page_acf-bulk-updater' !== $hook) {
            return;
        }
        
        wp_enqueue_style(
            'acf-bulk-updater-admin',
            ACF_BULK_UPDATER_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            ACF_BULK_UPDATER_VERSION
        );
        
        wp_enqueue_script(
            'acf-bulk-updater-admin',
            ACF_BULK_UPDATER_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            ACF_BULK_UPDATER_VERSION,
            true
        );
        
        wp_localize_script('acf-bulk-updater-admin', 'acfBulkUpdater', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('acf_bulk_updater_nonce'),
            'strings' => array(
                'processing' => __('Processing...', 'acf-bulk-updater'),
                'success' => __('Import completed successfully!', 'acf-bulk-updater'),
                'error' => __('An error occurred during import.', 'acf-bulk-updater'),
            )
        ));
    }
    
    /**
     * Render admin page
     */
    public function render_admin_page() {
        ?>
        <div class="wrap acf-bulk-updater-wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="acf-bulk-updater-container">
                <div class="card">
                    <h2><?php _e('Upload CSV File', 'acf-bulk-updater'); ?></h2>
                    <p class="description">
                        <?php _e('Upload a CSV file to bulk update ACF fields for your products. The CSV should contain product IDs or SKUs and the corresponding field values.', 'acf-bulk-updater'); ?>
                    </p>
                    
                    <form id="acf-bulk-upload-form" enctype="multipart/form-data">
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="csv_file"><?php _e('CSV File', 'acf-bulk-updater'); ?></label>
                                </th>
                                <td>
                                    <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
                                    <p class="description">
                                        <?php _e('Select a CSV file to upload. Maximum file size: 10MB', 'acf-bulk-updater'); ?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="identifier_type"><?php _e('Product Identifier', 'acf-bulk-updater'); ?></label>
                                </th>
                                <td>
                                    <select name="identifier_type" id="identifier_type">
                                        <option value="id"><?php _e('Product ID', 'acf-bulk-updater'); ?></option>
                                        <option value="sku"><?php _e('Product SKU', 'acf-bulk-updater'); ?></option>
                                    </select>
                                    <p class="description">
                                        <?php _e('Choose how products are identified in your CSV file.', 'acf-bulk-updater'); ?>
                                    </p>
                                </td>
                            </tr>
                        </table>
                        
                        <?php submit_button(__('Upload and Process', 'acf-bulk-updater'), 'primary', 'submit', false); ?>
                    </form>
                    
                    <div id="upload-progress" style="display:none; margin-top: 20px;">
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                        <p class="progress-text"></p>
                    </div>
                    
                    <div id="upload-results" style="display:none; margin-top: 20px;"></div>
                </div>
                
                <div class="card">
                    <h2><?php _e('CSV Format Guide', 'acf-bulk-updater'); ?></h2>
                    <div class="csv-guide">
                        <h3><?php _e('Required Columns:', 'acf-bulk-updater'); ?></h3>
                        <ul>
                            <li><strong>product_id</strong> or <strong>product_sku</strong> - Product identifier</li>
                        </ul>
                        
                        <h3><?php _e('Available Field Columns:', 'acf-bulk-updater'); ?></h3>
                        <ul>
                            <li><strong>switch_to_new_layout</strong> - (1 or 0) Switch to new layout</li>
                            <li><strong>info_items</strong> - Text area for info items</li>
                            <li><strong>additional_info_text</strong> - Additional info text</li>
                            <li><strong>certificate_tab_content</strong> - HTML content for "How To Use" section</li>
                            <li><strong>why_section_content</strong> - HTML content for "Why Choose Us" section</li>
                            <li><strong>comparison_content</strong> - HTML content for comparison section</li>
                            <li><strong>faq_image</strong> - Image URL or attachment ID for FAQ section</li>
                        </ul>
                        
                        <h3><?php _e('Repeater Fields (JSON format):', 'acf-bulk-updater'); ?></h3>
                        <ul>
                            <li><strong>product_benefits</strong> - JSON array of benefits with icons and text</li>
                            <li><strong>comparison_items</strong> - JSON array of comparison items</li>
                            <li><strong>kratom_effects</strong> - JSON array of effects with icons, title, and content</li>
                            <li><strong>product_faqs</strong> - JSON array of FAQs with questions and answers</li>
                        </ul>
                        
                        <div class="example-section">
                            <h3><?php _e('Example CSV Structure:', 'acf-bulk-updater'); ?></h3>
                            <button type="button" id="download-sample-csv" class="button">
                                <?php _e('Download Sample CSV', 'acf-bulk-updater'); ?>
                            </button>
                            <pre class="csv-example">product_id,switch_to_new_layout,info_items,additional_info_text,product_benefits
123,1,"Item 1\nItem 2\nItem 3","Additional info here","[{\"icon\":\"https://example.com/icon.svg\",\"benefit\":\"Benefit 1\"},{\"icon\":\"https://example.com/icon2.svg\",\"benefit\":\"Benefit 2\"}]"</pre>
                        </div>
                        
                        <div class="notice notice-info inline">
                            <p><strong><?php _e('Note:', 'acf-bulk-updater'); ?></strong> <?php _e('For repeater fields, use JSON format. For image fields, you can use either the attachment ID or a full image URL. The system will attempt to download and attach external images.', 'acf-bulk-updater'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * AJAX handler for processing CSV
     */
    public function ajax_process_csv() {
        // Verify nonce
        check_ajax_referer('acf_bulk_updater_nonce', 'nonce');
        
        // Check permissions
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(array('message' => __('Insufficient permissions.', 'acf-bulk-updater')));
        }
        
        // Check if file was uploaded
        if (empty($_FILES['csv_file'])) {
            wp_send_json_error(array('message' => __('No file uploaded.', 'acf-bulk-updater')));
        }
        
        $file = $_FILES['csv_file'];
        $identifier_type = isset($_POST['identifier_type']) ? sanitize_text_field($_POST['identifier_type']) : 'id';
        
        // Validate file type
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file_ext !== 'csv') {
            wp_send_json_error(array('message' => __('Please upload a CSV file.', 'acf-bulk-updater')));
        }
        
        // Validate file size (10MB max)
        if ($file['size'] > 10 * 1024 * 1024) {
            wp_send_json_error(array('message' => __('File size exceeds 10MB limit.', 'acf-bulk-updater')));
        }
        
        // Process CSV
        $result = $this->process_csv_file($file['tmp_name'], $identifier_type);
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
    
    /**
     * Process CSV file and update products
     */
    private function process_csv_file($file_path, $identifier_type) {
        $results = array(
            'success' => true,
            'total' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => array(),
            'message' => ''
        );
        
        // Open and read CSV
        if (($handle = fopen($file_path, 'r')) === false) {
            $results['success'] = false;
            $results['message'] = __('Failed to open CSV file.', 'acf-bulk-updater');
            return $results;
        }
        
        // Get headers
        $headers = fgetcsv($handle);
        if ($headers === false) {
            fclose($handle);
            $results['success'] = false;
            $results['message'] = __('CSV file is empty or invalid.', 'acf-bulk-updater');
            return $results;
        }
        
        // Process each row
        $row_number = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $row_number++;
            $results['total']++;
            
            // Create associative array from headers and row
            $data = array_combine($headers, $row);
            
            // Get product ID
            $product_id = $this->get_product_id($data, $identifier_type);
            
            if (!$product_id) {
                $results['skipped']++;
                $results['errors'][] = sprintf(
                    __('Row %d: Product not found.', 'acf-bulk-updater'),
                    $row_number
                );
                continue;
            }
            
            // Update ACF fields
            $update_result = $this->update_product_acf_fields($product_id, $data);
            
            if ($update_result['success']) {
                $results['updated']++;
            } else {
                $results['skipped']++;
                $results['errors'][] = sprintf(
                    __('Row %d (Product ID: %d): %s', 'acf-bulk-updater'),
                    $row_number,
                    $product_id,
                    $update_result['message']
                );
            }
        }
        
        fclose($handle);
        
        $results['message'] = sprintf(
            __('Processed %d rows. Updated %d products, skipped %d.', 'acf-bulk-updater'),
            $results['total'],
            $results['updated'],
            $results['skipped']
        );
        
        return $results;
    }
    
    /**
     * Get product ID from CSV data
     */
    private function get_product_id($data, $identifier_type) {
        if ($identifier_type === 'sku') {
            $sku = isset($data['product_sku']) ? trim($data['product_sku']) : '';
            if (empty($sku)) {
                return false;
            }
            $product_id = wc_get_product_id_by_sku($sku);
            return $product_id ? $product_id : false;
        } else {
            $product_id = isset($data['product_id']) ? intval($data['product_id']) : 0;
            if ($product_id && get_post_type($product_id) === 'product') {
                return $product_id;
            }
            return false;
        }
    }
    
    /**
     * Update ACF fields for a product
     */
    private function update_product_acf_fields($product_id, $data) {
        $result = array('success' => true, 'message' => '');
        
        // Field mapping
        $simple_fields = array(
            'switch_to_new_layout' => 'switch_to_new_layout',
            'info_items' => 'info_items',
            'additional_info_text' => 'additional_info_text',
            'certificate_tab_content' => 'certificate_tab_content',
            'why_section_content' => 'why_section_content',
            'comparison_content' => 'comparison_content'
        );
        
        // Update simple fields
        foreach ($simple_fields as $csv_key => $acf_key) {
            if (isset($data[$csv_key]) && $data[$csv_key] !== '') {
                $value = $data[$csv_key];
                
                // Handle boolean field
                if ($acf_key === 'switch_to_new_layout') {
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                }
                
                update_field($acf_key, $value, $product_id);
            }
        }
        
        // Update image field (FAQ image)
        if (isset($data['faq_image']) && !empty($data['faq_image'])) {
            $image_id = $this->handle_image_upload($data['faq_image'], $product_id);
            if ($image_id) {
                update_field('faq_image', $image_id, $product_id);
            }
        }
        
        // Update repeater fields
        $repeater_fields = array(
            'product_benefits' => 'product_benefits',
            'comparison_items' => 'comparison_items',
            'kratom_effects' => 'kratom_effects',
            'product_faqs' => 'product_faqs'
        );
        
        foreach ($repeater_fields as $csv_key => $acf_key) {
            if (isset($data[$csv_key]) && !empty($data[$csv_key])) {
                $repeater_data = $this->parse_repeater_data($data[$csv_key], $acf_key);
                if ($repeater_data !== false) {
                    update_field($acf_key, $repeater_data, $product_id);
                }
            }
        }
        
        return $result;
    }
    
    /**
     * Handle image upload from URL or attachment ID
     */
    private function handle_image_upload($image_value, $product_id) {
        // If it's already an attachment ID
        if (is_numeric($image_value)) {
            $attachment_id = intval($image_value);
            if (wp_attachment_is_image($attachment_id)) {
                return $attachment_id;
            }
        }
        
        // If it's a URL, download and attach
        if (filter_var($image_value, FILTER_VALIDATE_URL)) {
            require_once(ABSPATH . 'wp-admin/includes/media.php');
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            
            $attachment_id = media_sideload_image($image_value, $product_id, null, 'id');
            
            if (!is_wp_error($attachment_id)) {
                return $attachment_id;
            }
        }
        
        return false;
    }
    
    /**
     * Parse repeater field data from JSON
     */
    private function parse_repeater_data($json_string, $field_name) {
        $data = json_decode($json_string, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }
        
        if (!is_array($data)) {
            return false;
        }
        
        // Process based on field type
        switch ($field_name) {
            case 'product_benefits':
                return $this->process_product_benefits($data);
            
            case 'comparison_items':
                return $this->process_comparison_items($data);
            
            case 'kratom_effects':
                return $this->process_kratom_effects($data);
            
            case 'product_faqs':
                return $this->process_product_faqs($data);
            
            default:
                return $data;
        }
    }
    
    /**
     * Process product benefits repeater
     */
    private function process_product_benefits($data) {
        $processed = array();
        
        foreach ($data as $item) {
            $row = array();
            
            // Handle icon (can be URL or attachment ID)
            if (isset($item['icon'])) {
                $icon_id = $this->handle_image_upload($item['icon'], 0);
                $row['icons'] = $icon_id ? $icon_id : $item['icon'];
            }
            
            // Handle benefit text
            if (isset($item['benefit'])) {
                $row['benefits'] = sanitize_text_field($item['benefit']);
            }
            
            $processed[] = $row;
        }
        
        return $processed;
    }
    
    /**
     * Process comparison items repeater
     */
    private function process_comparison_items($data) {
        $processed = array();
        
        foreach ($data as $item) {
            $row = array();
            
            if (isset($item['label'])) {
                $row['label'] = sanitize_text_field($item['label']);
            }
            
            if (isset($item['our'])) {
                $row['our'] = sanitize_text_field($item['our']);
            }
            
            if (isset($item['other'])) {
                $row['other'] = sanitize_text_field($item['other']);
            }
            
            $processed[] = $row;
        }
        
        return $processed;
    }
    
    /**
     * Process kratom effects repeater
     */
    private function process_kratom_effects($data) {
        $processed = array();
        
        foreach ($data as $item) {
            $row = array();
            
            // Handle icon
            if (isset($item['icon'])) {
                $icon_id = $this->handle_image_upload($item['icon'], 0);
                $row['icons'] = $icon_id ? $icon_id : $item['icon'];
            }
            
            if (isset($item['title'])) {
                $row['title'] = sanitize_text_field($item['title']);
            }
            
            if (isset($item['content'])) {
                $row['content'] = wp_kses_post($item['content']);
            }
            
            $processed[] = $row;
        }
        
        return $processed;
    }
    
    /**
     * Process product FAQs repeater
     */
    private function process_product_faqs($data) {
        $processed = array();
        
        foreach ($data as $item) {
            $row = array();
            
            if (isset($item['question'])) {
                $row['question'] = sanitize_text_field($item['question']);
            }
            
            if (isset($item['answer'])) {
                $row['answers'] = wp_kses_post($item['answer']);
            }
            
            $processed[] = $row;
        }
        
        return $processed;
    }
}

// Initialize plugin
function acf_bulk_product_updater_init() {
    // Check if ACF and WooCommerce are active
    if (!class_exists('ACF') || !class_exists('WooCommerce')) {
        add_action('admin_notices', 'acf_bulk_updater_missing_dependencies');
        return;
    }
    
    ACF_Bulk_Product_Updater::get_instance();
}
add_action('plugins_loaded', 'acf_bulk_product_updater_init');

/**
 * Display admin notice for missing dependencies
 */
function acf_bulk_updater_missing_dependencies() {
    ?>
    <div class="notice notice-error">
        <p>
            <strong><?php _e('ACF Bulk Product Updater', 'acf-bulk-updater'); ?>:</strong>
            <?php _e('This plugin requires Advanced Custom Fields and WooCommerce to be installed and activated.', 'acf-bulk-updater'); ?>
        </p>
    </div>
    <?php
}
