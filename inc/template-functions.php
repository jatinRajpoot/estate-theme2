<?php
/**
 * Template Functions
 *
 * @package Estate_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Fallback menu if no primary menu is set
 */
function estate_theme_fallback_menu()
{
    echo '<ul class="nav-menu-list">';
    echo '<li><a href="' . esc_url(home_url('/')) . '" class="nav-link">' . esc_html__('Home', 'estate-theme') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('property')) . '" class="nav-link">' . esc_html__('Properties', 'estate-theme') . '</a></li>';
    echo '<li><a href="' . esc_url(estate_get_page_permalink('about')) . '" class="nav-link">' . esc_html__('About', 'estate-theme') . '</a></li>';

    // Blog Link Logic - Simplified and Robust
    $blog_url = '';

    // 1. Check for page with Blog Template
    $template_pages = get_posts(array(
        'post_type' => 'page',
        'post_status' => 'publish',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-blog.php',
        'numberposts' => 1
    ));

    if (!empty($template_pages)) {
        $blog_url = get_permalink($template_pages[0]->ID);
    }

    // 2. Check for page with slug 'blog'
    if (empty($blog_url)) {
        $blog_page = get_page_by_path('blog');
        if ($blog_page && $blog_page->post_status === 'publish') {
            $blog_url = get_permalink($blog_page->ID);
        }
    }

    // 3. Check for page with title 'Blog'
    if (empty($blog_url)) {
        $blog_by_title = get_page_by_title('Blog');
        if ($blog_by_title && $blog_by_title->post_status === 'publish') {
            $blog_url = get_permalink($blog_by_title->ID);
        }
    }

    // 4. Check for page for posts setting
    if (empty($blog_url)) {
        $page_for_posts = get_option('page_for_posts');
        if ($page_for_posts) {
            $blog_url = get_permalink($page_for_posts);
        }
    }

    // 5. Final Fallback - use query string format
    if (empty($blog_url)) {
        // Try to find any page with blog template
        global $wpdb;
        $blog_page_id = $wpdb->get_var("SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_page_template' AND meta_value = 'page-blog.php' LIMIT 1");
        if ($blog_page_id) {
            $blog_url = home_url('/?page_id=' . $blog_page_id);
        } else {
            $blog_url = home_url('/blog/');
        }
    }

    echo '<li><a href="' . esc_url($blog_url) . '" class="nav-link">' . esc_html__('Blog', 'estate-theme') . '</a></li>';

    echo '<li><a href="' . esc_url(estate_get_page_permalink('contact')) . '" class="nav-link">' . esc_html__('Contact', 'estate-theme') . '</a></li>';
    echo '</ul>';
}

/**
 * Fallback menu for footer
 */
function estate_theme_footer_fallback_menu()
{
    echo '<ul class="footer-links">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'estate-theme') . '</a></li>';
    echo '<li><a href="' . esc_url(get_page_link(get_option('page_for_posts'))) . '">' . esc_html__('Blog', 'estate-theme') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('property')) . '">' . esc_html__('Properties', 'estate-theme') . '</a></li>';
    echo '<li><a href="' . esc_url(estate_get_page_permalink('about')) . '">' . esc_html__('About Us', 'estate-theme') . '</a></li>';
    echo '<li><a href="' . esc_url(estate_get_page_permalink('contact')) . '">' . esc_html__('Contact', 'estate-theme') . '</a></li>';
    echo '</ul>';
}

/**
 * Get page permalink by slug with fallback
 */
function estate_get_page_permalink($slug, $fallback = '')
{
    $page = get_page_by_path($slug);
    if ($page) {
        return get_permalink($page);
    }

    if ($fallback !== '') {
        return $fallback;
    }

    return home_url('/');
}

/**
 * Check if a page is built with Elementor
 */
function estate_is_elementor_page($post_id = null)
{
    if (!class_exists('\Elementor\Plugin')) {
        return false;
    }

    if (!$post_id) {
        $post_id = get_the_ID();
    }

    if (!$post_id) {
        return false;
    }

    if (!isset(\Elementor\Plugin::$instance)) {
        return false;
    }

    $document = \Elementor\Plugin::$instance->documents->get($post_id);
    return $document && $document->is_built_with_elementor();
}

/**
 * Get property price formatted
 */
function estate_get_property_price($post_id = null)
{
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $price = get_post_meta($post_id, '_property_price', true);
    $suffix = get_post_meta($post_id, '_property_price_suffix', true);

    if (!$price) {
        return __('Price on Request', 'estate-theme');
    }

    $formatted = '$' . number_format(floatval($price));
    if ($suffix) {
        $formatted .= '<span class="price-suffix">' . esc_html($suffix) . '</span>';
    }

    return $formatted;
}

