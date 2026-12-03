<?php
// Isolated deterministic fixture, no real WordPress, network or database.
define('ABSPATH',__DIR__);define('ARRAY_A','ARRAY_A');
class WP_Error {public $code;function __construct($code,$msg){$this->code=$code;}}
function is_wp_error($v){return $v instanceof WP_Error;}
function is_user_logged_in(){return $GLOBALS['allow'];}
function current_user_can($cap){return $GLOBALS['allow']&&$cap==='manage_options';}
function is_multisite(){return false;}function is_super_admin(){return false;}
function add_action($n,$cb){}
function wp_json_encode($v){return json_encode($v);}
function get_post($id){return $GLOBALS['posts'][$id]??null;}
function get_permalink($p){return 'https://piantedellabibbia.altervista.org/fonti-bibliografiche/'.$p->post_name.'/';}
class FixtureDb {
 public $prefix='wp_',$posts='wp_posts',$postmeta='wp_postmeta',$last_error='',$queries=[],$suppress=false,$indexable=true,$fail=false;
 function suppress_errors($v){$old=$this->suppress;$this->suppress=$v;return $old;}
 function esc_like($s){return addcslashes($s,'_%\\');}
 function prepare($sql,...$args){if(count($args)===1&&is_array($args[0]))$args=$args[0];return [$sql,$args];}
 function get_results($prepared,$mode){
  [$sql,$args]=$prepared;$this->queries[]=$sql;$this->last_error='';
  if(!preg_match('/^(SELECT|SHOW TABLES LIKE)\b/',$sql))throw new Exception('Non-read query');
  if($this->fail){$this->last_error='fixture failure';return null;}
  if(strpos($sql,'MAX(ID)')!==false)return [['max_id'=>4]];
  if(strpos($sql,'FROM wp_posts ')!==false){
   [$kind,$after,$upper,$limit]=$args;$r=[];foreach($GLOBALS['posts'] as $p)if($p->post_type===$kind&&$p->post_status==='publish'&&$p->post_password===''&&$p->ID>$after&&$p->ID<=$upper)$r[]=(array)$p;
   return array_slice($r,0,$limit);
  }
  if(strpos($sql,'FROM wp_postmeta')!==false){
   return array_values(array_filter($GLOBALS['meta'],function($x)use($args){return in_array($x['post_id'],$args,true)&&in_array($x['meta_key'],$args,true);}));
  }
  if(strpos($sql,'SHOW TABLES LIKE')===0)return $this->indexable?[['table'=>'wp_yoast_indexable']]:[];
  if(strpos($sql,'FROM wp_yoast_indexable')!==false)return array_values(array_filter($GLOBALS['index'],function($x)use($args){return in_array($x['object_id'],$args,true);}));
  throw new Exception('Unexpected query');
 }
}
$GLOBALS['allow']=true;$GLOBALS['wpdb']=new FixtureDb();
foreach([1,2,3,4,5,6] as $i)$GLOBALS['posts'][$i]=(object)['ID'=>$i,'post_type'=>'pdb_source','post_status'=>$i===5?'draft':'publish','post_password'=>$i===6?'secret':'','post_title'=>'Source '.$i,'post_name'=>'source-'.$i,'post_modified_gmt'=>'2026-12-03 10:00:00'];
function meta($id,$key,$val){return ['post_id'=>$id,'meta_key'=>'_yoast_wpseo_'.$key,'value'=>$val,'bytes'=>strlen($val)];}
$GLOBALS['meta']=[meta(1,'title','Kew | Bibliografia biblica'),meta(1,'metadesc','Testo…'),meta(1,'canonical','https://piantedellabibbia.altervista.org/fonti-bibliografiche/old/'),meta(2,'title','Kew | Bibliografia biblica'),meta(3,'title','Duplicate A'),meta(3,'title','Duplicate B'),meta(4,'metadesc',str_repeat('a',4097))];
$GLOBALS['index']=[['object_id'=>1,'object_sub_type'=>'pdb_source','post_status'=>'publish','title'=>'Kew','description'=>'desc','canonical'=>null,'permalink'=>get_permalink($GLOBALS['posts'][1]),'is_robots_noindex'=>'0','is_robots_nofollow'=>'0'],['object_id'=>4,'object_sub_type'=>'pdb_source','post_status'=>'publish','title'=>'%%title%%','description'=>'%%excerpt%%','canonical'=>null,'permalink'=>get_permalink($GLOBALS['posts'][4]),'is_robots_noindex'=>'1','is_robots_nofollow'=>'0']];
require dirname(__DIR__).'/pdb-diagnostics.php';
$n=0;$fail=0;function gate($s,$ok){global $n,$fail;$n++;if(!$ok)$fail++;echo ($ok?'PASS ':'FAIL ').$s.PHP_EOL;}
$fn=[PDB_Diagnostics::class,'seo_inventory'];
$GLOBALS['allow']=false;gate('anonymous denied before DB',is_wp_error($fn(['kind'=>'pdb_source']))&&count($wpdb->queries)===0);$GLOBALS['allow']=true;
foreach([[],['kind'=>'post'],['kind'=>'pdb_source','limit'=>201],['kind'=>'pdb_source','limit'=>'20'],['kind'=>'pdb_source','after_id'=>-1],['kind'=>'pdb_source','after_id'=>2,'upper_id'=>1],['kind'=>'pdb_source','sql'=>'SELECT *']] as $a)gate('reject invalid input',is_wp_error($fn($a)));
gate('invalid inputs do not query DB',count($wpdb->queries)===0);
$r=$fn(['kind'=>'pdb_source','limit'=>2]);
gate('bounded first page',!is_wp_error($r)&&array_column($r['rows'],'id')===[1,2]&&$r['upper_id']===4&&$r['next_after_id']===2&&!$r['complete']);
gate('read only not HTTP',!$r['public_http_verified']&&!$r['rows'][0]['public_http_verified']);
gate('duplicate title across page',$r['duplicate_title_groups_page']===[[1,2]]);
gate('generic title',in_array('generic_title_candidate',$r['rows'][0]['flags'],true));
gate('truncated description',in_array('description_truncation_candidate',$r['rows'][0]['flags'],true));
gate('canonical discrepancy',in_array('saved_canonical_differs',$r['rows'][0]['flags'],true));
gate('missing indexable',in_array('indexable_missing',$r['rows'][1]['flags'],true));
gate('saved fingerprint deterministic',strlen($r['rows'][0]['saved_sha256'])===64&&$r['rows'][0]['saved_sha256']===$fn(['kind'=>'pdb_source','limit'=>1])['rows'][0]['saved_sha256']);
$r=$fn(['kind'=>'pdb_source','after_id'=>2,'upper_id'=>4,'limit'=>2]);
gate('last page and draft/password excluded',array_column($r['rows'],'id')===[3,4]&&$r['complete']);
gate('duplicate metadata prevents fingerprint',$r['rows'][0]['saved_sha256']===null&&$r['rows'][0]['duplicate_meta_counts']['_yoast_wpseo_title']===2);
gate('oversize metadata prevents fingerprint',$r['rows'][1]['saved_sha256']===null&&in_array('oversize_saved_meta',$r['rows'][1]['flags'],true));
gate('unresolved templates',in_array('title_template_unresolved',$r['rows'][1]['flags'],true)&&in_array('description_template_unresolved',$r['rows'][1]['flags'],true));
gate('noindex candidate',in_array('noindex_candidate',$r['rows'][1]['flags'],true));
$wpdb->indexable=false;$r=$fn(['kind'=>'pdb_source','limit'=>1]);gate('absent Yoast table explicitly unavailable',$r['indexable_state']==='unavailable'&&$r['rows'][0]['indexable']===null);
$wpdb->fail=true;gate('database failure closes request',is_wp_error($fn(['kind'=>'pdb_source'])));gate('DB suppression restored',$wpdb->suppress===false);$wpdb->fail=false;
gate('canonical Unicode equivalence',PDB_Diagnostics::seo_url_key('https://piantedellabibbia.altervista.org/fonti-bibliografiche/%c3%a9/')===PDB_Diagnostics::seo_url_key('https://piantedellabibbia.altervista.org/fonti-bibliografiche/é/'));
gate('foreign canonical incomparable',PDB_Diagnostics::seo_url_key('https://example.invalid/')===null);
gate('template title key absent',PDB_Diagnostics::seo_title_key('%%title%%')===null);
gate('case and whitespace title key',PDB_Diagnostics::seo_title_key(' A   Title ')===PDB_Diagnostics::seo_title_key('a title'));
gate('only SQL read statements',count(array_filter($wpdb->queries,function($x){return !preg_match('/^(SELECT|SHOW TABLES LIKE)\b/',$x);}))===0);
echo "SEO RESULT $n checks, $fail failed\n";exit($fail?1:0);
