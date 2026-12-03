<?php
if(PHP_SAPI!=='cli')exit(2);
define('ABSPATH',__DIR__);define('ARRAY_A','ARRAY_A');
require dirname(__DIR__).'/relational-provider.php';
$n=0;$fail=0;function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
function ids($r){return array_column($r['items']??[],'id');}
$base=$argv[1]??'';if(!$base)exit(2);
function load_rows($base,$k,$parts=1){$all=[];for($i=1;$i<=$parts;$i++){$suffix=$parts===1?'':'_B0'.$i;$j=json_decode(file_get_contents($base.'/APPARATI_A8_P06_G02_INV_'.$k.$suffix.'_2026-12-03.json'),true);if(!$j||!isset($j['pages']))exit(2);foreach($j['pages'] as $p)foreach($p['rows'] as $r)$all[]=$r;}return $all;}
$posts=[];foreach(PDB_B02_Search::TYPES as $t)foreach(load_rows($base,$t,$t==='pdb_source'?4:1) as $p)$posts[]=['id'=>(int)$p['ID'],'type'=>$t,'status'=>$p['post_status'],'password'=>''];
$I=load_rows($base,'identifications');$T=load_rows($base,'passage_terms');$C=load_rows($base,'source_citations',4);
function q($kind,$posts,$rows,$f=[],$page=1,$per=12){return PDB_B02_Relations::query($kind,$posts,$rows,$f,$page,$per);}
gate('snapshot 3758 distinct posts',count($posts)===3758&&count(array_unique(array_column($posts,'id')))===3758);
gate('snapshot 8661 rows in three distinct families',count($I)===750&&count($T)===500&&count($C)===7411);
gate('all 750 identifications visible in snapshot assumption',q('identifications',$posts,$I)['total']===750);
gate('500 passage-term associations',q('passage_terms',$posts,$T)['total']===500);
gate('four blocked and six draft citation rows excluded',q('source_citations',$posts,$C)['total']===7401);
gate('six original citations to draft #5599 preserved but hidden',count(array_filter($C,function($r){return $r['object_id']==='5599';}))===6&&q('source_citations',$posts,$C,['object_type'=>'pdb_medicine','object_id'=>5599])['total']===0);
foreach(['consolidata'=>118,'probabile'=>117,'controversa'=>515] as $status=>$expected)gate('status '.$status,q('identifications',$posts,$I,['status'=>$status])['total']===$expected);
gate('131 missing terms',q('identifications',$posts,$I,['missing_term'=>true])['total']===131);
gate('one missing quote',ids(q('identifications',$posts,$I,['missing_quote'=>true]))===[63]);
gate('same row positive #1',ids(q('identifications',$posts,$I,['plant_id'=>129,'quote_id'=>139,'term_id'=>140,'source_id'=>135,'status'=>'consolidata']))===[1]);
gate('same row positive #3',ids(q('identifications',$posts,$I,['plant_id'=>152,'quote_id'=>153,'term_id'=>155,'status'=>'probabile']))===[3]);
gate('false join across #3 and #4 rejected',q('identifications',$posts,$I,['plant_id'=>152,'quote_id'=>153,'term_id'=>155,'status'=>'consolidata'])['total']===0);
gate('same row #4 retained',ids(q('identifications',$posts,$I,['plant_id'=>152,'quote_id'=>154,'term_id'=>155,'status'=>'consolidata']))===[4]);
gate('missing term stays null',q('identifications',$posts,$I,['plant_id'=>143,'quote_id'=>194,'missing_term'=>true])['items'][0]['term_id']===null);
gate('passage term #1 does not imply status',isset(q('passage_terms',$posts,$T,['quote_id'=>139,'status'=>'consolidata'])['error']));
gate('bibliographic source scope distinct',isset(q('source_citations',$posts,$C,['source_id'=>775,'status'=>'consolidata'])['error']));
gate('source #775 original 466 and visible 466',count(array_filter($C,function($r){return $r['source_id']==='775';}))===466&&q('source_citations',$posts,$C,['source_id'=>775])['total']===466);
gate('parallel evidence IDs 1055 and 4108 preserved',in_array(1055,ids(q('source_citations',$posts,$C,['source_id'=>1930,'object_type'=>'pdb_plant','object_id'=>1922])),true)&&in_array(4108,ids(q('source_citations',$posts,$C,['source_id'=>1930,'object_type'=>'pdb_plant','object_id'=>1922])),true));
$r=PDB_B02_Relations::project('source_citations',$posts,$C,['source_id'=>1930,'object_type'=>'pdb_plant','object_id'=>1922],'object_id');
gate('deduplicated object retains separate evidence rows',$r['total']===1&&$r['items'][0]['id']===1922&&in_array(1055,$r['items'][0]['relation_ids'],true)&&in_array(4108,$r['items'][0]['relation_ids'],true));
gate('type required with object ID',isset(q('source_citations',$posts,$C,['object_id'=>129])['error']));
gate('invalid filter rejects SQL-like field',isset(q('identifications',$posts,$I,['status OR 1=1'=>'x'])['error']));
gate('invalid ID string not coerced',isset(q('identifications',$posts,$I,['plant_id'=>'129'])['error']));
gate('invalid status',isset(q('identifications',$posts,$I,['status'=>'all'])['error']));
gate('conflicting missing selector',isset(q('identifications',$posts,$I,['term_id'=>140,'missing_term'=>true])['error']));
gate('invalid false missing selector',isset(q('identifications',$posts,$I,['missing_term'=>false])['error']));
gate('invalid projection endpoint',isset(PDB_B02_Relations::project('identifications',$posts,$I,[],'object_id')['error']));
gate('pagination last page 6 stable',q('identifications',$posts,$I,[],63,12)['items']===q('identifications',$posts,array_reverse($I),[],63,12)['items']&&count(q('identifications',$posts,$I,[],63,12)['items'])===6);
gate('empty out-of-range page',q('identifications',$posts,$I,[],64,12)['items']===[]);
gate('duplicate relation ID fails',isset(q('identifications',$posts,[$I[0],$I[0]])['error']));
gate('duplicate post ID fails',isset(q('identifications',[$posts[0],$posts[0]],$I)['error']));
$protected=$posts;foreach($protected as &$p)if($p['id']===135)$p['password']='fixture';unset($p);
gate('protected source hides entire identification',q('identifications',$protected,$I,['source_id'=>135])['total']===0);
$draft=$posts;foreach($draft as &$p)if($p['id']===140)$p['status']='draft';unset($p);
gate('draft lemma hides entire identification and passage edge',q('identifications',$draft,$I,['term_id'=>140])['total']===0&&q('passage_terms',$draft,$T,['term_id'=>140])['total']===0);
$wrong=$posts;foreach($wrong as &$p)if($p['id']===129)$p['type']='pdb_term';unset($p);
gate('wrong endpoint type excludes edge',q('identifications',$wrong,$I,['plant_id'=>129])['total']===0);
$orphan=$I[0];$orphan['id']=999999;$orphan['plant_id']=999999;
gate('unresolved endpoint excludes entire edge',q('identifications',$posts,[$orphan])['total']===0);
$fake=$posts;foreach([1924,1928] as $id)$fake[]=['id'=>$id,'type'=>$id===1924?'pdb_plant':'pdb_source','status'=>'publish','password'=>''];
gate('blocked ids stay blocked even if endpoints appear',q('source_citations',$fake,array_values(array_filter($C,function($r){return in_array((int)$r['id'],[1056,1057,1058,1059],true);})))['total']===0);
$malformed=$I[0];unset($malformed['term_id']);gate('missing field not treated as explicit null',q('identifications',$posts,[$malformed])['total']===0);
$unknown=$I[0];$unknown['status']='unknown';gate('unknown status fails visibility',q('identifications',$posts,[$unknown])['total']===0);
$r=PDB_B02_Relations::project('identifications',$posts,$I,['missing_term'=>true],'term_id');
gate('null never becomes a projected lemma',$r['total']===0);
function overcap(){for($i=1;$i<=20001;$i++)yield ['id'=>$i];}
gate('explicit relation cap',q('identifications',$posts,overcap())['error']==='relation_limit_no_partial_results');
echo "RESULT $n checks, $fail failed\n";exit($fail?1:0);
