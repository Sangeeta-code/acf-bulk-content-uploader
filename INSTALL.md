# Installation Guide - ACF Bulk Product Updater

## Prerequisites

Before installing this plugin, ensure you have:

- [ ] WordPress 5.8 or higher
- [ ] PHP 7.4 or higher
- [ ] Advanced Custom Fields (ACF) plugin installed and activated
- [ ] WooCommerce plugin installed and activated
- [ ] Admin access to your WordPress site

## Installation Method 1: Manual Upload (Recommended)

### Step 1: Download the Plugin
Download all plugin files to your computer.

### Step 2: Create Plugin Folder Structure
Create a folder named `acf-bulk-product-updater` with the following structure:

```
acf-bulk-product-updater/
├── acf-bulk-product-updater.php
├── config.php
├── README.md
├── QUICK-START.md
├── INSTALL.md
├── sample-import.csv
└── assets/
    ├── css/
    │   └── admin.css
    └── js/
        └── admin.js
```

### Step 3: Upload via FTP/SFTP
1. Connect to your server via FTP/SFTP
2. Navigate to `/wp-content/plugins/`
3. Upload the entire `acf-bulk-product-updater` folder
4. Ensure all files are uploaded correctly

### Step 4: Set Permissions (if needed)
```bash
chmod 755 /wp-content/plugins/acf-bulk-product-updater
chmod 644 /wp-content/plugins/acf-bulk-product-updater/*.php
chmod 644 /wp-content/plugins/acf-bulk-product-updater/assets/css/*.css
chmod 644 /wp-content/plugins/acf-bulk-product-updater/assets/js/*.js
```

### Step 5: Activate the Plugin
1. Log in to WordPress Admin
2. Go to **Plugins > Installed Plugins**
3. Find "ACF Bulk Product Updater"
4. Click **Activate**

## Installation Method 2: WordPress Admin Upload

### Step 1: Create ZIP Archive
1. Place all plugin files in a folder named `acf-bulk-product-updater`
2. Create a ZIP archive of this folder
3. Ensure the ZIP contains the folder, not just the files directly

### Step 2: Upload via WordPress Admin
1. Log in to WordPress Admin
2. Go to **Plugins > Add New**
3. Click **Upload Plugin** button
4. Click **Choose File** and select your ZIP file
5. Click **Install Now**
6. Click **Activate Plugin**

## Post-Installation Steps

### 1. Verify Dependencies
After activation, check for any error messages. If you see:
- "This plugin requires Advanced Custom Fields" → Install ACF
- "This plugin requires WooCommerce" → Install WooCommerce

### 2. Check Plugin Menu
Navigate to **Products > Bulk Update ACF**
- If you see the menu item, installation was successful
- If not, deactivate and reactivate the plugin

### 3. Test Access
Click on **Products > Bulk Update ACF** and verify:
- ✅ Page loads correctly
- ✅ No JavaScript errors (check browser console)
- ✅ "Download Sample CSV" button works
- ✅ File upload field is visible

### 4. Download Sample CSV
Click "Download Sample CSV" to ensure JavaScript is working correctly.

## Troubleshooting Installation

### Plugin Not Appearing
**Problem:** Plugin doesn't show in Plugins list

**Solutions:**
1. Check folder structure - ensure files are in `/wp-content/plugins/acf-bulk-product-updater/`
2. Verify main plugin file is named `acf-bulk-product-updater.php`
3. Check file permissions
4. Look for PHP errors in error log

### Cannot Activate Plugin
**Problem:** Error when clicking Activate

**Solutions:**
1. Check PHP version (must be 7.4+)
2. Ensure ACF is installed and active
3. Ensure WooCommerce is installed and active
4. Check WordPress debug log for specific errors

### Menu Not Showing
**Problem:** "Bulk Update ACF" menu doesn't appear under Products

**Solutions:**
1. Check user capabilities - must have `manage_woocommerce` capability
2. Verify WooCommerce is active
3. Clear WordPress cache
4. Deactivate and reactivate the plugin

### Upload Page Shows Errors
**Problem:** JavaScript errors or missing styles

**Solutions:**
1. Clear browser cache
2. Check if files in `/assets/` folder uploaded correctly
3. Verify file permissions on CSS and JS files
4. Check browser console for specific errors

## Server Requirements Check

To verify your server meets requirements, create a file `check-requirements.php` in your WordPress root:

```php
<?php
echo "PHP Version: " . PHP_VERSION . " (Required: 7.4+)\n";
echo "WordPress Version: " . get_bloginfo('version') . " (Required: 5.8+)\n";
echo "ACF Active: " . (class_exists('ACF') ? 'Yes' : 'No') . "\n";
echo "WooCommerce Active: " . (class_exists('WooCommerce') ? 'Yes' : 'No') . "\n";
echo "Max Upload Size: " . ini_get('upload_max_filesize') . "\n";
echo "Max Post Size: " . ini_get('post_max_size') . "\n";
echo "Memory Limit: " . ini_get('memory_limit') . "\n";
```

Access this file via: `https://yoursite.com/check-requirements.php`

## File Structure Verification

After installation, verify this structure exists:

```bash
# Navigate to plugins directory
cd /wp-content/plugins/acf-bulk-product-updater/

# List files
ls -la

# You should see:
# acf-bulk-product-updater.php (main file)
# config.php (configuration)
# README.md (documentation)
# QUICK-START.md (quick start guide)
# assets/ (directory)
```

## Uninstallation

To completely remove the plugin:

### Method 1: WordPress Admin
1. Deactivate the plugin
2. Delete the plugin
3. All data will remain in your database (ACF field values)

### Method 2: Manual
1. Delete `/wp-content/plugins/acf-bulk-product-updater/` folder
2. No database cleanup needed (plugin doesn't create tables)

**Note:** Deleting the plugin does NOT delete ACF field values from products. Those remain in your database.

## Configuration

### Optional: Customize Settings
Edit `config.php` to customize:
- Maximum file size
- Batch processing size
- Image upload settings
- Validation rules
- Logging preferences

Example:
```php
'max_file_size' => 20 * 1024 * 1024, // Increase to 20MB
```

### Optional: Increase PHP Limits
If processing large files, increase PHP limits in `.htaccess`:

```apache
php_value upload_max_filesize 20M
php_value post_max_size 20M
php_value max_execution_time 600
php_value memory_limit 512M
```

Or in `wp-config.php`:
```php
@ini_set('upload_max_filesize', '20M');
@ini_set('post_max_size', '20M');
@ini_set('max_execution_time', '600');
@ini_set('memory_limit', '512M');
```

## Next Steps

After successful installation:

1. ✅ Read the [Quick Start Guide](QUICK-START.md)
2. ✅ Download and review the sample CSV
3. ✅ Test with 1-2 products first
4. ✅ Review the [full documentation](README.md)
5. ✅ Plan your bulk updates

## Support

If you encounter issues during installation:
1. Check error logs: `/wp-content/debug.log`
2. Enable WordPress debug mode
3. Verify all files uploaded correctly
4. Check server requirements
5. Contact your hosting provider or WordPress developer

---

**Installation Complete?** Proceed to [QUICK-START.md](QUICK-START.md) to begin using the plugin!
