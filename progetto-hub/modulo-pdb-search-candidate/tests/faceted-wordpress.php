<?php
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
require dirname(__DIR__).'/faceted-provider.php';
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

// Synthetic metadata attached only to disposable fixture objects.
update_post_meta($q1,'pdb_bible_book','GEN');update_post_meta($q1,'pdb_chapter','3');update_post_meta($q1,'pdb_verse_start','7');update_post_meta($q1,'pdb_verse_end','7');update_post_meta($q1,'pdb_reference_label','Genesi 3:7');update_post_meta($q1,'pdb_testament','AT');
update_post_meta($q2,'pdb_bible_book','GEN');update_post_meta($q2,'pdb_chapter','3');update_post_meta($q2,'pdb_verse_start','21');update_post_meta($q2,'pdb_verse_end','21');update_post_meta($q2,'pdb_reference_label','Genesi 3:21');update_post_meta($q2,'pdb_testament','OT');
update_post_meta($p,'pdb_vernacular_names','Fico; fico comune');update_post_meta($p,'pdb_uses_nonmedical','Uso del legno');
update_post_meta($s,'pdb_source_type','book');update_post_meta($s2,'pdb_source_type','article');update_post_meta($t,'pdb_original_script','תְּאֵנָה');
register_taxonomy('pdb_family','pdb_plant',['public'=>true]);
$family=wp_insert_term('Moraceae','pdb_family');if(is_wp_error($family))exit(2);$family=(int)$family['term_id'];wp_set_object_terms($p,[$family],'pdb_family');
$m=fixture('pdb_medicine','Uso storico');update_post_meta($m,'pdb_historical_claim','Uso storico per febbre');update_post_meta($m,'pdb_evidence_level','traditional');update_post_meta($m,'pdb_part','Foglie');
$m2=fixture('pdb_medicine','Attività riportata');update_post_meta($m2,'pdb_reported_activity','febbre');update_post_meta($m2,'pdb_evidence_level','traditional');
$m3=fixture('pdb_medicine','Conflitto');update_post_meta($m3,'pdb_historical_claim','febbre');add_post_meta($m3,'pdb_evidence_level','traditional');add_post_meta($m3,'pdb_evidence_level','clinical');
$protected=fixture('pdb_plant','Fico protetto',['post_password'=>'fixture']);wp_set_object_terms($protected,[$family],'pdb_family');
$queries=[];add_filter('query',function($sql)use(&$queries){$queries[]=$sql;return $sql;},PHP_INT_MAX);
function run($request){global $wpdb;return PDB_B02_Faceted_Provider::run($wpdb,$request);}
function ids($r){return array_column($r['items']??[],'id');}
echo 'WORDPRESS '.get_bloginfo('version').' PHP '.PHP_VERSION.' DB '.$wpdb->db_version().PHP_EOL;
$r=run(['type'=>'pdb_plant','query'=>'fico','facets'=>['target'=>['family_id'=>$family]]]);
gate('actual taxonomy ID and text before page',ids($r)===[$p]&&$r['total']===1);
gate('actual protected taxonomy endpoint excluded',!in_array($protected,ids($r),true));
gate('actual nonmedical mention',ids(run(['type'=>'pdb_plant','facets'=>['target'=>['nonmedical_use'=>'legno']]]))===[$p]);
gate('actual raw testament OT',ids(run(['type'=>'pdb_quote','facets'=>['target'=>['testament'=>'OT']]]))===[$q2]);
gate('actual explicit group AT',run(['type'=>'pdb_quote','facets'=>['target'=>['testament_group'=>'AT']]])['total']===2);
$req=['kind'=>'identifications','type'=>'pdb_plant','target'=>'plant_id','text_scope'=>'quote_id','query'=>'Genesi 3:7','filters'=>['status'=>'probabile'],'facets'=>['plant_id'=>['family_id'=>$family],'quote_id'=>['book_code'=>'GEN','testament_group'=>'AT'],'source_id'=>['source_type'=>'book']]];
$r=run($req);
gate('actual same-row text and endpoint facets',ids($r)===[$p]&&$r['items'][0]['evidence_matches']===[['relation_id'=>1,'matched_endpoint_id'=>$q1]]);
$bad=$req;$bad['filters']['status']='consolidata';
gate('actual across-row false combination blocked',run($bad)['total']===0);
$bad=$req;$bad['facets']['source_id']['source_type']='article';
gate('actual citation source not identification source',run($bad)['total']===0);
gate('actual historical mention distinct evidence and activity',ids(run(['type'=>'pdb_medicine','facets'=>['target'=>['historical_use'=>'febbre','evidence_level'=>'traditional']]]))===[$m]);
gate('actual part raw label',ids(run(['type'=>'pdb_medicine','facets'=>['target'=>['medicine_part'=>'Foglie']]]))===[$m]);
$r=run(['kind'=>'source_citations','target'=>'object_id','filters'=>['object_type'=>'pdb_plant'],'facets'=>['source_id'=>['source_type'=>'article']]]);
gate('actual separate citations and blocked ID',ids($r)===[$p]&&$r['items'][0]['evidence']===[1055,4108]);
$r=run(['kind'=>'passage_terms','target'=>'term_id','text_scope'=>'quote_id','query'=>'Genesi 3:7']);
gate('actual passage term independent',ids($r)===[$t]);
$before=count($queries);gate('actual invalid facet no SQL',isset(run(['type'=>'pdb_plant','facets'=>['target'=>['historical_use'=>'x']]])['error'])&&count($queries)===$before);
gate('actual provider SELECT only',count($queries)>0&&count(array_filter($queries,function($x){return !preg_match('/^\s*SELECT\b/i',$x);}))===0);
echo 'OBSERVATION '.count($queries).' SELECT statements before mutation fixture'.PHP_EOL;
remove_all_filters('query');$calls=0;
add_filter('query',function($sql)use(&$calls,$wpdb,$p){
    if(strpos($sql,'SELECT ID,post_type,post_status,post_password,post_title')!==false&&++$calls===2){
        remove_all_filters('query');$wpdb->update($wpdb->posts,['post_status'=>'draft'],['ID'=>$p]);
    }return $sql;
},PHP_INT_MAX);
gate('actual observed second-snapshot change rejected',run(['type'=>'pdb_plant','query'=>'fico'])['error']==='faceted_scope_changed');
echo "FACET WP RESULT $n checks, $fail failed\n";exit($fail?1:0);
