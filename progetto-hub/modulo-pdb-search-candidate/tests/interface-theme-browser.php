<?php
// Synthetic browser fixture; no WordPress runtime or production data.
define('ABSPATH',__DIR__);
require_once dirname(__DIR__).'/interface.php';
$state=['q'=>'','type'=>'pdb_plant','mode'=>'direct','family_id'=>'2'];
$nojs=isset($_GET['nojs']);$landing=isset($_GET['landing']);if($landing)$state=[];
$items=[];
foreach(range(1,6) as $id)$items[]=['id'=>$id,'type'=>'pdb_plant','title'=>'Fixture '.$id,'match'=>'title_exact','evidence'=>[$id]];
$resolve=static function($id,$type){return ['type'=>$type,'status'=>'publish','password'=>'','title'=>'Esempio sintetico '.$id.' — '.str_repeat('nome-botanico-',4),'path'=>'/fixture/','details'=>[['label'=>'Nome scientifico','value'=>'Ficus carica','italic'=>true]],'image'=>['path'=>'/tests/fixture-image.php','width'=>1,'height'=>1,'alt'=>'Immagine di prova']];};
$paths=[];for($i=1;$i<=8;$i++)$paths[]=['path'=>'/percorso-'.$i.'/','title'=>'Percorso fixture '.$i,'description'=>str_repeat('Descrizione tematica di prova. ',3),'image'=>['path'=>'/tests/fixture-image.php','width'=>600,'height'=>480,'alt'=>'Tavola di prova '.$i]];
$paths[]=['path'=>'/percorsi/','title'=>'Indice','index'=>true];
$evidence=[];foreach(range(1,6) as $id)$evidence[$id]=[['status'=>'probabile','locator'=>'p. 7, esempio sintetico','links'=>[['type'=>'pdb_quote','title'=>'Genesi 3:7 (fixture)','path'=>'/fixture/'],['type'=>'pdb_source','title'=>'Fonte di prova','path'=>'/fixture/']]]];
?><!doctype html><html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Fixture B02-L04</title><link rel="stylesheet" href="theme-context/editorial-shell.css"><link rel="stylesheet" href="theme-context/home-atlas.css"><link rel="stylesheet" href="theme-context/hub-editorial.css"><link rel="stylesheet" href="../interface.css"></head><body style="margin:0"><?php if($landing){foreach($items as &$item){$item['evidence']=[];$item['match']='browse';}unset($item);}echo PDB_B02_Interface::render('/fixture/',$state,['total'=>18,'pages'=>2,'page'=>1,'items'=>$items],$resolve,[2=>'Famiglia di prova'],$landing?[]:$evidence,['pdb_atlas_preview'=>'1','pdb_atlas_nonce'=>'abc123def4'],$landing,['pdb_plant'=>261,'pdb_quote'=>390,'pdb_term'=>251,'pdb_medicine'=>218,'pdb_source'=>2636],$paths);?><?php if(!$nojs):?><script src="../interface.js"></script><?php endif;?></body></html>
