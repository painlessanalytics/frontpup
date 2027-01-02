<?php
/**
 * Clear Cache Admin Class
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require_once plugin_dir_path( __FILE__ ) . 'base.class.php';

class FrontPup_Admin_Clear_Cache extends FrontPup_Admin_Base {

  protected $settings_key = 'frontpup_clear_cache';
  protected $settings = [];
  protected $settings_defaults = [
    'clear_cache_enabled' => 0,
    'tag_based_caching_enabled' => 0,
    'distribution_id' => '',
    'credentials_mode' => 'policy', // 'policy' or 'wpconfig' or 'database'
    'access_key_id' => '',
    'secret_access_key' => '',
    'full_aws_sdk' => '', // '' (Lightweight AWS SDK), 'asyncaws' (AsyncAws SDK), or '1' (Full AWS SDK)
  ];

  protected $booleanFields = ['clear_cache_enabled', 'tag_based_caching_enabled'];
  protected $numericFields = [];
  protected $stringFields = ['distribution_id', 'credentials_mode', 'access_key_id', 'secret_access_key', 'full_aws_sdk'];
  protected $view = 'clear-cache-settings';


  /**
   * Register Settings
   */
  public function register_settings() {
    parent::register_settings();
    // WordPress runs this action instead of update_option_* the first time the settings are saved
    add_action('add_option_' . $this->settings_key, [ $this, 'add_option' ], 10, 2);
  }

  /**
   * Sanitize settings before saving
   *
   * Settings set in wp-config.php are read-only on the settings page. Keep the values
   * saved earlier for them, whatever was submitted.
   *
   * The saved secret access key is never sent to the browser. A blank secret keeps the
   * saved one, unless the access key ID is blank too, which removes both.
   */
  public function sanitize_settings( $input ) {
    $output = parent::sanitize_settings( $input );

    $overrides = FrontPup::get_instance()->get_clear_cache_overrides();
    $keep = [];
    if( $overrides['clear_cache_enabled'] ) {
      $keep[] = 'clear_cache_enabled';
    }
    if( $overrides['distribution_id'] ) {
      $keep[] = 'distribution_id';
    }
    if( $overrides['credentials'] ) {
      array_push( $keep, 'credentials_mode', 'access_key_id', 'secret_access_key' );
    }

    $saved = get_option( $this->settings_key, [] );
    if( $output['secret_access_key'] === '' && $output['access_key_id'] !== '' ) {
      $output['secret_access_key'] = $saved['secret_access_key'] ?? '';
    }
    foreach( $keep as $field ) {
      $output[$field] = $saved[$field] ?? $this->settings_defaults[$field];
    }
    return $output;
  }

  /**
   * Settings Page Content, showing the final settings
   */
  public function loadSettingsView($settings = []) {
    parent::loadSettingsView( FrontPup::get_instance()->get_clear_cache_settings( $settings ) );
  }

  /**
   * Add option, when data saved to database for the first time
   */
  public function add_option($option, $value) {
    $this->update_option( [], $value );
  }

  /**
   * Update option, when data saved to database
   */
  public function update_option($old_value, $new_value) {
    // Check if we need to test credentials and clear cache
    $settings = FrontPup::get_instance()->get_clear_cache_settings( $new_value );
    if ( !empty($settings['clear_cache_enabled']) && isset( $_POST['FrontPupTestCredentials'] ) && $_POST['FrontPupTestCredentials'] == '1' ) {
      // Test clearing the CloudFront cache with the credentials provided

      $FrontPupObj = FrontPup::get_instance();
      $clearCacheObj = $FrontPupObj->get_clear_cache_instance( $new_value );
      $result = $clearCacheObj->clear_cache();

      $errorMessage = '';
      if( $result === false ) {
        $errorMessage = __( 'Error occurred while clearing CloudFront cache.', 'frontpup') .'<br /><br />' .
          sprintf('%s.', $clearCacheObj->get_last_error() );
      }

      if( empty($errorMessage) ) {
        add_settings_error(
            'frontpup_message',
            esc_attr( 'settings_updated' ),
            __('Settings saved and CloudFront cache invalidation request completed successfully.', 'frontpup'),
            'updated'
        );
      } else {
        add_settings_error(
            'frontpup_message',
            esc_attr( 'settings_updated' ),
            $errorMessage,
            'error'
        );
        add_settings_error(
            'frontpup_message',
            esc_attr( 'settings_updated' ),
            __('Settings saved.', 'frontpup'),
            'updated'
        );
      }
    }
  }
}

// eof