<?php
/**
 * Template Name: Add Property Page
 *
 * @package Estate_Theme
 */

// Must be logged in
if (!is_user_logged_in() || !current_user_can('edit_posts')) {
    wp_redirect(authentication_url());
    exit;
}

// Handle Form Submission
$message = '';
$message_type = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['estate_property_nonce']) && wp_verify_nonce($_POST['estate_property_nonce'], 'estate_add_property')) {

    $title = sanitize_text_field($_POST['property_title']);

    // Validate Required Fields
    if (empty($title)) {
        $message = 'Please fill in the Property Title.';
        $message_type = 'error';
    } else {
        $desc = wp_kses_post($_POST['property_desc']);
        // Price removed
        $location = intval($_POST['property_location']);
        $type = intval($_POST['property_type']);
        $status = intval($_POST['property_status']);
        $bedrooms = floatval($_POST['property_bedrooms']);
        $bathrooms = floatval($_POST['property_bathrooms']);
        $area = floatval($_POST['property_area']);

        // Create Post
        $post_data = array(
            'post_title' => $title,
            'post_content' => $desc,
            'post_status' => 'publish',
            'post_type' => 'property',
            'post_author' => get_current_user_id(),
        );

        $post_id = wp_insert_post($post_data);

        if ($post_id && !is_wp_error($post_id)) {
            // Save Meta
            // Price meta update removed


            // Save Taxonomies
            if ($location > 0)
                wp_set_object_terms($post_id, $location, 'property_location');
            if ($type > 0)
                wp_set_object_terms($post_id, $type, 'property_type');
            if ($status > 0)
                wp_set_object_terms($post_id, $status, 'property_status');

            // Save Additional Meta
            if ($bedrooms > 0)
                update_post_meta($post_id, '_property_bedrooms', $bedrooms);
            if ($bathrooms > 0)
                update_post_meta($post_id, '_property_bathrooms', $bathrooms);
            if ($area > 0)
                update_post_meta($post_id, '_property_sqft', $area);

            // Handle Image Upload
            if (!empty($_FILES['property_image']['name'])) {
                require_once(ABSPATH . 'wp-admin/includes/image.php');
                require_once(ABSPATH . 'wp-admin/includes/file.php');
                require_once(ABSPATH . 'wp-admin/includes/media.php');

                $attachment_id = media_handle_upload('property_image', $post_id);
                if (!is_wp_error($attachment_id)) {
                    set_post_thumbnail($post_id, $attachment_id);
                }
            }

            // Redirect to Archive Page
            wp_redirect(get_post_type_archive_link('property'));
            exit;
        } else {
            $message = 'Error creating property. Please try again.';
            $message_type = 'error';
        }
    }
}

get_header();
?>

<div class="page-hero premium-hero-shared"
    style="background-image: linear-gradient(135deg, rgba(26, 26, 46, 0.7) 0%, rgba(26, 26, 46, 0.6) 100%), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1920&q=80');">
    <div class="container">
        <div class="premium-hero-content">
            <h1 class="premium-hero-title">
                <?php esc_html_e('Add New Property', 'estate-theme'); ?>
            </h1>
            <p style="color: rgba(255,255,255,0.7); margin-top: 15px; font-size: 18px;">
                <?php esc_html_e('List your premium property with ease.', 'estate-theme'); ?>
            </p>
        </div>
    </div>
</div>

