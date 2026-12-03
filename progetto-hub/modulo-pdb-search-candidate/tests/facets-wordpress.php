<?php
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
require dirname(__DIR__).'/facet-provider.php';
global $wpdb;
$n=0;$fail=0;function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
foreach(PDB_B02_Search::TYPES as $t)register_post_type($t,['public'=>true,'show_ui'=>false]);
require_once ABSPATH.'wp-admin/includes/upgrade.php';
$prefix=$wpdb->prefix.'pdb_';$charset=$wpdb->get_charset_collate();
dbDelta("CREATE TABLE {$prefix}passage_terms (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 quote_id bigint(20) unsigned NOT NULL,
 term_id bigint(20) unsigned NOT NULL,
 note text NULL,
 PRIMARY KEY  (id),
 UNIQUE KEY quote_term (quote_id,term_id),
 KEY term_id (term_id)
 ) $charset;");
dbDelta("CREATE TABLE {$prefix}identifications (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 quote_id bigint(20) unsigned DEFAULT NULL,
 term_id bigint(20) unsigned DEFAULT NULL,
 plant_id bigint(20) unsigned DEFAULT NULL,
 status varchar(32) NOT NULL DEFAULT 'controversa',
 explanation longtext NULL,
 source_id bigint(20) unsigned DEFAULT NULL,
 source_locator varchar(120) NOT NULL DEFAULT '',
 reviewed_at datetime DEFAULT NULL,
 PRIMARY KEY  (id),
 KEY quote_id (quote_id),
 KEY term_id (term_id),
 KEY plant_id (plant_id),
 KEY source_id (source_id),
 KEY status (status)
 ) $charset;");
dbDelta("CREATE TABLE {$prefix}source_citations (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 source_id bigint(20) unsigned NOT NULL,
 object_type varchar(32) NOT NULL,
 object_id bigint(20) unsigned NOT NULL,
 page_start varchar(32) NOT NULL DEFAULT '',
 page_end varchar(32) NOT NULL DEFAULT '',
 locator varchar(120) NOT NULL DEFAULT '',
 claim_summary longtext NULL,
 checked_at datetime DEFAULT NULL,
 PRIMARY KEY  (id),
 KEY object_lookup (object_type,object_id),
 KEY source_id (source_id)
 ) $charset;");
function fixture($t,$name,$extra=[]){$id=wp_insert_post(array_merge(['post_type'=>$t,'post_title'=>$name,'post_status'=>'publish','post_password'=>''],$extra),true);if(is_wp_error($id)||!$id)throw new RuntimeException('fixture_insert');return $id;}
function edge($kind,$row){global $wpdb,$prefix;if($wpdb->insert($prefix.$kind,$row)!==1)throw new RuntimeException('edge_insert');}
$p=fixture('pdb_plant','Fico');$q1=fixture('pdb_quote','Genesi 3:7');$q2=fixture('pdb_quote','Genesi 3:21');$t=fixture('pdb_term','Teena');$s=fixture('pdb_source','Fonte A');$s2=fixture('pdb_source','Fonte B');
$hidden=fixture('pdb_source','Fonte protetta',['post_password'=>'fixture']);$draft=fixture('pdb_term','Bozza',['post_status'=>'draft']);
edge('identifications',['id'=>1,'plant_id'=>$p,'quote_id'=>$q1,'term_id'=>$t,'source_id'=>$s,'status'=>'probabile']);
edge('identifications',['id'=>2,'plant_id'=>$p,'quote_id'=>$q2,'term_id'=>$t,'source_id'=>$s,'status'=>'consolidata']);
edge('identifications',['id'=>3,'plant_id'=>$p,'quote_id'=>$q1,'term_id'=>null,'source_id'=>$s,'status'=>'controversa']);
edge('identifications',['id'=>4,'plant_id'=>$p,'quote_id'=>$q1,'term_id'=>$t,'source_id'=>$hidden,'status'=>'consolidata']);
edge('identifications',['id'=>5,'plant_id'=>$p,'quote_id'=>$q1,'term_id'=>$draft,'source_id'=>$s,'status'=>'consolidata']);
edge('identifications',['id'=>6,'plant_id'=>$p,'quote_id'=>999999,'term_id'=>$t,'source_id'=>$s,'status'=>'consolidata']);
edge('identifications',['id'=>7,'plant_id'=>$p,'quote_id'=>null,'term_id'=>$t,'source_id'=>$s,'status'=>'probabile']);
edge('passage_terms',['id'=>1,'quote_id'=>$q1,'term_id'=>$t]);
edge('passage_terms',['id'=>2,'quote_id'=>$q1,'term_id'=>$draft]);
edge('source_citations',['id'=>1055,'source_id'=>$s2,'object_type'=>'pdb_plant','object_id'=>$p,'locator'=>'A']);
edge('source_citations',['id'=>4108,'source_id'=>$s2,'object_type'=>'pdb_plant','object_id'=>$p,'locator'=>'B']);
edge('source_citations',['id'=>1056,'source_id'=>$s2,'object_type'=>'pdb_plant','object_id'=>$p]);
edge('source_citations',['id'=>5001,'source_id'=>$s2,'object_type'=>'pdb_quote','object_id'=>$p]);
edge('source_citations',['id'=>5002,'source_id'=>$hidden,'object_type'=>'pdb_plant','object_id'=>$p]);

