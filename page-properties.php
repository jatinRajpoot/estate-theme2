<?php
/**
 * Template Name: Properties Page Wrapper
 */

// Check if this is the posts page or archive
if ( is_archive() || is_home() ) {
    require_once get_template_directory() . '/archive-property.php';
} else {
    // For a static page, load property showcase
    require_once get_template_directory() . '/property.php';
}
