<?php
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
require_once ABSPATH.'wp-admin/includes/plugin.php';
$plugin='pdb-atlas-preview/pdb-atlas-preview.php';
if(!is_plugin_active($plugin)){
    $error=activate_plugin($plugin,'',false,true);
    if(is_wp_error($error))throw new RuntimeException('plugin activation fixture: '.$error->get_error_message());
}
require_once WP_PLUGIN_DIR.'/pdb-atlas-preview/pdb-atlas-preview.php';
require_once WP_PLUGIN_DIR.'/pdb-atlas-preview/interface.php';
global $wpdb,$wp_query,$wp_rewrite;
$n=0;$fail=0;function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
foreach(PDB_B02_Search::TYPES as $t)register_post_type($t,['public'=>true,'show_ui'=>false,'rewrite'=>['slug'=>$t]]);
register_taxonomy('pdb_family','pdb_plant',['public'=>true]);
$wp_rewrite->set_permalink_structure('/%postname%/');
$page=wp_insert_post(['import_id'=>131,'post_type'=>'page','post_status'=>'publish','post_title'=>'Atlante pubblico','post_name'=>'atlante','post_content'=>'PUBLIC CATALOG FIXTURE'],true);
if($page!==131)throw new RuntimeException('fixture page');
$plant=wp_insert_post(['post_type'=>'pdb_plant','post_status'=>'publish','post_title'=>'Fico fixture','post_name'=>'fico-fixture'],true);
update_post_meta($plant,'pdb_scientific_name','Ficus carica');
// Disposable pages and image metadata, never real uploads.
$cover_ids=[];
foreach([778,8770,8771,8772,8773,8774,8775,8776,8767] as $hub){
    $id=wp_insert_post(['import_id'=>$hub,'post_type'=>'page','post_status'=>'publish','post_title'=>'Percorso fixture '.$hub,'post_name'=>'percorso-fixture-'.$hub,'post_excerpt'=>'Descrizione fixture '.$hub],true);
    if($id!==$hub)throw new RuntimeException('fixture hub id');
    if($hub===8767)continue;
}
foreach([778,8770,8771,8772,8773,8774,8775,8776] as $hub){
    $aid=wp_insert_attachment(['post_title'=>'Cover fixture '.$hub,'post_mime_type'=>'image/png','post_status'=>'inherit','post_parent'=>$hub,'guid'=>home_url('/wp-content/uploads/cover-fixture-'.$hub.'.png')],false,$hub,true);
    if(is_wp_error($aid))throw new RuntimeException('fixture attachment');
    update_post_meta($aid,'_wp_attached_file','cover-fixture-'.$hub.'.png');
    update_post_meta($aid,'_wp_attachment_metadata',['width'=>600,'height'=>480,'file'=>'cover-fixture-'.$hub.'.png','sizes'=>[]]);
    update_post_meta($aid,'_wp_attachment_image_alt','Illustrazione fixture '.$hub);
    update_post_meta($hub,'_thumbnail_id',$aid);
    $cover_ids[$hub]=$aid;
}
switch_theme(PDB_B02_Preview::THEME);
if(function_exists('wp_set_template_globals'))wp_set_template_globals();
require_once get_stylesheet_directory().'/functions.php';
$wp_query=new WP_Query(['page_id'=>131]);$GLOBALS['wp_the_query']=$wp_query;
$wp_query->the_post();
$admin=get_user_by('login','pdb-ci-admin');if(!$admin)throw new RuntimeException('fixture admin');
wp_set_current_user($admin->ID);
$_SERVER['SERVER_NAME']='pdbb02.test';$_SERVER['HTTP_HOST']='pdbb02.test';$_SERVER['REQUEST_URI']='/atlante/';
$_SERVER['REQUEST_METHOD']='GET';
$_GET=[];$_SERVER['QUERY_STRING']='';
PDB_B02_Preview::gate();
gate('package active in disposable WordPress',is_plugin_active($plugin));
gate('normal public request left unchanged',!PDB_B02_Preview::$active&&PDB_B02_Preview::template('public.php')==='public.php');
gate('actual page and theme guard',is_page(131)&&PDB_B02_Preview::compatible());
add_filter('wp_die_handler',static function(){return static function($msg,$title,$args){throw new RuntimeException('deny:'.($args['response']??0));};});
function denied(){try{PDB_B02_Preview::gate();return false;}catch(RuntimeException $e){return $e->getMessage()==='deny:403';}}
$nonce=wp_create_nonce(PDB_B02_Preview::ACTION);
$raw='pdb_atlas_preview=1&pdb_atlas_nonce='.$nonce.'&pdb_search%5Bq%5D=Fico&pdb_search%5Btype%5D=pdb_plant';
parse_str($raw,$_GET);$_SERVER['QUERY_STRING']=$raw;
wp_set_current_user(0);
gate('anonymous preview denied',denied()&&!PDB_B02_Preview::$active);
$subscriber=wp_create_user('fixture-subscriber',wp_generate_password(),'subscriber@example.invalid');
wp_set_current_user($subscriber);
gate('subscriber preview denied',denied()&&!PDB_B02_Preview::$active);
wp_set_current_user($admin->ID);
$_SERVER['QUERY_STRING']='pdb_atlas_preview=1&pdb_atlas_nonce=invalid000';
gate('invalid nonce denied',denied()&&!PDB_B02_Preview::$active);
$_SERVER['QUERY_STRING']=$raw.'&pdb_search[q]=duplicate';
gate('duplicate raw key denied',denied()&&!PDB_B02_Preview::$active);
$_SERVER['QUERY_STRING']=$raw;$_SERVER['REQUEST_METHOD']='POST';
gate('POST denied',denied()&&!PDB_B02_Preview::$active);
$_SERVER['REQUEST_METHOD']='GET';
PDB_B02_Preview::gate();
gate('admin nonce authorizes preview',PDB_B02_Preview::$active&&PDB_B02_Preview::$state['q']==='Fico');
gate('preview noindex core robots',apply_filters('wp_robots',['index'=>true])===['noindex'=>true,'nofollow'=>true,'noarchive'=>true]);
gate('preview canonical suppressed',apply_filters('wpseo_canonical','https://example.invalid/')===false&&apply_filters('redirect_canonical','https://example.invalid/')===false);
gate('private cache directive',defined('DONOTCACHEPAGE')&&DONOTCACHEPAGE);
gate('template resolves only to candidate',PDB_B02_Preview::template('public.php')===WP_PLUGIN_DIR.'/pdb-atlas-preview/preview-template.php');
$queries=[];$nonselect_traces=[];
add_filter('query',function($sql)use(&$queries,&$nonselect_traces){
    $queries[]=$sql;
    if(!preg_match('/^\s*SELECT\b/i',$sql)){
        preg_match('/VALUES\s*\(\s*[\x27\x22]([A-Za-z0-9_-]+)[\x27\x22]/i',$sql,$key);
        $trace=array_column(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS,20),'function');
        $nonselect_traces[]=['key'=>$key[1]??'unidentified','functions'=>$trace];
    }
    return $sql;
},PHP_INT_MAX);
$start=hrtime(true);
$direct=PDB_B02_Interface::wordpress($wpdb,PDB_B02_Presentation::local_url(get_permalink(131),home_url('/')),PDB_B02_Preview::$state,PDB_B02_Preview::$route);
$direct_nonselect=array_filter($queries,static function($x){return !preg_match('/^\s*SELECT\b/i',$x);});
gate('candidate direct render SELECT only',count($direct_nonselect)===0&&strpos($direct,'Fico fixture')!==false);
echo 'DIRECT OBSERVATION '.count($queries).' queries, '.round((hrtime(true)-$start)/1000000,2).' ms'.PHP_EOL;
$queries=[];$nonselect_traces=[];
$start=hrtime(true);
ob_start();include PDB_B02_Preview::template('public.php');$html=ob_get_clean();
gate('actual theme shell and candidate body',strpos($html,'pdb-shell')!==false&&strpos($html,'pdb-shell-footer')!==false&&strpos($html,'Fico fixture')!==false&&strpos($html,'<i>Ficus carica</i>')!==false);
gate('public content not rendered inside private preview',strpos($html,'PUBLIC CATALOG FIXTURE')===false);
gate('actual skip-link id unique',substr_count($html,'id="contenuto"')===1);
gate('actual one main landmark',preg_match_all('/<main\b/i',$html)===1);
gate('single primary heading',preg_match_all('/<h1\b/i',$html)===1);
gate('preview form and reset preserve nonce',strpos($html,'name="pdb_atlas_nonce" value="'.$nonce.'"')!==false&&strpos($html,'pdb_atlas_nonce='.$nonce)!==false);
gate('actual robots noindex metadata',preg_match('/<meta[^>]+name=["\']robots["\'][^>]+content=["\'][^"\']*noindex/i',$html)===1);
$nonselect=array_filter($queries,static function($x){return !preg_match('/^\s*SELECT\b/i',$x);});
foreach($nonselect as $sql){preg_match('/^\s*(\w+)(?:\s+(?:INTO|FROM|TABLE))?\s+`?([A-Za-z0-9_]+)`?/i',$sql,$m);echo 'NONSELECT '.($m[1]??'unknown').' '.($m[2]??'unknown').PHP_EOL; if(preg_match('/(?:option_name|meta_key)\s*=\s*[\x27\x22]([A-Za-z0-9_-]+)[\x27\x22]/i',$sql,$key))echo 'KEY '.$key[1].PHP_EOL;}
foreach($nonselect_traces as $trace)echo 'TRACE '.json_encode($trace).PHP_EOL;
$known=true;
foreach(array_values($nonselect) as $i=>$sql){
    $t=$nonselect_traces[$i]??[];
    $key=$t['key']??'';
    $functions=$t['functions']??[];
    $expected=($key==='theme_mods_'.PDB_B02_Preview::THEME&&in_array('wp_get_custom_css_post',$functions,true)&&in_array('set_theme_mod',$functions,true))
        ||($key==='_transient_wp_styles_for_blocks'&&in_array('wp_add_global_styles_for_blocks',$functions,true)&&in_array('set_transient',$functions,true));
    if(!$expected||!preg_match('/^\s*INSERT\s+INTO\s+\x60?'.preg_quote($wpdb->options,'/').'\x60?\s/i',$sql))$known=false;
}
gate('full shell no scientific writes; only identified WP core cache inserts',count($nonselect)<=2&&$known);
echo 'SHELL RENDER '.round((hrtime(true)-$start)/1000000,2).' ms; peak '.memory_get_peak_usage(true).' bytes'.PHP_EOL;
echo 'OBSERVATION '.(count($queries)-count($nonselect)).' SELECT and '.count($nonselect).' non-SELECT during rendered fixture'.PHP_EOL;
$landing=PDB_B02_Interface::wordpress($wpdb,PDB_B02_Presentation::local_url(get_permalink(131),home_url('/')),[],PDB_B02_Preview::$route);
gate('landing actual plant and no mixed results',strpos($landing,'pdb-b02-landing')!==false&&strpos($landing,'Fico fixture')!==false&&strpos($landing,'role="alert"')===false);
gate('landing five section links',substr_count($landing,'class="pdb-b02-section-link"')===5);
gate('landing public count from DB',strpos($landing,'1 scheda')!==false);
gate('landing no page navigation',strpos($landing,'Pagine dei risultati')===false);
gate('landing search keeps nonce',strpos($landing,'name="pdb_atlas_nonce" value="'.$nonce.'"')!==false);
gate('landing native GET',strpos($landing,'type="search"')!==false&&strpos($landing,'method="get"')!==false);
gate('eight actual thematic cards',substr_count($landing,'class="pdb-b02-path-card has-cover"')===8);
gate('eight existing cover alt labels',substr_count($landing,'alt="Illustrazione fixture ')===8);
gate('existing hub descriptions',strpos($landing,'Descrizione fixture 8776')!==false);
gate('hub index separate link',substr_count($landing,'class="pdb-b02-path-index"')===1);
gate('one landing heading',preg_match_all('/<h1\\b/i',$landing)===1);
gate('public page cover allowed',PDB_B02_Presentation::image(778,'page')!==null);
gate('page not treated as plant',PDB_B02_Presentation::image(778)===null);
wp_update_post(['ID'=>8770,'post_status'=>'draft']);
gate('draft hub cover rejected',PDB_B02_Presentation::image(8770,'page')===null);
wp_update_post(['ID'=>8771,'post_password'=>'fixture']);
gate('password hub cover rejected',PDB_B02_Presentation::image(8771,'page')===null);
wp_update_post(['ID'=>$cover_ids[8772],'post_parent'=>8770]);
gate('nonpublic attachment parent rejected',PDB_B02_Presentation::image(8772,'page')===null);
$filtered=PDB_B02_Interface::wordpress($wpdb,PDB_B02_Presentation::local_url(get_permalink(131),home_url('/')),[],PDB_B02_Preview::$route);
gate('draft and protected paths omitted',strpos($filtered,'Descrizione fixture 8770')===false&&strpos($filtered,'Descrizione fixture 8771')===false);
gate('invalid cover not substituted',strpos($filtered,'Descrizione fixture 8772')!==false&&strpos($filtered,'alt="Illustrazione fixture 8772"')===false);
echo "PREVIEW WP RESULT $n checks, $fail failed\n";exit($fail?1:0);
