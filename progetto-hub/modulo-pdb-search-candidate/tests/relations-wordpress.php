<?php
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
require dirname(__DIR__).'/relational-provider.php';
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
$queries=[];add_filter('query',function($sql)use(&$queries){$queries[]=$sql;return $sql;},PHP_INT_MAX);
function run($kind,$f=[],$target=null,$page=1,$per=12){global $wpdb;return PDB_B02_Relation_Provider::run($wpdb,$kind,$f,$page,$per,$target);}
function ids($r){return array_column($r['items']??[],'id');}
echo 'WORDPRESS '.get_bloginfo('version').' PHP '.PHP_VERSION.' DB '.$wpdb->db_version().PHP_EOL;
gate('actual all valid identifications',ids(run('identifications'))===[1,2,3,7]);
gate('actual same-row filters',ids(run('identifications',['plant_id'=>$p,'quote_id'=>$q1,'term_id'=>$t,'source_id'=>$s,'status'=>'probabile']))===[1]);
gate('actual false combination absent',run('identifications',['plant_id'=>$p,'quote_id'=>$q1,'term_id'=>$t,'status'=>'consolidata'])['total']===0);
gate('actual distinct second quote',ids(run('identifications',['quote_id'=>$q2,'status'=>'consolidata']))===[2]);
gate('actual missing term null',ids(run('identifications',['missing_term'=>true]))===[3]);
gate('actual missing quote null',ids(run('identifications',['missing_quote'=>true]))===[7]);
gate('actual hidden source excluded',run('identifications',['source_id'=>$hidden])['total']===0);
gate('actual draft passage term excluded',ids(run('passage_terms'))===[1]);
gate('actual source scope distinct',run('identifications',['source_id'=>$s2])['total']===0);
gate('actual blocked and wrong-type citations excluded',ids(run('source_citations'))===[1055,4108]);
$r=run('source_citations',['source_id'=>$s2],'object_id');
gate('actual project preserves distinct evidence IDs',$r['total']===1&&$r['items'][0]['id']===$p&&$r['items'][0]['relation_ids']===[1055,4108]);
gate('actual pagination',ids(run('identifications',[],null,2,2))===[3,7]);
$before=count($queries);gate('actual invalid input no SQL',isset(run('identifications',['status'=>"probabile' OR 1=1"])['error'])&&count($queries)===$before);
gate('actual candidate SQL read only',count($queries)>0&&count(array_filter($queries,function($x){return !preg_match('/^\s*SELECT\b/i',$x);}))===0);
echo 'OBSERVATION '.count($queries).' SELECT statements before mutation fixture'.PHP_EOL;
remove_all_filters('query');$calls=0;
add_filter('query',function($sql)use(&$calls,$prefix,$wpdb,$t){
    if(strpos($sql,'SELECT ID,post_type,post_status,post_password')!==false&&++$calls===2){
        // Only disposable test: inject observed change via separate guarded call.
        remove_all_filters('query');$wpdb->update($wpdb->posts,['post_status'=>'draft'],['ID'=>$t]);
    }return $sql;
},PHP_INT_MAX);
gate('actual observed concurrent eligibility change fails closed',run('identifications')['error']==='relation_scope_changed');
echo "WP RESULT $n checks, $fail failed\n";exit($fail?1:0);
