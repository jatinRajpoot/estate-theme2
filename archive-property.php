<?php
/**
 * Property Archive Template
 *
 * @package Estate_Theme
 */

if (!function_exists('estate_m3m_classify_property_status')) {
    function estate_m3m_classify_property_status($post_id)
    {
        $terms = get_the_terms($post_id, 'property_status');
        if (!$terms || is_wp_error($terms)) {
            return 'ongoing';
        }

        $delivered_keywords = array('delivered', 'ready', 'complete', 'completed', 'possession', 'sold');
        $ongoing_keywords = array('ongoing', 'launch', 'new', 'under', 'construction', 'upcoming');

        foreach ($terms as $term) {
            $haystack = strtolower($term->slug . ' ' . $term->name);

            foreach ($delivered_keywords as $keyword) {
                if (strpos($haystack, $keyword) !== false) {
                    return 'delivered';
                }
            }

            foreach ($ongoing_keywords as $keyword) {
                if (strpos($haystack, $keyword) !== false) {
                    return 'ongoing';
                }
            }
        }

        return 'ongoing';
    }
}

if (!function_exists('estate_m3m_render_property_cards')) {
    function estate_m3m_render_property_cards($posts)
    {
        if (empty($posts)) {
            return;
        }

        echo '<div class="m3m-project-grid properties-grid">';

        foreach ($posts as $project_post) {
            setup_postdata($project_post);
            get_template_part('template-parts/property', 'card');
        }

        wp_reset_postdata();
        echo '</div>';
    }
}

get_header();

if (estate_is_elementor_page()) {
    while (have_posts()) {
        the_post();
        the_content();
    }
    get_footer();
    return;
}

$section_title = get_theme_mod('estate_property_section_title', __('Residential Projects', 'estate-theme'));
$section_desc = get_theme_mod('estate_property_section_desc', __('Discover curated addresses across ongoing and delivered developments.', 'estate-theme'));
$cover_image = get_theme_mod('estate_property_cover_image', get_template_directory_uri() . '/assets/images/gr.jpg');

$current_type = isset($_GET['property_type']) ? sanitize_text_field(wp_unslash($_GET['property_type'])) : '';
$current_location = isset($_GET['property_location']) ? sanitize_text_field(wp_unslash($_GET['property_location'])) : '';
$current_status = isset($_GET['property_status']) ? sanitize_text_field(wp_unslash($_GET['property_status'])) : '';

$query_args = array(
    'post_type' => 'property',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC',
);

$tax_query = array('relation' => 'AND');

if ($current_type) {
    $tax_query[] = array(
        'taxonomy' => 'property_type',
        'field' => 'slug',
        'terms' => $current_type,
    );
}

if ($current_location) {
    $tax_query[] = array(
        'taxonomy' => 'property_location',
        'field' => 'slug',
        'terms' => $current_location,
    );
}

if ($current_status) {
    $tax_query[] = array(
        'taxonomy' => 'property_status',
        'field' => 'slug',
        'terms' => $current_status,
    );
}

if (count($tax_query) > 1) {
    $query_args['tax_query'] = $tax_query;
}

$all_projects_query = new WP_Query($query_args);
$ongoing_projects = array();
$delivered_projects = array();

if ($all_projects_query->have_posts()) {
    while ($all_projects_query->have_posts()) {
        $all_projects_query->the_post();
        $project_post = get_post(get_the_ID());

        if ($current_status) {
            $ongoing_projects[] = $project_post;
            continue;
        }

        $group = estate_m3m_classify_property_status(get_the_ID());
        if ($group === 'delivered') {
            $delivered_projects[] = $project_post;
        } else {
            $ongoing_projects[] = $project_post;
        }
    }
    wp_reset_postdata();
}

if (!$current_status && empty($delivered_projects) && count($ongoing_projects) > 6) {
    $split_index = (int) ceil(count($ongoing_projects) * 0.65);
    $delivered_projects = array_slice($ongoing_projects, $split_index);
    $ongoing_projects = array_slice($ongoing_projects, 0, $split_index);
}

