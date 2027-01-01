<?php
if (!defined('ABSPATH')) exit;
final class PRIMEARCGRID_REST {
 public static function init(){add_action('rest_api_init',[self::class,'routes']);}
 public static function routes(){register_rest_route('primearcgrid/v1','/grid/(?P<id>[a-z0-9-]+)',['methods'=>'GET','permission_callback'=>'__return_true','args'=>['device'=>['default'=>'desktop','validate_callback'=>static fn($v)=>in_array($v,['desktop','tablet','mobile'],true)],'page'=>['default'=>1,'validate_callback'=>static fn($v)=>is_scalar($v)&&ctype_digit((string)$v)&&(int)$v>=1&&(int)$v<=100000]],'callback'=>[self::class,'get']]);}
 public static function get($request){$g=PRIMEARCGRID_Grid::get($request['id']); if(!$g)return new WP_Error('primearcgrid_missing','Grid not found',['status'=>404]); $response=rest_ensure_response(PRIMEARCGRID_Grid::render($g,$request['device'],(int)$request['page'])); $response->header('Cache-Control','no-store'); return $response;}
}
