<?php
/**
 * FrontPup Admin Bar
 *
 * @package           FrontPup
 * @author            Angelo Mandato, Painless Analytics
 * @copyright         2026 Painless Analytics
 * @license           GPL-2.0-or-later
 */

if ( ! defined('ABSPATH') ) exit;

/**
 * FrontPup Admin Bar Class
 *
 * Handles the admin bar menu and page rendering for the FrontPup plugin.
 */
class FrontPup_AdminBar {

    private static $instance = null;
    private $settings = [];

    /**
     * Singleton instance
     */
    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        // Clear cache ajax action
        add_action( 'wp_ajax_frontpup_clear_cache_action', [$this, 'wp_ajax_frontpup_clear_cache_action']);

        // Block editor options menu
        add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_assets' ) );

        // Where do we want to load the menu bar depending on if admin or public side
        if ( is_admin() ) {
            add_action( 'wp_loaded', array( $this, 'wp_loaded' ) );
        } else {
            add_action( 'wp', array( $this, 'wp_loaded' ) );
        }
    }

    /**
     * WP Loaded action to add the admin bar menu
     */
    public function wp_loaded() {

        if ( current_user_can( 'manage_options' ) ) {
            if ( is_admin_bar_showing() ) {
                if ( is_admin() ) {
                    add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
                } else {
                    add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
                }

                // Add the FrontPup Toolbar to the Admin bar.
                add_action( 'admin_bar_menu', array( $this, 'admin_bar_menu' ), 802 );
            }
        }
    }

    /**
     * Add admin bar menu
     * Include a drop down menu in the admin bar for quick access
     */
    public function admin_bar_menu( $wp_admin_bar ) {
        if ( !current_user_can( 'manage_options' ) ) {
            return;
        }

        // Return if the enable clear cache is not set
        $settings = FrontPup::get_instance()->get_clear_cache_settings();
        if( empty($settings['clear_cache_enabled']) ) {
            return;
        }

        $loadingSvg = '';
        $loadingSvg .= '<svg class="frontpup-wait-spinner" viewBox="0 0 50 50">';
        $loadingSvg .= '<circle class="frontpup-wait-spinner-path" cx="25" cy="25" r="20" fill="none" stroke-width="10"></circle>';
        $loadingSvg .= '</svg>';

        $args = array(
            'id'    => 'frontpup-adminbar-menu',
            'title' => '<span class="ab-icon"></span><span class="frontpup-wait frontpup-wait-off">'. $loadingSvg .'</span><span class="ab-label">' . __('FrontPup', 'frontpup') . '</span>',
            'href'  => '',
            'meta'  => array( 'class' => 'frontpup-admin-bar-menu' )
        );
        $wp_admin_bar->add_node( $args );

        // Submenu: Cache Settings
        $args = array(
            'id'    => 'frontpup-clear-cache',
            'title' => __('Clear CloudFront Cache', 'frontpup'),
            'href'  => '#',
            'parent'=> 'frontpup-adminbar-menu',
        );
        $wp_admin_bar->add_node( $args );

        // Status menu item:
        $args = array(
            'id'    => 'frontpup-clear-cache-status',
            'title' => __('Clear cache status.', 'frontpup'),
            'parent'=> 'frontpup-adminbar-menu',
        );
        $wp_admin_bar->add_node( $args );
    }

    /**
     * WP AJAX action for clearing cache
     */
    public function wp_ajax_frontpup_clear_cache_action() {

        $settings = FrontPup::get_instance()->get_clear_cache_settings();
        if( empty($settings['clear_cache_enabled']) ) {
            wp_send_json_error( __( 'Clear cache disabled.', 'frontpup' ) );
            return;
        }
        
        // Check user capabilities
        if ( !current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Insufficient permissions.', 'frontpup' ) );
            return;
        }

        // Check nonce
        if( !check_ajax_referer( 'frontpup_clear_cache_nonce', 'nonce', false ) ) {
            wp_send_json_error( __( 'Invalid security token.', 'frontpup' ) );
            return;
        }

        // Perform cache clearing
        $FrontPupObj = FrontPup::get_instance();
        $clearCacheObj = $FrontPupObj->get_clear_cache_instance();
        if ( $clearCacheObj === null ) {
            $error_message = __( 'Unable to create clear cache instance.', 'frontpup' );
            wp_send_json_error( $error_message );
            return;
        }

        // Clear the cache
        $result = $clearCacheObj->clear_cache();
        if ( $result === false ) {
            $error_message = __( 'An error occurred.', 'frontpup' );
            wp_send_json_error( $error_message );
            return;
        } else {
            wp_send_json_success( __( 'Invalidation successful.', 'frontpup' ) );
        }
    }

    /**
     * Enqueue scripts and styles for the admin bar menu
     */
    public function enqueue_scripts() {

        $settings = FrontPup::get_instance()->get_clear_cache_settings();
        if( empty($settings['clear_cache_enabled']) ) {
            return;
        }

        wp_enqueue_style( 'frontpup-admin-bar', plugin_dir_url( __FILE__ ) . 'css/admin-bar.css', [], FRONTPUP_VERSION, 'all' );

        $this->register_script();
        wp_enqueue_script( 'frontpup-admin-bar' );
    }

    /**
     * Enqueue the "Clear CloudFront Cache" item for the block editor options menu
     *
     * The editor can hide the admin bar (fullscreen and distraction free modes).
     */
    public function enqueue_block_editor_assets() {

        if ( !current_user_can( 'manage_options' ) ) {
            return;
        }

        $settings = FrontPup::get_instance()->get_clear_cache_settings();
        if( empty($settings['clear_cache_enabled']) ) {
            return;
        }

        // Post and site editors only. The widgets editor also runs this action, but it
        // has no plugin menu and WordPress does not allow wp-editor to be loaded there.
        $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
        if ( !$screen || !in_array( $screen->base, [ 'post', 'site-editor' ], true ) ) {
            return;
        }

        $this->register_script();
        wp_enqueue_script(
            'frontpup-editor-menu',
            plugin_dir_url( __FILE__ ) . 'js/editor-menu.js',
            [
                'frontpup-admin-bar', // Sends the request
                'wp-data',
                'wp-editor',
                'wp-element',
                'wp-notices',
                'wp-plugins',
                $screen->base === 'post' ? 'wp-edit-post' : 'wp-edit-site',
            ],
            FRONTPUP_VERSION,
            true
        );
        wp_localize_script( 'frontpup-editor-menu', 'frontpupEditorMenu', array(
            'label' => __( 'Clear CloudFront Cache', 'frontpup' ),
            'editor' => $screen->base === 'post' ? 'editPost' : 'editSite', // Before WordPress 6.6
        ) );
    }

    /**
     * Register the script that sends the clear cache request, used by the admin bar
     * and the block editor
     */
    private function register_script() {

        if( wp_script_is( 'frontpup-admin-bar', 'registered' ) ) {
            return;
        }

        $translation_array = array(
            'processing' => __( 'Processing request...', 'frontpup' ),
            'ajax_url' => admin_url('admin-ajax.php'),
            'security_nonce' => wp_create_nonce('frontpup_clear_cache_nonce'),
        );

        wp_register_script( 'frontpup-admin-bar', plugin_dir_url( __FILE__ ) . 'js/admin-bar.js', [], FRONTPUP_VERSION, true );
        wp_localize_script( 'frontpup-admin-bar', 'frontpupClearCache', $translation_array );
    }
};

// eof