<?php
if(PHP_SAPI!=='cli')exit(2);
define('ABSPATH',__DIR__);
require dirname(__DIR__).'/interface.php';
$n=0;$fail=0;
function gate($label,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$label.PHP_EOL;}
$P='PDB_B02_Presentation';$I='PDB_B02_Interface';
foreach([['pdb_year','0',''],['pdb_year','2026','2026'],['pdb_year','ca. 1900','ca. 1900'],['pdb_language','grc','Greco antico'],['pdb_language','el','Greco'],['pdb_language','hbo','Ebraico biblico'],['pdb_language','he','Ebraico'],['pdb_language','arc','Aramaico'],['pdb_language','unknown','unknown'],['pdb_source_type','website','Risorsa web'],['pdb_source_type','article','Articolo'],['pdb_source_type','institutional_monograph','Monografia istituzionale'],['pdb_source_type','articolo scientifico — caso clinico','articolo scientifico — caso clinico'],['pdb_source_type','unknown','unknown'],['pdb_authors','0','0']] as $x)gate('display '.$x[0].' '.$x[1],$P::display_value($x[0],$x[1])===$x[2]);
foreach(['title_exact'=>'Titolo corrispondente','pdb_vernacular_names_exact'=>'Nome comune: corrispondenza','pdb_scientific_name_folded'=>'Nome scientifico: ricerca normalizzata','pdb_scientific_synonyms_documented_mention'=>'Sinonimi documentati: menzione','lexicon_reference_pertinence_unverified'=>'Pertinenza lessicale da verificare','unknown'=>'Corrispondenza nella ricerca'] as $k=>$v)gate('match '.$k,$I::match_label($k)===$v);
$state=['q'=>'H7021','mode'=>'plants_by_term','type'=>'pdb_plant'];
$r=['total'=>1,'page'=>1,'pages'=>1,'items'=>[['id'=>1,'type'=>'pdb_plant','match'=>'lexicon_reference_pertinence_unverified','evidence'=>[348]]]];
$resolve=static function($id,$type){return ['type'=>$type,'status'=>'publish','password'=>'','title'=>'Ricinus communis','path'=>'/ricino/','details'=>[]];};
$e=[1=>[['status'=>'probabile','locator'=>'p. 7','links'=>[]]]];
$h=$I::render('/atlante/',$state,$r,$resolve,[],$e);
gate('singular count',strpos($h,'1 risultato</h2>')!==false);
gate('singular evidence',strpos($h,'1 identificazione documentata corrispondente; non indica certezza globale.')!==false);
gate('status displayed before details',strpos($h,'Stato delle identificazioni corrispondenti:</strong> Probabile')!==false&&strpos($h,'pdb-b02-status-summary')<strpos($h,'<details class="pdb-b02-evidence"'));
gate('no certainty inferred',strpos($h,'non indica certezza globale')!==false&&strpos($h,'Consolidata</strong>')===false);
gate('short label and same key',strpos($h,'value="plants_by_term" selected>Piante per nome biblico')!==false);
$r['items'][0]['evidence']=[348,349];$e[1][]=['status'=>'controversa','locator'=>'p. 8','links'=>[]];
$h=$I::render('/atlante/',$state,$r,$resolve,[],$e);
gate('mixed status retained',strpos($h,'Probabile · Controversa')!==false);
gate('plural evidence',strpos($h,'2 identificazioni documentate corrispondenti')!==false);
$e[1][1]['status']='inventato';$h=$I::render('/atlante/',$state,$r,$resolve,[],$e);
gate('unknown status fails closed',strpos($h,'role="alert"')!==false&&strpos($h,'pdb-b02-card"')===false);
$h=$I::render('/atlante/',$state,$r,$resolve,[],[]);
gate('no evidence no invented status',strpos($h,'pdb-b02-status-summary')===false);
gate('banner no stale version',strpos(file_get_contents(dirname(__DIR__).'/preview-template.php'),'Professional UI 0.1.2')===false);
echo "EDITORIAL RESULT $n checks, $fail failed\n";exit($fail?1:0);
