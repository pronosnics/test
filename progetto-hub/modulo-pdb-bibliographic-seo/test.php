<?php
require __DIR__.'/generator.php';
function gate($name,$ok){global $checks;$checks++;if(!$ok){fwrite(STDERR,"FAIL ".$name.PHP_EOL);exit(1);}}
function read_json($p){$d=json_decode(file_get_contents($p),true);if(!is_array($d))throw new RuntimeException($p);return $d;}
$checks=0;
$b=['post_type'=>'pdb_source','status'=>'publish','password_protected'=>false,'singular'=>true,'preview'=>false,'duplicate_meta'=>false,'saved_title'=>'','saved_description'=>'','current_title'=>'Kew | Bibliografia biblica','current_description'=>'Tassonomia dell’olivo.','post_title'=>'Kew / POWO — Olea europaea L.','full_title'=>'Plants of the World Online — Olea europaea L.','edition'=>'','publisher'=>''];
$f=function($changes=[])use($b){return PDB_Bibliographic_SEO::propose(array_replace($b,$changes));};
$r=$f();gate('generic fallback',$r['title']===$b['post_title']&&$r['title_changed']);gate('existing description preserved',$r['description']===$b['current_description']&&!$r['description_changed']);
foreach(['pdb_plant','pdb_quote','pdb_term','pdb_medicine','page','post'] as $kind)gate('non-source unchanged '.$kind,!$f(['post_type'=>$kind])['title_changed']);
foreach([['status'=>'draft'],['status'=>'private'],['password_protected'=>true],['singular'=>false],['preview'=>true],['duplicate_meta'=>true]] as $v)gate('excluded context '.json_encode($v),!$f($v)['title_changed']);
foreach(['Titolo manuale','%%title%%','0'] as $s)gate('manual title preserved',!$f(['saved_title'=>$s])['title_changed']);
gate('manual description preserved',!$f(['saved_description'=>'Personalizzata','current_description'=>''])['description_changed']);
gate('invalid saved meta rejected',!$f(['saved_title'=>[]])['title_changed']);
gate('specific title preserved',!$f(['current_title'=>'Olea europaea — Plants of the World Online'])['title_changed']);
gate('missing description fallback',$f(['current_description'=>''])['description']==='Fonte bibliografica: Plants of the World Online — Olea europaea L..' ? false : $f(['current_description'=>''])['description']==='Fonte bibliografica: Plants of the World Online — Olea europaea L.');
gate('truncation flagged without change',in_array('description_review_required',$f(['current_description'=>'Uso storico; rischio…'])['reason'],true)&&!$f(['current_description'=>'Uso storico; rischio…'])['description_changed']);
gate('long description not cut',!$f(['current_description'=>'','full_title'=>str_repeat('a',180),'post_title'=>str_repeat('b',180)])['description_changed']);
gate('entity and markup normalization',$f(['post_title'=>'Kew &amp; <i>Olea</i>'])['title']==='Kew & Olea');
gate('no generic invented title',!$f(['post_title'=>'Bibliografia','full_title'=>''])['title_changed']);
gate('unresolved placeholder not emitted',!$f(['post_title'=>'%%title%%','full_title'=>''])['title_changed']);
gate('malformed UTF8 rejected',PDB_Bibliographic_SEO::plain("\xff")==='');
gate('no title truncation',PDB_Bibliographic_SEO::length($f(['post_title'=>str_repeat('a',200)])['title'])===200);
gate('long title flagged',in_array('title_length_review',$f(['post_title'=>str_repeat('a',200)])['reason'],true));
gate('Unicode length',PDB_Bibliographic_SEO::length('βίβλος')===6);
gate('edition included only if fits',strpos($f(['current_description'=>'','edition'=>'Edizione 1952, p. 71'])['description'],'p. 71')!==false);
$inventory=[];foreach(['01','02'] as $p){foreach(read_json(__DIR__.'/fixtures/inventory-'.$p.'.json')['records'] as $x){gate('inventory unique '.$x['id'],!isset($inventory[$x['id']]));$inventory[$x['id']]=$x;}}
$static=[];foreach(['01','02'] as $p){foreach(read_json(__DIR__.'/../../grilli-caiola-bibbia/FASE_B_SEO_INVENTORY_012_FONTI_P'.$p.'_2026-12-03.json')['records'] as $x){gate('static unique '.$x['id'],!isset($static[$x['id']]));$static[$x['id']]=$x;}}
gate('complete ID match',count($inventory)===2636&&count($static)===2636&&!array_diff_key($inventory,$static)&&!array_diff_key($static,$inventory));
$context=['post_type'=>'pdb_source','status'=>'publish','password_protected'=>false,'singular'=>true,'preview'=>false];
$stats=['records'=>0,'manual_title'=>0,'manual_description'=>0,'hypothetical_title_changes'=>0,'hypothetical_description_changes'=>0,'ambiguous_or_truncated'=>0,'titles_over_70'=>0,'title_keys'=>[],'description_over_160'=>0,'max_title_length'=>0];
foreach($inventory as $id=>$x){$s=$static[$id];$amb=$x['duplicate_meta']||$x['truncated']||in_array('duplicate_saved_meta',$s['flags'],true)||in_array('oversize_saved_meta',$s['flags'],true);$r=array_merge($context,$x,['duplicate_meta'=>$amb,'saved_title'=>$s['saved_title']?'MANUAL_TITLE':'','saved_description'=>$s['saved_desc']?'MANUAL_DESC':'','current_title'=>$s['saved_title']?'MANUAL_TITLE':'Autore | Bibliografia biblica','current_description'=>$s['saved_desc']?'MANUAL_DESC':'']);$p=PDB_Bibliographic_SEO::propose($r);
$stats['records']++;if($amb)$stats['ambiguous_or_truncated']++;if($s['saved_title']){$stats['manual_title']++;gate('manual title intact '.$id,$p['title']==='MANUAL_TITLE');}if($s['saved_desc']){$stats['manual_description']++;gate('manual desc intact '.$id,$p['description']==='MANUAL_DESC');}
if($p['title_changed']){$stats['hypothetical_title_changes']++;$len=PDB_Bibliographic_SEO::length($p['title']);$stats['max_title_length']=max($stats['max_title_length'],$len);if($len>70)$stats['titles_over_70']++;$k=PDB_Bibliographic_SEO::key($p['title']);$stats['title_keys'][$k][]=$id;gate('candidate plain '.$id,$p['title']===PDB_Bibliographic_SEO::plain($p['title']));}
if($p['description_changed']){$stats['hypothetical_description_changes']++;if(PDB_Bibliographic_SEO::length($p['description'])>160)$stats['description_over_160']++;}
}
$stats['duplicate_candidate_groups']=array_values(array_filter($stats['title_keys'],function($x){return count($x)>1;}));unset($stats['title_keys']);gate('description bounded',$stats['description_over_160']===0);
$sample=[];foreach(['01','02','03'] as $part){foreach(read_json(__DIR__.'/fixtures/public-'.$part.'.json') as $x){gate('live fixture valid '.$x['id'],$x['http']===200&&$x['verified']===true);$id=$x['id'];$m=$inventory[$id];$r=array_merge($context,$m,$x,['duplicate_meta'=>$m['duplicate_meta']||$m['truncated']]);$p=PDB_Bibliographic_SEO::propose($r);gate('sample desc unchanged '.$id,$p['description']===$x['current_description']);if($x['saved_title']!=='')gate('sample manual title unchanged '.$id,$p['title']===$x['current_title']);$sample[]=['id'=>$id,'before'=>$x['current_title'],'after'=>$p['title'],'changed'=>$p['title_changed'],'description_changed'=>$p['description_changed'],'reason'=>$p['reason']];}}
gate('18 sample fixtures',count($sample)===18);
echo 'DRY RUN '.json_encode($stats,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).PHP_EOL;
echo 'SAMPLE '.json_encode($sample,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).PHP_EOL;
echo "RESULT $checks checks, 0 failed\n";
