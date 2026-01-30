# Quick Start Guide - ACF Bulk Product Updater

## Installation Steps

1. **Upload Plugin**
   ```
   - Upload the plugin folder to /wp-content/plugins/
   - Or install via WordPress Admin > Plugins > Add New > Upload Plugin
   ```

2. **Activate**
   - Go to WordPress Admin > Plugins
   - Find "ACF Bulk Product Updater"
   - Click "Activate"

3. **Verify Requirements**
   - Ensure Advanced Custom Fields is installed and active
   - Ensure WooCommerce is installed and active
   - If either is missing, you'll see an admin notice

## First Time Use

### Step 1: Access the Plugin
Navigate to: **Products > Bulk Update ACF**

### Step 2: Download Sample CSV
1. Click the "Download Sample CSV" button
2. Open the file in Excel, Google Sheets, or a text editor
3. Review the format and example data

### Step 3: Prepare Your CSV

#### Method A: Using Excel or Google Sheets
1. Create a new spreadsheet
2. Add headers in the first row:
   ```
   product_id, switch_to_new_layout, info_items, etc.
   ```
3. Fill in your product data
4. Save/Export as CSV

#### Method B: Modify Sample CSV
1. Open the downloaded sample CSV
2. Replace sample data with your actual product data
3. Save the file

### Step 4: Format Your Data

**For Simple Text Fields:**
```csv
product_id,additional_info_text
123,"This is additional information"
```

**For Multi-line Text:**
```csv
product_id,info_items
123,"Line 1\nLine 2\nLine 3"
```

**For HTML Content:**
```csv
product_id,certificate_tab_content
123,"<h3>Title</h3><p>Paragraph text here</p>"
```

**For Repeater Fields (JSON):**
```csv
product_id,product_benefits
123,"[{""icon"":""https://example.com/icon.svg"",""benefit"":""Benefit text""}]"
```

### Step 5: Upload and Process
1. Click "Choose File" and select your CSV
2. Select identifier type (Product ID or SKU)
3. Click "Upload and Process"
4. Wait for the progress bar to complete
5. Review the results

## Common CSV Patterns

### Updating Multiple Fields for One Product
```csv
product_id,switch_to_new_layout,info_items,additional_info_text
123,1,"Item 1\nItem 2","Additional text here"
```

### Using Product SKU Instead of ID
```csv
product_sku,switch_to_new_layout,info_items
MY-SKU-001,1,"Item 1\nItem 2"
MY-SKU-002,0,"Different items"
```

### Adding Product Benefits
```csv
product_id,product_benefits
123,"[{""icon"":""https://example.com/icon1.svg"",""benefit"":""First benefit""},{""icon"":""https://example.com/icon2.svg"",""benefit"":""Second benefit""}]"
```

### Adding FAQs
```csv
product_id,product_faqs
123,"[{""question"":""What is this?"",""answer"":""<p>This is a product.</p>""},{""question"":""How to use?"",""answer"":""<p>Use it like this.</p>""}]"
```

## Tips for Success

### ✅ DO:
- Use valid product IDs or SKUs
- Validate your JSON before uploading (use jsonlint.com)
- Test with a small batch first (5-10 products)
- Keep a backup of your CSV file
- Use UTF-8 encoding for your CSV

### ❌ DON'T:
- Use single quotes in JSON (use double quotes)
- Forget to escape quotes inside strings
- Mix product IDs and SKUs in the same file
- Upload files larger than 10MB
- Include hidden characters or special formatting

## Troubleshooting Quick Fixes

### "Product not found"
- Verify the product ID/SKU exists in your store
- Check for extra spaces or characters
- Ensure you selected the correct identifier type

### "JSON error" in repeater fields
- Use a JSON validator (jsonlint.com)
- Check for unescaped quotes
- Ensure square brackets wrap the array
- Use double quotes, not single quotes

### "File too large"
- Split your CSV into smaller files
- Each file should be under 10MB
- Process in batches

### Images not uploading
- Verify the image URL is accessible
- Check WordPress media upload permissions
- Try using attachment IDs instead of URLs

## Example Workflows

### Workflow 1: Update Product Info for 10 Products
1. Export product IDs from WooCommerce
2. Create CSV with product_id and info_items columns
3. Fill in the info items text
4. Upload and process

### Workflow 2: Add FAQs to All Products in Category
1. Get list of product IDs from the category
2. Create standard FAQ JSON template
3. Apply same FAQs to all products in CSV
4. Upload and process

### Workflow 3: Update Layout Switch for Sale Items
1. Export product IDs for items on sale
2. Create CSV with product_id and switch_to_new_layout
3. Set all to "1" to enable new layout
4. Upload and process

## Getting Help

If you encounter issues:
1. Check the error messages in the import results
2. Review this guide and the main README.md
3. Verify your CSV format matches the examples
4. Test with the provided sample CSV
5. Contact your WordPress administrator or developer

## Advanced Tips

### Batch Processing
For large datasets:
1. Split into files of 100-500 products each
2. Process one at a time
3. Keep track of which batches have been processed

### Repeating Updates
To update the same products regularly:
1. Keep your CSV file as a template
2. Update values as needed
3. Re-upload to refresh product data

### Combining with Other Tools
- Export product IDs from WooCommerce product search/filters
- Use spreadsheet formulas to generate JSON for repeater fields
- Create templates for common product types

## Next Steps

After your first successful import:
1. Verify updates on a sample product
2. Check that fields display correctly on frontend
3. Plan your next bulk update
4. Consider creating CSV templates for different product types

---

**Need more details?** See the full README.md file for comprehensive documentation.
