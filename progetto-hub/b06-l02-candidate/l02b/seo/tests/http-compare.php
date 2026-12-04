<?php
// Compare two actual anonymous HTTP responses from the disposable WP site.
function head($file){
 $raw=file_get_contents($file);$dom=new DOMDocument();libxml_use_internal_errors(true);$dom->loadHTML('<?xml encoding="UTF-8">'.$raw);$x=new DOMXPath($dom);
 $out=[];foreach(['title'=>'//head/title','description'=>'//head/meta[@name="description"]/@content','canonical'=>'//head/link[@rel="canonical"]/@href','robots'=>'//head/meta[@name="robots"]/@content','og_title'=>'//head/meta[@property="og:title"]/@content','og_description'=>'//head/meta[@property="og:description"]/@content','schema'=>'//head/script[@type="application/ld+json"]'] as $k=>$expr){
  $nodes=$x->query($expr);$out[$k]=[];foreach($nodes as $node)$out[$k][]=$node->nodeValue;
 }return $out;
}
$a=head($argv[1]);$b=head($argv[2]);$n=0;
echo 'HTTP OBSERVATION '.json_encode(['candidate'=>array_diff_key($a,['schema'=>true]),'rollback'=>array_diff_key($b,['schema'=>true]),'schema_equal'=>$a['schema']===$b['schema']],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).PHP_EOL;
function gate($s,$v){global $n;$n++;echo ($v?'PASS ':'FAIL ').$s.PHP_EOL;if(!$v)exit(1);}
gate('candidate HTTP unique title',count($a['title'])===1&&$a['title'][0]==='Kew — Olea europaea L., nome accettato e distribuzione');
gate('rollback HTTP original title',count($b['title'])===1&&$b['title'][0]==='Kew | Bibliografia biblica');
foreach(['description','canonical','robots','og_title','og_description','schema'] as $k)gate('HTTP unchanged '.$k,$a[$k]===$b[$k]);
gate('canonical and robots present',count($a['canonical'])===1&&count($a['robots'])===1);
echo "HTTP RESULT $n checks, 0 failed\n";
