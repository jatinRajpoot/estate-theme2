<?php
/**
 * Property Card Template Part
 *
 * @package Estate_Theme
 */

$badge = estate_get_property_badge();
$location = estate_get_property_location();
$gallery = estate_get_property_gallery();
$show_gallery = get_theme_mod('estate_property_show_gallery', true);
$has_gallery = $show_gallery && count($gallery) > 1;
?>

<div class="property-card <?php echo $has_gallery ? 'has-photo-deck' : ''; ?>">
    <div class="property-image">
        <?php if ($has_gallery): ?>
            <!-- Photo Deck -->
            <div class="photo-deck">
                <div class="photo-deck-track">
                    <?php
                    $gallery_limited = array_slice($gallery, 0, 5);
                    foreach ($gallery_limited as $index => $image):
                        ?>
                        <button type="button"
                            class="photo-deck-item m3m-open-enquiry-modal <?php echo $index === 0 ? 'active' : ''; ?>"
                            data-index="<?php echo esc_attr($index); ?>" data-property-title="<?php the_title_attribute(); ?>">
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="photo-deck-dots">
                    <?php foreach ($gallery_limited as $index => $image): ?>
                        <span class="deck-dot <?php echo $index === 0 ? 'active' : ''; ?>"
                            data-index="<?php echo esc_attr($index); ?>"></span>
                    <?php endforeach; ?>
                </div>
                <button class="photo-deck-nav photo-deck-prev"
                    aria-label="<?php esc_attr_e('Previous photo', 'estate-theme'); ?>">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="photo-deck-nav photo-deck-next"
                    aria-label="<?php esc_attr_e('Next photo', 'estate-theme'); ?>">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <span class="photo-count"><i class="fas fa-images"></i> <?php echo count($gallery_limited); ?></span>
            </div>
        <?php elseif (has_post_thumbnail()): ?>
            <button type="button" class="m3m-image-trigger m3m-open-enquiry-modal"
                data-property-title="<?php the_title_attribute(); ?>">
                <?php the_post_thumbnail('property-thumbnail', array('alt' => get_the_title())); ?>
            </button>
        <?php else: ?>
            <button type="button" class="m3m-image-trigger m3m-open-enquiry-modal"
                data-property-title="<?php the_title_attribute(); ?>">
                <div class="property-placeholder" aria-label="<?php the_title_attribute(); ?>">
                    <i class="fas fa-home" aria-hidden="true"></i>
                </div>
            </button>
        <?php endif; ?>

        <?php if ($badge): ?>
            <span class="property-badge"><?php echo esc_html($badge); ?></span>
        <?php endif; ?>

        <button class="property-favorite" aria-label="<?php esc_attr_e('Add to favorites', 'estate-theme'); ?>">
            <i class="far fa-heart"></i>
        </button>

        <?php if (current_user_can('delete_post', get_the_ID())): ?>
            <a href="<?php echo esc_url(get_delete_post_link()); ?>" class="property-delete"
                title="<?php esc_attr_e('Delete Property', 'estate-theme'); ?>"
                aria-label="<?php esc_attr_e('Delete property', 'estate-theme'); ?>"
                onclick="return confirm('<?php esc_attr_e('Are you sure you want to delete this property?', 'estate-theme'); ?>');">
                <i class="fas fa-trash"></i>
            </a>
        <?php endif; ?>
    </div>

    <div class="property-content">
        <h3 class="property-title">
            <?php the_title(); ?>
        </h3>

        <?php if ($location): ?>
            <p class="property-location">
                <i class="fas fa-map-marker-alt"></i>
                <?php echo esc_html($location); ?>
            </p>
        <?php endif; ?>

        <!-- Short Description -->
        <?php if (has_excerpt() || get_the_content()): ?>
            <p class="property-description">
                <?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 15, '...'); ?>
            </p>
        <?php endif; ?>

        <?php estate_display_property_features(); ?>

        <button type="button" class="m3m-btn m3m-btn-accent property-enquire-btn m3m-open-enquiry-modal"
            data-property-title="<?php the_title_attribute(); ?>">
            <?php esc_html_e('Enquire Now', 'estate-theme'); ?>
        </button>
    </div>
</div>
