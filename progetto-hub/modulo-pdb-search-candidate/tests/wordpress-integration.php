<?php
// Disposable CI only, not for the live site.
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
require '/var/www/html/wp-load.php';
require dirname(__DIR__).'/wordpress-provider.php';
global $wpdb;
$n=0;$fail=0;
function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
foreach(PDB_B02_Search::TYPES as $t)register_post_type($t,['public'=>true,'show_ui'=>false]);
function insert_fixture($t,$title,$meta=[],$extra=[]){
    $id=wp_insert_post(array_merge(['post_type'=>$t,'post_title'=>$title,'post_status'=>'publish','post_content'=>'','post_password'=>''],$extra),true);
    if(is_wp_error($id)||!$id)throw new RuntimeException('fixture_insert_failed');
    foreach($meta as $k=>$v)add_post_meta($id,$k,$v);
    return $id;
}
function ids($r){return array_column($r['items']??[],'id');}
$olive=insert_fixture('pdb_plant','Olea europaea',['pdb_scientific_name'=>'Olea europaea','pdb_vernacular_names'=>'Olivo; ulivo','pdb_scientific_synonyms'=>'Per la sottospecie nominale: Olea oleaster']);
$body=insert_fixture('pdb_plant','Vite',[],['post_content'=>'Menzione di ulivo']);
$protected=insert_fixture('pdb_plant','ulivo',['pdb_vernacular_names'=>'ulivo'],['post_password'=>'fixture-not-public']);
$draft=insert_fixture('pdb_plant','ulivo',['pdb_vernacular_names'=>'ulivo'],['post_status'=>'draft']);
$greek=insert_fixture('pdb_term','Ámpelos',['pdb_original_script'=>'ἄμπελος','pdb_transliteration'=>'ámpelos']);
$hebrew=insert_fixture('pdb_term','Zayit',['pdb_original_script'=>'זַיִת','pdb_lexicon_ref'=>'H2132; H8081']);
$wrong=insert_fixture('pdb_term','H21320',['pdb_lexicon_ref'=>'H21320'],['post_content'=>'H21320']);
$ref=insert_fixture('pdb_quote','Giovanni 15:1–6',['pdb_bible_book'=>'JHN','pdb_chapter'=>'15','pdb_verse_start'=>'1','pdb_verse_end'=>'6','pdb_reference_label'=>'Giovanni 15:1–6']);
$split=insert_fixture('pdb_quote','1 Re 7:19, 22, 26',['pdb_bible_book'=>'1 Re','pdb_chapter'=>'7','pdb_verse_start'=>'19','pdb_verse_end'=>'26','pdb_reference_label'=>'1 Re 7:19, 22, 26']);
$literal=insert_fixture('pdb_source','Test percentuale',[],['post_content'=>'literal_50%']);
$notliteral=insert_fixture('pdb_source','Altro testo',[],['post_content'=>'literalX50anything']);
$bulk=[];
for($i=0;$i<205;$i++)$bulk[]=insert_fixture('pdb_plant','Catalogo di prova',['pdb_vernacular_names'=>'segnalibrofixture']);
$queries=[];
add_filter('query',function($sql)use(&$queries){$queries[]=$sql;return $sql;},PHP_INT_MAX);
function run_search($q,$type='all',$page=1,$per=12){global $wpdb;return PDB_B02_WordPress_Provider::search($wpdb,$q,$type,$page,$per);}
echo 'WORDPRESS '.get_bloginfo('version').' PHP '.PHP_VERSION.' DB '.$wpdb->db_version().PHP_EOL;
$start=microtime(true);
$r=run_search('ulivo','pdb_plant');
gate('actual SQL name ranked before body',ids($r)===[$olive,$body]);
gate('actual password and draft exclusion',!array_intersect([$protected,$draft],ids($r)));
gate('actual Greek uppercase',ids(run_search('ΑΜΠΕΛΟΣ','pdb_term'))===[$greek]);
gate('actual Latin accent fold',ids(run_search('ampelos','pdb_term'))===[$greek]);
gate('actual Hebrew without niqqud',ids(run_search('זית','pdb_term'))===[$hebrew]);
gate('actual Strong whole token',ids(run_search('H2132'))===[$hebrew]);
gate('actual verse interval',ids(run_search('Giovanni 15:5','pdb_quote'))===[$ref]);
gate('actual discontinuity gap',ids(run_search('1 Re 7:20','pdb_quote'))===[]);
gate('actual discontinuity match',ids(run_search('1 Re 7:22','pdb_quote'))===[$split]);
gate('actual escaped percent and underscore',ids(run_search('literal_50%','pdb_source'))===[$literal]);
$r=run_search('segnalibrofixture','pdb_plant',18,12);
gate('actual multi-batch total and stable last page',$r['total']===205&&$r['pages']===18&&ids($r)===array_slice($bulk,204));
gate('actual multi-batch first page',ids(run_search('segnalibrofixture','pdb_plant'))===array_slice($bulk,0,12));
gate('actual zero result',ids(run_search('nonexistentfixture','pdb_plant'))===[]);
gate('invalid request no queries', (function()use(&$queries){$before=count($queries);$r=run_search(['invalid']);return isset($r['error'])&&count($queries)===$before;})());
gate('provider observed queries read only',count($queries)>0&&count(array_filter($queries,static function($sql){return !preg_match('/^\s*SELECT\b/i',$sql);}))===0);
echo 'OBSERVATION test suite seconds '.round(microtime(true)-$start,3).' SQL statements '.count($queries).PHP_EOL;
echo "WP RESULT $n checks, $fail failed\n";
exit($fail?1:0);
