<?php
define('ABSPATH',__DIR__);
function add_action(...$a){}
require dirname(__DIR__).'/pdb-atlas-preview.php';
require dirname(__DIR__).'/interface.php';
$n=0;function ck($v,$msg){global $n;if(!$v){fwrite(STDERR,"FAIL $msg\n");exit(1);}++$n;}
$base='pdb_atlas_preview=1&pdb_atlas_nonce=abc123def4';
$c='PDB_B02_Preview';
$parsed=$c::parse_query($base.'&pdb_search%5Bq%5D=%D7%96%D7%99%D7%AA&pdb_search%5Btype%5D=pdb_term');
ck($parsed['state']===['q'=>'זית','type'=>'pdb_term'],'strict UTF8 query');
foreach(['','pdb_atlas_preview=1','pdb_atlas_preview=0&pdb_atlas_nonce=abc123def4',$base.'&pdb_atlas_preview=1',$base.'&pdb_atlas_nonce=abc123def4',$base.'&pdb_search[q]=one&pdb_search%5Bq%5D=two',$base.'&pdb_search[q][]=one',$base.'&pdb_search[x]=one',$base.'&atlas_area=pdb_plant',$base.'&pdb_search[q]=%ZZ',$base.'&pdb_search[q]=%00',$base.'&pdb_search[q]=%0A',$base.'&pdb_search[q]='.str_repeat('a',481),$base.'&pdb_search[q]='.str_repeat('a',8200),$base.'&pdb_search=q',$base.'&pdb.search[q]=q',$base.'&pdb_search[q]=%FF',$base.'&',$base.'&x'] as $i=>$bad)ck($c::parse_query($bad)===null,'reject invalid query '.$i);
$route=['pdb_atlas_preview'=>'1','pdb_atlas_nonce'=>'abc123def4'];
$state=['q'=>'Ficus','type'=>'pdb_plant'];
$result=['total'=>13,'pages'=>2,'page'=>1,'items'=>[]];
$h=PDB_B02_Interface::render('/atlante/',$state,$result,static function(){return null;},[],[],$route);
ck(strpos($h,'name="pdb_atlas_preview" value="1"')!==false,'preview form flag');
ck(strpos($h,'name="pdb_atlas_nonce" value="abc123def4"')!==false,'preview form nonce');
ck(strpos($h,'/atlante/?pdb_atlas_preview=1&amp;pdb_atlas_nonce=abc123def4">Azzera filtri')!==false,'reset preserves route');
$u=PDB_B02_Interface::url('/atlante/',$state,2,$route);
$parsed=$c::parse_query(parse_url($u,PHP_URL_QUERY));
ck($parsed['state']===($state+['page'=>'2'])&&$parsed['route']===$route,'page route roundtrip');
ck(strpos(PDB_B02_Interface::render('/atlante/',$state,$result,static function(){return null;}),'pdb_atlas_nonce')===false,'public renderer unchanged');
echo "$n preview checks passed\n";
