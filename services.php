<?php
/**
 * Template Name: Services Page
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

    <!-- ========== Services Overview ========== -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php esc_html_e('What We Offer', 'estate-theme'); ?></span>
                <h2 class="section-title"><?php esc_html_e('Comprehensive Real Estate Solutions', 'estate-theme'); ?></h2>
                <p class="section-desc">
                    <?php esc_html_e('From finding your dream home to managing your investment properties, we provide end-to-end real estate services tailored to your needs.', 'estate-theme'); ?>
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px;">
                <!-- Buy Service -->
                <div class="card service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="service-title"><?php esc_html_e('Buy Property', 'estate-theme'); ?></h3>
                    <p class="service-desc"><?php esc_html_e('Find your perfect home from our extensive portfolio of premium properties.', 'estate-theme'); ?></p>
                    <a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>" class="btn btn-outline" style="padding: 12px 25px; font-size: 14px;"><?php esc_html_e('Learn More', 'estate-theme'); ?></a>
                </div>

                <!-- Sell Service -->
                <div class="card service-card">
                    <div class="service-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="service-title"><?php esc_html_e('Sell Property', 'estate-theme'); ?></h3>
                    <p class="service-desc"><?php esc_html_e('Get the best value for your property with our expert marketing strategies.', 'estate-theme'); ?></p>
                    <a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>" class="btn btn-outline" style="padding: 12px 25px; font-size: 14px;"><?php esc_html_e('Learn More', 'estate-theme'); ?></a>
                </div>

                <!-- Rent Service -->
                <div class="card service-card">
                    <div class="service-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <h3 class="service-title"><?php esc_html_e('Rent Property', 'estate-theme'); ?></h3>
                    <p class="service-desc"><?php esc_html_e('Discover quality rental properties that fit your lifestyle and budget.', 'estate-theme'); ?></p>
                    <a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>" class="btn btn-outline" style="padding: 12px 25px; font-size: 14px;"><?php esc_html_e('Learn More', 'estate-theme'); ?></a>
                </div>

                <!-- Consulting -->
                <div class="card service-card">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="service-title"><?php esc_html_e('Investment Consulting', 'estate-theme'); ?></h3>
                    <p class="service-desc"><?php esc_html_e('Expert advice to maximize your real estate investment returns.', 'estate-theme'); ?></p>
                    <a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>" class="btn btn-outline" style="padding: 12px 25px; font-size: 14px;"><?php esc_html_e('Learn More', 'estate-theme'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== Detailed Services ========== -->
    <section class="section" style="background: var(--primary-darker);">
        <div class="container">
            <!-- Buy Property -->
            <div
                style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-bottom: 100px;">
                <div>
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=600&h=450&fit=crop"
                        alt="Buy Property" style="border-radius: 20px; width: 100%;">
                </div>
                <div>
                    <span class="section-subtitle"><?php esc_html_e('For Buyers', 'estate-theme'); ?></span>
                    <h2 class="section-title" style="text-align: left; font-size: 36px;"><?php esc_html_e('Find Your Dream Home', 'estate-theme'); ?></h2>
                    <p style="color: var(--text-light); margin-bottom: 25px;">
                        <?php esc_html_e("Our buying service is designed to make your home search effortless and enjoyable. We understand that buying a property is one of life's biggest decisions, and we're here to guide you every step of the way.", 'estate-theme'); ?>
                    </p>
                    <ul style="list-style: none; padding: 0; margin-bottom: 30px;">
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Personalized property matching based on your preferences', 'estate-theme'); ?>
                        </li>
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Access to exclusive off-market listings', 'estate-theme'); ?>
                        </li>
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Expert negotiation to get you the best price', 'estate-theme'); ?>
                        </li>
                        <li style="display: flex; align-items: center; gap: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Full support through closing and beyond', 'estate-theme'); ?>
                    </li>
                </ul>
                    <a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>" class="btn btn-primary"><?php esc_html_e('Browse Properties', 'estate-theme'); ?></a>
                </div>
            </div>

            <!-- Sell Property -->
            <div
                style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-bottom: 100px;">
                <div style="order: 2;">
                    <img src="https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=600&h=450&fit=crop"
                        alt="Sell Property" style="border-radius: 20px; width: 100%;">
                </div>
                <div style="order: 1;">
                    <span class="section-subtitle"><?php esc_html_e('For Sellers', 'estate-theme'); ?></span>
                    <h2 class="section-title" style="text-align: left; font-size: 36px;"><?php esc_html_e('Maximize Your Property Value', 'estate-theme'); ?></h2>
                    <p style="color: var(--text-light); margin-bottom: 25px;">
                        <?php esc_html_e('Selling your property requires strategy, expertise, and the right connections. Our comprehensive selling service ensures you get the maximum value in the shortest time possible.', 'estate-theme'); ?>
                    </p>
                    <ul style="list-style: none; padding: 0; margin-bottom: 30px;">
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Free professional property valuation', 'estate-theme'); ?>
                        </li>
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Professional photography and virtual tours', 'estate-theme'); ?>
                        </li>
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Global marketing across premium platforms', 'estate-theme'); ?>
                        </li>
                        <li style="display: flex; align-items: center; gap: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Qualified buyer screening and negotiations', 'estate-theme'); ?>
                    </li>
                </ul>
                    <a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>" class="btn btn-primary"><?php esc_html_e('Get Free Valuation', 'estate-theme'); ?></a>
                </div>
            </div>

            <!-- Property Management -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div>
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&h=450&fit=crop"
                        alt="Property Management" style="border-radius: 20px; width: 100%;">
                </div>
                <div>
                    <span class="section-subtitle"><?php esc_html_e('For Investors', 'estate-theme'); ?></span>
                    <h2 class="section-title" style="text-align: left; font-size: 36px;"><?php esc_html_e('Professional Property Management', 'estate-theme'); ?></h2>
                    <p style="color: var(--text-light); margin-bottom: 25px;">
                        <?php esc_html_e('Let us handle the day-to-day operations of your investment property while you enjoy the returns. Our property management service takes care of everything.', 'estate-theme'); ?>
                    </p>
                    <ul style="list-style: none; padding: 0; margin-bottom: 30px;">
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Thorough tenant screening and placement', 'estate-theme'); ?>
                        </li>
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Rent collection and financial reporting', 'estate-theme'); ?>
                        </li>
                        <li
                            style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('24/7 maintenance coordination', 'estate-theme'); ?>
                        </li>
                        <li style="display: flex; align-items: center; gap: 15px; color: var(--text-light);">
                            <i class="fas fa-check-circle" style="color: var(--accent-gold);"></i>
                            <?php esc_html_e('Regular property inspections', 'estate-theme'); ?>
                    </li>
                </ul>
                    <a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>" class="btn btn-primary"><?php esc_html_e('Contact Us', 'estate-theme'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== Our Process ========== -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php esc_html_e('How It Works', 'estate-theme'); ?></span>
                <h2 class="section-title"><?php esc_html_e('Our Simple Process', 'estate-theme'); ?></h2>
                <p class="section-desc">
                    <?php esc_html_e("We've streamlined the real estate process to make it easy and stress-free.", 'estate-theme'); ?>
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; position: relative;">
                <!-- Connecting Line -->
                <div
                    style="position: absolute; top: 60px; left: 12.5%; right: 12.5%; height: 2px; background: linear-gradient(90deg, transparent, var(--accent-gold), transparent); z-index: 0;">
                </div>

                <div style="text-align: center; position: relative; z-index: 1;">
                    <div
                        style="width: 120px; height: 120px; background: var(--card-bg); border: 2px solid var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 36px; color: var(--accent-gold);">
                        01
                    </div>
                    <h4 style="font-size: 20px; margin-bottom: 10px;"><?php esc_html_e('Consultation', 'estate-theme'); ?></h4>
                    <p style="color: var(--text-light); font-size: 14px;"><?php esc_html_e('Tell us about your needs and preferences in a free consultation.', 'estate-theme'); ?></p>
                </div>

                <div style="text-align: center; position: relative; z-index: 1;">
                    <div
                        style="width: 120px; height: 120px; background: var(--card-bg); border: 2px solid var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 36px; color: var(--accent-gold);">
                        02
                    </div>
                    <h4 style="font-size: 20px; margin-bottom: 10px;"><?php esc_html_e('Property Search', 'estate-theme'); ?></h4>
                    <p style="color: var(--text-light); font-size: 14px;"><?php esc_html_e('We curate properties that match your criteria perfectly.', 'estate-theme'); ?></p>
                </div>

                <div style="text-align: center; position: relative; z-index: 1;">
                    <div
                        style="width: 120px; height: 120px; background: var(--card-bg); border: 2px solid var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 36px; color: var(--accent-gold);">
                        03
                    </div>
                    <h4 style="font-size: 20px; margin-bottom: 10px;"><?php esc_html_e('Viewings & Offers', 'estate-theme'); ?></h4>
                    <p style="color: var(--text-light); font-size: 14px;"><?php esc_html_e('Visit properties and make informed offers with our guidance.', 'estate-theme'); ?></p>
                </div>

                <div style="text-align: center; position: relative; z-index: 1;">
                    <div
                        style="width: 120px; height: 120px; background: var(--card-bg); border: 2px solid var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 36px; color: var(--accent-gold);">
                        04
                    </div>
                    <h4 style="font-size: 20px; margin-bottom: 10px;"><?php esc_html_e('Close & Move In', 'estate-theme'); ?></h4>
                    <p style="color: var(--text-light); font-size: 14px;"><?php esc_html_e('We handle the paperwork so you can move into your new home.', 'estate-theme'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== CTA Section ========== -->
    <section class="section newsletter">
        <div class="container">
            <div class="newsletter-content" style="flex-direction: column; text-align: center; gap: 30px;">
                <div class="newsletter-text" style="max-width: 600px;">
                    <h3><?php esc_html_e('Ready to Get Started?', 'estate-theme'); ?></h3>
                    <p><?php esc_html_e('Contact us today for a free consultation and let us help you achieve your real estate goals.', 'estate-theme'); ?></p>
                </div>
                <div style="display: flex; gap: 20px;">
                    <a href="<?php echo esc_url(estate_get_page_permalink('contact')); ?>" class="btn btn-primary"><?php esc_html_e('Contact Us', 'estate-theme'); ?></a>
                    <a href="tel:+15551234567" class="btn btn-outline">
                        <i class="fas fa-phone-alt"></i>
                        <?php esc_html_e('Call Now', 'estate-theme'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
