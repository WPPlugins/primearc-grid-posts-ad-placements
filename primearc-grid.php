<?php
/**
 * Plugin Name: PrimeArc Grid – Responsive Posts and Ad Placements
 * Description: Responsive post grid builder with device-specific layouts and dynamic advertisement placements.
 * Version: 2.2.13
 * Author: Prime Arc Tech
 * License: GPL-2.0-or-later
 * Text Domain: primearc-grid-posts-ad-placements
 * Domain Path: /languages
 * Requires at least: 6.4
 * Requires PHP: 8.0
 */
if (!defined('ABSPATH')) { exit; }
// Avoid loading duplicate legacy and renamed plugin implementations.
if (defined('PRIMEARCGRID_VERSION') || defined('SPG_VERSION') || class_exists('SPG_Admin', false)) {
    register_activation_hook(__FILE__, static function () {
        wp_die(esc_html__('Deactivate the previous Smart Post Grid or PrimeArc Grid plugin before activating this version.', 'primearc-grid-posts-ad-placements'));
    });
    return;
}
define('PRIMEARCGRID_VERSION', '2.2.13');
define('PRIMEARCGRID_FILE', __FILE__);
define('PRIMEARCGRID_PATH', plugin_dir_path(__FILE__));
define('PRIMEARCGRID_URL', plugin_dir_url(__FILE__));
define('PRIMEARCGRID_BASENAME', plugin_basename(__FILE__));
register_activation_hook(__FILE__, 'primearcgrid_migrate');
add_action('admin_init', static function () { if (get_option('primearcgrid_version') !== PRIMEARCGRID_VERSION) update_option('primearcgrid_version', PRIMEARCGRID_VERSION, false); });
require_once PRIMEARCGRID_PATH . 'admin/class-admin.php';
PRIMEARCGRID_Admin::init();
require_once PRIMEARCGRID_PATH . 'includes/class-ads.php';
require_once PRIMEARCGRID_PATH . 'includes/class-grid.php';
require_once PRIMEARCGRID_PATH . 'includes/class-rest-api.php';
require_once PRIMEARCGRID_PATH . 'includes/class-shortcode.php';
PRIMEARCGRID_REST::init();
PRIMEARCGRID_Shortcode::init();

require_once PRIMEARCGRID_PATH . "includes/class-editor.php";
PRIMEARCGRID_Editor::init();

function primearcgrid_migrate() {
 foreach (['grids','ads','settings'] as $key) {
  $new='primearcgrid_'.$key;
  if (get_option($new, null) === null) {
   $value=get_option('spg_'.$key, []);
   if (!is_array($value)) $value=[];
   if ($key==='ads') foreach ($value as &$ad) {
    if (($ad['type']??'')==='full') {
     $parsed=PRIMEARCGRID_Ads::parse_code($ad['code']??'');
     $ad=array_merge($ad,$parsed??['type'=>'html']); $ad['code']='';
    }
   } unset($ad);
   add_option($new,$value,'',false);
  }
 }
 if(get_option('primearcgrid_version')!==PRIMEARCGRID_VERSION) update_option('primearcgrid_version',PRIMEARCGRID_VERSION,false);
}
add_action('init','primearcgrid_migrate',1);
