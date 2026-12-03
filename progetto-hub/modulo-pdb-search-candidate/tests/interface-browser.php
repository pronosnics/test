<?php
// Synthetic browser fixture; no WordPress runtime or production data.
define('ABSPATH',__DIR__);
require_once dirname(__DIR__).'/interface.php';
$state=['q'=>'','type'=>'pdb_plant','mode'=>'direct','family_id'=>'2'];
$items=[];
foreach(range(1,6) as $id)$items[]=['id'=>$id,'type'=>'pdb_plant','title'=>'Fixture '.$id,'match'=>'title_exact','evidence'=>[]];
$resolve=static function($id,$type){return ['type'=>$type,'status'=>'publish','password'=>'','title'=>'Esempio sintetico '.$id.' — '.str_repeat('nome-botanico-',4),'path'=>'/fixture/'];};
?><!doctype html><html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Fixture B02-L04</title><link rel="stylesheet" href="../interface.css"></head><body style="margin:0"><?php echo PDB_B02_Interface::render('/fixture/',$state,['total'=>18,'pages'=>2,'page'=>1,'items'=>$items],$resolve,[2=>'Famiglia di prova']);?><script src="../interface.js"></script></body></html>