$sample_projects = array(
    array(
        'title' => __('Nav Durga Crown', 'estate-theme'),
        'location' => __('Sector 111, Gurugram', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic1.jpeg',
        'status' => __('Ongoing', 'estate-theme'),
    ),
    array(
        'title' => __('Nav Durga Heights', 'estate-theme'),
        'location' => __('Sector 65, Gurugram', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic4.jpeg',
        'status' => __('Ongoing', 'estate-theme'),
    ),
    array(
        'title' => __('Nav Durga Panorama', 'estate-theme'),
        'location' => __('Sector 62, Gurugram', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic6.jpeg',
        'status' => __('Delivered', 'estate-theme'),
    ),
    array(
        'title' => __('Nav Durga Meridian', 'estate-theme'),
        'location' => __('Sector 67, Gurugram', 'estate-theme'),
        'image' => get_template_directory_uri() . '/assets/images/pic8.jpeg',
        'status' => __('Delivered', 'estate-theme'),
    ),
);
?>

<div class="m3m-properties-page">
    <section class="m3m-properties-hero" style="background-image: linear-gradient(110deg, rgba(7, 19, 37, 0.85) 0%, rgba(7, 19, 37, 0.46) 42%, rgba(7, 19, 37, 0.9) 100%), url('<?php echo esc_url($cover_image); ?>');">
        <div class="container">
            <div class="m3m-properties-hero-inner">
                <span><?php esc_html_e('Our Offerings', 'estate-theme'); ?></span>
                <h1><?php echo esc_html($section_title); ?></h1>
                <p><?php echo esc_html($section_desc); ?></p>
            </div>
        </div>
    </section>

    <section class="m3m-project-filters">
        <div class="container">
            <form class="m3m-filter-form" method="get" action="<?php echo esc_url(get_post_type_archive_link('property')); ?>">
                <label>
                    <span><?php esc_html_e('Project Type', 'estate-theme'); ?></span>
                    <select name="property_type">
                        <option value=""><?php esc_html_e('All', 'estate-theme'); ?></option>
                        <?php
                        $types = get_terms(array(
                            'taxonomy' => 'property_type',
                            'hide_empty' => false,
                        ));
                        if ($types && !is_wp_error($types)):
                            foreach ($types as $type):
                                ?>
                                <option value="<?php echo esc_attr($type->slug); ?>" <?php selected($current_type, $type->slug); ?>>
                                    <?php echo esc_html($type->name); ?>
                                </option>
                                <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                </label>

                <label>
                    <span><?php esc_html_e('Location', 'estate-theme'); ?></span>
                    <select name="property_location">
                        <option value=""><?php esc_html_e('All', 'estate-theme'); ?></option>
                        <?php
                        $locations = get_terms(array(
                            'taxonomy' => 'property_location',
                            'hide_empty' => false,
                        ));
                        if ($locations && !is_wp_error($locations)):
                            foreach ($locations as $location):
                                ?>
                                <option value="<?php echo esc_attr($location->slug); ?>" <?php selected($current_location, $location->slug); ?>>
                                    <?php echo esc_html($location->name); ?>
                                </option>
                                <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                </label>

                <label>
                    <span><?php esc_html_e('Status', 'estate-theme'); ?></span>
                    <select name="property_status">
                        <option value=""><?php esc_html_e('Any', 'estate-theme'); ?></option>
                        <?php
                        $statuses = get_terms(array(
                            'taxonomy' => 'property_status',
                            'hide_empty' => false,
                        ));
                        if ($statuses && !is_wp_error($statuses)):
                            foreach ($statuses as $status):
                                ?>
                                <option value="<?php echo esc_attr($status->slug); ?>" <?php selected($current_status, $status->slug); ?>>
                                    <?php echo esc_html($status->name); ?>
                                </option>
                                <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                </label>

                <div class="m3m-filter-actions">
                    <button type="submit" class="m3m-btn m3m-btn-accent"><?php esc_html_e('Apply', 'estate-theme'); ?></button>
                    <a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>" class="m3m-btn m3m-btn-clear"><?php esc_html_e('Reset', 'estate-theme'); ?></a>
                </div>
            </form>
        </div>
    </section>

    <section class="m3m-project-list-wrap">
        <div class="container">
            <?php if (!empty($ongoing_projects) || !empty($delivered_projects)): ?>
                <div class="m3m-project-block">
                    <div class="m3m-project-heading">
                        <h2>
                            <?php
                            if ($current_status) {
                                esc_html_e('Filtered Projects', 'estate-theme');
                            } else {
                                esc_html_e('Residential Ongoing Projects', 'estate-theme');
                            }
                            ?>
                        </h2>
                        <p><?php echo esc_html(sprintf(_n('%d project', '%d projects', count($ongoing_projects), 'estate-theme'), count($ongoing_projects))); ?></p>
                    </div>
                    <?php estate_m3m_render_property_cards($ongoing_projects); ?>
                </div>

                <?php if (!$current_status && !empty($delivered_projects)): ?>
                    <div class="m3m-project-block">
                        <div class="m3m-project-heading">
                            <h2><?php esc_html_e('Residential Delivered Projects', 'estate-theme'); ?></h2>
                            <p><?php echo esc_html(sprintf(_n('%d project', '%d projects', count($delivered_projects), 'estate-theme'), count($delivered_projects))); ?></p>
                        </div>
                        <?php estate_m3m_render_property_cards($delivered_projects); ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="m3m-project-block">
                    <div class="m3m-project-heading">
                        <h2><?php esc_html_e('Featured Projects', 'estate-theme'); ?></h2>
                        <p><?php esc_html_e('No live projects matched your filter. Showing curated samples.', 'estate-theme'); ?></p>
                    </div>

                    <div class="m3m-project-grid m3m-sample-grid">
                        <?php foreach ($sample_projects as $project): ?>
                            <article class="m3m-sample-project-card">
                                <div class="m3m-sample-project-image">
                                    <img src="<?php echo esc_url($project['image']); ?>" alt="<?php echo esc_attr($project['title']); ?>">
                                    <span><?php echo esc_html($project['status']); ?></span>
                                </div>
                                <div class="m3m-sample-project-body">
                                    <h3><?php echo esc_html($project['title']); ?></h3>
                                    <p><?php echo esc_html($project['location']); ?></p>
                                    <button type="button" class="m3m-btn m3m-btn-accent property-enquire-btn m3m-open-enquiry-modal"
                                        data-property-title="<?php echo esc_attr($project['title']); ?>">
                                        <?php esc_html_e('Enquire Now', 'estate-theme'); ?>
                                    </button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php get_footer(); ?>
