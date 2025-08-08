<?php
/**
 * Plugin Name: Tomatillo Design ~ Bento Box Block
 * Description: Custom ACF block that displays a grid of stat cards ("bento-style").
 * Version: 1.0
 * Author: You
 */

defined( 'ABSPATH' ) || exit;

// Paths
define( 'BENTO_BLOCK_DIR', plugin_dir_path( __FILE__ ) );
define( 'BENTO_BLOCK_URL', plugin_dir_url( __FILE__ ) );

// Load ACF fields
add_action( 'acf/init', function () {
     if ( function_exists( 'acf_add_local_field_group' ) ) {
          require_once BENTO_BLOCK_DIR . 'fields.php';
     }
});

// Register the block
add_action( 'acf/init', function () {
     if ( function_exists( 'acf_register_block_type' ) ) {
          acf_register_block_type( [
               'name'            => 'bento-box',
               'title'           => 'Bento Box',
               'description'     => 'A grid of stat cards in a modular layout.',
               'render_template' => BENTO_BLOCK_DIR . 'block.php',
               'category'        => 'formatting',
               'icon'            => 'grid-view',
               'keywords'        => ['stats', 'grid', 'bento', 'box'],
               'mode'            => 'preview',
               'supports'        => [
                    'align' => true,
               ],
               'enqueue_assets'  => function () {
                    wp_enqueue_style(
                         'bento-box-style',
                         BENTO_BLOCK_URL . 'style.css',
                         [],
                         filemtime( BENTO_BLOCK_DIR . 'style.css' )
                    );
               },
          ]);
     }
});
