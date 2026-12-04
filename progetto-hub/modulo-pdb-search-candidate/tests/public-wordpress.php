<?php
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
require_once WP_PLUGIN_DIR.'/pdb-atlas-preview/pdb-atlas-preview.php';
require_once WP_PLUGIN_DIR.'/pdb-atlas-preview/interface.php';
global $wpdb,$wp_query,$wp_rewrite;
$n=0;$fail=0;function ck($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
foreach(PDB_B02_Search::TYPES as $t)register_post_type($t,['public'=>true,'show_ui'=>false,'rewrite'=>['slug'=>$t]]);
register_taxonomy('pdb_family','pdb_plant',['public'=>true]);
$wp_rewrite->set_permalink_structure('/%postname%/');
require_once get_stylesheet_directory().'/functions.php';
$wp_query=new WP_Query(['page_id'=>131]);$GLOBALS['wp_the_query']=$wp_query;$wp_query->the_post();
wp_set_current_user(0);
$c='PDB_B02_Preview';
$_SERVER['HTTP_HOST']='pdbb02.test';$_SERVER['SERVER_NAME']='pdbb02.test';$_SERVER['REQUEST_METHOD']='GET';
function request_state($raw){global $_GET;$_SERVER['QUERY_STRING']=$raw;$_SERVER['REQUEST_URI']='/atlante/'.($raw!==''?'?'.$raw:'');parse_str($raw,$_GET);PDB_B02_Preview::$active=false;PDB_B02_Preview::$public_mode=false;PDB_B02_Preview::$state=[];PDB_B02_Preview::$route=[];}
ck('clean public route parser',$c::public_state('')===[]);
ck('header search bridge',$c::public_state('atlas_q=Fico')===['q'=>'Fico']);
ck('public namespaced search',$c::public_state('pdb_search%5Bq%5D=Fico&pdb_search%5Btype%5D=pdb_plant')===['q'=>'Fico','type'=>'pdb_plant']);
foreach(['pdb_search[q]=one&pdb_search%5Bq%5D=two','pdb_search[q][]=one','pdb_search[x]=one','pdb_search[q]=%ZZ','pdb_search[q]=%00','pdb_search[q]=%FF','pdb_search[q]='.str_repeat('a',481),'atlas_q=Fico&atlas_area=pdb_plant','pdb_atlas_preview=1&pdb_atlas_nonce=invalid000','atlas_q=Fico&pdb_search[type]=pdb_plant','pdb_search=q','pdb.search[q]=q'] as $i=>$bad)ck('public parser rejects unsupported '.$i,$c::public_state($bad)===null);
request_state('atlas_area=all');$c::public_gate();ck('unsupported legacy route unchanged',!$c::$active);
request_state('pdb_atlas_preview=1');$c::public_gate();ck('public gate never opens private flag',!$c::$active);
request_state('');$_SERVER['REQUEST_METHOD']='POST';$c::public_gate();ck('public gate GET HEAD only',!$c::$active);$_SERVER['REQUEST_METHOD']='GET';
add_filter('wp_die_handler',static function(){return static function($msg,$title,$args){throw new RuntimeException('deny:'.($args['response']??0));};});
request_state('pdb_search[q]=one&pdb_search[q]=two');$bad=false;try{$c::public_gate();}catch(RuntimeException $e){$bad=$e->getMessage()==='deny:400';}ck('malformed public namespaced request denied',$bad&&!$c::$active);
// The disposable WordPress was installed with public=false. Verify that
// the adapter respects BOTH existing visibility settings, then emulate production.
request_state('');
ck('fixture initially private',(string)get_option('blog_public')==='0');
$privateRobots=apply_filters('wp_robots',[]);
$c::public_gate();
ck('private visibility retained',apply_filters('wp_robots',[])===$privateRobots&&!empty($privateRobots['noindex']));
update_option('blog_public',1);
request_state('');
$publicRobots=apply_filters('wp_robots',[]);
ck('public fixture baseline allows indexing',empty($publicRobots['noindex']));
$c::public_gate();
ck('public visibility option unchanged',(string)get_option('blog_public')==='1'&&apply_filters('wp_robots',[])===$publicRobots);
ck('anonymous public root enabled',$c::$active&&$c::$public_mode&&!is_user_logged_in());
ck('root canonical retained',apply_filters('wpseo_canonical','https://example.invalid/atlante/')==='https://example.invalid/atlante/');
ck('root not forced noindex',empty(apply_filters('wp_robots',[])['noindex']));
ob_start();include $c::template('old.php');$html=ob_get_clean();
ck('anonymous root rendered',strpos($html,'pdb-b02-landing')!==false&&strpos($html,'Fico fixture')!==false&&strpos($html,'PUBLIC CATALOG FIXTURE')===false);
ck('public root has no preview secrets or banner',strpos($html,'pdb_atlas_nonce')===false&&strpos($html,'Anteprima riservata agli amministratori')===false);
ck('public root five sections',substr_count($html,'class="pdb-b02-section-link"')===5);
ck('public root one H1 and main',preg_match_all('/<h1\b/i',$html)===1&&preg_match_all('/<main\b/i',$html)===1);
request_state('atlas_q=Fico');$c::public_gate();ck('header search public enabled',$c::$active&&$c::$state['q']==='Fico'&&$c::$route===[]);
ck('filtered canonical root',apply_filters('wpseo_canonical','https://example.invalid/')===get_permalink(131));
ck('filtered noindex follow',!empty(apply_filters('wp_robots',[])['noindex'])&&!empty(apply_filters('wp_robots',[])['follow']));
ck('filtered redirect disabled',apply_filters('redirect_canonical','https://example.invalid/')===false);
ob_start();include $c::template('old.php');$html=ob_get_clean();
ck('public search renders result without nonce',strpos($html,'Fico fixture')!==false&&strpos($html,'pdb_atlas_nonce')===false&&strpos($html,'pdb-b02-landing')===false);
ck('public reset returns clean URL',strpos($html,'/atlante/">Azzera filtri')!==false);
// B04-L03: exact legacy aliases only, preserving existing namespace and private guard.
foreach(['pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source'] as $type){
    ck('legacy exact type parser '.$type,$c::public_state('atlas_area='.$type)===['type'=>$type]);
    request_state('atlas_area='.$type);$c::public_gate();
    ck('legacy exact type gate '.$type,$c::$active&&$c::$public_mode&&$c::$state===['type'=>$type]&&$c::$route===[]);
}
foreach(['atlas_q=Fico&atlas_area=all','atlas_area=all&atlas_q=Fico','atlas%5Fq=Fico&atlas%5Farea=all'] as $raw){
    ck('hero alias parser '.$raw,$c::public_state($raw)===['q'=>'Fico']);
    request_state($raw);$c::public_gate();ck('hero alias gate '.$raw,$c::$active&&$c::$state===['q'=>'Fico']);
}
ck('hero Unicode retained',$c::public_state('atlas_area=all&atlas_q='.rawurlencode('זַיִת'))===['q'=>'זַיִת']);
ck('hero encoded literal ampersand',$c::public_state('atlas_q=A%26B&atlas_area=all')===['q'=>'A&B']);
ck('hero max bytes accepted',$c::public_state('atlas_q='.str_repeat('a',480).'&atlas_area=all')===['q'=>str_repeat('a',480)]);
ck('header empty legacy semantic unchanged',$c::public_state('atlas_q=')===['q'=>'']);
foreach(['atlas_area=all','atlas_area=','atlas_area=unknown','atlas_area=PDB_PLANT','atlas_area[]=pdb_plant','atlas_area=pdb_plant&atlas_area=pdb_plant','atlas_area=pdb_plant&atlas%5Farea=pdb_quote','atlas_q=a&atlas%5Fq=b&atlas_area=all','atlas_area=pdb_plant&atlas_q=Fico','atlas_q=Fico&atlas_area=all&utm_source=test','atlas_area=pdb_plant&utm_source=test','atlas_q=&atlas_area=all','atlas_q=+&atlas_area=all','atlas_q=%00&atlas_area=all','atlas_q=%FF&atlas_area=all','atlas_q=%ZZ&atlas_area=all','atlas_q='.str_repeat('a',481).'&atlas_area=all','atlas_area=pdb_plant&pdb_search[type]=pdb_plant','atlas_area=all&pdb_search[q]=Fico','atlas_q=Fico&atlas_area=all&pdb_atlas_preview=1','atlas_area=pdb_plant&page=2','atlas_area=pdb_plant&','atlas_area=pdb_plant&atlas_q','atlas.area=pdb_plant'] as $i=>$raw)ck('legacy unsupported '.$i,$c::public_state($raw)===null);
foreach(['atlas_area=all','atlas_area=pdb_plant&atlas_q=Fico','atlas_area=pdb_plant&utm_source=test','atlas_q=&atlas_area=all','atlas_area=pdb_plant&atlas_area=pdb_quote'] as $i=>$raw){request_state($raw);$c::public_gate();ck('legacy fallback '.$i,!$c::$active);}
request_state('atlas_q=Fico&atlas_area=all');$c::public_gate();ob_start();include $c::template('old.php');$html=ob_get_clean();
ck('hero exact alias renders matching result',strpos($html,'Fico fixture')!==false&&strpos($html,'pdb-b02-landing')===false&&strpos($html,'pdb_atlas_nonce')===false);
ck('hero alias reset clean URL',strpos($html,'/atlante/">Azzera filtri')!==false);
request_state('atlas_area=pdb_plant');$c::public_gate();ob_start();include $c::template('old.php');$html=ob_get_clean();
ck('type alias renders plant fixture',strpos($html,'Fico fixture')!==false&&strpos($html,'pdb-b02-landing')===false);
ck('alias filtered noindex follow',!empty(apply_filters('wp_robots',[])['noindex'])&&!empty(apply_filters('wp_robots',[])['follow']));
ck('alias filtered canonical root',apply_filters('wpseo_canonical','https://example.invalid/')===get_permalink(131));
request_state('atlas_area=pdb_plant&pdb_atlas_preview=1');$c::public_gate();ck('legacy alias never bypasses private flag',!$c::$active);
request_state('atlas_area=pdb_plant');$_SERVER['REQUEST_METHOD']='POST';$c::public_gate();ck('legacy alias never handles POST',!$c::$active);$_SERVER['REQUEST_METHOD']='GET';
echo "PUBLIC WP RESULT $n checks, $fail failed\n";exit($fail?1:0);
