<?php
// Synthetic fixture only, no original plugin, production data or media.
if(PHP_SAPI!=='cli'||getenv('PDB_REST_LAB')!=='1')exit(90);
$_SERVER['HTTP_HOST']='pdb-rest.test';
require '/var/www/html/wp-load.php';
if(DB_NAME!=='pdb_rest_lab'||get_option('home')!=='http://pdb-rest.test')exit(91);
require_once ABSPATH.'wp-admin/includes/plugin.php';
function pdba_content_types(){return array_fill_keys(['pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source'],[]);}
$n=0;function ck($s,$ok){global $n;$n++;echo ($ok?'PASS ':'FAIL ').$s.PHP_EOL;if(!$ok)exit(1);}
function request($route,$params=[]){$q=new WP_REST_Request('GET',$route);foreach($params as $k=>$v)$q->set_param($k,$v);return rest_do_request($q);}
function insert_fixture($type,$status,$password,$marker){$id=wp_insert_post(['post_type'=>$type,'post_status'=>$status,'post_password'=>$password,'post_title'=>'Fixture '.$type.' '.$status,'post_content'=>$marker,'post_excerpt'=>$marker,'meta_input'=>['pdb_fixture_meta'=>$marker]],true);if(is_wp_error($id)||!$id)throw new RuntimeException('fixture insert failed');return $id;}
$ids=[];
foreach(array_keys(pdba_content_types()) as $type){
 register_post_type($type,['public'=>true,'show_in_rest'=>true,'supports'=>['title','editor','excerpt','custom-fields']]);
 register_post_meta($type,'pdb_fixture_meta',['single'=>true,'type'=>'string','show_in_rest'=>true,'auth_callback'=>static function($allowed=false,$key='',$id=0){return $id?current_user_can('edit_post',(int)$id):current_user_can('edit_posts');},'sanitize_callback'=>'sanitize_text_field']);
 $ids[$type]=['pub'=>insert_fixture($type,'publish','','PUBLIC_MARKER_'.$type),'lock'=>insert_fixture($type,'publish','fixture-password','PRIVATE_MARKER_'.$type),'draft'=>insert_fixture($type,'draft','','DRAFT_MARKER_'.$type)];
}
ck('exact WP/PHP/Yoast',get_bloginfo('version')==='7.1.4'&&PHP_VERSION==='8.0.30'&&defined('WPSEO_VERSION')&&WPSEO_VERSION==='28.9');
wp_set_current_user(0);
$before=[];
foreach($ids as $type=>$a){
 $base='/wp/v2/'.$type;$r=request($base.'/'.$a['lock']);$d=$r->get_data();
 ck($type.' baseline WP protected body blank',$r->get_status()===200&&($d['content']['rendered']??null)==='');
 ck($type.' baseline registered meta exposed',($d['meta']['pdb_fixture_meta']??null)==='PRIVATE_MARKER_'.$type);
 $r=request($base.'/'.$a['pub']);$before[$type]=$r->get_data();ck($type.' baseline public meta present',($before[$type]['meta']['pdb_fixture_meta']??null)==='PUBLIC_MARKER_'.$type);
}
require __DIR__.'/rest-privacy.php';
foreach($ids as $type=>$a){
 $base='/wp/v2/'.$type;
 $r=request($base.'/'.$a['lock']);$d=$r->get_data();
 ck($type.' locked response minimized',$r->get_status()===200&&($d['id']??null)===$a['lock']&&!array_key_exists('meta',$d)&&!array_key_exists('yoast_head',$d)&&strpos(json_encode($d),'PRIVATE_MARKER_')===false);
 ck($type.' locked response no links',!$r->get_links());
 $r=request($base.'/'.$a['lock'],['_fields'=>'meta']);ck($type.' meta-only redacted',strpos(json_encode($r->get_data()),'PRIVATE_MARKER_')===false&&!isset($r->get_data()['meta']));
 $r=request($base.'/'.$a['lock'],['password'=>'fixture-password']);ck($type.' password not editorial REST',strpos(json_encode($r->get_data()),'PRIVATE_MARKER_')===false);
 $r=request($base);$list=$r->get_data();$listids=array_column($list,'id');ck($type.' public collection excludes locked/draft',$r->get_status()===200&&in_array($a['pub'],$listids,true)&&!in_array($a['lock'],$listids,true)&&!in_array($a['draft'],$listids,true));
 $r=request($base.'/'.$a['pub']);ck($type.' public data unchanged',$r->get_status()===200&&$r->get_data()===$before[$type]);
 $r=request($base.'/'.$a['lock'],['context'=>'edit']);ck($type.' anonymous edit denied',$r->get_status()>=400);
 $r=request($base.'/'.$a['draft']);ck($type.' anonymous draft denied',$r->get_status()>=400);
 wp_set_current_user(get_user_by('login','lab-admin')->ID);
 $r=request($base.'/'.$a['lock'],['context'=>'edit']);ck($type.' editor meta retained',$r->get_status()===200&&($r->get_data()['meta']['pdb_fixture_meta']??null)==='PRIVATE_MARKER_'.$type);
 $r=request($base,['context'=>'edit','status'=>'publish']);ck($type.' editor collection retains locked',$r->get_status()===200&&in_array($a['lock'],array_column($r->get_data(),'id'),true));
 wp_set_current_user(0);
}
echo "RESULT $n real WordPress REST fixture checks, 0 failed\n";
