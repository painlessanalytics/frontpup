<?php
/**
 * FrontPup Admin Class
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require_once plugin_dir_path( __FILE__ ) . 'admin/cache-control.class.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/clear-cache.class.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/clear-cache-by-tag.class.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/welcome.class.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/policy-generator.class.php';

class FrontPup_Admin {

    private static $instance = null;
    private $admin_views = [];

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
        // Create the admin views and their controller classes
        $this->admin_views['welcome'] = new FrontPup_Admin_Welcome(); // __('Welcome', 'frontpup') );
        $this->admin_views['cache-control'] = new FrontPup_Admin_Cache_Control(); // __('Cache Control Settings', 'frontpup') );
        $this->admin_views['clear-cache'] = new FrontPup_Admin_Clear_Cache(); // __('Clear Cache Settings', 'frontpup') );
        $this->admin_views['clear-cache-by-tag'] = new FrontPup_Admin_Clear_Cache_By_Tag();
        $this->admin_views['policy-generator'] = new FrontPup_Admin_Policy_Generator();
       
        // Admin hooks
        add_action( 'admin_menu', [$this, 'admin_menu'] );
        add_action( 'admin_init', [$this, 'admin_init'] );
    }

    /**
     * Add top-level admin menu
     */
    public function admin_menu() {

        $icon_url = 'dashicons-cloud-upload';
        //$icon_url = plugin_dir_url( __FILE__ ) . 'images/frontpup-icon-16.png';
        //echo $icon_url;

        add_menu_page(
            'Welcome',
            __('FrontPup', 'frontpup'),
            'manage_options',
            'frontpup-plugin', // menu slug
            [$this->admin_views['welcome'], 'view'],
            $icon_url
        );

        add_submenu_page(
            'frontpup-plugin',
            __('Welcome', 'frontpup'),
            __('Welcome', 'frontpup'),
            'manage_options',
            'frontpup-plugin', // menu slug
            [$this->admin_views['welcome'], 'view']
        );

        add_submenu_page(
            'frontpup-plugin',
            __('Cache Settings', 'frontpup'),
            __('Cache Settings', 'frontpup'),
            'manage_options',
            'frontpup-cache-settings', // menu slug
            [$this->admin_views['cache-control'], 'view']
        );

        add_submenu_page(
            'frontpup-plugin',
            __('Clear Cache Settings', 'frontpup'),
            __('Clear Cache Settings', 'frontpup'),
            'manage_options',
            'frontpup-clear-cache', // menu slug
            [$this->admin_views['clear-cache'], 'view']
        );

        $clear_cache_settings = FrontPup::get_instance()->get_clear_cache_settings();
        if( ! empty( $clear_cache_settings['tag_based_caching_enabled'] ) ) {
            add_submenu_page(
                'frontpup-plugin',
                __('Clear Cache by Post Type', 'frontpup'),
                __('Clear Cache by Post Type', 'frontpup'),
                'manage_options',
                'frontpup-clear-cache-by-tag', // menu slug
                [$this->admin_views['clear-cache-by-tag'], 'view']
            );
        }

        add_submenu_page(
            'frontpup-plugin',
            __('Policy Generator', 'frontpup'),
            __('Policy Generator', 'frontpup'),
            'manage_options',
            'frontpup-policy-generator', // menu slug
            [$this->admin_views['policy-generator'], 'view']
        );
    }

    /**
     * Register plugin settings
     */
    public function admin_init() {
        // Set the page titles
        $this->admin_views['welcome']->set_page_title( __('Welcome to FrontPup', 'frontpup') );
        $this->admin_views['cache-control']->set_page_title( __('Cache Settings', 'frontpup') );
        $this->admin_views['clear-cache']->set_page_title( __('Clear Cache Settings', 'frontpup') );
        $this->admin_views['clear-cache-by-tag']->set_page_title( __('Clear Cache by Post Type', 'frontpup') );
        $this->admin_views['policy-generator']->set_page_title( __('Policy Generator', 'frontpup') );

        // Register settings for each admin view
        foreach( $this->admin_views as $view ) {
            $view->register_settings();
        }
    }
}

FrontPup_Admin::get_instance();

// eof