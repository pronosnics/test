<?php
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
require dirname(__DIR__).'/interface.php';
global $wpdb,$wp_rewrite;
$wp_rewrite->set_permalink_structure('/%postname%/');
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

update_post_meta($p,'pdb_scientific_name','Ficus carica');
update_post_meta($q1,'pdb_translation_name','Traduzione fixture');
update_post_meta($s,'pdb_authors','Autore fixture');
update_post_meta($s,'pdb_year','2001');
update_post_meta($t,'pdb_transliteration','Teena');
$wpdb->update($prefix.'identifications',['source_locator'=>'p. 7 <script>unsafe</script>'],['id'=>1]);
$upload=wp_upload_bits('fixture.png',null,base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a+XcAAAAASUVORK5CYII='));
if(!empty($upload['error']))throw new RuntimeException('fixture_upload');
$aid=wp_insert_attachment(['post_mime_type'=>'image/png','post_title'=>'Tavola sintetica','post_status'=>'inherit','post_parent'=>$p],$upload['file'],$p,true);
if(is_wp_error($aid)||!$aid)throw new RuntimeException('fixture_image');
update_post_meta($aid,'_wp_attachment_image_alt','Tavola fixture');
wp_update_attachment_metadata($aid,['width'=>1,'height'=>1,'file'=>get_post_meta($aid,'_wp_attached_file',true),'sizes'=>[]]);
update_post_meta($p,'_thumbnail_id',$aid);
$queries=[];add_filter('query',function($sql)use(&$queries){$queries[]=$sql;return $sql;},PHP_INT_MAX);
function display_atlas($state){global $wpdb;return PDB_B02_Interface::wordpress($wpdb,'/atlante/',$state);}
echo 'WORDPRESS '.get_bloginfo('version').' PHP '.PHP_VERSION.' DB '.$wpdb->db_version().PHP_EOL;
$h=display_atlas(['q'=>'Fico','type'=>'pdb_plant']);
gate('actual public plant title and scientific name',strpos($h,'Fico')!==false&&strpos($h,'<i>Ficus carica</i>')!==false&&strpos($h,'role="alert"')===false);
gate('actual existing attachment rendered',strpos($h,'<img ')!==false&&strpos($h,'alt="Tavola fixture"')!==false&&strpos($h,'loading="lazy"')!==false);
gate('actual protected plant excluded',strpos($h,'Fico protetto')===false);
gate('actual family labels',strpos($h,'Moraceae')!==false);
$state=['mode'=>'plants_by_passage','q'=>'Genesi 3:7','status'=>'probabile','family_id'=>(string)$family];
$h=display_atlas($state);
gate('actual identification details',strpos($h,'Identificazioni e fonti')!==false&&strpos($h,'Probabile</strong>')!==false&&strpos($h,'Fonte A')!==false&&strpos($h,'Genesi 3:7')!==false&&strpos($h,'Teena')!==false);
gate('actual only matching locator and no hidden endpoint',strpos($h,'Localizzatore nella fonte: p. 7 unsafe')!==false&&strpos($h,'<script>')===false&&strpos($h,'Fonte protetta')===false&&strpos($h,'Genesi 3:21')===false&&strpos($h,'Fonte B')===false);
gate('actual no false certainty',strpos($h,'1 identificazione documentata corrispondente; non indica certezza globale.')!==false&&strpos($h,'Stato delle identificazioni corrispondenti:</strong> Probabile</p>')!==false);
$state['status']='consolidata';
gate('actual across-row false match absent',strpos(display_atlas($state),'Nessuna corrispondenza')!==false);
$h=display_atlas(['type'=>'pdb_term','q'=>'Teena']);
gate('actual original script isolated bidi',strpos($h,'<bdi dir="auto">תְּאֵנָה</bdi>')!==false&&strpos($h,'Traslitterazione')!==false);
$h=display_atlas(['type'=>'pdb_quote','q'=>'Genesi 3:7']);
gate('actual translation label',strpos($h,'Traduzione fixture')!==false);
$h=display_atlas(['type'=>'pdb_source','q'=>'Fonte A']);
gate('actual bibliographic labels',strpos($h,'Autore fixture')!==false&&strpos($h,'2001')!==false);
$h=display_atlas(['type'=>'pdb_medicine','q'=>'Uso storico']);
gate('actual medicine evidence label no clinical inference',strpos($h,'Livello di evidenza registrato')!==false&&strpos($h,'Tradizionale (traditional)')!==false);
$encoded=rtrim(home_url('/'),'/').'/%D7%96%D7%99%D7%AA/';
$local=PDB_B02_Presentation::local_url($encoded,home_url('/'));
gate('same origin percent encoded permalink',is_string($local)&&rawurldecode($local)===rtrim(parse_url(home_url('/'),PHP_URL_PATH)??'','/').'/זית/');
echo 'ENCODED PATH '.json_encode($local,JSON_UNESCAPED_UNICODE).PHP_EOL;
foreach(['//evil.test','/a%2fb','/a/%2e%2e/b','/a%5cb','/a%252fb','/a%00','/a%ZZ'] as $x)gate('reject unsafe path '.$x,!PDB_B02_Presentation::path($x));
gate('reject external asset',PDB_B02_Presentation::local_url('https://evil.example/fixture.png',home_url('/'))===null);
gate('actual read-only SQL',count($queries)>0&&count(array_filter($queries,static function($x){return !preg_match('/^\s*SELECT\b/i',$x);}))===0);
echo 'OBSERVATION '.count($queries).' SELECT before mutation fixture'.PHP_EOL;
remove_all_filters('query');
update_post_meta($p,'_thumbnail_id',$hidden);
gate('wrong attachment omitted',strpos(display_atlas(['q'=>'Fico','type'=>'pdb_plant']),'<img ')===false);
update_post_meta($p,'_thumbnail_id',$aid);
$wpdb->update($wpdb->posts,['post_status'=>'draft'],['ID'=>$p]);clean_post_cache($p);
gate('actual mutation draft excluded',strpos(display_atlas(['q'=>'Fico','type'=>'pdb_plant']),'Nessuna corrispondenza')!==false);
echo "INTERFACE WP RESULT $n checks, $fail failed\n";exit($fail?1:0);
