<?php
// CLI only, disposable WordPress/Yoast. This file is never packaged.
if(PHP_SAPI!=='cli'||getenv('PDBSEO_CI')!=='1')exit(1);
require '/var/www/html/wp-load.php';
require_once ABSPATH.'wp-admin/includes/plugin.php';
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/misc.php';
require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';
$n=0;function gate($name,$ok){global $n;$n++;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;if(!$ok)exit(1);}
$op=$argv[1]??'';
$slug='pdb-bibliographic-seo/pdb-bibliographic-seo.php';
if($op==='install'){
 wp_set_current_user(get_user_by('login','pdb-ci-admin')->ID);
 $u=new Plugin_Upgrader(new Automatic_Upgrader_Skin());
 gate('normal ZIP install',$u->install('/tmp/candidate.zip')===true);
 $a=activate_plugin($slug);gate('activation',!is_wp_error($a)&&is_plugin_active($slug));
 exit;
}
if($op==='deactivate'){
 wp_set_current_user(get_user_by('login','pdb-ci-admin')->ID);deactivate_plugins($slug);
 gate('deactivation succeeds',!is_plugin_active($slug));exit;
}
gate('Yoast exact version',defined('WPSEO_VERSION')&&WPSEO_VERSION==='28.9');
gate('core fixture selected version',PDBA_VERSION===getenv('PDBSEO_CORE_VERSION')&&in_array(PDBA_VERSION,['0.2.15','0.2.16'],true));
gate('adapter compatible',PDB_Bibliographic_SEO_Adapter::compatible());
gate('priority 36',has_filter('wpseo_title',[PDB_Bibliographic_SEO_Adapter::class,'title'])===36);
function make_post($type,$title,$extra=[]){
 $id=wp_insert_post(array_merge(['post_type'=>$type,'post_status'=>'publish','post_title'=>$title,'post_content'=>'Testo bibliografico già presente.'],$extra),true);
 gate('fixture created '.$type,!is_wp_error($id)&&$id>0);return $id;
}
function query_id($id){
 $p=get_post($id);
 $q=new WP_Query(['p'=>$id,'post_type'=>$p->post_type,'post_status'=>'any']);
 $GLOBALS['wp_query']=$GLOBALS['wp_the_query']=$q;
 $GLOBALS['post']=$q->post;
}
// Explicit Yoast title template: the production fallback is triggered by overlength templates.
$options=get_option('wpseo_titles',[]);$options['title-pdb_source']='%%title%% %%sep%% %%sitename%%';update_option('wpseo_titles',$options);
$long='Kew — Olea europaea L., nome accettato e distribuzione';
$pdbseo_source_id=make_post('pdb_source',$long);
update_post_meta($pdbseo_source_id,'pdb_title_full','Plants of the World Online: Olea europaea L.');
query_id($pdbseo_source_id);
gate('real singular',is_singular('pdb_source'));
$default=$long.' | Piante della Bibbia';
gate('original core short title',pdba_seo_title_fallback($default)==='Kew | Bibliografia biblica');
gate('combined filters improve title',apply_filters('wpseo_title',$default)===$long);
gate('preserve specific title',PDB_Bibliographic_SEO_Adapter::title('Olea europaea — Plants of the World Online')==='Olea europaea — Plants of the World Online');
gate('preserve existing description',apply_filters('wpseo_metadesc','Descrizione esistente.')==='Descrizione esistente.');
gate('preserve ellipsis',apply_filters('wpseo_metadesc','Testo con precauzioni…')==='Testo con precauzioni…');
gate('core nonempty fallback preserved',apply_filters('wpseo_metadesc','')==='Plants of the World Online: Olea europaea L.');
$before=get_post_meta($pdbseo_source_id);
$writes=[];$watch=function($sql)use(&$writes){if(!preg_match('/^\s*(SELECT|SHOW|DESCRIBE|EXPLAIN)\b/i',$sql)){$writes[]=$sql;throw new RuntimeException('Unexpected adapter write');}return $sql;};
add_filter('query',$watch,999);
try{$v=PDB_Bibliographic_SEO_Adapter::title('Kew | Bibliografia biblica');$d=PDB_Bibliographic_SEO_Adapter::description('');}finally{remove_filter('query',$watch,999);}
gate('adapter writes none',!$writes&&get_post_meta($pdbseo_source_id)===$before);
gate('empty description candidate is neutral',$d==='Fonte bibliografica: Plants of the World Online: Olea europaea L.');
update_post_meta($pdbseo_source_id,'_yoast_wpseo_title','Titolo manuale');
gate('manual title unchanged',PDB_Bibliographic_SEO_Adapter::title('Kew | Bibliografia biblica')==='Kew | Bibliografia biblica');
update_post_meta($pdbseo_source_id,'_yoast_wpseo_metadesc','Manual description');
gate('manual description not replaced',PDB_Bibliographic_SEO_Adapter::description('')==='');
delete_post_meta($pdbseo_source_id,'_yoast_wpseo_title');delete_post_meta($pdbseo_source_id,'_yoast_wpseo_metadesc');
add_post_meta($pdbseo_source_id,'pdb_title_full','Duplicated title');
gate('ambiguous data rejected',PDB_Bibliographic_SEO_Adapter::title('Kew | Bibliografia biblica')==='Kew | Bibliografia biblica');
delete_post_meta($pdbseo_source_id,'pdb_title_full','Duplicated title');
$too=make_post('pdb_source','Autore — '.str_repeat('parola ',15));query_id($too);
gate('long title not truncated or replaced',PDB_Bibliographic_SEO_Adapter::title('Autore | Bibliografia biblica')==='Autore | Bibliografia biblica');
$protected=make_post('pdb_source','Autore — titolo protetto',['post_password'=>'test']);query_id($protected);
gate('password protected unchanged',PDB_Bibliographic_SEO_Adapter::title('Autore | Bibliografia biblica')==='Autore | Bibliografia biblica');
foreach(['pdb_plant','pdb_quote','pdb_term','pdb_medicine','post','page'] as $type){
 $other=make_post($type,'Autore — titolo di altra sezione');query_id($other);
 gate('unchanged other CPT '.$type,PDB_Bibliographic_SEO_Adapter::title('Autore | Bibliografia biblica')==='Autore | Bibliografia biblica');
}
query_id($pdbseo_source_id);
gate('stable fixture identity',get_queried_object_id()===$pdbseo_source_id&&get_post($pdbseo_source_id)->post_title===$long);
remove_filter('wpseo_title','pdba_seo_title_fallback',35);
gate('wrong hook order fails closed',PDB_Bibliographic_SEO_Adapter::title('Kew | Bibliografia biblica')==='Kew | Bibliografia biblica');
add_filter('wpseo_title','pdba_seo_title_fallback',35);
// Public Surfaces API of real Yoast. Full HTTP comparison is a separate gate.
$presentation=YoastSEO()->meta->for_post($pdbseo_source_id);
gate('actual Yoast presentation available',is_object($presentation));
$rendered=$presentation->title;
gate('actual Yoast surface has bibliographic title',html_entity_decode(strip_tags((string)$rendered),ENT_QUOTES|ENT_HTML5,'UTF-8')===$long);
file_put_contents('/tmp/pdbseo-fixture-id',(string)$pdbseo_source_id);
echo 'FIXTURE URL '.get_permalink($pdbseo_source_id).PHP_EOL;
echo "RESULT $n integration checks, 0 failed\n";
