<?php

class Ehri_Wordpress_Plugin_Admin {

    private $plugin_name;
    private $version;

    public function __construct( $plugin_name, $version ) {

        $this->plugin_name = $plugin_name;
        $this->version     = $version;
    }

    public function plugin_menu() {
        add_options_page( 'EHRI Portal Data', 'EHRI Portal Data',
            'manage_options', 'ehri-wordpress-plugin', array( $this, 'ehri_wordpress_plugin_options' ) );
    }

    public function register_options() {
        register_setting( 'ehri-wordpress-plugin', 'ehri_portal_base_url', array( $this, 'sanitize_portal_base_url' ) );
        add_settings_section( 'section-one', 'Shortcode', array(
            $this,
            'section_one_callback'
        ), 'ehri-wordpress-plugin' );
        add_settings_field( 'ehri_portal_base_url', 'Portal Base URL', array(
            $this,
            'portal_base_url_callback'
        ), 'ehri-wordpress-plugin', 'section-one' );
    }

    public function sanitize_portal_base_url( $url ) {
        $url = trim( (string) $url );

        if ( $url && filter_var( $url, FILTER_VALIDATE_URL ) && in_array( wp_parse_url( $url, PHP_URL_SCHEME ), array( 'http', 'https' ), true ) ) {
            return $url;
        }

        if ( '' !== $url ) {
            add_settings_error( 'ehri_portal_base_url', 'invalid_url', __( 'Portal Base URL must be a valid http(s) URL. Keeping the previous value.' ) );
        }

        return get_option( 'ehri_portal_base_url', EHRI_ITEM_DATA_DEFAULT_BASE_URL );
    }

    public function section_one_callback() {
        echo 'EHRI shortcode plugin settings';
    }

    public function portal_base_url_callback() {
        $setting = esc_attr( get_option( 'ehri_portal_base_url', 'https://portal.ehri-project.eu' ) );
        echo "<input type='text' name='ehri_portal_base_url' value='$setting' />";
    }

    function ehri_wordpress_plugin_options() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'You do not have sufficient permissions to access this page.' ) );
        }

        ?>
        <div class="wrap">
            <h2>EHRI Plugin Options</h2>

            <?php settings_errors(); ?>

            <form action="options.php" method="POST">
                <?php settings_fields( 'ehri-wordpress-plugin' ); ?>
                <?php do_settings_sections( 'ehri-wordpress-plugin' ); ?>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
