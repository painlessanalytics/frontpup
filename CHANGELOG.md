# FrontPup Changelog

This is the changelog for the FrontPup plugin. Version changes should be added to this document. Each release starts with a H2 (two hash tags) with the Version number. The top most H2 is the latest version. Developers would scroll to the bottom of the document to see the very first version.

All notable changes to this project will be documented in this file.

Each version H2 section should start with the version number in hard brackets followed by a dash then the release date in European format, *YYYY-MM-DD*. Proceeding the release date there should be a brief description followed by one of changes. Each list item should start with a minus (-) character. Tabs may be used to indent the lists.

The format a simplified version of the [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this plugin adheres loosely to [Semantic Versioning](https://semver.org/).

## [Unreleased]

TBD

## [1.9] - 2027-01-02

Clear the cache from the block editor, and configure FrontPup from wp-config.php.

- **Changed behavior:** if `FRONTPUP_ACCESS_KEY_ID` and `FRONTPUP_SECRET_ACCESS_KEY` are both set in wp-config.php, they are now always used. Before, they were only used when the credentials method was "IAM Access Keys saved in wp-config.php". If you have these defines but use an IAM role or keys saved in the database, remove the defines before updating
- Added "Clear CloudFront Cache" to the options menu (three dots) of the post and site editors, for when the admin bar is hidden. WordPress 7.2 and newer list it under "Panels"
- Added the `FRONTPUP_DISTRIBUTION_ID` define to set the CloudFront distribution ID in wp-config.php. It overrides the saved distribution ID
- Clearing the cache is enabled automatically when `FRONTPUP_DISTRIBUTION_ID`, `FRONTPUP_ACCESS_KEY_ID` and `FRONTPUP_SECRET_ACCESS_KEY` are all set, no settings need to be saved
- Settings set in wp-config.php are read-only on the Clear Cache Settings page. Values saved earlier are kept, and values from wp-config.php are never saved to the database
- Empty defines are treated as not set
- The secret access key saved in the database is no longer included in the settings page. Leave the field blank to keep the saved key
- Fixed HTTP errors showing as "Error: Error: 500" in the admin bar
- Fixed "Test credentials, clear cache upon saving" doing nothing the first time the settings are saved
- Fixed the screen reader label of the Cache-Control options
- Tested with WordPress 7.2

## [1.8] - 2026-08-31

Add IAM Policy Generator page.

- Added new "Policy Generator" submenu under FrontPup admin menu
- Generates a least-privilege IAM policy (JSON) that can be attached to a role or user to allow CloudFront cache invalidation
- Accepts an AWS Account ID (required, 12 digits) and an optional Distribution ID; leaving the Distribution ID blank scopes the policy to all distributions in the account via a wildcard ARN
- Generated policy grants `cloudfront:CreateInvalidation`, `cloudfront:GetInvalidation`, and `cloudfront:ListInvalidations`
- Includes a copy-to-clipboard button with keyboard-accessible feedback and a link to online instructions

## [1.7] - 2026-07-19

Add AsyncAws as a new CloudFront SDK option.

- Added "AsyncAws SDK" option to the Clear Cache SDK settings (`asyncaws/`), a Composer-built and then trimmed bundle containing only `async-aws/core` + `async-aws/cloud-front`'s `createInvalidation` support
- Smaller footprint than the Full AWS SDK, but uses real independently-tested third-party code (SigV4 signing, credential chain) rather than FrontPup's hand-rolled Lightweight AWS SDK
- NOTE: We will be removing the *Full AWS SDK* option in version 2.0. If you are using the full version please switch to the Lightweight AWS SDK or the AsncAws SDK.

## [1.6.1] - 2026-05-24

WordPress 7.0 support.

- Tested with WordPress 7.0

## [1.6] - 2026-05-13

Add support for the new CloudFront cache tags associated by WordPress post types.

- Added new "Clear Cache by Post Type" submenu option to clear the site cache by post type as cache tags
- Added new header `x-amz-meta-cache-tag` for post type pages
- Special pages not post type specific also have tags: 'error' (for error and 404 pages), 'home', 'search', 'archive', and 'author'.
- Unknown pages use the tag 'unknown'

## [1.5] - 2026-04-16

Added new Cache Unique Visitors option.

- Added settings for Cache Unique Visitors option
- Added logic to set a special cache cookie for unique visitors
- Included Commenters with the Cache Unique Visitors option

## [1.4] - 2026-03-27

Added Lightweight AWS SDK as the default option

- Added option to switch between the new Lightweight AWS SDK and the Full AWS SDK.
- Fixed FrontPup defines not fully being used.
- Added Kiro steering folder and files (for working on project with Kiro.dev)
- Added new LightAWS library files.

## [1.3.1] - 2026-03-06

Clear cache in admin bar waiting switched from gif to svg, much more lightweight.

- Replaced large gif with svg image.
- Created CSS animation to show that the request is waiting on a response with a spinner style.
- Updated JavaScript to use the new CSS classes.
- No longer need the loading icon gif.

## [1.2] - 2026-02-27

Clear cache in admin bar enhanced

- New: Non-intrusive admin bar clear cache functionality.
- JavaScript logic rewritten to not rely on jQuery.
- CSS created with loading.gif embedded directly into css for performance.
- Errors and success message simplified for display in admin bar menu.
- Icon source: [Loading icon.gif](https://commons.wikimedia.org/wiki/File:YouTube_loading_symbol_3_%28transparent%29.gif)
- Removed no longer used code in the frontpup-admin.class.php related to the clear cache functionality. It is now fully handled in the frontpup-admin-bar.class.php file.

## [1.1] - 2026-01-30

Clear cache functionality added.

- Added welcome page for the wp-admin
- Added clear cache settings page
- Reorganized admin class, new base class for future settings pages
- Moved views to subfolder of admin folder
- Added FrontPup admin bar menu bar option with "Clear CloudFront Cache" in sub menu (Made it a sub menu so you have to click twice to avoid accidental cache clearing)
- Ajax code for clearing cache created. For now only users who can manage settings can clear the cache (to be customizable in future versions)

## [1.0] - 2026-01-08

First version of this plugin

- Initial release with CloudFront optimization features