/**
 * Get property features
 */
function estate_get_property_features($post_id = null)
{
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $features = array();

    $bedrooms = get_post_meta($post_id, '_property_bedrooms', true);
    if ($bedrooms) {
        $features['beds'] = array(
            'icon' => 'fa-bed',
            'value' => $bedrooms,
            'label' => _n('Bed', 'Beds', $bedrooms, 'estate-theme'),
        );
    }

    $bathrooms = get_post_meta($post_id, '_property_bathrooms', true);
    if ($bathrooms) {
        $features['baths'] = array(
            'icon' => 'fa-bath',
            'value' => $bathrooms,
            'label' => _n('Bath', 'Baths', $bathrooms, 'estate-theme'),
        );
    }

    $sqft = get_post_meta($post_id, '_property_sqft', true);
    if ($sqft) {
        $features['sqft'] = array(
            'icon' => 'fa-ruler-combined',
            'value' => number_format($sqft),
            'label' => __('sqft', 'estate-theme'),
        );
    }

    $garage = get_post_meta($post_id, '_property_garage', true);
    if ($garage) {
        $features['garage'] = array(
            'icon' => 'fa-car',
            'value' => $garage,
            'label' => __('Car Garage', 'estate-theme'),
        );
    }

    return $features;
}

/**
 * Display property features HTML
 */
function estate_display_property_features($post_id = null)
{
    $features = estate_get_property_features($post_id);

    if (empty($features)) {
        return;
    }

    echo '<div class="property-features">';
    foreach ($features as $feature) {
        echo '<span class="feature">';
        echo '<i class="fas ' . esc_attr($feature['icon']) . ' feature-icon"></i> ';
        echo esc_html($feature['value']) . ' ' . esc_html($feature['label']);
        echo '</span>';
    }
    echo '</div>';
}

/**
 * Get property location
 */
function estate_get_property_location($post_id = null)
{
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    // First try custom address
    $address = get_post_meta($post_id, '_property_address', true);
    if ($address) {
        return $address;
    }

    // Fall back to taxonomy
    $terms = get_the_terms($post_id, 'property_location');
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->name;
    }

    return '';
}

/**
 * Get featured properties
 */
function estate_get_featured_properties($count = 6)
{
    return new WP_Query(array(
        'post_type' => 'property',
        'posts_per_page' => $count,
        'meta_query' => array(
            array(
                'key' => '_property_featured',
                'value' => '1',
            ),
        ),
    ));
}

/**
 * Get property status badge
 */
function estate_get_property_badge($post_id = null)
{
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    // Check if featured
    $is_featured = get_post_meta($post_id, '_property_featured', true);
    if ($is_featured) {
        return __('Featured', 'estate-theme');
    }

    // Check status taxonomy
    $terms = get_the_terms($post_id, 'property_status');
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->name;
    }

    // Check if new (within last 7 days)
    $post_date = get_the_date('U', $post_id);
    $seven_days_ago = strtotime('-7 days');
    if ($post_date > $seven_days_ago) {
        return __('New', 'estate-theme');
    }

    return '';
}

/**
 * Pagination
 */
function estate_pagination()
{
    global $wp_query;

    $big = 999999999;

    $pages = paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $wp_query->max_num_pages,
        'type' => 'array',
        'prev_text' => '<i class="fas fa-chevron-left"></i>',
        'next_text' => '<i class="fas fa-chevron-right"></i>',
    ));

    if (is_array($pages)) {
        echo '<nav class="pagination">';
        echo '<ul class="pagination-list">';
        foreach ($pages as $page) {
            echo '<li class="pagination-item">' . $page . '</li>';
        }
        echo '</ul>';
        echo '</nav>';
    }
}

/**
 * Get related properties
 */
function estate_get_related_properties($post_id = null, $count = 3)
{
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    // Get property type
    $terms = get_the_terms($post_id, 'property_type');
    $term_ids = $terms && !is_wp_error($terms) ? wp_list_pluck($terms, 'term_id') : array();

    $args = array(
        'post_type' => 'property',
        'posts_per_page' => $count,
        'post__not_in' => array($post_id),
    );

    if (!empty($term_ids)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'property_type',
                'field' => 'term_id',
                'terms' => $term_ids,
            ),
        );
    }

    return new WP_Query($args);
}

/**
 * Comments callback
 */
