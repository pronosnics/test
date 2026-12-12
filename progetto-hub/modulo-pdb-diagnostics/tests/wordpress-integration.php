<?php
// Only inside disposable CI WordPress; never run on production.
if(PHP_SAPI!=='cli'||getenv('PDBDIAG_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
$n=0;$fail=0;
function gate($label,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$label.PHP_EOL;}
$admin=get_user_by('login','pdb-ci-admin');$subscriber=get_user_by('login','pdb-ci-subscriber');
if(!$admin||!$subscriber||!function_exists('wp_get_ability'))exit(2);
echo 'WORDPRESS '.get_bloginfo('version').' PHP '.PHP_VERSION.PHP_EOL;
$names=['health','theme-inventory','theme-read','navigation','hub-audit','http-audit','sitemap-audit','seo-inventory','link-inventory'];
$inputs=['health'=>[], 'theme-inventory'=>[], 'theme-read'=>['path'=>'header.php'], 'navigation'=>[], 'hub-audit'=>[], 'http-audit'=>['url'=>'https://'.PDB_Diagnostics::HOST.'/'], 'sitemap-audit'=>[],'seo-inventory'=>['kind'=>'pdb_source'],'link-inventory'=>['type'=>'pdb_source']];
$abilities=[];
wp_set_current_user($admin->ID);
gate('core category site exists',wp_has_ability_category('site'));
foreach($names as $name){$ability=wp_get_ability('pdbdiag/'.$name);gate('registered '.$name,$ability instanceof WP_Ability);if($ability)$abilities[$name]=$ability;}
if(count($abilities)!==9)exit(1);
foreach([0,$subscriber->ID,$admin->ID] as $uid){
    wp_set_current_user($uid);
    foreach($abilities as $name=>$ability){
        $permission=$ability->check_permissions($inputs[$name]);
        gate('permission '.$uid.' '.$name,$uid===$admin->ID?$permission===true:$permission!==true);
        if($uid!==$admin->ID)gate('execution denied '.$uid.' '.$name,is_wp_error($ability->execute($inputs[$name])));
    }
}
wp_set_current_user($admin->ID);
$health=$abilities['health']->execute([]);
gate('core health execution',is_array($health)&&($health['version']??'')==='0.1.3'&&($health['dom']??false)===true);
gate('closed input schema',is_wp_error($abilities['health']->execute(['unexpected'=>'value'])));
gate('required path validation',is_wp_error($abilities['theme-read']->execute([])));
gate('path enum validation',is_wp_error($abilities['theme-read']->execute(['path'=>'../wp-config.php'])));
gate('forbidden HTTP URL rejected',($abilities['http-audit']->execute(['url'=>'https://example.invalid/'])['error']??'')==='url_not_allowed');
gate('navigation snapshot real WP',is_array($abilities['navigation']->execute([])));
gate('hub audit real WP no hub module',is_array($abilities['hub-audit']->execute([])));
// Real SQL and permission fixture; no production site, no live HTTP.
register_post_type('pdb_source',['public'=>true,'rewrite'=>['slug'=>'fonti-bibliografiche']]);
$first=wp_insert_post(['post_type'=>'pdb_source','post_status'=>'publish','post_title'=>'Fixture Alpha']);
$second=wp_insert_post(['post_type'=>'pdb_source','post_status'=>'publish','post_title'=>'Fixture Beta']);
$draft=wp_insert_post(['post_type'=>'pdb_source','post_status'=>'draft','post_title'=>'SECRET_DRAFT']);
$protected=wp_insert_post(['post_type'=>'pdb_source','post_status'=>'publish','post_password'=>'fixture-password','post_title'=>'SECRET_PROTECTED']);
foreach([$first,$second] as $id){update_post_meta($id,'_yoast_wpseo_title','Fixture | Bibliografia biblica');update_post_meta($id,'_yoast_wpseo_metadesc','Testo…');}
$before=get_post_meta($first,'_yoast_wpseo_title',true);
$seo=$abilities['seo-inventory']->execute(['kind'=>'pdb_source','limit'=>1]);
gate('real WP SEO first page',is_array($seo)&&array_column($seo['rows'],'id')===[$first]&&!$seo['complete']&&$seo['upper_id']===$second);
if(is_array($seo)){
 $last=$abilities['seo-inventory']->execute(['kind'=>'pdb_source','after_id'=>$seo['next_after_id'],'upper_id'=>$seo['upper_id'],'limit'=>1]);
 gate('real WP SEO final page',is_array($last)&&array_column($last['rows'],'id')===[$second]&&$last['complete']);
 gate('Yoast absent explicit',($seo['indexable_state']??'')==='unavailable');
 gate('metadata unchanged',get_post_meta($first,'_yoast_wpseo_title',true)===$before);
 gate('saved flags and fingerprint',in_array('generic_title_candidate',$seo['rows'][0]['flags'],true)&&strlen($seo['rows'][0]['saved_sha256'])===64&&!$seo['public_http_verified']);
}
// Explicit indexable fixture: verifies query compatibility, not the Yoast plugin itself.
global $wpdb;$t=$wpdb->prefix.'yoast_indexable';
$wpdb->query("CREATE TABLE $t (id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,object_id BIGINT UNSIGNED,object_type VARCHAR(32),object_sub_type VARCHAR(32),post_status VARCHAR(32),title TEXT,description TEXT,canonical TEXT,permalink TEXT,is_robots_noindex TINYINT,is_robots_nofollow TINYINT)");
$wpdb->insert($t,['object_id'=>$first,'object_type'=>'post','object_sub_type'=>'pdb_source','post_status'=>'publish','title'=>'Fixture indexed','description'=>'Indexed text','is_robots_noindex'=>1,'is_robots_nofollow'=>0]);
$writes=[];$watch=function($sql)use(&$writes){if(!preg_match('/^\s*(?:SELECT|SHOW|DESCRIBE|EXPLAIN)\b/i',$sql)){$writes[]=$sql;throw new RuntimeException('Unexpected non-read query during SEO inventory');}return $sql;};
add_filter('query',$watch,999);
try{$indexed=$abilities['seo-inventory']->execute(['kind'=>'pdb_source','limit'=>2]);}finally{remove_filter('query',$watch,999);}
gate('real WP indexable fixture read',is_array($indexed)&&$indexed['indexable_state']==='read'&&$indexed['rows'][0]['indexable']['title']==='Fixture indexed'&&in_array('noindex_candidate',$indexed['rows'][0]['flags'],true));
gate('no non-read queries during inventory',!$writes);
$wpdb->query("DROP TABLE $t");

gate('SEO malformed input rejected',is_wp_error($abilities['seo-inventory']->execute(['kind'=>'post'])));

$discover=wp_get_ability('mcp-adapter/discover-abilities');$info=wp_get_ability('mcp-adapter/get-ability-info');$exec=wp_get_ability('mcp-adapter/execute-ability');
gate('adapter meta abilities registered',!!$discover&&!!$info&&!!$exec);
if($discover&&$info&&$exec){
    $d=$discover->execute();$found=[];
    if(is_array($d))foreach(($d['abilities']??[]) as $item)if(isset($item['name'])&&strpos($item['name'],'pdbdiag/')===0)$found[]=$item['name'];
    gate('MCP discovers nine candidate abilities',count(array_unique($found))===9);
    $i=$info->execute(['ability_name'=>'pdbdiag/health']);
    gate('MCP gets health schema',is_array($i)&&($i['name']??'')==='pdbdiag/health'&&isset($i['input_schema']));
    $result=$exec->execute(['ability_name'=>'pdbdiag/health','parameters'=>[]]);
    gate('MCP admin health execution',is_array($result)&&($result['success']??false)&&($result['data']['version']??'')==='0.1.3');
    wp_set_current_user($subscriber->ID);
    $result=$exec->execute(['ability_name'=>'pdbdiag/health','parameters'=>[]]);
    gate('MCP subscriber denied',is_wp_error($result)||(is_array($result)&&($result['success']??true)===false));
    wp_set_current_user(0);
    $result=$exec->execute(['ability_name'=>'pdbdiag/health','parameters'=>[]]);
    gate('MCP anonymous denied',is_wp_error($result)||(is_array($result)&&($result['success']??true)===false));
}
echo "WP RESULT $n checks, $fail failed\n";
exit($fail?1:0);
