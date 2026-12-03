<?php
// Only inside disposable CI WordPress; never run on production.
if(PHP_SAPI!=='cli'||getenv('PDBDIAG_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
$n=0;$fail=0;
function gate($label,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$label.PHP_EOL;}
$admin=get_user_by('login','pdb-ci-admin');$subscriber=get_user_by('login','pdb-ci-subscriber');
if(!$admin||!$subscriber||!function_exists('wp_get_ability'))exit(2);
echo 'WORDPRESS '.get_bloginfo('version').' PHP '.PHP_VERSION.PHP_EOL;
$names=['health','theme-inventory','theme-read','navigation','hub-audit','http-audit','sitemap-audit'];
$inputs=['health'=>[], 'theme-inventory'=>[], 'theme-read'=>['path'=>'header.php'], 'navigation'=>[], 'hub-audit'=>[], 'http-audit'=>['url'=>'https://'.PDB_Diagnostics::HOST.'/'], 'sitemap-audit'=>[]];
$abilities=[];
wp_set_current_user($admin->ID);
gate('core category site exists',wp_has_ability_category('site'));
foreach($names as $name){$ability=wp_get_ability('pdbdiag/'.$name);gate('registered '.$name,$ability instanceof WP_Ability);if($ability)$abilities[$name]=$ability;}
if(count($abilities)!==7)exit(1);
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
gate('core health execution',is_array($health)&&($health['version']??'')==='0.1.1'&&($health['dom']??false)===true);
gate('closed input schema',is_wp_error($abilities['health']->execute(['unexpected'=>'value'])));
gate('required path validation',is_wp_error($abilities['theme-read']->execute([])));
gate('path enum validation',is_wp_error($abilities['theme-read']->execute(['path'=>'../wp-config.php'])));
gate('forbidden HTTP URL rejected',($abilities['http-audit']->execute(['url'=>'https://example.invalid/'])['error']??'')==='url_not_allowed');
gate('navigation snapshot real WP',is_array($abilities['navigation']->execute([])));
gate('hub audit real WP no hub module',is_array($abilities['hub-audit']->execute([])));
$discover=wp_get_ability('mcp-adapter/discover-abilities');$info=wp_get_ability('mcp-adapter/get-ability-info');$exec=wp_get_ability('mcp-adapter/execute-ability');
gate('adapter meta abilities registered',!!$discover&&!!$info&&!!$exec);
if($discover&&$info&&$exec){
    $d=$discover->execute();$found=[];
    if(is_array($d))foreach(($d['abilities']??[]) as $item)if(isset($item['name'])&&strpos($item['name'],'pdbdiag/')===0)$found[]=$item['name'];
    gate('MCP discovers seven candidate abilities',count(array_unique($found))===7);
    $i=$info->execute(['ability_name'=>'pdbdiag/health']);
    gate('MCP gets health schema',is_array($i)&&($i['name']??'')==='pdbdiag/health'&&isset($i['input_schema']));
    $result=$exec->execute(['ability_name'=>'pdbdiag/health','parameters'=>[]]);
    gate('MCP admin health execution',is_array($result)&&($result['success']??false)&&($result['data']['version']??'')==='0.1.1');
    wp_set_current_user($subscriber->ID);
    $result=$exec->execute(['ability_name'=>'pdbdiag/health','parameters'=>[]]);
    gate('MCP subscriber denied',is_wp_error($result)||(is_array($result)&&($result['success']??true)===false));
    wp_set_current_user(0);
    $result=$exec->execute(['ability_name'=>'pdbdiag/health','parameters'=>[]]);
    gate('MCP anonymous denied',is_wp_error($result)||(is_array($result)&&($result['success']??true)===false));
}
echo "WP RESULT $n checks, $fail failed\n";
exit($fail?1:0);
