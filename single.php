<?php
/**
 * Single Post Template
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

<?php while (have_posts()): the_post(); ?>
    <div class="navdurga-single-page">
        <section class="navdurga-single-hero" style="background-image: linear-gradient(112deg, rgba(22, 22, 22, 0.86) 0%, rgba(22, 22, 22, 0.58) 46%, rgba(22, 22, 22, 0.88) 100%), url('<?php echo esc_url(has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'property-large') : get_template_directory_uri() . '/assets/images/pic10.jpeg'); ?>');">
            <div class="container">
                <div class="navdurga-single-hero-inner">
                    <span><?php esc_html_e('Blog', 'estate-theme'); ?></span>
                    <h1><?php the_title(); ?></h1>
                    <div class="navdurga-single-crumbs">
                        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'estate-theme'); ?></a>
                        <span>/</span>
                        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php esc_html_e('Blog', 'estate-theme'); ?></a>
                        <span>/</span>
                        <span><?php the_title(); ?></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="navdurga-single-content">
            <div class="container navdurga-single-grid">
                <article id="post-<?php the_ID(); ?>" <?php post_class('navdurga-single-article'); ?>>
                    <div class="navdurga-single-meta">
                        <span><i class="far fa-calendar-alt" aria-hidden="true"></i><?php echo esc_html(get_the_date()); ?></span>
                        <span><i class="far fa-user" aria-hidden="true"></i><?php the_author(); ?></span>
                        <?php $categories = get_the_category(); ?>
                        <?php if ($categories): ?>
                            <span><i class="far fa-folder" aria-hidden="true"></i><?php echo esc_html($categories[0]->name); ?></span>
                        <?php endif; ?>
                        <?php if (comments_open()): ?>
                            <span><i class="far fa-comment" aria-hidden="true"></i><?php comments_number(__('0 Comments', 'estate-theme'), __('1 Comment', 'estate-theme'), __('% Comments', 'estate-theme')); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if (has_post_thumbnail()): ?>
                        <div class="navdurga-single-featured-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="navdurga-single-body">
                        <?php the_content(); ?>
                        <?php
                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . esc_html__('Pages:', 'estate-theme'),
                            'after' => '</div>',
                        ));
                        ?>
                    </div>

                    <?php $tags = get_the_tags(); ?>
                    <?php if ($tags): ?>
                        <div class="navdurga-single-tags">
                            <span><?php esc_html_e('Tags:', 'estate-theme'); ?></span>
                            <?php foreach ($tags as $tag): ?>
                                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"><?php echo esc_html($tag->name); ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="navdurga-single-author">
                        <div class="navdurga-single-author-avatar"><?php echo get_avatar(get_the_author_meta('ID'), 84); ?></div>
                        <div>
                            <h3><?php the_author(); ?></h3>
                            <p><?php echo esc_html(get_the_author_meta('description') ?: __('Real estate insights and updates from our editorial team.', 'estate-theme')); ?></p>
                            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php esc_html_e('View all posts', 'estate-theme'); ?></a>
                        </div>
                    </div>

                    <nav class="navdurga-single-post-nav">
                        <div>
                            <?php $prev_post = get_previous_post(); ?>
                            <?php if ($prev_post): ?>
                                <span><?php esc_html_e('Previous', 'estate-theme'); ?></span>
                                <a href="<?php echo esc_url(get_permalink($prev_post)); ?>"><?php echo esc_html($prev_post->post_title); ?></a>
                            <?php endif; ?>
                        </div>
                        <div>
                            <?php $next_post = get_next_post(); ?>
                            <?php if ($next_post): ?>
                                <span><?php esc_html_e('Next', 'estate-theme'); ?></span>
                                <a href="<?php echo esc_url(get_permalink($next_post)); ?>"><?php echo esc_html($next_post->post_title); ?></a>
                            <?php endif; ?>
                        </div>
                    </nav>

                    <?php
                    if (comments_open() || get_comments_number()) {
                        comments_template();
                    }
                    ?>
                </article>

                <?php get_sidebar(); ?>
            </div>
        </section>
    </div>
<?php endwhile; ?>

<?php get_footer(); ?>
