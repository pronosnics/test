<?php
if(PHP_SAPI!=='cli'||getenv('PDBDIAG_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
$n=0;$fail=0;
function gate($label,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$label.PHP_EOL;}
$admin=get_user_by('login','pdb-ci-admin');$subscriber=get_user_by('login','pdb-ci-subscriber');
if(!$admin||!$subscriber)exit(2);
wp_set_current_user($admin->ID);
register_post_type('pdb_term',['public'=>true]);
$ability=wp_get_ability('pdbdiag/link-inventory');
gate('registered',$ability instanceof WP_Ability);
if(!$ability)exit(1);
$exec=wp_get_ability('mcp-adapter/execute-ability');
$body='<p><a href="/atlante/?a=1&amp;b=2">x</a><a href="/atlante/?a=1&amp;b=2">repeat</a><a href="#lemma">λέξη</a><area href="/area/"><a href>empty</a><a href="'.str_repeat('z',2049).'">oversize</a></p><!-- <a href="/fake-comment/"> --><script>var s="<a href=/fake-script/>";</script>';
$first=wp_insert_post(['post_type'=>'pdb_term','post_status'=>'publish','post_title'=>'Fixture links','post_content'=>wp_slash($body)],true);
$second=wp_insert_post(['post_type'=>'pdb_term','post_status'=>'publish','post_title'=>'Second','post_content'=>'<a href="/second/">x</a>'],true);
$draft=wp_insert_post(['post_type'=>'pdb_term','post_status'=>'draft','post_title'=>'Draft','post_content'=>'<a href="/secret-draft/">x</a>'],true);
$protected=wp_insert_post(['post_type'=>'pdb_term','post_status'=>'publish','post_password'=>'fixture-password','post_title'=>'Protected','post_content'=>'<a href="/secret-protected/">x</a>'],true);
if(is_wp_error($first)||is_wp_error($second)||is_wp_error($draft)||is_wp_error($protected))exit(2);
$stored=get_post($first)->post_content;
$before=hash('sha256',$stored);
foreach([0,$subscriber->ID] as $uid){
 wp_set_current_user($uid);gate('direct permission denied '.$uid,is_wp_error(PDB_Diagnostics::link_inventory(['type'=>'pdb_term'])));gate('ability denied '.$uid,is_wp_error($ability->execute(['type'=>'pdb_term'])));
}
wp_set_current_user($admin->ID);
gate('unknown keys rejected',is_wp_error(PDB_Diagnostics::link_inventory(['type'=>'pdb_term','foo'=>'bar'])));
gate('type allowlist',is_wp_error($ability->execute(['type'=>'attachment'])));
gate('limit cap',is_wp_error($ability->execute(['type'=>'pdb_term','limit'=>21])));
$writes=[];$watch=function($sql)use(&$writes){if(!preg_match('/^\s*(?:SELECT|SHOW|DESCRIBE|EXPLAIN)\b/i',$sql)){$writes[]=$sql;throw new RuntimeException('Unexpected non-read query');}return $sql;};
add_filter('query',$watch,999);
try{$r=$ability->execute(['type'=>'pdb_term','limit'=>1]);}finally{remove_filter('query',$watch,999);}
gate('first page cursor and ceiling',is_array($r)&&array_column($r['rows'],'id')===[$first]&&$r['next_after_id']===$first&&$r['max_id']===$second&&!$r['complete']);
if(!is_array($r)||empty($r['rows']))exit(1);
$links=$r['rows'][0]['hrefs'];$hrefs=array_column($links,'href');
gate('entity decoding and repeated href',count(array_filter($hrefs,function($v){return $v==='/atlante/?a=1&b=2';}))===2);
gate('anchor and area',in_array('#lemma',$hrefs,true)&&in_array('/area/',$hrefs,true));
gate('comment and script exclusion',!in_array('/fake-comment/',$hrefs,true)&&!in_array('/fake-script/',$hrefs,true));
gate('boolean and oversize flags',in_array('non_string',array_column($links,'issue'),true)&&in_array('oversize',array_column($links,'issue'),true));
gate('fingerprint unchanged',$r['rows'][0]['body_sha256']===$before&&hash('sha256',get_post($first)->post_content)===$before);
gate('no non-read queries',!$writes);
$third=wp_insert_post(['post_type'=>'pdb_term','post_status'=>'publish','post_title'=>'New after ceiling','post_content'=>'<a href="/new/">x</a>'],true);
$last=$ability->execute(['type'=>'pdb_term','after_id'=>$r['next_after_id'],'max_id'=>$r['max_id'],'limit'=>1]);
gate('last page excludes new draft protected',is_array($last)&&array_column($last['rows'],'id')===[$second]&&$last['complete']);
$overflow=wp_insert_post(['post_type'=>'pdb_term','post_status'=>'publish','post_title'=>'Overflow','post_content'=>str_repeat('<a href="/x/">x</a>',2001)],true);
$o=$ability->execute(['type'=>'pdb_term','after_id'=>$third,'max_id'=>$overflow]);
gate('blocked record does not advance',is_array($o)&&$o['blocked']['id']===$overflow&&$o['blocked']['reason']==='too_many_links'&&$o['next_after_id']===$third&&!$o['complete']);
$wide=wp_insert_post(['post_type'=>'pdb_term','post_status'=>'publish','post_title'=>'Budget','post_content'=>str_repeat('<a href="/'.str_repeat('z',1000).'">x</a>',100)],true);
$b=$ability->execute(['type'=>'pdb_term','after_id'=>$overflow,'max_id'=>$wide]);
gate('budget does not advance',is_array($b)&&$b['blocked']['reason']==='response_budget'&&$b['next_after_id']===$overflow&&!$b['complete']);
$empty=$ability->execute(['type'=>'pdb_term','after_id'=>$wide,'max_id'=>$wide]);
gate('empty complete',is_array($empty)&&$empty['complete']&&$empty['rows']===[]);
if($exec){$m=$exec->execute(['ability_name'=>'pdbdiag/link-inventory','parameters'=>['type'=>'pdb_term','limit'=>1]]);gate('adapter executes',is_array($m)&&($m['success']??false)&&($m['data']['rows'][0]['id']??0)===$first);}else gate('adapter available',false);
echo "LINK RESULT $n checks, $fail failed\n";
exit($fail?1:0);