register_taxonomy('pdb_family','pdb_plant');
$family=wp_insert_term('Moraceae fixture','pdb_family');if(is_wp_error($family))exit(2);$family=(int)$family['term_id'];
wp_set_object_terms($p,[$family],'pdb_family');
add_post_meta($p,'pdb_vernacular_names','Fico; fico comune');
add_post_meta($p,'pdb_uses_nonmedical','Legno per uso artigianale');
add_post_meta($q1,'pdb_bible_book','GEN');add_post_meta($q1,'pdb_testament','AT');
add_post_meta($q2,'pdb_bible_book','ISA');add_post_meta($q2,'pdb_testament','Antico Testamento');
add_post_meta($s,'pdb_source_type','book');add_post_meta($s2,'pdb_source_type','article');
$m=fixture('pdb_medicine','Uso storico');add_post_meta($m,'pdb_plant_id',(string)$p);add_post_meta($m,'pdb_evidence_level','traditional');add_post_meta($m,'pdb_historical_claim','Attestazione storica per febbre');
$queries=[];add_filter('query',function($sql)use(&$queries){$queries[]=$sql;return $sql;},PHP_INT_MAX);
function run($type,$q='',$d=[],$r=null,$page=1,$per=12){global $wpdb;return PDB_B02_Facet_Provider::run($wpdb,$type,$q,$d,$r,$page,$per);}
function ids($r){return array_column($r['items']??[],'id');}
function rel($kind,$target,$filters=[],$facets=[]){return compact('kind','target','filters','facets');}
echo 'WORDPRESS '.get_bloginfo('version').' PHP '.PHP_VERSION.' DB '.$wpdb->db_version().PHP_EOL;
gate('actual taxonomy filter',ids(run('pdb_plant','fico',['family_id'=>$family]))===[$p]);
gate('actual nonmedical mention',ids(run('pdb_plant','',['nonmedical_mention'=>'artigianale']))===[$p]);
gate('actual raw testament distinct',ids(run('pdb_quote','',['testament_raw'=>'AT']))===[$q1]);
gate('actual book raw filter',ids(run('pdb_quote','',['book_raw'=>'ISA']))===[$q2]);
gate('actual source type raw',ids(run('pdb_source','',['source_type_raw'=>'article']))===[$s2]);
gate('actual historical use evidence and documented plant',ids(run('pdb_medicine','',['medicine_plant_id'=>$p,'evidence_raw'=>'traditional','historical_mention'=>'febbre']))===[$m]);
$r=run('pdb_plant','fico',['family_id'=>$family],rel('identifications','plant_id',['status'=>'probabile'],['book_raw'=>'GEN','source_type_raw'=>'book']));
gate('actual text and same-edge facets',$r['total']===1&&ids($r)===[$p]&&$r['items'][0]['relation_ids']===[1]);
gate('actual no false cross-edge match',run('pdb_plant','fico',[],rel('identifications','plant_id',['status'=>'consolidata'],['book_raw'=>'GEN']))['total']===0);
$r=run('pdb_plant','',[],rel('source_citations','object_id',[],['source_type_raw'=>'article']));
gate('actual citations distinct evidence',$r['total']===1&&$r['items'][0]['relation_ids']===[1055,4108]);
gate('actual empty browse',run('pdb_plant')['total']===1);
$before=count($queries);gate('actual invalid facet no SQL',isset(run('pdb_plant','',['book_raw'=>'GEN'])['error'])&&count($queries)===$before);
gate('actual provider SELECT only',count($queries)>0&&count(array_filter($queries,function($x){return !preg_match('/^\s*SELECT\b/i',$x);}))===0);
echo 'OBSERVATION '.count($queries).' SELECT statements before mutation fixture'.PHP_EOL;
remove_all_filters('query');$calls=0;
add_filter('query',function($sql)use(&$calls,$wpdb,$q1){
    if(strpos($sql,'SELECT ID,post_type,post_status,post_password,post_title')!==false&&++$calls===2){
        remove_all_filters('query');$wpdb->update($wpdb->posts,['post_status'=>'draft'],['ID'=>$q1]);
    }return $sql;
},PHP_INT_MAX);
gate('actual observed scope change fails closed',isset(run('pdb_plant','fico',[],rel('identifications','plant_id'))['error']));
echo "WP RESULT $n checks, $fail failed\n";exit($fail?1:0);
