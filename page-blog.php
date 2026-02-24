<?php
/**
 * Template Name: Blog Page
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

$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$blog_query = new WP_Query(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => get_option('posts_per_page'),
    'paged' => $paged,
));

$add_blog_page = get_page_by_path('add-blog');
$hero_image = get_template_directory_uri() . '/assets/images/pic10.jpeg';
?>

<div class="m3m-blog-page">
    <section class="m3m-blog-hero" style="background-image: linear-gradient(112deg, rgba(7, 18, 36, 0.86) 0%, rgba(7, 18, 36, 0.52) 46%, rgba(7, 18, 36, 0.88) 100%), url('<?php echo esc_url($hero_image); ?>');">
        <div class="container">
            <div class="m3m-blog-hero-inner">
                <span class="m3m-blog-kicker"><?php esc_html_e('Our Blog', 'estate-theme'); ?></span>
                <h1><?php esc_html_e('Latest News & Articles', 'estate-theme'); ?></h1>
                <p><?php esc_html_e('Market insights, buying guides, and real estate updates curated by our advisory team.', 'estate-theme'); ?></p>

                <div class="m3m-blog-hero-meta">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'estate-theme'); ?></a>
                    <span>/</span>
                    <span><?php esc_html_e('Blog', 'estate-theme'); ?></span>
                </div>

                <?php if (is_user_logged_in() && current_user_can('edit_posts') && $add_blog_page): ?>
                    <a href="<?php echo esc_url(get_permalink($add_blog_page->ID)); ?>" class="m3m-btn m3m-btn-accent m3m-blog-add-btn">
                        <?php esc_html_e('Add New Post', 'estate-theme'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="m3m-blog-content">
        <div class="container">
            <?php if ($blog_query->have_posts()): ?>
                <div class="m3m-blog-grid">
                    <?php while ($blog_query->have_posts()):
                        $blog_query->the_post();
                        $categories = get_the_category();
                        $post_category = !empty($categories) ? $categories[0]->name : __('General', 'estate-theme');
                        $post_image = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'blog-thumbnail') : get_template_directory_uri() . '/assets/images/pic9.jpeg';
                        ?>
                        <article class="m3m-blog-card">
                            <a href="<?php the_permalink(); ?>" class="m3m-blog-card-image">
                                <img src="<?php echo esc_url($post_image); ?>" alt="<?php the_title_attribute(); ?>">
                                <span class="m3m-blog-category"><?php echo esc_html($post_category); ?></span>
                            </a>

                            <div class="m3m-blog-card-body">
                                <div class="m3m-blog-card-meta">
                                    <span><i class="far fa-calendar-alt" aria-hidden="true"></i><?php echo esc_html(get_the_date()); ?></span>
                                    <span><i class="far fa-user" aria-hidden="true"></i><?php the_author(); ?></span>
                                </div>

                                <h2 class="m3m-blog-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>

                                <p class="m3m-blog-card-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>

                                <a href="<?php the_permalink(); ?>" class="m3m-blog-readmore">
                                    <?php esc_html_e('Read More', 'estate-theme'); ?>
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                $pagination_links = paginate_links(array(
                    'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'format' => '?paged=%#%',
                    'current' => max(1, $paged),
                    'total' => $blog_query->max_num_pages,
                    'type' => 'array',
                    'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i>',
                    'next_text' => '<i class="fas fa-chevron-right" aria-hidden="true"></i>',
                ));

                if (is_array($pagination_links) && count($pagination_links) > 1):
                    ?>
                    <nav class="m3m-blog-pagination" aria-label="<?php esc_attr_e('Blog pagination', 'estate-theme'); ?>">
                        <?php foreach ($pagination_links as $pagination_link): ?>
                            <?php echo wp_kses_post($pagination_link); ?>
                        <?php endforeach; ?>
                    </nav>
                <?php endif; ?>

                <?php wp_reset_postdata(); ?>

            <?php else: ?>
                <?php $sample_posts = estate_get_sample_posts(); ?>

                <?php if (!empty($sample_posts)): ?>
                    <div class="m3m-blog-grid">
                        <?php foreach ($sample_posts as $sample_post): ?>
                            <article class="m3m-blog-card">
                                <a href="<?php echo esc_url($sample_post['link']); ?>" class="m3m-blog-card-image">
                                    <img src="<?php echo esc_url($sample_post['image']); ?>" alt="<?php echo esc_attr($sample_post['title']); ?>">
                                    <span class="m3m-blog-category"><?php echo esc_html($sample_post['category']); ?></span>
                                </a>

                                <div class="m3m-blog-card-body">
                                    <div class="m3m-blog-card-meta">
                                        <span><i class="far fa-calendar-alt" aria-hidden="true"></i><?php echo esc_html($sample_post['date']); ?></span>
                                    </div>

                                    <h2 class="m3m-blog-card-title">
                                        <a href="<?php echo esc_url($sample_post['link']); ?>"><?php echo esc_html($sample_post['title']); ?></a>
                                    </h2>

                                    <p class="m3m-blog-card-excerpt"><?php echo esc_html($sample_post['excerpt']); ?></p>

                                    <a href="<?php echo esc_url($sample_post['link']); ?>" class="m3m-blog-readmore">
                                        <?php esc_html_e('Read More', 'estate-theme'); ?>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="m3m-blog-empty">
                        <h2><?php esc_html_e('Nothing Found', 'estate-theme'); ?></h2>
                        <p><?php esc_html_e('No posts are available right now. Please check back soon.', 'estate-theme'); ?></p>
                        <?php get_search_form(); ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php get_footer(); ?>
