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

$address = get_theme_mod('estate_address', '123 Luxury Avenue, Beverly Hills, CA 90210');
$phone = get_theme_mod('estate_phone', '+1 (555) 123-4567');
$email = get_theme_mod('estate_email', 'info@luxuryestates.com');
$hours = get_theme_mod('estate_hours', 'Mon - Sat: 9:00 AM - 6:00 PM');
?>

<!-- ========== Page Hero ========== -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1 class="page-title"><?php the_title(); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'estate-theme'); ?></a>
                <span>/</span>
                <span><?php the_title(); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- ========== Contact Info Cards ========== -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 80px;">
            <div class="card" style="text-align: center; padding: 40px 25px;">
                <div style="width: 70px; height: 70px; background: rgba(212, 168, 83, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-map-marker-alt" style="font-size: 28px; color: var(--accent-gold);"></i>
                </div>
                <h4 style="font-size: 18px; margin-bottom: 10px;"><?php esc_html_e('Our Location', 'estate-theme'); ?></h4>
                <p style="color: var(--text-light); font-size: 14px;">
                    <?php echo nl2br(esc_html($address)); ?>
                </p>
            </div>

            <div class="card" style="text-align: center; padding: 40px 25px;">
                <div style="width: 70px; height: 70px; background: rgba(212, 168, 83, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-phone-alt" style="font-size: 28px; color: var(--accent-gold);"></i>
                </div>
                <h4 style="font-size: 18px; margin-bottom: 10px;"><?php esc_html_e('Phone Number', 'estate-theme'); ?></h4>
                <p style="color: var(--text-light); font-size: 14px;">
                    <?php echo esc_html($phone); ?>
                </p>
            </div>

            <div class="card" style="text-align: center; padding: 40px 25px;">
                <div style="width: 70px; height: 70px; background: rgba(212, 168, 83, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-envelope" style="font-size: 28px; color: var(--accent-gold);"></i>
                </div>
                <h4 style="font-size: 18px; margin-bottom: 10px;"><?php esc_html_e('Email Address', 'estate-theme'); ?></h4>
                <p style="color: var(--text-light); font-size: 14px;">
                    <?php echo esc_html($email); ?>
                </p>
            </div>

            <div class="card" style="text-align: center; padding: 40px 25px;">
                <div style="width: 70px; height: 70px; background: rgba(212, 168, 83, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-clock" style="font-size: 28px; color: var(--accent-gold);"></i>
                </div>
                <h4 style="font-size: 18px; margin-bottom: 10px;"><?php esc_html_e('Working Hours', 'estate-theme'); ?></h4>
                <p style="color: var(--text-light); font-size: 14px;">
                    <?php echo esc_html($hours); ?>
                </p>
            </div>
        </div>

        <!-- Contact Form & Map -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px;">
            <!-- Contact Form -->
            <div class="card">
                <h3 style="font-size: 26px; margin-bottom: 10px;"><?php esc_html_e('Send Us a Message', 'estate-theme'); ?></h3>
                <p style="color: var(--text-light); margin-bottom: 30px;">
                    <?php esc_html_e("Fill out the form below and we'll get back to you within 24 hours.", 'estate-theme'); ?>
                </p>

                <form class="contact-form">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label><?php esc_html_e('First Name *', 'estate-theme'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php esc_attr_e('Enter your first name', 'estate-theme'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label><?php esc_html_e('Last Name *', 'estate-theme'); ?></label>
                            <input type="text" class="form-control" placeholder="<?php esc_attr_e('Enter your last name', 'estate-theme'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><?php esc_html_e('Email Address *', 'estate-theme'); ?></label>
                        <input type="email" class="form-control" placeholder="<?php esc_attr_e('Enter your email', 'estate-theme'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label><?php esc_html_e('Phone Number', 'estate-theme'); ?></label>
                        <input type="tel" class="form-control" placeholder="<?php esc_attr_e('Enter your phone number', 'estate-theme'); ?>">
                    </div>

                    <div class="form-group">
                        <label><?php esc_html_e('Subject *', 'estate-theme'); ?></label>
                        <select class="form-control" required>
                            <option value=""><?php esc_html_e('Select a subject', 'estate-theme'); ?></option>
                            <option><?php esc_html_e('Buying a Property', 'estate-theme'); ?></option>
                            <option><?php esc_html_e('Selling a Property', 'estate-theme'); ?></option>
                            <option><?php esc_html_e('Renting a Property', 'estate-theme'); ?></option>
                            <option><?php esc_html_e('Property Consultation', 'estate-theme'); ?></option>
                            <option><?php esc_html_e('General Inquiry', 'estate-theme'); ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><?php esc_html_e('Your Message *', 'estate-theme'); ?></label>
                        <textarea class="form-control" placeholder="<?php esc_attr_e('How can we help you?', 'estate-theme'); ?>" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-paper-plane"></i>
                        <?php esc_html_e('Send Message', 'estate-theme'); ?>
                    </button>
                </form>
            </div>

            <!-- Map Placeholder -->
            <div>
                <div class="card" style="height: 300px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(212, 168, 83, 0.1) 0%, rgba(10, 22, 40, 0.8) 100%); margin-bottom: 30px;">
                    <div style="text-align: center;">
                        <i class="fas fa-map-marked-alt" style="font-size: 60px; color: var(--accent-gold); margin-bottom: 20px;"></i>
                        <h4 style="font-size: 20px; margin-bottom: 10px;"><?php esc_html_e('Visit Our Office', 'estate-theme'); ?></h4>
                        <p style="color: var(--text-light);">
                            <?php echo esc_html($address); ?>
                        </p>
                    </div>
                </div>

                <!-- Quick Contact Info -->
                <div class="card">
                    <h4 style="font-size: 20px; margin-bottom: 20px;"><?php esc_html_e('Quick Contact', 'estate-theme'); ?></h4>
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" style="display: flex; align-items: center; gap: 15px; color: var(--text-light);">
                            <div style="width: 50px; height: 50px; background: rgba(212, 168, 83, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-phone-alt" style="color: var(--accent-gold);"></i>
                            </div>
                            <div>
                                <span style="display: block; font-size: 12px; color: var(--text-muted);">
                                    <?php esc_html_e('Call Us', 'estate-theme'); ?>
                                </span>
                                <span style="font-weight: 500; color: var(--text-white);">
                                    <?php echo esc_html($phone); ?>
                                </span>
                            </div>
                        </a>

                        <a href="mailto:<?php echo esc_attr($email); ?>" style="display: flex; align-items: center; gap: 15px; color: var(--text-light);">
                            <div style="width: 50px; height: 50px; background: rgba(212, 168, 83, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-envelope" style="color: var(--accent-gold);"></i>
                            </div>
                            <div>
                                <span style="display: block; font-size: 12px; color: var(--text-muted);">
                                    <?php esc_html_e('Email Us', 'estate-theme'); ?>
                                </span>
                                <span style="font-weight: 500; color: var(--text-white);">
                                    <?php echo esc_html($email); ?>
                                </span>
                            </div>
                        </a>

                        <a href="#" style="display: flex; align-items: center; gap: 15px; color: var(--text-light);">
                            <div style="width: 50px; height: 50px; background: rgba(212, 168, 83, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fab fa-whatsapp" style="color: var(--accent-gold);"></i>
                            </div>
                            <div>
                                <span style="display: block; font-size: 12px; color: var(--text-muted);">WhatsApp</span>
                                <span style="font-weight: 500; color: var(--text-white);">
                                    <?php echo esc_html($phone); ?>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== FAQ Section ========== -->
<section class="section" style="background: var(--primary-darker);">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><?php esc_html_e('FAQs', 'estate-theme'); ?></span>
            <h2 class="section-title"><?php esc_html_e('Frequently Asked Questions', 'estate-theme'); ?></h2>
            <p class="section-desc">
                <?php esc_html_e('Find answers to common questions about buying, selling, or renting properties.', 'estate-theme'); ?>
            </p>
        </div>

        <div style="max-width: 800px; margin: 0 auto;">
            <div class="faq-item active">
                <button class="faq-question">
                    <?php esc_html_e('How do I schedule a property viewing?', 'estate-theme'); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p><?php esc_html_e('You can schedule a viewing by calling us directly, filling out the contact form on our website, or clicking the "Schedule Viewing" button on any property listing. Our team will get back to you within 24 hours to confirm your appointment.', 'estate-theme'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php esc_html_e('What documents do I need to buy a property?', 'estate-theme'); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p><?php esc_html_e("Typically, you'll need valid identification, proof of income, bank statements, pre-approval letter from your lender, and any relevant tax documents. Our agents will guide you through the specific requirements based on your situation.", 'estate-theme'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php esc_html_e('How long does the buying process take?', 'estate-theme'); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p><?php esc_html_e('The average home buying process takes 30-45 days from accepted offer to closing. However, this can vary based on financing, inspections, and other factors. Cash purchases can close in as little as 7-14 days.', 'estate-theme'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php esc_html_e('Do you offer property management services?', 'estate-theme'); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p><?php esc_html_e('Yes! We offer comprehensive property management services including tenant screening, rent collection, maintenance coordination, and financial reporting. Contact us to learn more about our management packages.', 'estate-theme'); ?></p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <?php esc_html_e('What are your commission rates?', 'estate-theme'); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p><?php esc_html_e("Our commission rates are competitive and vary based on the type of transaction and property value. We're transparent about our fees and will discuss all costs upfront during our initial consultation.", 'estate-theme'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
