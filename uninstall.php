<?php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
// Preserve data unless an administrator explicitly opted in.
function primearcgrid_uninstall_site() {
 if (empty(get_option('primearcgrid_settings',[])['remove_data'])) return;
 foreach (['primearcgrid_grids','primearcgrid_ads','primearcgrid_settings','primearcgrid_version'] as $key) delete_option($key);
}
if (is_multisite()) {
 foreach (get_sites(['fields'=>'ids','number'=>0]) as $primearcgrid_site) { switch_to_blog($primearcgrid_site); primearcgrid_uninstall_site(); restore_current_blog(); }
} else primearcgrid_uninstall_site();