function estate_comment_callback($comment, $args, $depth)
{
    $tag = ('div' === $args['style']) ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('comment-item'); ?>>
        <article class="comment-body">
            <div class="comment-author">
                <?php echo get_avatar($comment, 60, '', '', array('class' => 'author-avatar')); ?>
                <div class="author-info">
                    <h4 class="author-name"><?php comment_author(); ?></h4>
                    <time class="comment-date"><?php comment_date(); ?></time>
                </div>
            </div>
            <div class="comment-content">
                <?php comment_text(); ?>
            </div>
            <?php
            comment_reply_link(array_merge($args, array(
                'depth' => $depth,
                'max_depth' => $args['max_depth'],
                'before' => '<div class="comment-reply">',
                'after' => '</div>',
            )));
            ?>
        </article>
        <?php
}

/**
 * Format price in Indian number system (Lakhs/Crores)
 */
function estate_format_indian_price($price)
{
    $price = floatval($price);

    if ($price >= 10000000) {
        return '₹' . round($price / 10000000, 2) . ' Cr';
    } elseif ($price >= 100000) {
        return '₹' . round($price / 100000, 2) . ' L';
    } elseif ($price >= 1000) {
        return '₹' . round($price / 1000, 1) . 'K';
    }

    return '₹' . number_format($price);
}

/**
 * Get property gallery images
 */
function estate_get_property_gallery($post_id = null)
{
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $gallery = array();

    // Get featured image first
    if (has_post_thumbnail($post_id)) {
        $gallery[] = array(
            'id' => get_post_thumbnail_id($post_id),
            'url' => get_the_post_thumbnail_url($post_id, 'property-thumbnail'),
            'url_large' => get_the_post_thumbnail_url($post_id, 'property-large'),
            'alt' => get_the_title($post_id),
        );
    }

    // Get gallery images
    $gallery_ids = get_post_meta($post_id, '_property_gallery', true);
    if ($gallery_ids) {
        $ids = explode(',', $gallery_ids);
        foreach ($ids as $id) {
            $id = intval($id);
            if ($id) {
                $gallery[] = array(
                    'id' => $id,
                    'url' => wp_get_attachment_image_url($id, 'property-thumbnail'),
                    'url_large' => wp_get_attachment_image_url($id, 'property-large'),
                    'alt' => get_post_meta($id, '_wp_attachment_image_alt', true) ?: get_the_title($post_id),
                );
            }
        }
    }

    return $gallery;
}

/**
 * Display property photo deck
 */
function estate_display_photo_deck($post_id = null)
{
    $show_gallery = get_theme_mod('estate_property_show_gallery', true);
    if (!$show_gallery) {
        return;
    }

    $gallery = estate_get_property_gallery($post_id);

    if (count($gallery) <= 1) {
        return; // No deck needed for single image
    }

    // Limit to 5 images in the deck
    $gallery = array_slice($gallery, 0, 5);
    ?>
        <div class="photo-deck">
            <div class="photo-deck-track">
                <?php foreach ($gallery as $index => $image): ?>
                    <div class="photo-deck-item <?php echo $index === 0 ? 'active' : ''; ?>"
                        data-index="<?php echo esc_attr($index); ?>">
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="photo-deck-dots">
                <?php foreach ($gallery as $index => $image): ?>
                    <span class="deck-dot <?php echo $index === 0 ? 'active' : ''; ?>"
                        data-index="<?php echo esc_attr($index); ?>"></span>
                <?php endforeach; ?>
            </div>
            <button class="photo-deck-nav photo-deck-prev"
                aria-label="<?php esc_attr_e('Previous photo', 'estate-theme'); ?>">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="photo-deck-nav photo-deck-next" aria-label="<?php esc_attr_e('Next photo', 'estate-theme'); ?>">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <?php
}

/**
 * Get sample blog posts
 */
function estate_get_sample_posts()
{
    return array(
        array(
            'title' => 'Top 10 Tips for First-Time Home Buyers',
            'excerpt' => 'Buying your first home is an exciting milestone, but it can also be overwhelming. Here are the essential tips to guide you through the process...',
            'date' => date('F j, Y'),
            'category' => 'Buying Guide',
            'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80',
            'link' => '#',
        ),
        array(
            'title' => 'Real Estate Market Trends in 2026',
            'excerpt' => 'The real estate market is constantly evolving. Discover the latest trends shaping the industry this year, from sustainable living to smart homes...',
            'date' => date('F j, Y', strtotime('-5 days')),
            'category' => 'Market Trends',
            'image' => 'https://images.unsplash.com/photo-1460472178825-e5240623afd5?w=800&q=80',
            'link' => '#',
        ),
        array(
            'title' => 'Investing in Commercial Properties: A Guide',
            'excerpt' => 'Commercial real estate offers unique opportunities for investors. Learn about the benefits, risks, and strategies for building a profitable portfolio...',
            'date' => date('F j, Y', strtotime('-2 weeks')),
            'category' => 'Investment',
            'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&q=80',
            'link' => '#',
        ),
    );
}
