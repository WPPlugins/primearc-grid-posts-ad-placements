<?php
if (!defined('ABSPATH')) exit;
final class PRIMEARCGRID_Ads {
 public static function slots($g,$d,$ads){
  if(isset($g[$d.'_slots'])) return self::clean($g[$d.'_slots'],$g[$d.'_rows'],$ads);
  $out=[]; foreach(explode(',', $g[$d.'_ads']??'') as $r) if((int)$r>0) $out[]=['row'=>(int)$r,'ad'=>$g['ad_id']??'','enabled'=>1,'width'=>100,'height'=>90,'margin'=>0,'align'=>'center','span'=>0];
  return self::clean($out,$g[$d.'_rows'],$ads);
 }
 public static function clean($raw,$rows,$ads){
  if(!is_array($raw))return []; $out=[];
  foreach(array_slice($raw,0,40) as $s){if(!is_array($s))continue; foreach($s as $key=>$value) if(!is_scalar($value)) unset($s[$key]); $ad=sanitize_key($s['ad']??''); if(!isset($ads[$ad]))continue; $row=(int)($s['row']??0); if($row<0||$row>$rows)continue;
   $out[]=['row'=>$row,'ad'=>$ad,'enabled'=>empty($s['enabled'])?0:1,'width'=>max(10,min(100,(int)($s['width']??100))),'height'=>max(50,min(600,(int)($s['height']??90))),'margin'=>max(0,min(80,(int)($s['margin']??0))),'align'=>in_array($s['align']??'', ['left','center','right'],true)?$s['align']:'center','span'=>max(0,min(6,(int)($s['span']??0)))];
  } return $out;
 }
 public static function parse_code($code){
  if(!is_string($code)) return null;
  if(preg_match('~googletag\.defineSlot\s*\(\s*[\x22\x27](/[^\x22\x27]+)[\x22\x27]\s*,\s*(\[\s*(?:\[\s*\d+\s*,\s*\d+\s*\]\s*,?\s*)+\]|\[\s*\d+\s*,\s*\d+\s*\])~', $code,$m)){
   if(!preg_match('~^/[0-9]+(?:/[A-Za-z0-9_.-]+)+$~D',$m[1])) return null;
   preg_match_all('~\[\s*(\d{1,4})\s*,\s*(\d{1,4})\s*\]~',$m[2],$pairs,PREG_SET_ORDER); $sizes=[];
   foreach($pairs as $pair) if((int)$pair[1]>0&&(int)$pair[2]>0) $sizes[]=$pair[1].'x'.$pair[2];
   if($sizes) return ['type'=>'gam','reference'=>$m[1],'sizes'=>implode(',',array_unique($sizes))];
  }
  if(preg_match('~data-ad-client\s*=\s*[\x22\x27](ca-pub-[0-9]{16})[\x22\x27]~',$code,$p)&&preg_match('~data-ad-slot\s*=\s*[\x22\x27]([0-9]+)[\x22\x27]~',$code,$r)){
   $format='auto'; if(preg_match('~data-ad-format\s*=\s*[\x22\x27](auto|rectangle|horizontal|vertical)[\x22\x27]~',$code,$f)) $format=$f[1];
   return ['type'=>'adsense','publisher'=>$p[1],'reference'=>$r[1],'format'=>$format];
  } return null;
 }
 public static function wrappers(){return ['classic'=>'Classic Divider','editorial'=>'Minimal Editorial','framed'=>'Premium Framed','floating'=>'Floating Label','soft'=>'Soft Background'];}
 public static function wrapper($value){return is_string($value)&&isset(self::wrappers()[$value])?$value:'classic';}
 public static function render($slots,$row,$cols,$ads,$live){
  foreach($slots as $s){if(!$s['enabled']||$s['row']!==$row)continue;
   $a=$ads[$s['ad']]??[]; $width=min($s['width'],$s['span']?100*min($cols,$s['span'])/$cols:100);
   $style='width:'.$width.'%;min-height:'.$s['height'].'px;margin-top:'.$s['margin'].'px;margin-bottom:'.$s['margin'].'px;'; $align=['left'=>'flex-start','center'=>'center','right'=>'flex-end'][$s['align']];
   echo '<div class="primearcgridf-ad-row primearcgridf-row-'.esc_attr(self::wrapper($a['wrapper']??'classic')).'" style="justify-content:'.esc_attr($align).'"><div class="primearcgridf-ad primearcgridf-delivery primearcgridf-wrap-'.esc_attr(self::wrapper($a['wrapper']??'classic')).'" style="'.esc_attr($style).'">';
   echo '<div class="primearcgridf-ad-label">'.esc_html__('Advertisement','primearc-grid-posts-ad-placements').'</div><div class="primearcgridf-ad-body">';
   if(($a['type']??'')==='full') $a=self::parse_code($a['code']??'')??[];
   $type=$a['type']??''; $ref=$a['reference']??''; $pub=$a['publisher']??'';
   if(!$live) echo '<small>Test mode</small>';
   elseif($type==='adsense' && preg_match('/^ca-pub-[0-9]{16}$/D',$pub) && preg_match('/^[0-9]+$/D',$ref)) echo '<div class="primearcgridf-ad-target" data-provider="adsense" data-publisher="'.esc_attr($pub).'" data-slot="'.esc_attr($ref).'" data-format="'.esc_attr($a['format']??'auto').'"></div>';
   elseif($type==='gam' && preg_match('~^/[0-9]+(?:/[A-Za-z0-9_.-]+)+$~D',$ref)) echo '<div class="primearcgridf-ad-target" data-provider="gam" data-path="'.esc_attr($ref).'" data-sizes="'.esc_attr($a['sizes']??'300x250').'"></div>';
   elseif($type==='html') echo wp_kses_post($a['code']??'');
   else echo '<small>Advertisement unavailable</small>';
   echo '</div></div></div>';
  }
 }
}
