<?php
/**
 * Template Name: Contact Page
 *
 * @package Estate_Theme
 */

get_header();

if (estate_is_elementor_page()) {
    while (have_posts()) {
        the_post();
        the_content();
    }
    get_footer();
    return;
}

$form_state = '';
$form_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['estate_enquiry_submit'])) {
    $nonce = isset($_POST['estate_enquiry_nonce']) ? sanitize_text_field(wp_unslash($_POST['estate_enquiry_nonce'])) : '';

    if (!wp_verify_nonce($nonce, 'estate_enquiry_form')) {
        $form_state = 'error';
        $form_message = __('Security check failed. Please refresh and try again.', 'estate-theme');
    } else {
        $first_name = isset($_POST['first_name']) ? sanitize_text_field(wp_unslash($_POST['first_name'])) : '';
        $last_name = isset($_POST['last_name']) ? sanitize_text_field(wp_unslash($_POST['last_name'])) : '';
        $user_email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $user_phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
        $project = isset($_POST['project']) ? sanitize_text_field(wp_unslash($_POST['project'])) : '';
        $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

        if (!$first_name || !$last_name || !$user_email || !$user_phone) {
            $form_state = 'error';
            $form_message = __('Please fill all required fields before submitting.', 'estate-theme');
        } else {
            $recipient = get_option('admin_email');
            $subject = sprintf(__('New Property Enquiry: %s %s', 'estate-theme'), $first_name, $last_name);

            $mail_content = "New enquiry received from website:\n\n";
            $mail_content .= 'First Name: ' . $first_name . "\n";
            $mail_content .= 'Last Name: ' . $last_name . "\n";
            $mail_content .= 'Email: ' . $user_email . "\n";
            $mail_content .= 'Phone: ' . $user_phone . "\n";
            $mail_content .= 'Project: ' . ($project ?: __('Not selected', 'estate-theme')) . "\n";
            $mail_content .= 'Message: ' . ($message ?: __('No additional message', 'estate-theme')) . "\n";

            $headers = array('Content-Type: text/plain; charset=UTF-8');
            if ($user_email) {
                $headers[] = 'Reply-To: ' . $first_name . ' ' . $last_name . ' <' . $user_email . '>';
            }

            $sent = wp_mail($recipient, $subject, $mail_content, $headers);

            if ($sent) {
                $form_state = 'success';
                $form_message = __('Thanks, your enquiry has been submitted. Our team will contact you shortly.', 'estate-theme');
            } else {
                $form_state = 'error';
                $form_message = __('Unable to send your enquiry right now. Please try again after some time.', 'estate-theme');
            }
        }
    }
}

$property_options = get_posts(array(
    'post_type' => 'property',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'order' => 'ASC',
));
?>

<div class="m3m-enquiry-page">
    <section class="m3m-enquiry-hero" style="background-image: linear-gradient(102deg, rgba(5, 17, 34, 0.88) 0%, rgba(5, 17, 34, 0.48) 50%, rgba(5, 17, 34, 0.9) 100%), url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/gr.jpg'); ?>');">
        <div class="container">
            <div class="m3m-enquiry-shell">
                <div class="m3m-enquiry-intro">
                    <p class="m3m-enquiry-tagline"><?php esc_html_e('Live Above The Rest', 'estate-theme'); ?></p>
                </div>

                <div class="m3m-enquiry-card">
                    <h2><?php esc_html_e('Enquire Now', 'estate-theme'); ?></h2>

                    <?php if ($form_message): ?>
                        <div class="m3m-form-alert <?php echo esc_attr($form_state === 'success' ? 'm3m-form-success' : 'm3m-form-error'); ?>">
                            <?php echo esc_html($form_message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="m3m-enquiry-form">
                        <?php wp_nonce_field('estate_enquiry_form', 'estate_enquiry_nonce'); ?>

                        <div class="m3m-form-grid">
                            <label>
                                <span><?php esc_html_e('First Name', 'estate-theme'); ?> *</span>
                                <input type="text" name="first_name" value="<?php echo isset($_POST['first_name']) ? esc_attr(wp_unslash($_POST['first_name'])) : ''; ?>" required>
                            </label>
                            <label>
                                <span><?php esc_html_e('Last Name', 'estate-theme'); ?> *</span>
                                <input type="text" name="last_name" value="<?php echo isset($_POST['last_name']) ? esc_attr(wp_unslash($_POST['last_name'])) : ''; ?>" required>
                            </label>
                            <label>
                                <span><?php esc_html_e('Email', 'estate-theme'); ?> *</span>
                                <input type="email" name="email" value="<?php echo isset($_POST['email']) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>" required>
                            </label>
                            <label>
                                <span><?php esc_html_e('Phone', 'estate-theme'); ?> *</span>
                                <input type="tel" name="phone" value="<?php echo isset($_POST['phone']) ? esc_attr(wp_unslash($_POST['phone'])) : ''; ?>" required>
                            </label>
                        </div>

                        <label>
                            <span><?php esc_html_e('Choose a Project', 'estate-theme'); ?></span>
                            <select name="project">
                                <option value=""><?php esc_html_e('Select Project', 'estate-theme'); ?></option>
                                <?php foreach ($property_options as $property_option): ?>
                                    <option value="<?php echo esc_attr($property_option->post_title); ?>" <?php selected(isset($_POST['project']) ? wp_unslash($_POST['project']) : '', $property_option->post_title); ?>>
                                        <?php echo esc_html($property_option->post_title); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label>
                            <span><?php esc_html_e('Message', 'estate-theme'); ?></span>
                            <textarea name="message" rows="4" placeholder="<?php esc_attr_e('Share location, budget and possession timeline', 'estate-theme'); ?>"><?php echo isset($_POST['message']) ? esc_textarea(wp_unslash($_POST['message'])) : ''; ?></textarea>
                        </label>

                        <button type="submit" name="estate_enquiry_submit" class="m3m-btn m3m-btn-accent">
                            <?php esc_html_e('Submit', 'estate-theme'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
