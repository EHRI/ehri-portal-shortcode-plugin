<?php
/**
 * EHRI Portal Shortcode plugin.
 *
 * @package ehri-portal-shortcode-plugin
 *
 * @wordpress-plugin
 * Plugin Name:       EHRI Portal Shortcode Plugin
 * Plugin URI:        http://github.com/EHRI/ehri-portal-shortcode-plugin
 * Description:       A simple plugin to embed data from the EHRI portal in a WordPress post.
 * Version:           1.0.0
 * Author:            Mike Bryant
 * Author URI:        http://github.com/mikesname
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'EHRI_ITEM_DATA_VERSION', '1.0.0' );
define( 'EHRI_ITEM_DATA_NAME', 'ehri-item-data' );
define( 'EHRI_ITEM_DATA_DEFAULT_BASE_URL', 'https://portal.ehri-project.eu' );

require_once plugin_dir_path( __FILE__ ) . 'admin/class-ehri-wordpress-plugin-admin.php';

/**
 * Initialise the plugin.
 *
 * @return void
 */
function ehri_wordpress_shortcode_plugin_init() {
	$admin = new Ehri_Wordpress_Plugin_Admin( EHRI_ITEM_DATA_NAME, EHRI_ITEM_DATA_VERSION );
	add_action( 'admin_menu', array( $admin, 'plugin_menu' ) );
	add_action( 'admin_init', array( $admin, 'register_options' ) );

	add_action(
		'wp_enqueue_scripts',
		function () {
			wp_register_script(
				EHRI_ITEM_DATA_NAME,
				plugins_url( 'public/js/ehri-web-components.js', __FILE__ ),
				array(),
				EHRI_ITEM_DATA_VERSION,
				true // load in footer, defer-like behaviour.
			);

			wp_enqueue_script( EHRI_ITEM_DATA_NAME );
		}
	);

	add_shortcode(
		'ehri-item-data',
		function ( $atts ) {
			$atts = shortcode_atts(
				array(
					'id' => '',
				),
				$atts,
				'ehri-item-data'
			);

			if ( empty( $atts['id'] ) ) {
				return '';
			}

			$base_url = get_option( 'ehri_portal_base_url', EHRI_ITEM_DATA_DEFAULT_BASE_URL );

			return sprintf(
				'<ehri-item base-url="%1$s" item-id="%2$s"></ehri-item>',
				esc_attr( $base_url ),
				esc_attr( $atts['id'] )
			);
		}
	);
}

/**
 * Initialise the plugin.
 */
ehri_wordpress_shortcode_plugin_init();


