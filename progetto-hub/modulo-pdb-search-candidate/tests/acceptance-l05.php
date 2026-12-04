<?php
if(PHP_SAPI!=='cli')exit(2);
if(getenv('PDB_B02_L05_REAL_WP')==='1'){
    // The disposable WordPress integration job loads the real remove_accents().
    require '/var/www/html/wp-load.php';
    if(!function_exists('remove_accents'))exit(2);
}else{
    define('ABSPATH',__DIR__);
    // Limited CLI fixture: cover the actual Latin characters in the acceptance cases.
    function remove_accents($s){return strtr($s,['é'=>'e','è'=>'e','à'=>'a','ò'=>'o','ì'=>'i','ù'=>'u','Á'=>'A','á'=>'a','É'=>'E','î'=>'i','Î'=>'I','ô'=>'o','Ô'=>'O','ā'=>'a','Ā'=>'A']);}
}
require dirname(__DIR__).'/interface.php';
$n=0;$fail=0;
function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
function load_rows($base,$k,$parts=1){$all=[];for($i=1;$i<=$parts;$i++){$suffix=$parts===1?'':'_B0'.$i;$j=json_decode(file_get_contents($base.'/APPARATI_A8_P06_G02_INV_'.$k.$suffix.'_2026-12-03.json'),true);if(!$j||!isset($j['pages']))exit(2);foreach($j['pages'] as $p)foreach($p['rows'] as $r)$all[]=$r;}return $all;}
$base=$argv[1]??'';if(!$base)exit(2);
$P=[];foreach(PDB_B02_Search::TYPES as $t)foreach(load_rows($base,$t,$t==='pdb_source'?4:1) as $p)$P[]=['id'=>(int)$p['ID'],'type'=>$t,'title'=>$p['post_title'],'meta'=>$p['meta_values'],'status'=>$p['post_status'],'password'=>'','family_ids'=>((int)$p['ID']===129?[69]:((int)$p['ID']===152?[7]:[]))];
$I=load_rows($base,'identifications');
function ids($r){return array_column($r['items']??[],'id');}
function query($state){global $P,$I;$r=PDB_B02_Interface::parse($state);return $r===null?['error'=>'invalid_ui']:PDB_B02_Faceted::search($P,$I,$r);}
gate('frozen catalog size 3758',count($P)===3758);
gate('accent removal precondition',PDB_B02_Search::eq(PDB_B02_Search::fold('qîqāyôn'),'qiqayon'));
foreach(['olivo','ulivo','Olea europaea'] as $q){$r=query(['q'=>$q,'type'=>'pdb_plant']);gate('olive direct '.$q,(ids($r)[0]??null)===129);}
$r=query(['q'=>'H7021','type'=>'pdb_term']);gate('Strong H7021 lemma',in_array(2641,ids($r),true));
$r=query(['q'=>'H7021','mode'=>'plants_by_term']);$ids=ids($r);sort($ids);gate('Jonah two plants preserved',$ids===[1944,2639]);
$r=query(['q'=>'H7021','mode'=>'plants_by_term','status'=>'probabile']);gate('Jonah probable castor only',ids($r)===[2639]&&$r['items'][0]['evidence']===[348]);
$r=query(['q'=>'H7021','mode'=>'plants_by_term','status'=>'controversa']);gate('Jonah disputed gourd only',ids($r)===[1944]&&$r['items'][0]['evidence']===[349]);
$r=query(['q'=>'H7021','mode'=>'plants_by_term','status'=>'consolidata']);gate('Jonah no certain species',$r['total']===0);
foreach(['קִיקָיוֹן','קיקיון','qiqayon','qîqāyôn'] as $q){$r=query(['q'=>$q,'type'=>'pdb_term']);gate('Jonah lexical form '.$q,in_array(2641,ids($r),true));}
$r=query(['q'=>'Genesi 3:7','mode'=>'plants_by_passage','family_id'=>'7','book_code'=>'GEN','status'=>'probabile']);gate('fig same edge and family',ids($r)===[152]&&$r['items'][0]['evidence']===[3]);
$r=query(['q'=>'Genesi 3:7','mode'=>'plants_by_passage','family_id'=>'7','book_code'=>'GEN','status'=>'consolidata']);gate('fig no cross-edge certainty',$r['total']===0);
$r=query(['q'=>'Genesi 3:7','mode'=>'plants_by_passage','family_id'=>'69','book_code'=>'GEN','status'=>'probabile']);gate('fig wrong family excluded',$r['total']===0);
$r=query(['q'=>'Genesi 12:6','type'=>'pdb_quote']);gate('Gen12:6 no invented record in frozen corpus',$r['total']===0);
$r=query(['q'=>'זית','type'=>'pdb_term']);gate('Hebrew unpointed olive',in_array(140,ids($r),true));
$r=query(['q'=>'ΑΜΠΕΛΟΣ','type'=>'pdb_term']);gate('Greek unaccented vine',in_array(145,ids($r),true));
$a=query(['type'=>'pdb_plant','page'=>'1']);$b=query(['type'=>'pdb_plant','page'=>'2']);gate('browse pagination stable disjoint',$a['total']===$b['total']&&count(ids($a))===12&&count(ids($b))===12&&!array_intersect(ids($a),ids($b)));
$r=query(['q'=>'zzqxnovalidmatch','type'=>'pdb_plant']);gate('explicit zero match',$r['total']===0);
gate('direct certainty not accepted',isset(query(['type'=>'pdb_plant','status'=>'probabile'])['error']));
gate('incompatible relation type rejected',isset(query(['type'=>'pdb_source','mode'=>'plants_by_term'])['error']));
echo "L05 ACCEPTANCE $n checks, $fail failed\n";exit($fail?1:0);
