<?php
if(PHP_SAPI!=='cli')exit(2);
define('ABSPATH',__DIR__);define('ARRAY_A','ARRAY_A');
require dirname(__DIR__).'/facet-provider.php';
$n=0;$fail=0;function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
function ids($r){return array_column($r['items']??[],'id');}
function postrow($id,$type,$title,$meta=[],$extra=[]){return array_merge(['id'=>$id,'type'=>$type,'title'=>$title,'status'=>'publish','password'=>'','meta'=>$meta,'family_ids'=>[]],$extra);}
function rel($kind,$target,$filters=[],$facets=[]){return compact('kind','target','filters','facets');}
function edge($id,$p,$q,$t,$s,$status){return ['id'=>$id,'plant_id'=>$p,'quote_id'=>$q,'term_id'=>$t,'source_id'=>$s,'status'=>$status];}
function go($p,$e,$type,$q='',$d=[],$r=null,$page=1,$per=12){return PDB_B02_Facets::search($p,$e,$type,$q,$d,$r,$page,$per);}
$p=[
postrow(1,'pdb_plant','Olea europaea',['pdb_vernacular_names'=>'Olivo; ulivo','pdb_uses_nonmedical'=>'Illuminazione storica'],['family_ids'=>[69]]),
postrow(2,'pdb_plant','Olivo alternativo',['pdb_vernacular_names'=>'ulivo'],['family_ids'=>[70]]),
postrow(3,'pdb_quote','Genesi 3:7',['pdb_bible_book'=>'GEN','pdb_testament'=>'AT']),
postrow(4,'pdb_quote','Isaia 38:21',['pdb_bible_book'=>'ISA','pdb_testament'=>'Antico Testamento']),
postrow(5,'pdb_term','Lemma'),
postrow(6,'pdb_source','Fonte A',['pdb_source_type'=>'book']),
postrow(7,'pdb_source','Fonte B',['pdb_source_type'=>'article']),
postrow(8,'pdb_medicine','Foglie',['pdb_plant_id'=>'1','pdb_evidence_level'=>'traditional','pdb_historical_claim'=>'Uso storico per febbre']),
postrow(9,'pdb_medicine','Radice',['pdb_plant_id'=>'1','pdb_evidence_level'=>'traditional','pdb_historical_claim'=>'Uso storico per febbre'],['status'=>'draft']),
postrow(10,'pdb_quote','Siracide',['pdb_testament'=>'Antico Testamento (deuterocanonico)']),
postrow(11,'pdb_quote','Apocrifo',['pdb_testament'=>'Tradizione apocrifa']),
postrow(12,'pdb_source','Fonte confusa',['pdb_source_type'=>['book','article']]),
postrow(13,'pdb_medicine','Frutto',['pdb_plant_id'=>'99','pdb_evidence_level'=>'traditional']),
postrow(14,'pdb_source','Fonte protetta',['pdb_source_type'=>'book'],['password'=>'fixture']),
];
$e=[edge(1,1,3,5,6,'probabile'),edge(2,1,4,5,7,'consolidata'),edge(3,2,3,5,7,'consolidata'),edge(4,1,null,5,6,'controversa'),edge(5,1,3,5,14,'consolidata')];
gate('family direct exact term ID',ids(go($p,$e,'pdb_plant','',['family_id'=>69]))===[1]);
gate('family and text before rank',ids(go($p,$e,'pdb_plant','ulivo',['family_id'=>70]))===[2]);
gate('nonmedical documented mention',ids(go($p,$e,'pdb_plant','',['nonmedical_mention'=>'illuminazione']))===[1]);
gate('raw AT not merged with Italian label',ids(go($p,$e,'pdb_quote','',['testament_raw'=>'AT']))===[3]);
gate('deuterocanonical distinct',ids(go($p,$e,'pdb_quote','',['testament_raw'=>'Antico Testamento (deuterocanonico)']))===[10]);
gate('apocryphal distinct',ids(go($p,$e,'pdb_quote','',['testament_raw'=>'Tradizione apocrifa']))===[11]);
gate('book raw exact',ids(go($p,$e,'pdb_quote','',['book_raw'=>'ISA']))===[4]);
gate('source type exact and conflict protected excluded',ids(go($p,$e,'pdb_source','',['source_type_raw'=>'book']))===[6]);
gate('medicine documentary claim plus evidence and public plant',ids(go($p,$e,'pdb_medicine','',['medicine_plant_id'=>1,'evidence_raw'=>'traditional','historical_mention'=>'febbre']))===[8]);
gate('medicine unresolved plant filter excluded',go($p,$e,'pdb_medicine','',['medicine_plant_id'=>99])['total']===0);
gate('wrong direct facet scope rejected',isset(go($p,$e,'pdb_plant','',['evidence_raw'=>'traditional'])['error']));
gate('wrong relation target rejected',isset(go($p,$e,'pdb_plant','',[],rel('identifications','term_id'))['error']));
gate('same-edge direct and endpoint and query',ids(go($p,$e,'pdb_plant','ulivo',['family_id'=>69],rel('identifications','plant_id',['status'=>'probabile'],['book_raw'=>'GEN','source_type_raw'=>'book'])))===[1]);
gate('no across-edge certainty/book false positive',go($p,$e,'pdb_plant','ulivo',['family_id'=>69],rel('identifications','plant_id',['status'=>'consolidata'],['book_raw'=>'GEN','source_type_raw'=>'book']))['total']===0);
gate('no cross-edge source/book false positive',go($p,$e,'pdb_plant','ulivo',['family_id'=>69],rel('identifications','plant_id',[],['book_raw'=>'GEN','source_type_raw'=>'article']))['total']===0);
$r=go($p,$e,'pdb_plant','ulivo',[],rel('identifications','plant_id'));
gate('dedup preserves evidence and null quote',$r['total']===2&&$r['items'][0]['relation_ids']===[1,2,4]);
gate('null quote cannot satisfy book facet',go($p,$e,'pdb_plant','',[],rel('identifications','plant_id',['missing_quote'=>true],['book_raw'=>'GEN']))['total']===0);
gate('relation endpoint facet wrong family scope rejected',isset(go($p,$e,'pdb_plant','',[],rel('identifications','plant_id',[],['evidence_raw'=>'traditional']))['error']));
$pass=[['id'=>1,'quote_id'=>3,'term_id'=>5]];
gate('passage terms quote facet',ids(go($p,$pass,'pdb_term','',[],rel('passage_terms','term_id',[],['book_raw'=>'GEN'])))===[5]);
$cit=[['id'=>1055,'source_id'=>6,'object_type'=>'pdb_plant','object_id'=>1],['id'=>4108,'source_id'=>6,'object_type'=>'pdb_plant','object_id'=>1],['id'=>1056,'source_id'=>6,'object_type'=>'pdb_plant','object_id'=>1],['id'=>12,'source_id'=>6,'object_type'=>'pdb_quote','object_id'=>3]];
$r=go($p,$cit,'pdb_plant','',[],rel('source_citations','object_id',[],['source_type_raw'=>'book']));
gate('citation type scope blocked rows and separate evidence',$r['total']===1&&$r['items'][0]['relation_ids']===[1055,4108]);
gate('no source citation certainty inference',isset(go($p,$cit,'pdb_plant','',[],rel('source_citations','object_id',['status'=>'consolidata']))['error']));
gate('empty browse with stable pagination',go($p,[],'pdb_plant','',[],null,2,1)['total']===2&&count(go($p,[],'pdb_plant','',[],null,2,1)['items'])===1);
gate('invalid whitespace value rejected',isset(go($p,[],'pdb_quote','',['book_raw'=>' GEN'])['error']));
gate('SQL-like facet key rejected',isset(go($p,[],'pdb_quote','',['book_raw OR 1=1'=>'x'])['error']));
gate('invalid query punctuation rejected',isset(go($p,[],'pdb_quote','%%') ['error']));
gate('invalid page rejected',isset(go($p,[],'pdb_quote','',[],null,0)['error']));
gate('duplicate post rejected',isset(go([$p[0],$p[0]],[],'pdb_plant')['error']));
gate('duplicate edge rejected',isset(go($p,[$e[0],$e[0]],'pdb_plant','',[],rel('identifications','plant_id'))['error']));
$many=[];$edges=[];for($i=1;$i<=151;$i++){$many[]=postrow(100+$i,'pdb_plant','Olivo',['pdb_vernacular_names'=>'ulivo'],['family_ids'=>[$i===151?69:70]]);$edges[]=edge($i,100+$i,3,5,6,'probabile');}
$many=array_merge($many,[$p[2],$p[4],$p[5]]);
$r=go($many,$edges,'pdb_plant','ulivo',['family_id'=>69],rel('identifications','plant_id'),1,12);
gate('filter applied before truncation even after 150 matches',$r['total']===1&&ids($r)===[251]);
gate('all combined results paginated consistently',go($many,$edges,'pdb_plant','ulivo',[],rel('identifications','plant_id'),13,12)['total']===151&&count(go($many,$edges,'pdb_plant','ulivo',[],rel('identifications','plant_id'),13,12)['items'])===7);
function load_rows($base,$k,$parts=1){$all=[];for($i=1;$i<=$parts;$i++){$suffix=$parts===1?'':'_B0'.$i;$j=json_decode(file_get_contents($base.'/APPARATI_A8_P06_G02_INV_'.$k.$suffix.'_2026-12-03.json'),true);if(!$j||!isset($j['pages']))exit(2);foreach($j['pages'] as $page)foreach($page['rows'] as $r)$all[]=$r;}return $all;}
$base=$argv[1]??'';if(!$base)exit(2);
$all=[];foreach(PDB_B02_Search::TYPES as $t)foreach(load_rows($base,$t,$t==='pdb_source'?4:1) as $r)$all[]=postrow((int)$r['ID'],$t,$r['post_title'],$r['meta_values'],['status'=>$r['post_status']]);
$I=load_rows($base,'identifications');
gate('G02 full snapshot',count($all)===3758&&count($I)===750);
foreach(['AT'=>304,'NT'=>55,'OT'=>7,'Antico Testamento'=>17,'Nuovo Testamento'=>3,'Antico Testamento (deuterocanonico)'=>1,'Antico Testamento deuterocanonico'=>1,'Tradizione apocrifa'=>2] as $v=>$count)gate('G02 raw testament '.$v,go($all,[],'pdb_quote','',['testament_raw'=>$v])['total']===$count);
gate('G02 same identification #1',ids(go($all,$I,'pdb_plant','ulivo',[],rel('identifications','plant_id',['quote_id'=>139,'term_id'=>140,'status'=>'consolidata'],['book_raw'=>'GEN'])))===[129]);
gate('G02 false cross-edge certainty stays zero',go($all,$I,'pdb_plant','',[],rel('identifications','plant_id',['plant_id'=>152,'quote_id'=>153,'term_id'=>155,'status'=>'consolidata']))['total']===0);
gate('G02 Isaia second relation',ids(go($all,$I,'pdb_plant','',[],rel('identifications','plant_id',['plant_id'=>152,'quote_id'=>154,'term_id'=>155,'status'=>'consolidata'],['book_raw'=>'ISA'])))===[152]);
echo "RESULT $n checks, $fail failed\n";exit($fail?1:0);
