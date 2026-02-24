<?php
/**
 * The header template
 *
 * @package Estate_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

$primary_phone = get_theme_mod('estate_phone', '+91 9811100722');
$instagram = get_theme_mod('estate_instagram', '#');
$enquire_url = estate_get_page_permalink('contact', home_url('/contact/'));
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('header')): ?>
        <main id="main" class="site-main">
    <?php else: ?>

        <header class="header m3m-header" id="masthead">
            <div class="container m3m-header-inner">
                <div class="logo-wrapper m3m-logo-wrapper">
                    <?php if (has_custom_logo()): ?>
                        <div class="logo m3m-logo m3m-logo-has-image">
                            <?php the_custom_logo(); ?>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo m3m-logo" rel="home">
                            <span class="m3m-logo-mark"><?php echo esc_html(get_bloginfo('name')); ?></span>
                        </a>
                    <?php endif; ?>
                </div>

                <nav class="nav-menu m3m-nav-menu" id="site-navigation" role="navigation"
                    aria-label="<?php esc_attr_e('Primary Menu', 'estate-theme'); ?>">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class' => 'nav-menu-list',
                        'container' => false,
                        'fallback_cb' => 'estate_theme_fallback_menu',
                        'depth' => 2,
                    ));
                    ?>
                </nav>

                <div class="nav-actions m3m-header-actions">
                    <a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>" class="m3m-header-link">
                        <?php esc_html_e('Our Offerings', 'estate-theme'); ?>
                    </a>
                    <a href="<?php echo esc_url($enquire_url); ?>" class="m3m-header-link m3m-enquire-link">
                        <?php esc_html_e('Enquire Now', 'estate-theme'); ?>
                    </a>

                    <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $primary_phone)); ?>" class="m3m-icon-btn m3m-icon-phone"
                        aria-label="<?php esc_attr_e('Call us', 'estate-theme'); ?>">
                        <i class="fas fa-phone-alt" aria-hidden="true"></i>
                    </a>
                    <a href="<?php echo esc_url($instagram); ?>" class="m3m-icon-btn m3m-icon-instagram" target="_blank" rel="noopener noreferrer"
                        aria-label="<?php esc_attr_e('Instagram', 'estate-theme'); ?>">
                        <i class="fab fa-instagram" aria-hidden="true"></i>
                    </a>
                    <a href="<?php echo esc_url(home_url('/?s=')); ?>" class="m3m-icon-btn m3m-icon-search"
                        aria-label="<?php esc_attr_e('Search', 'estate-theme'); ?>">
                        <i class="fas fa-search" aria-hidden="true"></i>
                    </a>

                    <button class="mobile-toggle m3m-mobile-toggle"
                        aria-label="<?php esc_attr_e('Toggle Menu', 'estate-theme'); ?>" aria-expanded="false"
                        aria-controls="site-navigation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <main id="main" class="site-main">
    <?php endif; ?>
