<?php
if (!defined('ABSPATH')) exit;
final class PRIMEARCGRID_Grid {
 public static function get($id) { $grids=get_option('primearcgrid_grids',[]); return $grids[$id]??null; }
 public static function render($g,$device,$page) {
  $g=array_merge(PRIMEARCGRID_Admin::defaults(),$g);
  $cols=max(1,min(6,(int)($g[$device.'_cols']??1)));
  $rows=max(1,min(20,(int)($g[$device.'_rows']??5)));
  $limit=$cols*$rows;
  $args=['post_type'=>'post','post_status'=>'publish','has_password'=>false,'posts_per_page'=>$limit,'paged'=>$page,'ignore_sticky_posts'=>true,'orderby'=>['date'=>'DESC','ID'=>'DESC']];
  if($g['category'])$args['cat']=(int)$g['category']; if($g['tag'])$args['tag_id']=(int)$g['tag']; if($g['author'])$args['author']=(int)$g['author'];
  if($g['sticky'])$args['post__in']=array_map('intval',get_option('sticky_posts',[])?:[0]);
  $args['orderby']=match($g['sort']){'oldest'=>['date'=>'ASC','ID'=>'ASC'],'title'=>['title'=>'ASC','ID'=>'ASC'],'modified'=>['modified'=>'DESC','ID'=>'DESC'],default=>['date'=>'DESC','ID'=>'DESC']};
  $q=new WP_Query($args); $pages=(int)$q->max_num_pages;
  if($page>1 && !$q->have_posts()) { $page=1; $args['paged']=1; $q=new WP_Query($args); $pages=(int)$q->max_num_pages; }
  $slots=PRIMEARCGRID_Ads::slots($g,$device,get_option('primearcgrid_ads',[]));
  $count=count($q->posts);
  $ad_configs=get_option('primearcgrid_ads',[]); $live=!empty(get_option('primearcgrid_settings',[])['live_ads']);
  ob_start(); $i=0; if($q->posts) PRIMEARCGRID_Ads::render($slots,0,$cols,$ad_configs,$live);
  foreach($q->posts as $post) {
   $id=$post->ID; $title=get_the_title($id) ?: 'Untitled article';
   $image=$g['show_image'] ? get_the_post_thumbnail($id,'large',['loading'=>$i===0 && $page===1?'eager':'lazy','decoding'=>'async','alt'=>'']) : ''; 
   ?> <a class="primearcgridf-card" href="<?php echo esc_url(get_permalink($id)); ?>"><?php if($g['show_image']): ?><div class="primearcgridf-image"><?php echo wp_kses_post($image ?: '<span aria-hidden="true">No image</span>'); ?></div><?php endif; ?><div class="primearcgridf-body"><h3 class="primearcgridf-title"><?php echo esc_html($title); ?></h3><?php if($g['show_author']||$g['show_date']): ?><div class="primearcgridf-meta"><?php if($g['show_author']): ?><span><?php echo esc_html(get_the_author_meta('display_name',$post->post_author)); ?></span><?php endif; if($g['show_date']): ?><time datetime="<?php echo esc_attr(get_the_date('c',$id)); ?>"><?php echo esc_html(get_the_date('',$id)); ?></time><?php endif; ?></div><?php endif; if($g['show_button']): ?><div class="primearcgridf-footer"><span class="primearcgridf-more"><?php echo esc_html($g['button_text']); ?> <span aria-hidden="true">→</span></span></div><?php endif; ?></div></a><?php
   $i++; if($i%$cols===0 || $i=== $count) PRIMEARCGRID_Ads::render($slots,(int)ceil($i/$cols),$cols,$ad_configs,$live);
  }
  if(!$i) echo '<p class="primearcgridf-empty">No articles found.</p>';
  return ['html'=>ob_get_clean(),'columns'=>$cols,'page'=>$page,'pages'=>$pages,'total'=>(int)$q->found_posts,'limit'=>$limit,'count'=>$i];
 }
}
