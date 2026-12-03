<?php
// Only inside disposable CI WordPress; two bounded public GET probes, no cookies.
if(PHP_SAPI!=='cli'||getenv('PDBDIAG_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
$n=0;$fail=0;
function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
$admin=get_user_by('login','pdb-ci-admin');if(!$admin)exit(2);
wp_set_current_user($admin->ID);
$host=PDB_Diagnostics::HOST;$home='https://'.$host.'/';$sitemap=$home.'sitemap_index.xml';
gate('public DNS gate',PDB_Diagnostics::dns_ok());
gate('WordPress HTTPS URL validation',wp_http_validate_url($home)===$home);
gate('WordPress unsafe private URL rejected',wp_http_validate_url('https://127.0.0.1/')===false);
$seen=[];
add_filter('http_request_args',function($args,$url)use(&$seen,$host){
    if(parse_url($url,PHP_URL_HOST)===$host)$seen[]=['url'=>$url,'method'=>$args['method']??'GET','sslverify'=>$args['sslverify']??null,'redirection'=>$args['redirection']??null,'reject_unsafe_urls'=>$args['reject_unsafe_urls']??null,'timeout'=>$args['timeout']??null,'limit_response_size'=>$args['limit_response_size']??null,'cookies_empty'=>empty($args['cookies']),'authorization_header'=>isset($args['headers']['Authorization'])||isset($args['headers']['authorization'])];
    return $args;
},PHP_INT_MAX,2);
foreach(['http-audit'=>$home,'sitemap-audit'=>$sitemap] as $ability=>$url){
    $r=wp_get_ability('pdbdiag/'.$ability)->execute(['url'=>$url,'limit'=>5]);
    if(is_wp_error($r)){echo 'OBSERVATION '.$ability.' WP error '.$r->get_error_code().PHP_EOL;gate($ability.' actual response',false);continue;}
    $summary=array_intersect_key($r,array_flip(['verified','status','final_url','chain','truncated','content_type','body_sha256','error','transport_code','transport_kind','xml_parsed','sitemap_structure_valid','sitemap_error','total']));
    if(isset($r['html']))$summary['html_parsed']=$r['html']['parsed']??false;
    echo 'HTTP OBSERVATION '.$ability.' '.json_encode($summary,JSON_UNESCAPED_SLASHES).PHP_EOL;
    gate($ability.' actual HTTP response',($r['verified']??false)===true&&isset($r['status']));
    gate($ability.' HTTP 200 nontruncated hashed body',($r['status']??0)===200&&($r['truncated']??true)===false&&is_string($r['body_sha256']??null));
    gate($ability.' actual parser', $ability==='http-audit'?($r['html']['parsed']??false)===true:($r['sitemap_structure_valid']??false)===true);
}
gate('at least two actual HTTP calls',count($seen)>=2);
foreach($seen as $i=>$arg){
    gate('actual request safeguards '.($i+1),$arg['method']==='GET'&&$arg['sslverify']===true&&$arg['redirection']===0&&$arg['reject_unsafe_urls']===true&&$arg['timeout']===4&&$arg['limit_response_size']===1048577&&$arg['cookies_empty']&&!$arg['authorization_header']);
}
echo "HTTP RESULT $n checks, $fail failed\n";
exit($fail?1:0);
