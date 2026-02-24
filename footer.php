<?php
/**
 * The footer template
 *
 * @package Estate_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

$phone = get_theme_mod('estate_phone', '+91 9811100722');
$email = get_theme_mod('estate_email', 'info@navdurgaproperties.com');
$address = get_theme_mod('estate_address', 'Sonipat, Haryana, India');
$hours = get_theme_mod('estate_hours', 'Mon - Sat: 9:00 AM - 7:00 PM');

$facebook = get_theme_mod('estate_facebook', '#');
$twitter = get_theme_mod('estate_twitter', '#');
$instagram = get_theme_mod('estate_instagram', '#');
$linkedin = get_theme_mod('estate_linkedin', '#');

$privacy_url = get_privacy_policy_url();
if (!$privacy_url) {
    $privacy_url = home_url('/');
}
?>

</main><!-- #main -->

<?php if (!(function_exists('elementor_theme_do_location') && elementor_theme_do_location('footer'))): ?>
    <footer class="footer m3m-footer" id="colophon">
        <div class="container">
            <div class="m3m-footer-top">
                <div class="m3m-footer-brand">
                    <?php if (has_custom_logo()): ?>
                        <div class="logo m3m-footer-logo m3m-logo-has-image">
                            <?php the_custom_logo(); ?>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo m3m-footer-logo" rel="home">
                            <span class="m3m-logo-mark"><?php echo esc_html(get_bloginfo('name')); ?></span>
                        </a>
                    <?php endif; ?>

                    <p><?php echo esc_html(get_bloginfo('description')); ?></p>

                    <div class="footer-social m3m-footer-social">
                        <?php if ($facebook): ?>
                            <a href="<?php echo esc_url($facebook); ?>" class="social-link" target="_blank" rel="noopener noreferrer"
                                aria-label="<?php esc_attr_e('Facebook', 'estate-theme'); ?>">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($twitter): ?>
                            <a href="<?php echo esc_url($twitter); ?>" class="social-link" target="_blank" rel="noopener noreferrer"
                                aria-label="<?php esc_attr_e('Twitter', 'estate-theme'); ?>">
                                <i class="fab fa-twitter" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($instagram): ?>
                            <a href="<?php echo esc_url($instagram); ?>" class="social-link" target="_blank" rel="noopener noreferrer"
                                aria-label="<?php esc_attr_e('Instagram', 'estate-theme'); ?>">
                                <i class="fab fa-instagram" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($linkedin): ?>
                            <a href="<?php echo esc_url($linkedin); ?>" class="social-link" target="_blank" rel="noopener noreferrer"
                                aria-label="<?php esc_attr_e('LinkedIn', 'estate-theme'); ?>">
                                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="m3m-footer-columns">
                    <div class="footer-links-col">
                        <h4 class="footer-title"><?php esc_html_e('Quick Links', 'estate-theme'); ?></h4>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class' => 'footer-links',
                            'container' => false,
                            'depth' => 1,
                            'fallback_cb' => 'estate_theme_footer_fallback_menu',
                        ));
                        ?>
                    </div>

                    <div class="footer-links-col">
                        <h4 class="footer-title"><?php esc_html_e('Business Verticals', 'estate-theme'); ?></h4>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>"><?php esc_html_e('Residential', 'estate-theme'); ?></a></li>
                            <li><a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>"><?php esc_html_e('Commercial', 'estate-theme'); ?></a></li>
                            <li><a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>"><?php esc_html_e('Delivered Projects', 'estate-theme'); ?></a></li>
                            <li><a href="<?php echo esc_url(estate_get_page_permalink('about')); ?>"><?php esc_html_e('Company Profile', 'estate-theme'); ?></a></li>
                            <li><a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>"><?php esc_html_e('Support', 'estate-theme'); ?></a></li>
                        </ul>
                    </div>

                    <div class="footer-contact-col">
                        <h4 class="footer-title"><?php esc_html_e('Reach Us', 'estate-theme'); ?></h4>
                        <ul class="footer-contact">
                            <?php if ($address): ?>
                                <li>
                                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                    <span><?php echo esc_html($address); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if ($phone): ?>
                                <li>
                                    <i class="fas fa-phone-alt" aria-hidden="true"></i>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                                </li>
                            <?php endif; ?>
                            <?php if ($email): ?>
                                <li>
                                    <i class="fas fa-envelope" aria-hidden="true"></i>
                                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                                </li>
                            <?php endif; ?>
                            <?php if ($hours): ?>
                                <li>
                                    <i class="fas fa-clock" aria-hidden="true"></i>
                                    <span><?php echo esc_html($hours); ?></span>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-bottom m3m-footer-bottom">
                <?php
                $copyright = get_theme_mod('estate_copyright_text', '');
                if ($copyright) {
                    echo '<p>' . esc_html($copyright) . '</p>';
                } else {
                    echo '<p>&copy; ' . esc_html(date('Y')) . ' ' . esc_html(get_bloginfo('name')) . '. ' . esc_html__('All rights reserved.', 'estate-theme') . '</p>';
                }
                ?>
                <div class="footer-bottom-links">
                    <a href="<?php echo esc_url($privacy_url); ?>"><?php esc_html_e('Privacy Policy', 'estate-theme'); ?></a>
                    <a href="<?php echo esc_url(estate_get_page_permalink('terms', home_url('/'))); ?>"><?php esc_html_e('Terms of Service', 'estate-theme'); ?></a>
                </div>
            </div>
        </div>
    </footer>
<?php endif; ?>

<div id="estate-enquiry-modal" class="estate-enquiry-modal" hidden>
    <div class="estate-enquiry-modal-overlay" data-modal-close="true"></div>
    <div class="estate-enquiry-modal-dialog" role="dialog" aria-modal="true"
        aria-labelledby="estate-enquiry-modal-title">
        <button type="button" class="estate-enquiry-modal-close" data-modal-close="true"
            aria-label="<?php esc_attr_e('Close enquiry form', 'estate-theme'); ?>">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>

        <h2 id="estate-enquiry-modal-title"><?php esc_html_e('Enquire Now', 'estate-theme'); ?></h2>

        <form id="estate-enquiry-modal-form" class="estate-enquiry-modal-form">
            <div class="estate-enquiry-grid">
                <label>
                    <span><?php esc_html_e('First Name', 'estate-theme'); ?> *</span>
                    <input type="text" name="first_name" required>
                </label>
                <label>
                    <span><?php esc_html_e('Last Name', 'estate-theme'); ?> *</span>
                    <input type="text" name="last_name" required>
                </label>
                <label>
                    <span><?php esc_html_e('Email', 'estate-theme'); ?> *</span>
                    <input type="email" name="email" required>
                </label>
                <label>
                    <span><?php esc_html_e('Phone', 'estate-theme'); ?> *</span>
                    <input type="tel" name="phone" required>
                </label>
            </div>

            <label>
                <span><?php esc_html_e('Project', 'estate-theme'); ?></span>
                <input type="text" name="project" id="estate-enquiry-project" readonly>
            </label>

            <label>
                <span><?php esc_html_e('Message', 'estate-theme'); ?></span>
                <textarea name="message" rows="4"
                    placeholder="<?php esc_attr_e('Tell us your requirement', 'estate-theme'); ?>"></textarea>
            </label>

            <button type="submit" class="m3m-btn m3m-btn-accent">
                <?php esc_html_e('Submit Enquiry', 'estate-theme'); ?>
            </button>
        </form>
    </div>
</div>

<?php wp_footer(); ?>
</body>

</html>
