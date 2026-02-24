<?php
/**
 * Front Page Template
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

$hero_image = get_template_directory_uri() . '/assets/images/gr.jpg';
$hero_video_uri = '';
$hero_video_path = get_template_directory() . '/assets/homepagevideo.mp4';
if (file_exists($hero_video_path)) {
    $hero_video_uri = get_template_directory_uri() . '/assets/homepagevideo.mp4';
}
$default_filter_tagline = __('A Harmony of Spaces, Curated with Themes as Distinctive as You.', 'estate-theme');
$hero_filter_tagline = get_theme_mod('estate_home_filter_tagline', $default_filter_tagline);
if (trim((string) $hero_filter_tagline) === 'A Symphony of Spaces, Curated with Themes as Unique as You.') {
    $hero_filter_tagline = $default_filter_tagline;
}
$lead_property = null;
$selected_type = isset($_GET['property_type']) ? sanitize_text_field(wp_unslash($_GET['property_type'])) : '';
$selected_location = isset($_GET['property_location']) ? sanitize_text_field(wp_unslash($_GET['property_location'])) : '';
$selected_budget = isset($_GET['budget_range']) ? sanitize_text_field(wp_unslash($_GET['budget_range'])) : '';

$hero_property_query = new WP_Query(array(
    'post_type' => 'property',
    'posts_per_page' => 1,
    'post_status' => 'publish',
));

if ($hero_property_query->have_posts()) {
    $hero_property_query->the_post();
    $lead_property = get_post(get_the_ID());
    if (has_post_thumbnail()) {
        $hero_image = get_the_post_thumbnail_url(get_the_ID(), 'property-large');
    }
    wp_reset_postdata();
}

$stats = array(
    array(
        'value' => number_format_i18n((int) get_theme_mod('estate_stat1_number', 630)) . '+',
        'label' => get_theme_mod('estate_stat1_label', __('Projects Delivered', 'estate-theme')),
    ),
    array(
        'value' => number_format_i18n((int) get_theme_mod('estate_stat2_number', 14)) . '+',
        'label' => get_theme_mod('estate_stat2_label', __('States Served', 'estate-theme')),
    ),
    array(
        'value' => number_format_i18n((int) get_theme_mod('estate_stat3_number', 479)) . 'K+',
        'label' => __('Sq. Ft. Developed', 'estate-theme'),
    ),
    array(
        'value' => '78K+',
        'label' => __('Happy Families', 'estate-theme'),
    ),
    array(
        'value' => '26K+',
        'label' => __('Investors', 'estate-theme'),
    ),
);

$iconic_query = new WP_Query(array(
    'post_type' => 'property',
    'posts_per_page' => 2,
    'post_status' => 'publish',
));

$trending_posts_query = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 6,
    'post_status' => 'publish',
));

$trending_items = array();
if ($trending_posts_query->have_posts()) {
    while ($trending_posts_query->have_posts()) {
        $trending_posts_query->the_post();
        $trending_items[] = array(
            'title' => get_the_title(),
            'link' => get_permalink(),
            'date' => get_the_date(),
            'image' => has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'blog-thumbnail') : get_template_directory_uri() . '/assets/images/pic9.jpeg',
        );
    }
    wp_reset_postdata();
} else {
    foreach (estate_get_sample_posts() as $sample_post) {
        $trending_items[] = array(
            'title' => $sample_post['title'],
            'link' => $sample_post['link'],
            'date' => $sample_post['date'],
            'image' => $sample_post['image'],
        );
    }
}

$verticals = array(
    array(
        'title' => __('Residential', 'estate-theme'),
        'description' => __('Design-first homes built around comfort and long-term value.', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic2.jpeg',
    ),
    array(
        'title' => __('Commercial', 'estate-theme'),
        'description' => __('Business ecosystems engineered for growth and visibility.', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic.jpeg',
    ),
    array(
        'title' => __('Mixed Use', 'estate-theme'),
        'description' => __('Integrated spaces where retail, work and living co-exist.', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic4.jpeg',
    ),
    array(
        'title' => __('Future Cities', 'estate-theme'),
        'description' => __('Large-format communities planned for tomorrow\'s lifestyle.', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic6.jpeg',
    ),
);

$types = get_terms(array(
    'taxonomy' => 'property_type',
    'hide_empty' => false,
));

$locations = get_terms(array(
    'taxonomy' => 'property_location',
    'hide_empty' => false,
));

$budget_options = array(
    'upto-50l' => __('Up to 50L', 'estate-theme'),
    '50l-1cr' => __('50L - 1Cr', 'estate-theme'),
    '1cr-2cr' => __('1Cr - 2Cr', 'estate-theme'),
    '2cr-plus' => __('2Cr+', 'estate-theme'),
);

$type_label = __('Looking For', 'estate-theme');
if ($selected_type && $types && !is_wp_error($types)) {
    foreach ($types as $type) {
        if ($selected_type === $type->slug) {
            $type_label = $type->name;
            break;
        }
    }
}

$location_label = __('Select City', 'estate-theme');
if ($selected_location && $locations && !is_wp_error($locations)) {
    foreach ($locations as $location) {
        if ($selected_location === $location->slug) {
            $location_label = $location->name;
            break;
        }
    }
}

$budget_label = __('Pricing Range', 'estate-theme');
if ($selected_budget && isset($budget_options[$selected_budget])) {
    $budget_label = $budget_options[$selected_budget];
}
?>

<div class="m3m-homepage">
    <section class="m3m-home-hero" style="background-image: linear-gradient(102deg, rgba(24, 24, 24, 0.84) 0%, rgba(24, 24, 24, 0.56) 42%, rgba(24, 24, 24, 0.84) 100%), url('<?php echo esc_url($hero_image); ?>');">
        <?php if ($hero_video_uri): ?>
            <div class="m3m-hero-video-wrap" aria-hidden="true">
                <video class="m3m-hero-video" autoplay muted loop playsinline preload="auto"
                    poster="<?php echo esc_url($hero_image); ?>">
                    <source src="<?php echo esc_url($hero_video_uri); ?>" type="video/mp4">
                </video>
            </div>
        <?php endif; ?>
        <div class="container">
            <div class="m3m-hero-content m3m-hero-filter-only">
                <p class="m3m-hero-filter-tagline"><?php echo esc_html($hero_filter_tagline); ?></p>
                <form class="m3m-inline-search" action="<?php echo esc_url(get_post_type_archive_link('property')); ?>" method="get">
                    <div class="m3m-filter-dropdown" data-filter-dropdown>
                        <input type="hidden" name="property_type" value="<?php echo esc_attr($selected_type); ?>">
                        <button type="button" class="m3m-filter-trigger" data-filter-trigger aria-expanded="false">
                            <span data-filter-label><?php echo esc_html($type_label); ?></span>
                            <i class="fas fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="m3m-filter-menu" data-filter-menu>
                            <button type="button" class="m3m-filter-option <?php echo $selected_type === '' ? 'is-active' : ''; ?>" data-value=""><?php esc_html_e('Looking For', 'estate-theme'); ?></button>
                            <?php if ($types && !is_wp_error($types)):
                                foreach ($types as $type):
                                    ?>
                                    <button type="button" class="m3m-filter-option <?php echo $selected_type === $type->slug ? 'is-active' : ''; ?>" data-value="<?php echo esc_attr($type->slug); ?>">
                                        <?php echo esc_html($type->name); ?>
                                    </button>
                                    <?php
                                endforeach;
                            endif; ?>
                        </div>
                    </div>

                    <div class="m3m-filter-dropdown" data-filter-dropdown>
                        <input type="hidden" name="property_location" value="<?php echo esc_attr($selected_location); ?>">
                        <button type="button" class="m3m-filter-trigger" data-filter-trigger aria-expanded="false">
                            <span data-filter-label><?php echo esc_html($location_label); ?></span>
                            <i class="fas fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="m3m-filter-menu" data-filter-menu>
                            <button type="button" class="m3m-filter-option <?php echo $selected_location === '' ? 'is-active' : ''; ?>" data-value=""><?php esc_html_e('Select City', 'estate-theme'); ?></button>
                            <?php if ($locations && !is_wp_error($locations)):
                                foreach ($locations as $location):
                                    ?>
                                    <button type="button" class="m3m-filter-option <?php echo $selected_location === $location->slug ? 'is-active' : ''; ?>" data-value="<?php echo esc_attr($location->slug); ?>">
                                        <?php echo esc_html($location->name); ?>
                                    </button>
                                    <?php
                                endforeach;
                            endif; ?>
                        </div>
                    </div>

                    <div class="m3m-filter-dropdown" data-filter-dropdown>
                        <input type="hidden" name="budget_range" value="<?php echo esc_attr($selected_budget); ?>">
                        <button type="button" class="m3m-filter-trigger" data-filter-trigger aria-expanded="false">
                            <span data-filter-label><?php echo esc_html($budget_label); ?></span>
                            <i class="fas fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="m3m-filter-menu" data-filter-menu>
                            <button type="button" class="m3m-filter-option <?php echo $selected_budget === '' ? 'is-active' : ''; ?>" data-value=""><?php esc_html_e('Pricing Range', 'estate-theme'); ?></button>
                            <?php foreach ($budget_options as $budget_value => $budget_text): ?>
                                <button type="button" class="m3m-filter-option <?php echo $selected_budget === $budget_value ? 'is-active' : ''; ?>" data-value="<?php echo esc_attr($budget_value); ?>">
                                    <?php echo esc_html($budget_text); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" class="m3m-btn m3m-btn-accent"><?php esc_html_e('Search', 'estate-theme'); ?></button>
                </form>
            </div>
        </div>
    </section>

    <section class="m3m-signature-section">
        <div class="container m3m-signature-grid">
            <div class="m3m-signature-copy">
                <h2><?php esc_html_e('Shaping Dreams Into Masterpieces', 'estate-theme'); ?></h2>
                <p><?php esc_html_e('A harmonious blend of architecture, craftsmanship and future-ready planning defines every project in our portfolio.', 'estate-theme'); ?></p>
                <p><?php esc_html_e('From investment addresses to family residences, we focus on locations that create long-term value and everyday comfort.', 'estate-theme'); ?></p>
                <a href="<?php echo esc_url(estate_get_page_permalink('about')); ?>" class="m3m-btn m3m-btn-dark"><?php esc_html_e('Know More', 'estate-theme'); ?></a>
            </div>

            <div class="m3m-signature-visual">
                <?php if ($lead_property): ?>
                    <?php
                    $lead_id = $lead_property->ID;
                    $lead_image = has_post_thumbnail($lead_id) ? get_the_post_thumbnail_url($lead_id, 'property-large') : get_template_directory_uri() . '/assets/images/pic7.jpeg';
                    ?>
                    <div class="m3m-highlight-card">
                        <img src="<?php echo esc_url($lead_image); ?>" alt="<?php echo esc_attr(get_the_title($lead_id)); ?>">
                        <div class="m3m-highlight-info">
                            <h3><?php echo esc_html(get_the_title($lead_id)); ?></h3>
                            <p><?php echo esc_html(estate_get_property_location($lead_id) ?: __('Prime Urban Location', 'estate-theme')); ?></p>
                            <button class="m3m-btn m3m-btn-accent m3m-open-enquiry-modal" type="button"
                                data-property-title="<?php echo esc_attr(get_the_title($lead_id)); ?>">
                                <?php esc_html_e('Enquire Now', 'estate-theme'); ?>
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="m3m-highlight-card">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/pic7.jpeg'); ?>" alt="<?php esc_attr_e('Featured project', 'estate-theme'); ?>">
                        <div class="m3m-highlight-info">
                            <h3><?php esc_html_e('Curated Project Showcase', 'estate-theme'); ?></h3>
                            <p><?php esc_html_e('Add properties to feature project highlights here.', 'estate-theme'); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="m3m-stats-strip">
        <div class="container">
            <div class="m3m-stats-grid">
                <?php foreach ($stats as $stat): ?>
                    <div class="m3m-stat-item">
                        <strong><?php echo esc_html($stat['value']); ?></strong>
                        <span><?php echo esc_html($stat['label']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="m3m-iconic-section">
        <div class="container">
            <div class="m3m-section-heading">
                <h2><?php esc_html_e('Iconic Masterpieces', 'estate-theme'); ?></h2>
                <a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>"><?php esc_html_e('View All Projects', 'estate-theme'); ?></a>
            </div>

            <div class="m3m-iconic-grid">
                <?php if ($iconic_query->have_posts()): ?>
                    <?php while ($iconic_query->have_posts()):
                        $iconic_query->the_post();
                        $iconic_image = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'property-large') : get_template_directory_uri() . '/assets/images/pic8.jpeg';
                        ?>
                        <article class="m3m-iconic-card">
                            <div class="m3m-iconic-image">
                                <img src="<?php echo esc_url($iconic_image); ?>" alt="<?php the_title_attribute(); ?>">
                            </div>
                            <div class="m3m-iconic-body">
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo esc_html(estate_get_property_location() ?: __('Prime district location', 'estate-theme')); ?></p>
                            <button class="m3m-btn m3m-btn-accent m3m-open-enquiry-modal" type="button"
                                data-property-title="<?php the_title_attribute(); ?>">
                                <?php esc_html_e('Enquire Now', 'estate-theme'); ?>
                            </button>
                        </div>
                    </article>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else: ?>
                    <article class="m3m-iconic-card">
                        <div class="m3m-iconic-image">
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/pic8.jpeg'); ?>" alt="<?php esc_attr_e('Iconic project', 'estate-theme'); ?>">
                        </div>
                        <div class="m3m-iconic-body">
                            <h3><?php esc_html_e('Premium City Address', 'estate-theme'); ?></h3>
                            <p><?php esc_html_e('Add properties to populate this section automatically.', 'estate-theme'); ?></p>
                            <button class="m3m-btn m3m-btn-accent m3m-open-enquiry-modal" type="button">
                                <?php esc_html_e('Enquire Now', 'estate-theme'); ?>
                            </button>
                        </div>
                    </article>
                    <article class="m3m-iconic-card">
                        <div class="m3m-iconic-image">
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/pic9.jpeg'); ?>" alt="<?php esc_attr_e('Modern development', 'estate-theme'); ?>">
                        </div>
                        <div class="m3m-iconic-body">
                            <h3><?php esc_html_e('Future Ready Community', 'estate-theme'); ?></h3>
                            <p><?php esc_html_e('The section will use your live property listings.', 'estate-theme'); ?></p>
                            <button class="m3m-btn m3m-btn-accent m3m-open-enquiry-modal" type="button">
                                <?php esc_html_e('Enquire Now', 'estate-theme'); ?>
                            </button>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="m3m-verticals-section">
        <div class="container">
            <div class="m3m-section-heading">
                <h2><?php esc_html_e('Crafting Excellence Across Verticals', 'estate-theme'); ?></h2>
            </div>

            <div class="m3m-verticals-grid">
                <?php foreach ($verticals as $vertical): ?>
                    <article class="m3m-vertical-card">
                        <img src="<?php echo esc_url($vertical['image']); ?>" alt="<?php echo esc_attr($vertical['title']); ?>">
                        <div class="m3m-vertical-overlay">
                            <h3><?php echo esc_html($vertical['title']); ?></h3>
                            <p><?php echo esc_html($vertical['description']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="m3m-trending-section">
        <div class="container m3m-trending-grid">
            <div class="m3m-trending-copy">
                <h2><?php esc_html_e('What\'s Trending At Nav Durga', 'estate-theme'); ?></h2>
                <p><?php esc_html_e('Track launches, investment movement and design stories shaping the real estate conversation this quarter.', 'estate-theme'); ?></p>
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/blog/')); ?>" class="m3m-btn m3m-btn-dark"><?php esc_html_e('View Insights', 'estate-theme'); ?></a>
            </div>

            <div class="m3m-trending-cards">
                <?php foreach ($trending_items as $index => $item): ?>
                    <?php if ($index >= 6) {
                        break;
                    } ?>
                    <article class="m3m-news-card">
                        <a href="<?php echo esc_url($item['link']); ?>" class="m3m-news-image">
                            <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>">
                        </a>
                        <div class="m3m-news-body">
                            <span><?php echo esc_html($item['date']); ?></span>
                            <h3><a href="<?php echo esc_url($item['link']); ?>"><?php echo esc_html($item['title']); ?></a></h3>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
