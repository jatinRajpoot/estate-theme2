<?php
/**
 * Template Name: About Us Page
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

$about_desc = get_theme_mod(
    'estate_about_desc',
    __('With over 30 years of experience, Nav Durga Group has helped thousands of families and investors make confident real estate decisions through transparent advice and execution-focused support.', 'estate-theme')
);

$stat1_number = number_format_i18n((int) get_theme_mod('estate_stat1_number', 500)) . '+';
$stat1_label = get_theme_mod('estate_stat1_label', __('Properties', 'estate-theme'));

$stat2_number = number_format_i18n((int) get_theme_mod('estate_stat2_number', 1000)) . '+';
$stat2_label = get_theme_mod('estate_stat2_label', __('Happy Clients', 'estate-theme'));

$stat3_number = number_format_i18n((int) get_theme_mod('estate_stat3_number', 30)) . '+';
$stat3_label = get_theme_mod('estate_stat3_label', __('Years Experience', 'estate-theme'));
?>

<div class="navdurga-about-page">
    <section class="navdurga-about-hero"
        style="background-image: linear-gradient(112deg, rgba(7, 18, 36, 0.86) 0%, rgba(7, 18, 36, 0.52) 46%, rgba(7, 18, 36, 0.88) 100%), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1920&q=80');">
        <div class="container">
            <div class="navdurga-about-hero-inner">
                <span class="navdurga-about-kicker"><?php esc_html_e('Who We Are', 'estate-theme'); ?></span>
                <h1><?php esc_html_e('About Nav Durga', 'estate-theme'); ?></h1>
                <p><?php esc_html_e('A trusted real estate partner focused on clarity, credibility, and long-term value creation.', 'estate-theme'); ?></p>
                <div class="navdurga-about-breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'estate-theme'); ?></a>
                    <span>/</span>
                    <span><?php esc_html_e('About Us', 'estate-theme'); ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="navdurga-about-overview">
        <div class="container navdurga-about-overview-grid">
            <div class="navdurga-about-copy">
                <span class="navdurga-about-section-label"><?php esc_html_e('About Us', 'estate-theme'); ?></span>
                <h2><?php esc_html_e('Nav Durga Group Real Estate Pvt. Ltd.', 'estate-theme'); ?></h2>
                <p><?php echo esc_html($about_desc); ?></p>
                <p><?php esc_html_e('Our team combines market intelligence with practical advisory to guide every buying, selling, and investment journey from search to closure.', 'estate-theme'); ?></p>

                <div class="navdurga-about-stats">
                    <article>
                        <strong><?php echo esc_html($stat1_number); ?></strong>
                        <span><?php echo esc_html($stat1_label); ?></span>
                    </article>
                    <article>
                        <strong><?php echo esc_html($stat2_number); ?></strong>
                        <span><?php echo esc_html($stat2_label); ?></span>
                    </article>
                    <article>
                        <strong><?php echo esc_html($stat3_number); ?></strong>
                        <span><?php echo esc_html($stat3_label); ?></span>
                    </article>
                </div>
            </div>

            <div class="navdurga-about-visual">
                <img src="https://images.unsplash.com/photo-1582407947304-fd86f028f716?w=900&q=80" alt="<?php esc_attr_e('Nav Durga team', 'estate-theme'); ?>">
                <div class="navdurga-about-badge"><?php esc_html_e('30+ Years', 'estate-theme'); ?></div>
            </div>
        </div>
    </section>

    <section class="navdurga-about-values">
        <div class="container">
            <div class="navdurga-about-values-head">
                <h2><?php esc_html_e('Our Mission & Vision', 'estate-theme'); ?></h2>
                <p><?php esc_html_e('Built on trust, driven by service, and committed to long-term relationships.', 'estate-theme'); ?></p>
            </div>

            <div class="navdurga-about-values-grid">
                <article class="navdurga-value-card">
                    <div class="navdurga-value-icon"><i class="fas fa-bullseye" aria-hidden="true"></i></div>
                    <h3><?php esc_html_e('Our Mission', 'estate-theme'); ?></h3>
                    <p><?php esc_html_e('To deliver transparent and outcome-driven real estate advisory so every client makes informed and confident property decisions.', 'estate-theme'); ?></p>
                </article>

                <article class="navdurga-value-card">
                    <div class="navdurga-value-icon"><i class="fas fa-eye" aria-hidden="true"></i></div>
                    <h3><?php esc_html_e('Our Vision', 'estate-theme'); ?></h3>
                    <p><?php esc_html_e('To be the most trusted real estate advisory brand in the region by setting standards in ethics, service quality, and execution.', 'estate-theme'); ?></p>
                </article>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
