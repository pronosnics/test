<?php
if(PHP_SAPI!=='cli')exit(2);
define('ABSPATH',__DIR__);
function remove_accents($s){return strtr($s,['é'=>'e','è'=>'e','à'=>'a','ò'=>'o','ì'=>'i','ù'=>'u','Á'=>'A','á'=>'a','É'=>'E']);}
require dirname(__DIR__).'/faceted-provider.php';
$n=0;$fail=0;function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
function row($id,$type,$title,$meta=[],$extra=[]){return array_merge(['id'=>$id,'type'=>$type,'title'=>$title,'status'=>'publish','password'=>'','meta'=>$meta],$extra);}
function ids($r){return array_column($r['items']??[],'id');}
function load_rows($base,$k,$parts=1){$all=[];for($i=1;$i<=$parts;$i++){$suffix=$parts===1?'':'_B0'.$i;$j=json_decode(file_get_contents($base.'/APPARATI_A8_P06_G02_INV_'.$k.$suffix.'_2026-12-03.json'),true);if(!$j||!isset($j['pages']))exit(2);foreach($j['pages'] as $p)foreach($p['rows'] as $r)$all[]=$r;}return $all;}
$base=$argv[1]??'';if(!$base)exit(2);
$P=[];foreach(PDB_B02_Search::TYPES as $t)foreach(load_rows($base,$t,$t==='pdb_source'?4:1) as $p)$P[]=row((int)$p['ID'],$t,$p['post_title'],$p['meta_values'],['status'=>$p['post_status']]);
$I=load_rows($base,'identifications');$T=load_rows($base,'passage_terms');$C=load_rows($base,'source_citations',4);
function s($posts,$edges,$r){return PDB_B02_Faceted::search($posts,$edges,$r);}
function direct($t,$f,$query=''){return ['type'=>$t,'facets'=>['target'=>$f],'query'=>$query];}
foreach(['AT'=>328,'NT'=>58,'deuterocanonical'=>2,'apocryphal'=>2] as $k=>$n)gate('G02 testament group '.$k,s($P,[],direct('pdb_quote',['testament_group'=>$k]))['total']===$n);
gate('G02 raw AT unchanged',s($P,[],direct('pdb_quote',['testament'=>'AT']))['total']===304);
gate('G02 raw OT unchanged',s($P,[],direct('pdb_quote',['testament'=>'OT']))['total']===7);
gate('G02 primary book alias plus interval',ids(s($P,[],direct('pdb_quote',['book_code'=>'JHN'],'Giovanni 15:5')))===[144]);
gate('G02 wrong book no result',s($P,[],direct('pdb_quote',['book_code'=>'GEN'],'Giovanni 15:5'))['total']===0);
$baseReq=['kind'=>'identifications','target'=>'plant_id','text_scope'=>'quote_id','type'=>'pdb_plant','query'=>'Genesi 3:7','filters'=>['plant_id'=>152,'term_id'=>155,'status'=>'probabile'],'facets'=>['quote_id'=>['book_code'=>'GEN','testament_group'=>'AT'],'source_id'=>['source_type'=>'book']]];
$r=s($P,$I,$baseReq);
gate('G02 same edge text and facets',ids($r)===[152]&&$r['items'][0]['evidence']===[3]&&$r['items'][0]['evidence_matches']===[['relation_id'=>3,'matched_endpoint_id'=>153]]);
$bad=$baseReq;$bad['filters']['status']='consolidata';
gate('G02 false cross-edge certainty excluded',s($P,$I,$bad)['total']===0);
$bad=$baseReq;$bad['facets']['quote_id']['book_code']='ISA';
gate('G02 text and facet cannot use different quote',s($P,$I,$bad)['total']===0);
$bad=$baseReq;$bad['facets']['source_id']['source_type']='article';
gate('G02 source category cannot be inferred',s($P,$I,$bad)['total']===0);
$r=s($P,$I,['kind'=>'identifications','target'=>'plant_id','text_scope'=>'term_id','query'=>'זית','filters'=>['plant_id'=>129,'quote_id'=>139]]);
gate('G02 Hebrew endpoint text',ids($r)===[129]&&$r['items'][0]['evidence']===[1]);
$r=s($P,$T,['kind'=>'passage_terms','target'=>'term_id','text_scope'=>'quote_id','query'=>'Giovanni 15:5','filters'=>['quote_id'=>144]]);
gate('G02 independent passage-term text',in_array(145,ids($r),true));
$r=s($P,$C,['kind'=>'source_citations','target'=>'object_id','filters'=>['source_id'=>1930,'object_type'=>'pdb_plant','object_id'=>1922]]);
gate('G02 separate citation evidence retained',ids($r)===[1922]&&in_array(1055,$r['items'][0]['evidence'],true)&&in_array(4108,$r['items'][0]['evidence'],true));
$r=s($P,$C,['kind'=>'source_citations','target'=>'source_id','filters'=>['object_type'=>'pdb_medicine','object_id'=>5599]]);
gate('G02 draft citation cannot expose source relation', $r['total']===0);
$r=s($P,$I,['kind'=>'identifications','target'=>'plant_id','filters'=>['missing_term'=>true],'text_scope'=>'term_id','query'=>'ficus']);
gate('missing endpoint cannot satisfy nonempty text',$r['total']===0);
$r=s($P,$I,['kind'=>'identifications','target'=>'plant_id','filters'=>['missing_term'=>true],'text_scope'=>'term_id']);
gate('empty text keeps explicit missing endpoint', $r['total']>0);
$F=[
row(1,'pdb_plant','Olivo',['pdb_vernacular_names'=>'Olivo; ulivo','pdb_uses_nonmedical'=>'Olio per illuminazione'],['family_ids'=>[69]]),
row(2,'pdb_plant','Olivo due',['pdb_vernacular_names'=>'ulivo','pdb_uses_nonmedical'=>'Olio alimentare'],['family_ids'=>[70]]),
row(3,'pdb_medicine','Foglie',['pdb_historical_claim'=>'Uso storico per febbre','pdb_evidence_level'=>'traditional','pdb_part'=>'Foglie']),
row(4,'pdb_medicine','Altro',['pdb_historical_claim'=>'Uso storico per febbre','pdb_evidence_level'=>'clinical','pdb_part'=>'Radici']),
row(5,'pdb_medicine','Studio',['pdb_historical_claim'=>'','pdb_reported_activity'=>'febbre','pdb_evidence_level'=>'traditional','pdb_part'=>'Foglie']),
row(6,'pdb_medicine','Conflitto',['pdb_historical_claim'=>'febbre','pdb_evidence_level'=>['traditional','clinical'],'pdb_part'=>'Foglie']),
row(7,'pdb_plant','Nascosto',['pdb_vernacular_names'=>'ulivo'],['password'=>'x','family_ids'=>[69]]),
row(8,'pdb_source','Libro',['pdb_source_type'=>'book']),
row(9,'pdb_source','Senza tipo',['pdb_source_type'=>'']),
row(10,'pdb_quote','Passo',['pdb_bible_book'=>'2 Esdras (4 Esdra)','pdb_testament'=>'Tradizione apocrifa']),
];
gate('synthetic family ID not family name inference',ids(s($F,[],direct('pdb_plant',['family_id'=>69],'ulivo')))===[1]);
gate('synthetic nonmedical documented mention',ids(s($F,[],direct('pdb_plant',['nonmedical_use'=>'illuminazione'])))===[1]);
gate('synthetic historical claim and evidence same medicine',ids(s($F,[],direct('pdb_medicine',['historical_use'=>'febbre','evidence_level'=>'traditional','medicine_part'=>'Foglie'])))===[3]);
gate('reported activity alone not historical claim',!in_array(5,ids(s($F,[],direct('pdb_medicine',['historical_use'=>'febbre']))),true));
gate('conflicting evidence metadata not silently merged',!in_array(6,ids(s($F,[],direct('pdb_medicine',['evidence_level'=>'traditional']))),true));
gate('source type exact documented only',ids(s($F,[],direct('pdb_source',['source_type'=>'book'])))===[8]);
gate('ambiguous Esdras raw label retained',ids(s($F,[],direct('pdb_quote',['book'=>'2 Esdras (4 Esdra)'])))===[10]);
gate('invalid ambiguous book_code rejected',isset(s($F,[],direct('pdb_quote',['book_code'=>'2ES']))['error']));
gate('no generic AT merging apocrypha',s($F,[],direct('pdb_quote',['testament_group'=>'AT']))['total']===0);
gate('cross-type direct facet rejected',isset(s($F,[],direct('pdb_plant',['historical_use'=>'febbre']))['error']));
gate('direct all facet requires explicit CPT',isset(s($F,[],direct('all',['family_id'=>69]))['error']));
gate('unknown raw key rejected',isset(s($F,[],direct('pdb_plant',['arbitrary'=>'x']))['error']));
gate('relation scope rejects medicine facet on plant',isset(s($F,[],['kind'=>'identifications','target'=>'plant_id','facets'=>['plant_id'=>['evidence_level'=>'traditional']]])['error']));
gate('object projection needs explicit type',isset(s($F,[],['kind'=>'source_citations','target'=>'object_id'])['error']));
gate('non-target text scope rejected for direct',isset(s($F,[],['text_scope'=>'quote_id'])['error']));
gate('invalid filter shape rejected',isset(s($F,[],['kind'=>'identifications','target'=>'plant_id','filters'=>['status'=>'all']])['error']));
gate('literal punctuation rejected',isset(s($F,[],['query'=>'%%%'])['error']));
gate('invalid page rejected',isset(s($F,[],['page'=>0])['error']));
gate('duplicate post ID rejected',isset(s([$F[0],$F[0]],[],[])['error']));
gate('duplicate edge ID rejected',isset(s($P,[$I[0],$I[0]],['kind'=>'identifications','target'=>'plant_id'])['error']));
$B=[];for($i=1;$i<=151;$i++)$B[]=row($i,'pdb_plant','Uguale',['pdb_vernacular_names'=>'ulivo'],['family_ids'=>[$i%2===0?69:70]]);
$r=s($B,[],['type'=>'pdb_plant','query'=>'ulivo','facets'=>['target'=>['family_id'=>69]],'page'=>7,'per'=>12]);
gate('filter before pagination and correct total',$r['total']===75&&$r['pages']===7&&ids($r)===[146,148,150]);
gate('stable after reversed input',s(array_reverse($B),[],['type'=>'pdb_plant','query'=>'ulivo','facets'=>['target'=>['family_id'=>69]],'page'=>7,'per'=>12])===$r);
echo "FACET RESULT $n checks, $fail failed\n";exit($fail?1:0);