<section class="contact-info-section">
    <div class="container" style="max-width: 1800px; width: 100%; padding: 0 30px;">

        <!-- Contact Main Section (Grid Layout) -->
        <div class="contact-main-section" style="display: block;">


            <div class="contact-form-wrapper">
                <!-- Restored Inner Card with full width -->
                <div class="premium-form-card"
                    style="width: 100%; max-width: 1100px;margin:0 auto; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 40px;">
                    <div class="form-header">
                        <h3><?php esc_html_e('Property Details', 'estate-theme'); ?></h3>
                        <p><?php esc_html_e('Fill in the details below to create your listing.', 'estate-theme'); ?>
                        </p>
                    </div>

                    <?php if ($message): ?>
                        <div class="alert"
                            style="background: <?php echo $message_type === 'success' ? 'rgba(40, 167, 69, 0.1)' : 'rgba(220, 53, 69, 0.1)'; ?>; border: 1px solid <?php echo $message_type === 'success' ? '#28a745' : '#dc3545'; ?>; padding: 20px; border-radius: 12px; margin-bottom: 40px; color: #fff; display: flex; align-items: center; gap: 15px;">
                            <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"
                                style="font-size: 24px; color: <?php echo $message_type === 'success' ? '#28a745' : '#dc3545'; ?>;"></i>
                            <div><?php echo esc_html($message); ?></div>
                        </div>-
                    <?php endif; ?>

                    <form method="post" enctype="multipart/form-data" class="premium-form" id="add-property-form">
                        <?php wp_nonce_field('estate_add_property', 'estate_property_nonce'); ?>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label><?php esc_html_e('Property Title', 'estate-theme'); ?></label>
                                <input type="text" name="property_title" required
                                    placeholder="<?php esc_attr_e('e.g. Luxury Villa in Jaipur', 'estate-theme'); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label
                                    class="premium-label"><?php esc_html_e('Property Image', 'estate-theme'); ?></label>
                                <div class="image-upload-wrapper"
                                    onclick="document.getElementById('property_image_input').click()">
                                    <input type="file" name="property_image" id="property_image_input" accept="image/*"
                                        style="display: none;" onchange="previewPropertyImage(this)">
                                    <div class="upload-placeholder" id="upload_placeholder">
                                        <div class="icon-circle">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <p><?php esc_html_e('Click to upload featured image', 'estate-theme'); ?></p>
                                        <span><?php esc_html_e('Supported formats: JPG, PNG, WEBP', 'estate-theme'); ?></span>
                                    </div>
                                    <div class="image-preview" id="image_preview" style="display: none;">
                                        <img src="" id="preview_img" alt="Preview">
                                        <button type="button" class="remove-image" onclick="removePropertyImage(event)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row two-col">
                            <div class="form-group">
                                <!-- Price field removed -->
                            </div>
                            <div class="form-group">
                                <label><?php esc_html_e('Property Status', 'estate-theme'); ?></label>
                                <select name="property_status">
                                    <option value=""><?php esc_html_e('Select Status', 'estate-theme'); ?></option>
                                    <?php
                                    $statuses = get_terms(['taxonomy' => 'property_status', 'hide_empty' => false]);
                                    foreach ($statuses as $s)
                                        echo "<option value='{$s->term_id}'>{$s->name}</option>";
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row two-col">
                            <div class="form-group">
                                <label><?php esc_html_e('Property Type', 'estate-theme'); ?></label>
                                <select name="property_type" style="width: 85%;">
                                    <option value=""><?php esc_html_e('Select Type', 'estate-theme'); ?>
                                    </option>
                                    <?php
                                    $types = get_terms(['taxonomy' => 'property_type', 'hide_empty' => false]);
                                    foreach ($types as $t)
                                        echo "<option value='{$t->term_id}'>{$t->name}</option>";
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label><?php esc_html_e('Location', 'estate-theme'); ?></label>
                                <select name="property_location">
                                    <option value=""><?php esc_html_e('Select Location', 'estate-theme'); ?>
                                    </option>
                                    <?php
                                    $locs = get_terms(['taxonomy' => 'property_location', 'hide_empty' => false]);
                                    foreach ($locs as $l)
                                        echo "<option value='{$l->term_id}'>{$l->name}</option>";
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row two-col">
                            <div class="form-group">
                                <label><?php esc_html_e('Area (Sq Ft)', 'estate-theme'); ?></label>
                                <input type="number" name="property_area" style="width: 85%;"
                                    placeholder="<?php esc_attr_e('e.g. 1500', 'estate-theme'); ?>">
                            </div>
                            <div class="form-group">
                                <!-- Empty column or Move another field here -->
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label><?php esc_html_e('Description', 'estate-theme'); ?></label>
                                <textarea name="property_desc"
                                    placeholder="<?php esc_attr_e('Describe the property details, features, and amenities...', 'estate-theme'); ?>"></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <button type="submit" name="submit_property" class="premium-submit-btn" value="1"
                                    onclick="if(this.form.checkValidity()){this.form.submit();}else{this.form.reportValidity();}"
                                    style="width: 100%; padding: 18px 40px; background: linear-gradient(135deg, #1a1a2e 0%, #333344 50%, #1a1a2e 100%); color: #fff; border: none; border-radius: 50px; font-weight: 600; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 10px; position: relative; z-index: 9999;">
                                    <i class="fas fa-paper-plane"></i>
                                    <?php esc_html_e('Submit Property', 'estate-theme'); ?>
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="form-footer-tips"
                        style="margin-top: 40px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                        <h4 style="color: var(--accent-gold); margin-bottom: 10px; font-size: 16px;">
                            <i class="fas fa-info-circle"></i> <?php esc_html_e('Tips', 'estate-theme'); ?>
                        </h4>
                        <p style="color: #9aacbf; font-size: 14px; margin: 0;">
                            <?php esc_html_e('Add high-quality images to attract more buyers. Ensure your description highlights unique features like "South Facing", "Garden View", etc.', 'estate-theme'); ?>
                        </p>
                    </div>
                </div>
            </div>

        </div>


    </div>

</section>


<style>
    .image-upload-wrapper {
        border: 2px dashed rgba(0, 0, 0, 0.4);
        background: rgba(255, 255, 255, 0.02);
        border-radius: 15px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        min-height: 200px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .image-upload-wrapper:hover {
        border-color: var(--accent-gold);
        background: rgba(0, 0, 0, 0.05);
    }

    .upload-placeholder .icon-circle {
        width: 60px;
        height: 60px;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }

    .upload-placeholder i {
        font-size: 24px;
        color: var(--accent-gold);
    }

    .upload-placeholder p {
        color: var(--text-white);
        font-size: 16px;
        margin-bottom: 5px;
    }

    .upload-placeholder span {
        font-size: 13px;
        color: var(--text-muted);
    }

    .image-preview {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        border-radius: 13px;
        overflow: hidden;
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .remove-image {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 35px;
        height: 35px;
        background: rgba(0, 0, 0, 0.6);
        color: #fff;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        z-index: 10;
    }

    .remove-image:hover {
        background: #dc3545;
    }
</style>

<script>
    function previewPropertyImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview_img').src = e.target.result;
                document.getElementById('image_preview').style.display = 'block';
                document.getElementById('upload_placeholder').style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removePropertyImage(e) {
        e.stopPropagation();
        document.getElementById('property_image_input').value = '';
        document.getElementById('image_preview').style.display = 'none';
        document.getElementById('upload_placeholder').style.display = 'block'; // Fixed display property
    }
</script>

<?php get_footer(); ?>