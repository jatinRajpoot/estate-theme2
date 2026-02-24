<?php
/**
 * Estate Theme Functions
 *
 * @package Estate_Theme
 * @version 2.2.6
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('ESTATE_THEME_VERSION', '2.2.6');
define('ESTATE_THEME_DIR', get_template_directory());
define('ESTATE_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function estate_theme_setup()
{
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    add_image_size('property-thumbnail', 600, 400, true);
    add_image_size('property-large', 1200, 800, true);
    add_image_size('blog-thumbnail', 400, 300, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'estate-theme'),
        'footer' => __('Footer Menu', 'estate-theme'),
    ));

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 300,
        'flex-height' => true,
        'flex-width' => true,
    ));

    // Add support for custom background
    add_theme_support('custom-background', array(
        'default-color' => '0a1628',
    ));

    // Add support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for wide alignment
    add_theme_support('align-wide');

    // Elementor support
    add_theme_support('elementor');
    add_theme_support('elementor-header-footer');

    // Add editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // Custom color palette for Gutenberg
    add_theme_support('editor-color-palette', array(
        array(
            'name' => __('Primary Dark', 'estate-theme'),
            'slug' => 'primary-dark',
            'color' => '#0a1628',
        ),
        array(
            'name' => __('Accent Blue', 'estate-theme'),
            'slug' => 'accent-blue',
            'color' => '#1a1a2e',
        ),
        array(
            'name' => __('White', 'estate-theme'),
            'slug' => 'white',
            'color' => '#ffffff',
        ),
    ));
}
add_action('after_setup_theme', 'estate_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function estate_theme_scripts()
{
    // Google Fonts (Fallback fonts for OnStage Serial Bold)
    wp_enqueue_style(
        'estate-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );

    // Main stylesheet
    wp_enqueue_style(
        'estate-theme-style',
        get_stylesheet_uri(),
        array(),
        ESTATE_THEME_VERSION
    );

    // Main JavaScript
    wp_enqueue_script(
        'estate-theme-main',
        ESTATE_THEME_URI . '/assets/js/main.js',
        array('jquery'),
        ESTATE_THEME_VERSION,
        true
    );

    // Localize script for AJAX
    wp_localize_script('estate-theme-main', 'estateTheme', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('estate_theme_nonce'),
    ));

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'estate_theme_scripts');

/**
 * Preload homepage hero video.
 */
function estate_theme_preload_homepage_video()
{
    if (!is_front_page()) {
        return;
    }

    $video_path = get_template_directory() . '/assets/homepagevideo.mp4';
    if (!file_exists($video_path)) {
        return;
    }

    $video_url = get_template_directory_uri() . '/assets/homepagevideo.mp4';
    echo '<link rel="preload" as="video" href="' . esc_url($video_url) . '" type="video/mp4">' . "\n";
}
add_action('wp_head', 'estate_theme_preload_homepage_video', 1);

/**
 * Register Widget Areas
 */
