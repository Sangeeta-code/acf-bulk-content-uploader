/**
 * ACF Bulk Product Updater - Admin JavaScript
 */
(function($) {
    'use strict';
    
    $(document).ready(function() {
        
        // Handle form submission
        $('#acf-bulk-upload-form').on('submit', function(e) {
            e.preventDefault();
            
            var fileInput = $('#csv_file')[0];
            var identifierType = $('#identifier_type').val();
            
            // Validate file selection
            if (!fileInput.files.length) {
                alert('Please select a CSV file to upload.');
                return;
            }
            
            var file = fileInput.files[0];
            
            // Validate file type
            if (!file.name.toLowerCase().endsWith('.csv')) {
                alert('Please upload a CSV file.');
                return;
            }
            
            // Validate file size (10MB max)
            var maxSize = 10 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('File size exceeds 10MB limit. Please upload a smaller file.');
                return;
            }
            
            // Prepare form data
            var formData = new FormData();
            formData.append('action', 'acf_bulk_process_csv');
            formData.append('nonce', acfBulkUpdater.nonce);
            formData.append('csv_file', file);
            formData.append('identifier_type', identifierType);
            
            // Show progress
            showProgress();
            
            // Submit via AJAX
            $.ajax({
                url: acfBulkUpdater.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    
                    // Upload progress
                    xhr.upload.addEventListener('progress', function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = (evt.loaded / evt.total) * 100;
                            updateProgress(percentComplete, 'Uploading file...');
                        }
                    }, false);
                    
                    return xhr;
                },
                beforeSend: function() {
                    updateProgress(0, 'Starting upload...');
                },
                success: function(response) {
                    if (response.success) {
                        updateProgress(100, 'Processing complete!');
                        setTimeout(function() {
                            displayResults(response.data, 'success');
                        }, 500);
                    } else {
                        hideProgress();
                        displayResults(response.data, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    hideProgress();
                    displayResults({
                        message: 'An error occurred during upload: ' + error,
                        errors: []
                    }, 'error');
                }
            });
        });
        
        // Download sample CSV
        $('#download-sample-csv').on('click', function() {
            generateSampleCSV();
        });
        
        /**
         * Show progress bar
         */
        function showProgress() {
            $('#upload-results').hide();
            $('#upload-progress').show();
            $('.progress-fill').css('width', '0%');
            $('.progress-text').text('');
        }
        
        /**
         * Update progress bar
         */
        function updateProgress(percent, message) {
            $('.progress-fill').css('width', percent + '%');
            $('.progress-text').text(message + ' (' + Math.round(percent) + '%)');
        }
        
        /**
         * Hide progress bar
         */
        function hideProgress() {
            $('#upload-progress').hide();
        }
        
        /**
         * Display results
         */
        function displayResults(data, type) {
            var $results = $('#upload-results');
            $results.removeClass('success error warning').addClass(type);
            
            var html = '<h3>' + (type === 'success' ? 'Import Successful' : 'Import Results') + '</h3>';
            
            if (data.message) {
                html += '<p><strong>' + data.message + '</strong></p>';
            }
            
            // Display stats if available
            if (data.total !== undefined) {
                html += '<div class="import-stats">';
                html += '<div class="stat-box"><span class="number">' + data.total + '</span><span class="label">Total Rows</span></div>';
                html += '<div class="stat-box success"><span class="number">' + data.updated + '</span><span class="label">Updated</span></div>';
                html += '<div class="stat-box warning"><span class="number">' + data.skipped + '</span><span class="label">Skipped</span></div>';
                html += '</div>';
            }
            
            // Display errors if any
            if (data.errors && data.errors.length > 0) {
                html += '<h4>Errors (' + data.errors.length + '):</h4>';
                html += '<ul class="error-list">';
                data.errors.forEach(function(error) {
                    html += '<li>' + escapeHtml(error) + '</li>';
                });
                html += '</ul>';
            }
            
            $results.html(html).show();
            
            // Scroll to results
            $('html, body').animate({
                scrollTop: $results.offset().top - 100
            }, 500);
        }
        
        /**
         * Generate and download sample CSV
         */
        function generateSampleCSV() {
            var csv = '';
            
            // Headers
            var headers = [
                'product_id',
                'product_sku',
                'switch_to_new_layout',
                'info_items',
                'additional_info_text',
                'certificate_tab_content',
                'why_section_content',
                'comparison_content',
                'faq_image',
                'product_benefits',
                'comparison_items',
                'kratom_effects',
                'product_faqs'
            ];
            
            csv += headers.join(',') + '\n';
            
            // Sample row 1
            var sampleRow1 = [
                '123',
                'PRODUCT-SKU-001',
                '1',
                '"Item 1\\nItem 2\\nItem 3"',
                'Additional information text here',
                '"<h3>How to Use</h3><p>Step 1: Do this</p><p>Step 2: Do that</p>"',
                '"<h3>Why Choose Us</h3><p>We offer the best quality products.</p>"',
                '"<table><tr><th>Feature</th><th>Us</th><th>Them</th></tr></table>"',
                'https://example.com/image.jpg',
                '"[{\\"icon\\":\\"https://example.com/icon1.svg\\",\\"benefit\\":\\"Benefit 1\\"},{\\"icon\\":\\"https://example.com/icon2.svg\\",\\"benefit\\":\\"Benefit 2\\"}]"',
                '"[{\\"label\\":\\"Quality\\",\\"our\\":\\"Premium\\",\\"other\\":\\"Standard\\"}]"',
                '"[{\\"icon\\":\\"https://example.com/effect-icon.svg\\",\\"title\\":\\"Effect Title\\",\\"content\\":\\"<p>Effect description</p>\\"}]"',
                '"[{\\"question\\":\\"What is this product?\\",\\"answer\\":\\"<p>This is a great product.</p>\\"}]"'
            ];
            
            csv += sampleRow1.join(',') + '\n';
            
            // Sample row 2
            var sampleRow2 = [
                '124',
                'PRODUCT-SKU-002',
                '0',
                '"Different items\\nMore info"',
                'More additional text',
                '',
                '',
                '',
                '',
                '"[{\\"icon\\":\\"https://example.com/icon3.svg\\",\\"benefit\\":\\"Another benefit\\"}]"',
                '',
                '',
                '"[{\\"question\\":\\"How to use?\\",\\"answer\\":\\"<p>Use it like this.</p>\\"}]"'
            ];
            
            csv += sampleRow2.join(',') + '\n';
            
            // Create download
            var blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            var link = document.createElement('a');
            var url = URL.createObjectURL(blob);
            
            link.setAttribute('href', url);
            link.setAttribute('download', 'acf-bulk-import-sample.csv');
            link.style.visibility = 'hidden';
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        /**
         * Escape HTML for safe display
         */
        function escapeHtml(text) {
            var map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }
        
    });
    
})(jQuery);
