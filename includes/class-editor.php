<?php
if (!defined('ABSPATH')) exit;
final class PRIMEARCGRID_Editor {
 public static function init(){add_action('init',[self::class,'block']);}
 public static function block(){
  wp_register_script('primearcgrid-block',PRIMEARCGRID_URL.'assets/js/block.js',['wp-blocks','wp-element','wp-components','wp-block-editor'],PRIMEARCGRID_VERSION,true);
  $grids=get_option('primearcgrid_grids',[]);$options=[];foreach($grids as $id=>$g)$options[]=['label'=>$g['name'],'value'=>$id];
  wp_localize_script('primearcgrid-block','PrimeArcGridBlock',['grids'=>$options]);
  register_block_type('smart-post-grid/grid',['api_version'=>3,'editor_script'=>'primearcgrid-block','attributes'=>['id'=>['type'=>'string','default'=>'']],'render_callback'=>static fn($a)=>PRIMEARCGRID_Shortcode::render(['id'=>$a['id']??''])]);
 }
}
