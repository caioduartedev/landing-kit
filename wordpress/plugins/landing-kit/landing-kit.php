<?php

/**
 * Plugin Name: Landing Kit
 * Description: Landing page post type and parsed Gutenberg blocks exposed to the REST API, for a headless Next.js front end.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 * Text Domain: landing-kit
 */

defined('ABSPATH') || exit;

/**
 * "Landing page" post type. Editors build each page in the block editor.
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
 * Adds a "blocks" field to /wp-json/wp/v2/landing: the page content as a tree of
 * blocks (name + attributes), so the front end can map each block to a React component.
 */
function landing_kit_register_rest_fields(): void
{
  register_rest_field(
    'landing',
    'blocks',
    array(
      'get_callback' => static function (array $post): array {
        $content = get_post_field('post_content', $post['id']);
        return landing_kit_clean_blocks(parse_blocks($content));
      },
      'schema'       => array(
        'description' => __('Parsed Gutenberg blocks.', 'landing-kit'),
        'type'        => 'array',
        'context'     => array('view'), // Not 'edit': the block editor would read this field as its own block list and crash.
      ),
    )
  );
}
add_action('rest_api_init', 'landing_kit_register_rest_fields');

/**
 * Drops the empty "blocks" that parse_blocks() creates for whitespace and keeps
 * the rendered HTML as a fallback for core blocks without a custom component.
 *
 * @param array $blocks Output of parse_blocks().
 * @return array
 */
function landing_kit_clean_blocks(array $blocks): array
{
  $clean = array();
  foreach ($blocks as $block) {
    if (empty($block['blockName'])) {
      continue;
    }
    $clean[] = array(
      'name'        => $block['blockName'],
      'attrs'       => (object) $block['attrs'], // Always an object in JSON, even when empty.
      'html'        => trim(render_block($block)),
      'innerBlocks' => landing_kit_clean_blocks($block['innerBlocks']),
    );
  }
  return $clean;
}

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
