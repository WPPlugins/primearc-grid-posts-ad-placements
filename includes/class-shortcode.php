<?php
if (!defined('ABSPATH')) exit;
final class PRIMEARCGRID_Shortcode {
 public static function init(){add_shortcode('smart_post_grid',[self::class,'render']); add_shortcode('primearcgrid',[self::class,'render']); add_action('wp_enqueue_scripts',[self::class,'assets']);}
 public static function assets(){wp_enqueue_style('primearcgrid-public',PRIMEARCGRID_URL.'assets/css/public.css',[],PRIMEARCGRID_VERSION); wp_add_inline_style('primearcgrid-public',self::responsive_css()); wp_register_script('primearcgrid-ready',false,[],PRIMEARCGRID_VERSION,false); wp_enqueue_script('primearcgrid-ready'); wp_add_inline_script('primearcgrid-ready','document.documentElement.classList.add("primearcgrid-js");');wp_enqueue_script('primearcgrid-delivery',PRIMEARCGRID_URL.'assets/js/ads.js',[],PRIMEARCGRID_VERSION,true);wp_enqueue_script('primearcgrid-public',PRIMEARCGRID_URL.'assets/js/public.js',['primearcgrid-delivery'],PRIMEARCGRID_VERSION,true);}
 public static function responsive_css(){
  $css=''; foreach(get_option('primearcgrid_grids',[]) as $id=>$g){
   $g=array_merge(PRIMEARCGRID_Admin::defaults(),$g); $sel='.primearcgrid-'.sanitize_key($id);
   $m=max(320,min(1200,(int)$g['mobile_break'])); $t=max($m+1,min(2000,(int)$g['tablet_break']));
   foreach(['desktop','tablet','mobile'] as $d){
    $cols=max(1,min(6,(int)$g[$d.'_cols']));
    $rule=$sel.'{'.PRIMEARCGRID_Admin::responsive_vars($g,$d).'--primearcgridf-cols:'.$cols.';--primearcgridf-active-gap:var(--primearcgridf-'.$d.'-gap)}';
    $hide='.primearcgrid-js '.$sel.':not([data-device="'.$d.'"]) .primearcgridf-grid,'.'.primearcgrid-js '.$sel.':not([data-device="'.$d.'"]) .primearcgridf-pages{display:none}';
    $media=match($d){'desktop'=>'(width > '.$t.'px)','tablet'=>'('.$m.'px < width <= '.$t.'px)',default=>'(max-width:'.$m.'px)'};
    $css.='@media '.$media.'{'.$rule.$hide.'}';
   }
  } return $css;
 }
 public static function render($atts){$a=shortcode_atts(['id'=>''],$atts);$id=sanitize_key($a['id']);$g=PRIMEARCGRID_Grid::get($id);if(!$g)return ''; $g=array_merge(PRIMEARCGRID_Admin::defaults(),$g);$design=PRIMEARCGRID_Admin::design($g);$vars='';foreach(['font','title_size','title_weight','title_lines','ratio','position','background','text_color','border_color','radius','button_color','button_radius','desktop_gap','tablet_gap','mobile_gap'] as $k){$v=$design[$k];if(in_array($k,['title_size','radius','button_radius','desktop_gap','tablet_gap','mobile_gap'],true))$v.='px';$vars.='--primearcgridf-'.str_replace('_','-',$k).':'.$v.';';}$uid=wp_unique_id('primearcgridf-');$mobile=max(320,min(1200,(int)$g['mobile_break']));$tablet=max($mobile+1,min(2000,(int)$g['tablet_break']));$cols=[];foreach(['desktop','tablet','mobile'] as $device)$cols[$device]=max(1,min(6,(int)$g[$device.'_cols']));$data=PRIMEARCGRID_Grid::render($g,'desktop',1);$color=sanitize_hex_color($g['color']??'')?:'#172b38';ob_start(); ?>
 <section id="<?php echo esc_attr($uid); ?>" data-device="desktop" class="primearcgridf primearcgrid-<?php echo esc_attr($id); ?> primearcgridf-<?php echo esc_attr($design['template']); ?> primearcgridf-shadow-<?php echo esc_attr($design['shadow']); ?>" aria-label="Articles" data-id="<?php echo esc_attr($id); ?>" data-mobile-break="<?php echo esc_attr($mobile); ?>" data-tablet-break="<?php echo esc_attr($tablet); ?>" data-modes="<?php echo esc_attr(wp_json_encode(array_intersect_key($g,array_flip(['desktop_pagination','tablet_pagination','mobile_pagination'])))); ?>" data-url="<?php echo esc_url(rest_url('primearcgrid/v1/grid/'.$id)); ?>" data-cols="<?php echo esc_attr($data['columns']); ?>" data-pages="<?php echo esc_attr($data['pages']); ?>" data-total="<?php echo esc_attr($data['total']); ?>" data-limit="<?php echo esc_attr($data['limit']); ?>" style="<?php echo esc_attr($vars); ?>--primearcgridf-color:<?php echo esc_attr($color); ?>"><div class="primearcgridf-grid"><?php echo wp_kses_post($data['html']); ?></div><p class="primearcgridf-status" role="status" aria-live="polite"></p><nav class="primearcgridf-pages" aria-label="Article pagination"></nav><noscript>Enable JavaScript for responsive pagination.</noscript></section>
 <?php return ob_get_clean(); }
}