function estate_theme_widgets_init()
{
    register_sidebar(array(
        'name' => __('Sidebar', 'estate-theme'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here to appear in your sidebar.', 'estate-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => __('Footer 1', 'estate-theme'),
        'id' => 'footer-1',
        'description' => __('Add widgets here for first footer column.', 'estate-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="footer-title">',
        'after_title' => '</h4>',
    ));

    register_sidebar(array(
        'name' => __('Footer 2', 'estate-theme'),
        'id' => 'footer-2',
        'description' => __('Add widgets here for second footer column.', 'estate-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="footer-title">',
        'after_title' => '</h4>',
    ));

    register_sidebar(array(
        'name' => __('Footer 3', 'estate-theme'),
        'id' => 'footer-3',
        'description' => __('Add widgets here for third footer column.', 'estate-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="footer-title">',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'estate_theme_widgets_init');

/**
 * Include required files
 */

// Custom Post Types
require_once ESTATE_THEME_DIR . '/inc/custom-post-types.php';

// Custom Taxonomies
require_once ESTATE_THEME_DIR . '/inc/custom-taxonomies.php';

// Custom Meta Boxes
require_once ESTATE_THEME_DIR . '/inc/custom-meta-boxes.php';

// Customizer
require_once ESTATE_THEME_DIR . '/inc/customizer.php';

// SEO Functions
require_once ESTATE_THEME_DIR . '/inc/seo.php';

// Template Functions
require_once ESTATE_THEME_DIR . '/inc/template-functions.php';

/**
 * Custom excerpt length
 */
function estate_theme_excerpt_length($length)
{
    return 25;
}
add_filter('excerpt_length', 'estate_theme_excerpt_length');

/**
 * Custom excerpt more
 */
function estate_theme_excerpt_more($more)
{
    return '...';
}
add_filter('excerpt_more', 'estate_theme_excerpt_more');

/**
 * Add custom body classes
 */
function estate_theme_body_classes($classes)
{
    // Add class for singular pages
    if (is_singular()) {
        $classes[] = 'singular';
    }

    // Add class for front page
    if (is_front_page()) {
        $classes[] = 'front-page';
    }

    // Add class for property pages
    if (is_singular('property') || is_post_type_archive('property')) {
        $classes[] = 'property-page';
    }

    return $classes;
}
add_filter('body_class', 'estate_theme_body_classes');

/**
 * Flush rewrite rules on theme activation
 */
function estate_theme_activation()
{
    estate_register_property_post_type();
    estate_register_property_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'estate_theme_activation');
// Automatically create Add Property page if it doesn't exist
function estate_create_pages()
{
    $page_slug = 'add-property';
    $page = get_page_by_path($page_slug);

    if (!$page) {
        $post_data = array(
            'post_title' => 'Add Property',
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_name' => $page_slug,
            'page_template' => 'page-add-property.php'
        );
        $post_id = wp_insert_post($post_data);

        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, '_wp_page_template', 'page-add-property.php');
        }
    }
}
add_action('init', 'estate_create_pages');

/**
 * Redirect single property pages to archive (no dedicated detail pages).
 */
function estate_redirect_single_property()
{
    if (is_admin() || !is_singular('property')) {
        return;
    }

    $archive_url = get_post_type_archive_link('property');
    if (!$archive_url) {
        $archive_url = home_url('/');
    }

    wp_safe_redirect($archive_url, 302);
    exit;
}
add_action('template_redirect', 'estate_redirect_single_property');

/**
 * AJAX submit handler for enquiry modal.
 */
function estate_submit_enquiry_ajax()
{
    check_ajax_referer('estate_theme_nonce', 'nonce');

    $first_name = isset($_POST['first_name']) ? sanitize_text_field(wp_unslash($_POST['first_name'])) : '';
    $last_name = isset($_POST['last_name']) ? sanitize_text_field(wp_unslash($_POST['last_name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $project = isset($_POST['project']) ? sanitize_text_field(wp_unslash($_POST['project'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if (!$first_name || !$last_name || !$email || !$phone) {
        wp_send_json_error(array(
            'message' => __('Please fill all required fields.', 'estate-theme'),
        ));
    }

    if (!is_email($email)) {
        wp_send_json_error(array(
            'message' => __('Please enter a valid email address.', 'estate-theme'),
        ));
    }

    $recipient = get_option('admin_email');
    $subject = sprintf(__('New Enquiry: %s %s', 'estate-theme'), $first_name, $last_name);

    $mail_content = "New enquiry received from website:\n\n";
    $mail_content .= 'First Name: ' . $first_name . "\n";
    $mail_content .= 'Last Name: ' . $last_name . "\n";
    $mail_content .= 'Email: ' . $email . "\n";
    $mail_content .= 'Phone: ' . $phone . "\n";
    $mail_content .= 'Project: ' . ($project ?: __('General enquiry', 'estate-theme')) . "\n";
    $mail_content .= 'Message: ' . ($message ?: __('No additional message', 'estate-theme')) . "\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $first_name . ' ' . $last_name . ' <' . $email . '>',
    );

    $sent = wp_mail($recipient, $subject, $mail_content, $headers);

    if (!$sent) {
        wp_send_json_error(array(
            'message' => __('Unable to send your enquiry right now. Please try again later.', 'estate-theme'),
        ));
    }

    wp_send_json_success(array(
        'message' => __('Thank you. Your enquiry has been submitted successfully.', 'estate-theme'),
    ));
}
add_action('wp_ajax_estate_submit_enquiry', 'estate_submit_enquiry_ajax');
add_action('wp_ajax_nopriv_estate_submit_enquiry', 'estate_submit_enquiry_ajax');
