<?php

/**
 * Plugin Name: Landing Kit
 * Description: Lading page post type and parsed Gutenberg blocks exposed to the REST API, for a headless Next.js front end.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Licence: GPL-2.0-or-later
 * Text Domain: landing-kit
 */

defined('ABSPATH') || exit;

/**
 * "Landing page" post type. Editors build each page in the block editor;
 */
function landing_kit_register_post_type(): void
{
  register_post_type(
    'landing',
    array(
      'labels'       => array(
        'name'          => __('Landing pages', 'landing-kit'),
        'singular_name' => __('Landing page', 'landing-kit'),
        'add_new_item'  => __('Add new landing page', 'landing-kit'),
        'edit_item'     => __('Edit landing page', 'landing-kit'),
      ),
      'public'       => true,
      'show_in_rest' => true,
      'rest_base'    => 'landing',
      'menu_icon'    => 'dashicons-layout',
      'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
      'has_archive'  => false,
      'rewrite'      => array('slug' => 'landing'),
    )
  );
}
add_action('init', 'landing_kit_register_post_type');


/**
 * Registers the post type before flushing, so /landing/... permalinks work right after activation.
 */
function landing_kit_activate(): void
{
  landing_kit_register_post_type();
  flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'landing_kit_activate');
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');
