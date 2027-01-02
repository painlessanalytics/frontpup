<?php
/** 
 * Clear Cache Settings View
 * 
 * $this = Frontpup_Admin object
 * $settings = array of current settings
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// Settings set in wp-config.php are read-only and not submitted (no name attribute)
$overrides = FrontPup::get_instance()->get_clear_cache_overrides();
$set_in_wp_config = '<span class="frontpup-wp-config">' . esc_html__('Set in wp-config.php', 'frontpup') . '</span>';
?>

<table class="form-table">
  <tr>
    <th scope="row"><?php echo esc_html__('Clear Cache', 'frontpup'); ?></th>
    <td>
      <label>
        <input
          type="checkbox"
          id="csd_enable_feature"
          <?php if( $overrides['clear_cache_enabled'] ) { ?>
          disabled
          <?php } else { ?>
          name="<?php echo esc_attr($this->settings_key); ?>[clear_cache_enabled]"
          <?php } ?>
          value="1"
          onclick="document.getElementById('frontpup-credentials-input-container').style.display = this.checked ? '' : 'none';"
          <?php checked( isset( $settings['clear_cache_enabled'] ) && $settings['clear_cache_enabled'] ); ?>
        />
        <?php echo esc_html__('Enable Clear Cache', 'frontpup'); ?>
      </label>
      <?php if( $overrides['clear_cache_enabled'] ) { echo $set_in_wp_config; } ?>
      <p>
        <?php echo esc_html( __('The Clear CloudFront Cache feature will invalidate the entire CloudFront cache when selected.', 'frontpup') ); ?>
      </p>
    </td>
  </tr>
  <tr>
    <th scope="row"><?php echo esc_html__('Tag-based Caching', 'frontpup'); ?></th>
    <td>
      <label>
        <input
          type="checkbox"
          name="<?php echo esc_attr($this->settings_key); ?>[tag_based_caching_enabled]"
          value="1"
          <?php checked( isset( $settings['tag_based_caching_enabled'] ) && $settings['tag_based_caching_enabled'] ); ?>
        />
        <?php echo esc_html__('Enable Tag-based Caching', 'frontpup'); ?>
      </label>
      <p>
        <?php echo esc_html( __('The plugin will add the x-amz-meta-cache-tag header with the post type. Special tags are used for non post-type pages.', 'frontpup') ); ?>
      </p>
      <p>
        <?php echo esc_html( __('Note: Your distribution must have the `Use cache tags for cache invalidation` option enabled with the default header value `x-amz-meta-cache-tag`.', 'frontpup') ); ?>
      </p>
<style>
.frontpup-post-types-box {
	display: flex;
	gap: 40px;
	margin: 0;
}
.frontpup-column {
	flex: 1;
}

.frontpup-column h4 {
	font-size: 1.1em;
	margin-bottom: 10px;
}

.frontpup-column ul {
  padding-bottom: 0; 
}

.frontpup-column label {
	display: block;
	margin-bottom: 8px;
}

.frontpup-column-1 {
	max-width: 200px;
}

.frontpup-post-types-box {
	padding-left: 24px;	
}

ul.frontpup-post-types {
    list-style-type: disc !important;
    padding-left: 20px !important;
}
</style>
    <div class="frontpup-post-types-box">

      <div class="frontpup-column frontpup-column-1">
  		<h4><?php echo esc_html__('Public Post Types', 'frontpup'); ?></h4>
      
			<ul class="frontpup-post-types">
			<?php
			$args = array(
			    'public'   => true,
			    '_builtin' => true
			);
			$post_types = get_post_types($args, 'names');
			foreach ( $post_types  as $post_type ) {
		        echo '<li><i>' . $post_type . '</i></li>';
		    }
			?>
			</ul>
      </div>
      <div class="frontpup-column">
      <h4><?php echo esc_html__('Special tags', 'frontpup'); ?></h4>
      <ul class="frontpup-post-types">
          <li><i>error</i></li>
          <li><i>home</i></li>
          <li><i>search</i></li>
          <li><i>archive</i></li>
          <li><i>author</i></li>
          <li><i>unknown</i></li>
      </ul>
      <div>
    </div>
    </td>
  </tr>
</table>

<div id="frontpup-credentials-input-container" style="<?php echo ( isset( $settings['clear_cache_enabled'] ) && $settings['clear_cache_enabled'] ) ? '' : 'display:none;'; ?>">
<table class="form-table" id="frontpup-credentials">
  <tr class="csd-credentials">
    <th scope="row"><?php echo esc_html__('CloudFront Distribution ID', 'frontpup'); ?></th>
    <td>
      <input
        type="text"
        <?php if( $overrides['distribution_id'] ) { ?>
        readonly
        <?php } else { ?>
        name="<?php echo esc_attr($this->settings_key); ?>[distribution_id]"
        <?php } ?>
        value="<?php echo esc_attr($settings['distribution_id'] ?? ''); ?>"
        placeholder=""
        class="regular-text"

      />
      <?php if( $overrides['distribution_id'] ) { echo $set_in_wp_config; } ?>
      <p>
        <?php echo esc_html(__('Example: d111111abcdef8', 'frontpup')); ?>
      </p>
    </td>
  </tr>

  <tr>
    <th scope="row"><?php echo esc_html__('Credentials Method', 'frontpup'); ?></th>
    <td>
      <?php if( $overrides['credentials'] ) { ?>
      <?php echo esc_html__('IAM Access Keys', 'frontpup'); ?>
      <?php echo $set_in_wp_config; ?>
    </td>
  </tr>
  <tr>
    <th scope="row"><?php echo esc_html__('AWS Access Key ID', 'frontpup'); ?></th>
    <td>
      <input
        type="text"
        readonly
        value="<?php echo esc_attr( '****' . substr( FrontPup::get_define( 'FRONTPUP_ACCESS_KEY_ID' ), -4 ) ); ?>"
        class="regular-text"
      />
      <?php echo $set_in_wp_config; ?>
    </td>
  </tr>
  <tr>
    <th scope="row"><?php echo esc_html__('AWS Secret Access Key', 'frontpup'); ?></th>
    <td>
      <?php echo $set_in_wp_config; ?>
      <?php } else { ?>
      <fieldset>
        <label>
          <input
            type="radio"
            name="<?php echo esc_attr($this->settings_key); ?>[credentials_mode]"
            value="policy"
            <?php checked( isset( $settings['credentials_mode'] ) && $settings['credentials_mode'] === 'policy' ); ?>
            onclick="frontpup_select_credentials_mode();"
          />
          <?php echo esc_html__('IAM Role assigned to EC2 Instances, ECS tasks, and EKS pods', 'frontpup'); ?>
          <span class="recommended"><?php echo esc_html( __('Recommended', 'frontpup')); ?></span>
        </label>
        <p>
          <?php echo esc_html(__('This is the recommended method, no keys are stored on the server.', 'frontpup')); ?>
        </p>
        <br />

        <label>
          <input
            type="radio"
            name="<?php echo esc_attr($this->settings_key); ?>[credentials_mode]"
            value="wpconfig"
            <?php checked( isset( $settings['credentials_mode'] ) && $settings['credentials_mode'] === 'wpconfig' ); ?>
            onclick="frontpup_select_credentials_mode();"
              />
          <?php echo esc_html__('IAM Access Keys saved in wp-config.php', 'frontpup'); ?>
        </label>
        <p>
          <?php echo esc_html(__('This method uses AWS Access Keys saved in the wp-config.php file.', 'frontpup')); ?>
        </p>
        <br />

        <label>
          <input
            type="radio"
            name="<?php echo esc_attr($this->settings_key); ?>[credentials_mode]"
            value="database"
            <?php checked( isset( $settings['credentials_mode'] ) && $settings['credentials_mode'] === 'database' ); ?>
            onclick="frontpup_select_credentials_mode();"
          />
          <?php echo esc_html__('IAM Access Keys provided below', 'frontpup'); ?>
        </label>
        <p>
          <?php echo esc_html(__('This method allows you to provide AWS Access Keys directly in the settings below.', 'frontpup')); ?>
        </p>
      </fieldset>
      <?php } ?>
    </td>
  </tr>
</table>

<?php if( !$overrides['credentials'] ) { ?>
<table class="form-table" id="frontpup-wp-config" style="<?php echo ( isset( $settings['credentials_mode'] ) && $settings['credentials_mode'] === 'wpconfig' ) ? '' : 'display:none;'; ?>">
  <tr class="csd-credentials">
    <th scope="row">Credentials in wp-config.php</th>
    <td>
      <p>
        <?php echo esc_html(__('Add the following lines to your wp-config.php.', 'frontpup')); ?>
      </p>
      <div class="code-block" style="background:#FCFCFC; margin: 10px 0; padding: 0 20px; border:1px solid #ddd; border-radius:8px; max-width: 600px;">
<pre>define('FRONTPUP_ACCESS_KEY_ID', '&lt;YOUR-ACCESS-KEY-ID&gt;');
define('FRONTPUP_SECRET_ACCESS_KEY', '&lt;YOUR-SECRET-ACCESS-KEY&gt;');
</pre>
      </div>
    </td>
  </tr>
</table>

<table class="form-table" id="frontpup-access-keys" style="<?php echo ( isset( $settings['credentials_mode'] ) && $settings['credentials_mode'] === 'database' ) ? '' : 'display:none;'; ?>">
  <tr class="csd-credentials">
    <th scope="row"><?php echo esc_html__('AWS Access Key ID', 'frontpup'); ?></th>
    <td>
      <input
        type="text"
        name="<?php echo esc_attr($this->settings_key); ?>[access_key_id]"
        value="<?php echo esc_attr($settings['access_key_id'] ?? ''); ?>"
        class="regular-text">
      <p>
        <?php echo esc_html(__('Example: AKIAIOSFODNN7EXAMPLE', 'frontpup')); ?>
      </p>
    </td>
  </tr>

  <tr class="csd-credentials">
    <th scope="row"><?php echo esc_html__('AWS Secret Access Key', 'frontpup'); ?></th>
    <td>
      <input
        type="password"
        name="<?php echo esc_attr($this->settings_key); ?>[secret_access_key]"
        value=""
        autocomplete="new-password"
        class="regular-text">
      <?php if( !empty($settings['secret_access_key']) ) { ?>
      <p>
        <strong><?php echo esc_html(__('A secret access key is saved. Leave blank to keep it.', 'frontpup')); ?></strong>
        <?php echo esc_html(__('To remove the saved keys, clear the AWS Access Key ID and save.', 'frontpup')); ?>
      </p>
      <?php } ?>
      <p>
        <?php echo esc_html(__('Example: wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY', 'frontpup')); ?>
      </p>
    </td>
  </tr>
</table>
<?php } ?>


<table class="form-table" id="frontpup-full-aws-sdk">
  <!-- Create a fieldset for selecting whether to use the AWS SDK or Lightweight AWS SDK -->
   <tr>
    <th scope="row"><?php echo esc_html__('AWS SDK', 'frontpup'); ?></th>
    <td>
      <fieldset>
        <label>
          <input
            type="radio"
            name="<?php echo esc_attr($this->settings_key); ?>[full_aws_sdk]"
            value=""
            <?php checked( empty( $settings['full_aws_sdk'] ) ); ?>
          />
          <?php echo esc_html__('Lightweight AWS SDK', 'frontpup'); ?>
          <span class="recommended"><?php echo esc_html( __('Recommended', 'frontpup') ); ?></span>
        </label>
        <p>
          <?php echo esc_html(__('The Lightweight AWS SDK is a custom implementation that supports more versions of WordPress and provides only the necessary functionality, without the overhead of the full AWS SDK.', 'frontpup')); ?>
        </p>
        <br />

        <label>
          <input
            type="radio"
            name="<?php echo esc_attr($this->settings_key); ?>[full_aws_sdk]"
            value="asyncaws"
            <?php checked( isset( $settings['full_aws_sdk'] ) && $settings['full_aws_sdk'] === 'asyncaws' ); ?>
          />
          <?php echo esc_html__('AsyncAws SDK', 'frontpup'); ?>
        </label>
        <p>
          <?php echo esc_html(__('AsyncAws is a community-maintained, independently tested AWS client library. This option bundles a trimmed copy containing only its CloudFront support, smaller than the Full AWS SDK but larger than the Lightweight AWS SDK.', 'frontpup')); ?>
        </p>
        <?php
        if( class_exists('AsyncAws\\CloudFront\\CloudFrontClient') || file_exists( FRONTPUP_PLUGIN_PATH . 'asyncaws/vendor/autoload.php' ) )
        {
        ?>
        <p style="margin-top: 16px;">
          <span class="dashicons dashicons-yes"></span> <?php echo esc_html(__('The AsyncAws SDK was detected.', 'frontpup')); ?>
        </p>
        <?php
        } else {
        ?>
        <p style="margin-top: 16px;">
          <span class="dashicons dashicons-no"></span> <?php echo esc_html(__('The AsyncAws SDK was NOT detected.', 'frontpup')); ?>
        </p>
        <?php
        }
        ?>
        <br />

        <label>
          <input
            type="radio"
            name="<?php echo esc_attr($this->settings_key); ?>[full_aws_sdk]"
            value="1"
            <?php checked( isset( $settings['full_aws_sdk'] ) && $settings['full_aws_sdk'] === '1' ); ?>
          />
          <?php echo esc_html__('Full AWS SDK', 'frontpup'); ?>
        </label>
        <p>
          <?php echo esc_html(__('Use the full AWS SDK if the other options fail for your environment.', 'frontpup')); ?>
        </p>
        <?php
        if( class_exists('Aws\\Sdk') )
        {
        ?>
        <p style="margin-top: 16px;">
          <span class="dashicons dashicons-yes"></span> <?php echo esc_html(__('The Full PHP AWS SDK was detected.', 'frontpup')); ?>
        </p>
        <?php
        } else {
        ?>
        <p style="margin-top: 16px;">
          <span class="dashicons dashicons-no"></span> <?php echo esc_html(__('The Full PHP AWS SDK was NOT detected.', 'frontpup')); ?>
        </p>
        <?php
        }
        ?>
        <p style="margin-top: 16px;">
          <?php echo esc_html(__('A simplified version of the AWS SDK will be used if the selected SDK cannot be found.', 'frontpup')); ?>
        </p>
      </fieldset>
    </td>
  </tr>
</table>

<p style="margin-bottom: 0;"><label>
  <input
    type="checkbox"
    name="FrontPupTestCredentials"
    value="1"
  />
  <?php echo esc_html__('Test credentials, clear cache upon saving', 'frontpup'); ?>
</label>
</p>
</div>

<script>
function frontpup_select_credentials_mode() {
    var mode = document.querySelector('input[name="<?php echo esc_js($this->settings_key); ?>[credentials_mode]"]:checked').value;
    document.getElementById('frontpup-wp-config').style.display = (mode === 'wpconfig') ? '' : 'none';
    document.getElementById('frontpup-access-keys').style.display = (mode === 'database') ? '' : 'none';
}
</script>
<style>
.frontpup-settings .recommended {
    background-color: #135e96;
    border-color: #135e96;
    color: #fff;
    font-size: 0.75em;
    font-weight: bold;
    line-height: 1;
    margin-left: 8px;
    padding: 2px 6px;
    text-transform: uppercase;
    border-radius: 3px;
}
.frontpup-settings .submit {
    margin-top: 0;
}
.frontpup-settings .frontpup-wp-config {
    color: #646970;
    font-style: italic;
    margin-left: 8px;
}
.frontpup-settings td > .frontpup-wp-config:first-child {
    margin-left: 0;
}

</style>