<?php
if (!defined('ABSPATH')) exit;
final class PRIMEARCGRID_Admin {
 public static function init() {
  add_action('admin_menu',[self::class,'menu']);
  add_action('admin_enqueue_scripts',[self::class,'assets']);
  add_action('admin_post_primearcgrid_save',[self::class,'save']);
  add_action('wp_ajax_primearcgrid_preview',[self::class,'preview']);
 }
 public static function menu() { add_menu_page('PrimeArc Grid – Responsive Posts and Ad Placements','Post Grid & Ads','manage_options','primearcgrid' ,[self::class,'render'],'dashicons-screenoptions',26); }
 public static function assets($hook) { if ($hook !== 'toplevel_page_primearcgrid') return; wp_enqueue_style('primearcgrid-admin',PRIMEARCGRID_URL.'assets/css/admin.css',[],PRIMEARCGRID_VERSION); wp_enqueue_script('primearcgrid-admin',PRIMEARCGRID_URL.'assets/js/admin.js',[],PRIMEARCGRID_VERSION,true); }
 public static function defaults() { return ['mobile_break'=>767,'tablet_break'=>1024,'desktop_pagination'=>'numbered','tablet_pagination'=>'numbered','mobile_pagination'=>'numbered','name'=>'','desktop_cols'=>3,'desktop_rows'=>5,'tablet_cols'=>2,'tablet_rows'=>5,'mobile_cols'=>1,'mobile_rows'=>8,'desktop_ads'=>'1,3','tablet_ads'=>'1,3','mobile_ads'=>'1,3','ad_id'=>'','color'=>'#172b38']+self::design_defaults(); }
 public static function design_defaults(){return ['category'=>0,'tag'=>0,'author'=>0,'sticky'=>0,'sort'=>'newest','template'=>'classic','font'=>'inherit','title_size'=>20,'title_weight'=>600,'title_lines'=>2,'ratio'=>'16/10','position'=>'center','background'=>'#ffffff','text_color'=>'#17212b','border_color'=>'#e0e4e8','radius'=>12,'shadow'=>'subtle','button_text'=>'Read More','button_color'=>'#ffffff','button_radius'=>6,'show_image'=>1,'show_author'=>1,'show_date'=>1,'show_button'=>1,'desktop_gap'=>24,'tablet_gap'=>16,'mobile_gap'=>12];}
 public static function design($p){
  $d=self::design_defaults();
  foreach(['category','tag','author'] as $k) $d[$k]=absint($p[$k]??0);
  foreach(['sticky','show_image','show_author','show_date','show_button'] as $k) $d[$k]=isset($p[$k]) && (string)$p[$k]==='1'?1:0;
  foreach(['sort'=>['newest','oldest','title','modified'],'template'=>['classic','editorial','minimal'],'font'=>['inherit','system-ui','Georgia','Arial'],'ratio'=>['16/10','16/9','4/3','1/1'],'position'=>['center','top','bottom'],'shadow'=>['none','subtle','medium']] as $k=>$allowed) if(in_array($p[$k]??null,$allowed,true)) $d[$k]=$p[$k];
  foreach(['title_size'=>[14,36],'title_weight'=>[400,800],'title_lines'=>[1,4],'radius'=>[0,32],'button_radius'=>[0,24],'desktop_gap'=>[0,48],'tablet_gap'=>[0,48],'mobile_gap'=>[0,48]] as $k=>$range) $d[$k]=max($range[0],min($range[1],(int)($p[$k]??$d[$k])));
  foreach(['background','text_color','border_color','button_color'] as $k) $d[$k]=sanitize_hex_color($p[$k]??'')?:$d[$k];
  $d['button_text']=sanitize_text_field($p['button_text']??'')?:'Read More'; return $d;
 }
 public static function responsive_fields(){return [
 'Typography'=>['title_size'=>[8,64,20],'title_weight'=>[100,900,600],'title_lines'=>[1,6,2],'title_line_height'=>[100,250,140],'author_size'=>[8,40,12],'date_size'=>[8,40,12],'meta_weight'=>[100,900,400],'button_size'=>[8,40,13],'button_weight'=>[100,900,600],'pagination_size'=>[8,40,13],'label_size'=>[8,30,12]],
 'Spacing'=>['gap'=>[0,80,24],'margin_top'=>[0,100,24],'margin_bottom'=>[0,100,24],'grid_padding'=>[0,60,0],'card_padding'=>[0,60,20],'title_margin'=>[0,60,12],'meta_margin'=>[0,60,16],'meta_gap'=>[0,40,12],'footer_padding'=>[0,60,14],'button_padding_x'=>[0,60,12],'button_padding_y'=>[0,60,10],'pagination_margin'=>[0,80,24],'pagination_gap'=>[0,40,6]],
 'Card and button'=>['radius'=>[0,48,12],'border_width'=>[0,8,1],'button_radius'=>[0,48,6],'button_height'=>[20,100,44],'image_radius'=>[0,48,0],'pagination_radius'=>[0,48,6],'pagination_height'=>[24,100,44]]];}
 public static function responsive($g,$device){$out=[];foreach(self::responsive_fields() as $group)foreach($group as $k=>$r){$fallback=$g[$k]??$r[2];if($k==='card_padding'&&$device!=='desktop')$fallback=16;if($k==='gap')$fallback=$g[$device.'_gap']??($device==='desktop'?24:($device==='tablet'?16:12));$v=$g[$device.'_r_'.$k]??$fallback;$out[$k]=max($r[0],min($r[1],is_numeric($v)?(int)$v:$r[2]));}return $out;}
 public static function responsive_vars($g,$device){$css='';foreach(self::responsive($g,$device) as $k=>$v){$unit=in_array($k,['title_weight','title_lines','meta_weight','button_weight'],true)?'':($k==='title_line_height'?'%':'px');$css.='--primearcgridr-'.str_replace('_','-',$k).':'.$v.$unit.';';}return $css;}
 private static function request_fields($preview=false){
  if($preview) check_ajax_referer('primearcgrid_preview','nonce');
  else check_admin_referer('primearcgrid_save');
  $keys=array_merge(array_keys(self::defaults()),['op','id','type','wrapper','reference','publisher','sizes','format','live_ads','remove_data']);
  foreach(['desktop','tablet','mobile'] as $device) foreach(self::responsive_fields() as $group) foreach($group as $key=>$range) $keys[]=$device.'_r_'.$key;
  $out=[];
  foreach($keys as $key) if(isset($_POST[$key]) && is_string($_POST[$key])) $out[$key]=sanitize_text_field(wp_unslash($_POST[$key]));
  // Structured inputs are decoded and validated field by field before storage.
  foreach(['config','desktop_slots','tablet_slots','mobile_slots'] as $key) {
   // JSON is decoded and schema-validated before storage; text sanitization would corrupt JSON.
   // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Structured JSON validated by import and slot handlers.
   if(isset($_POST[$key]) && is_string($_POST[$key])) $out[$key]=wp_unslash($_POST[$key]);
  }
  if(isset($_POST['code']) && is_string($_POST['code'])) {
   // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Google snippet is parsed into allowlisted fields; custom HTML is sanitized with wp_kses_post before storage.
   $out['code']=wp_unslash($_POST['code']);
  }
  return $out;
 }
 public static function save() {
  if (!current_user_can('manage_options')) wp_die('Forbidden','',['response'=>403]);
  check_admin_referer('primearcgrid_save');
  $p=self::request_fields(); $op=sanitize_key($p['op']??''); $id=sanitize_key($p['id']??'');
  $grids=get_option('primearcgrid_grids',[]); $ads=get_option('primearcgrid_ads',[]); $tab='grids';
  if ($op==='import') {
   if(!is_string($p['config']??null)||strlen($p['config'])>262144) wp_die('Invalid or oversized grid export.');
   $raw=json_decode($p['config'],true,32); if(!is_array($raw)||($raw['schema']??0)!==1||!is_array($raw['grid']??null)) wp_die('Invalid grid export.');
   $p=array_intersect_key($raw['grid'],array_flip(array_merge(array_keys(self::defaults()),['desktop_slots','tablet_slots','mobile_slots'],array_keys(array_filter($raw['grid'],static fn($v,$k)=>is_string($k)&&preg_match('/^(desktop|tablet|mobile)_r_[a-z_]+$/D',$k),ARRAY_FILTER_USE_BOTH))))); $id=''; $op='grid';
   foreach($p as $key=>$value) if(!is_scalar($value)&&!in_array($key,['desktop_slots','tablet_slots','mobile_slots'],true)) unset($p[$key]);
   foreach(['desktop','tablet','mobile'] as $d) $p[$d.'_slots']=wp_json_encode($p[$d.'_slots']??[]);
  }
  if ($op==='grid') {
   $g=self::defaults(); $g['mobile_break']=max(320,min(1200,absint($p['mobile_break']??767))); $g['tablet_break']=max($g['mobile_break']+1,min(2000,absint($p['tablet_break']??1024))); $g['name']=sanitize_text_field($p['name']??'') ?: 'Untitled grid';
   foreach(['desktop','tablet','mobile'] as $d) {
    $g[$d.'_pagination']=in_array($p[$d.'_pagination']??'', ['numbered','more','infinite'],true)?$p[$d.'_pagination']:'numbered';
    $g[$d.'_cols']=max(1,min(6,absint($p[$d.'_cols']??$g[$d.'_cols'])));
    $g[$d.'_rows']=max(1,min(20,absint($p[$d.'_rows']??$g[$d.'_rows'])));
    $rows=array_unique(array_map('absint',explode(',',sanitize_text_field($p[$d.'_ads']??''))));
    $g[$d.'_slots']=PRIMEARCGRID_Ads::clean(json_decode($p[$d.'_slots']??'[]',true,32),$g[$d.'_rows'],$ads);
    $g[$d.'_ads']=implode(',',array_filter($rows,fn($r)=>$r>0 && $r<=$g[$d.'_rows']));
   }
   $g['color']=sanitize_hex_color($p['color']??'') ?: '#172b38'; $a=sanitize_key($p['ad_id']??''); $g['ad_id']=isset($ads[$a])?$a:'';
   $g=array_replace($g,self::design($p)); foreach(['desktop','tablet','mobile'] as $d)foreach(self::responsive(array_merge($g,$p),$d) as $k=>$v)$g[$d.'_r_'.$k]=$v; $grids[isset($grids[$id])?$id:wp_generate_uuid4()]=$g; update_option('primearcgrid_grids',$grids,false);
  } elseif ($op==='delete' || $op==='duplicate') {
   if(isset($grids[$id])) { if($op==='delete') unset($grids[$id]); else { $g=$grids[$id]; $g['name'].=' (copy)'; $grids[wp_generate_uuid4()]=$g; } update_option('primearcgrid_grids',$grids,false); }
  } elseif ($op==='ad') {
   $type=sanitize_key($p['type']??''); if(!in_array($type,['adsense','gam','html','full'],true)) $type='html';
   if($type==='full'){ if(!current_user_can('unfiltered_html')) wp_die('Full ad code requires unfiltered_html permission.'); if(!is_string($p['code']??null)||strlen($p['code'])>65536||!trim($p['code'])) wp_die('Enter advertisement code (maximum 64 KB).'); if(!PRIMEARCGRID_Ads::parse_code($p['code'])) wp_die('Unsupported Google ad snippet. Paste a standard single-slot GAM or AdSense snippet.'); }
   $record=['wrapper'=>PRIMEARCGRID_Ads::wrapper($p['wrapper']??'classic'),'name'=>sanitize_text_field($p['name']??''),'type'=>$type,'reference'=>sanitize_text_field($p['reference']??''),'publisher'=>sanitize_text_field($p['publisher']??''),'sizes'=>sanitize_text_field($p['sizes']??'300x250'),'format'=>in_array($p['format']??'', ['auto','rectangle','horizontal','vertical'],true)?$p['format']:'auto','code'=>$type==='full'?'':wp_kses_post($p['code']??'')]; if($type==='full') $record=array_merge($record,PRIMEARCGRID_Ads::parse_code($p['code'])); $ads[isset($ads[$id])?$id:wp_generate_uuid4()]=$record; update_option('primearcgrid_ads',$ads,false); $tab='ads';
  } elseif ($op==='delete_ad') { unset($ads[$id]); update_option('primearcgrid_ads',$ads,false); foreach($grids as &$g) if($g['ad_id']===$id) $g['ad_id']=''; unset($g); update_option('primearcgrid_grids',$grids,false); $tab='ads';
  } elseif ($op==='settings') { update_option('primearcgrid_settings',['color'=>sanitize_hex_color($p['color']??'')?:'#172b38','live_ads'=>empty($p['live_ads'])?0:1,'remove_data'=>empty($p['remove_data'])?0:1],false); $tab='settings'; }
  set_transient('primearcgrid_saved_'.get_current_user_id(), 1, 60);
  wp_safe_redirect(add_query_arg(['page'=>'primearcgrid' ,'tab'=>$tab],admin_url('admin.php'))); exit;
 }
 public static function preview() {
  if(!current_user_can('manage_options')) wp_send_json_error('Forbidden',403);
  check_ajax_referer('primearcgrid_preview','nonce');
  $p=self::request_fields(true); $g=self::design($p);
  $args=['post_type'=>'post','post_status'=>'publish','has_password'=>false,'posts_per_page'=>120,'ignore_sticky_posts'=>true,'no_found_rows'=>true];
  foreach(['category'=>'cat','tag'=>'tag_id','author'=>'author'] as $k=>$v) if($g[$k]) $args[$v]=$g[$k];
  if($g['sticky']) $args['post__in']=get_option('sticky_posts',[])?:[0];
  $args['orderby']=match($g['sort']){'oldest'=>['date'=>'ASC','ID'=>'ASC'],'title'=>['title'=>'ASC','ID'=>'ASC'],'modified'=>['modified'=>'DESC','ID'=>'DESC'],default=>['date'=>'DESC','ID'=>'DESC']};
  $q=new WP_Query($args); $out=[]; foreach($q->posts as $post) $out[]=['title'=>get_the_title($post),'author'=>get_the_author_meta('display_name',$post->post_author),'date'=>get_the_date('',$post),'image'=>get_the_post_thumbnail_url($post,'medium_large')?:''];
  wp_send_json_success($out);
 }
 public static function render() { if(!current_user_can('manage_options')) return; $grids=get_option('primearcgrid_grids',[]); $ads=get_option('primearcgrid_ads',[]); $settings=get_option('primearcgrid_settings',[]); 
  // Read-only navigation; mutations are handled separately by nonce-protected forms.
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab selection.
  $tab=isset($_GET['tab']) && is_string($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'dashboard';
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only record selection.
  $id=isset($_GET['id']) && is_string($_GET['id']) ? sanitize_key(wp_unslash($_GET['id'])) : '';
  $saved=(bool)get_transient('primearcgrid_saved_'.get_current_user_id());
  if($saved) delete_transient('primearcgrid_saved_'.get_current_user_id());
   [$primearcgrid_grids,$primearcgrid_ads,$primearcgrid_settings,$primearcgrid_tab,$primearcgrid_id,$primearcgrid_saved]=[$grids,$ads,$settings,$tab,$id,$saved];
   require PRIMEARCGRID_PATH.'admin/views/dashboard.php'; }
 public static function form($op,$id='',$form_id='') { echo '<form '.($form_id!==''?'id="'.esc_attr($form_id).'" ':'').'method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="primearcgrid_save"><input type="hidden" name="op" value="'.esc_attr($op).'"><input type="hidden" name="id" value="'.esc_attr($id).'">'; wp_nonce_field('primearcgrid_save'); }
 public static function link($tab,$id='') { return esc_url(add_query_arg(['page'=>'primearcgrid' ,'tab'=>$tab,'id'=>$id],admin_url('admin.php'))); }
}
