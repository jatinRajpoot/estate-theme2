<?php
/**
 * Template Name: Reviews Page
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

<!-- ========== Review Stats ========== -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; margin-bottom: 80px;">
            <div class="card" style="text-align: center; padding: 40px;">
                <div
                    style="font-family: var(--font-heading); font-size: 56px; font-weight: 700; color: var(--accent-gold); margin-bottom: 10px;">
                    4.9</div>
                <div style="display: flex; justify-content: center; gap: 5px; margin-bottom: 15px;">
                    <i class="fas fa-star" style="color: var(--accent-gold);"></i>
                    <i class="fas fa-star" style="color: var(--accent-gold);"></i>
                    <i class="fas fa-star" style="color: var(--accent-gold);"></i>
                    <i class="fas fa-star" style="color: var(--accent-gold);"></i>
                    <i class="fas fa-star" style="color: var(--accent-gold);"></i>
                </div>
                <p style="color: var(--text-light);"><?php esc_html_e('Average Rating', 'estate-theme'); ?></p>
            </div>

            <div class="card" style="text-align: center; padding: 40px;">
                <div
                    style="font-family: var(--font-heading); font-size: 56px; font-weight: 700; color: var(--accent-gold); margin-bottom: 10px;">
                    2,500+</div>
                <p style="color: var(--text-light); margin-top: 15px;">
                    <?php esc_html_e('Happy Clients', 'estate-theme'); ?></p>
            </div>

            <div class="card" style="text-align: center; padding: 40px;">
                <div
                    style="font-family: var(--font-heading); font-size: 56px; font-weight: 700; color: var(--accent-gold); margin-bottom: 10px;">
                    98%</div>
                <p style="color: var(--text-light); margin-top: 15px;">
                    <?php esc_html_e('Satisfaction Rate', 'estate-theme'); ?></p>
            </div>

            <div class="card" style="text-align: center; padding: 40px;">
                <div
                    style="font-family: var(--font-heading); font-size: 56px; font-weight: 700; color: var(--accent-gold); margin-bottom: 10px;">
                    85%</div>
                <p style="color: var(--text-light); margin-top: 15px;">
                    <?php esc_html_e('Referral Rate', 'estate-theme'); ?></p>
            </div>
        </div>

        <!-- Featured Testimonial -->
        <div class="card"
            style="padding: 60px; text-align: center; background: linear-gradient(135deg, rgba(41, 98, 255, 0.1) 0%, rgba(26, 26, 46, 0.55) 100%); margin-bottom: 60px;">
            <i class="fas fa-quote-left" style="font-size: 48px; color: var(--accent-gold); margin-bottom: 30px;"></i>
            <p style="font-size: 24px; line-height: 1.8; max-width: 800px; margin: 0 auto 30px; font-style: italic;">
                <?php esc_html_e('"LuxuryEstates did not just help us find a house - they helped us find our forever home. Their team dedication, market knowledge, and genuine care for our needs made all the difference. We could not be happier with our experience."', 'estate-theme'); ?>
            </p>
            <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop"
                    alt="Jennifer & Mark Thompson"
                    style="width: 70px; height: 70px; border-radius: 50%; border: 3px solid var(--accent-gold);">
                <div style="text-align: left;">
                    <h4 style="font-size: 18px; margin-bottom: 5px;">Jennifer &amp; Mark Thompson</h4>
                    <p style="color: var(--accent-gold); font-size: 14px;">
                        <?php esc_html_e('Beverly Hills Homeowners', 'estate-theme'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== All Reviews ========== -->
<section class="section testimonials" style="padding-top: 0;">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><?php esc_html_e('Testimonials', 'estate-theme'); ?></span>
            <h2 class="section-title"><?php esc_html_e('What Our Clients Say', 'estate-theme'); ?></h2>
        </div>

        <div class="testimonials-grid" style="margin-bottom: 40px;">
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                </div>
                <p class="testimonial-text">
                    <?php esc_html_e('"Working with LuxuryEstates was an absolute dream. They found us the perfect family home within our budget. Their attention to detail and personalized service exceeded all our expectations."', 'estate-theme'); ?>
                </p>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop"
                        alt="Sarah Johnson" class="author-image">
                    <div class="author-info">
                        <h4>Sarah Johnson</h4>
                        <span><?php esc_html_e('Homeowner', 'estate-theme'); ?></span>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                </div>
                <p class="testimonial-text">
                    <?php esc_html_e('"The team expertise in the luxury market is unmatched. They handled our purchase with professionalism and made what could have been a stressful process incredibly smooth."', 'estate-theme'); ?>
                </p>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop"
                        alt="Michael Chen" class="author-image">
                    <div class="author-info">
                        <h4>Michael Chen</h4>
                        <span><?php esc_html_e('Property Investor', 'estate-theme'); ?></span>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                    <i class="fas fa-star star"></i>
                </div>
                <p class="testimonial-text">
                    <?php esc_html_e('"From our first meeting to the final closing, the LuxuryEstates team was there every step of the way. Their market knowledge helped us sell our home above asking price."', 'estate-theme'); ?>
                </p>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop"
                        alt="Emily Davis" class="author-image">
                    <div class="author-info">
                        <h4>Emily Davis</h4>
                        <span><?php esc_html_e('Seller', 'estate-theme'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>