<?php
// Isolated parser gate, never load on WordPress production.
if(PHP_SAPI!=='cli')exit;
define('ABSPATH', __DIR__);
function add_action($name,$callback) {}
require dirname(__DIR__).'/pdb-diagnostics.php';
if (!class_exists('DOMDocument') || !class_exists('DOMXPath')) {
    fwrite(STDERR,"BLOCK: DOM unavailable\n"); exit(2);
}
$n=0; $fail=0;
function gate($name,$ok) {global $n,$fail; ++$n; if (!$ok) ++$fail; echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
$h='https://'.PDB_Diagnostics::HOST;
$path=tempnam(sys_get_temp_dir(),'pdbdiag-');
try {
    file_put_contents($path,'PDBDIAG_SYNTHETIC_XXE_CANARY');
    $external='<!DOCTYPE x [<!ENTITY ext SYSTEM "file://'.$path.'">]><x>&ext;</x>';
    gate('external file entity rejected', PDB_Diagnostics::document($external,true)===false);
    gate('external network entity rejected',PDB_Diagnostics::document('<!DOCTYPE x [<!ENTITY ext SYSTEM "http://example.invalid/x">]><x>&ext;</x>',true)===false);
    gate('internal entity rejected',PDB_Diagnostics::document('<!DOCTYPE x [<!ENTITY a "a">]><x>&a;</x>',true)===false);
    gate('bare undefined entity rejected',PDB_Diagnostics::document('<x>&undefined;</x>',true)===false);
    gate('malformed XML rejected',PDB_Diagnostics::document('<x><y></x>',true)===false);
    gate('NUL rejected',PDB_Diagnostics::document("<x>\0</x>",true)===false);
    gate('invalid UTF-8 rejected',PDB_Diagnostics::document("<x>\xff</x>",true)===false);
    gate('non UTF-8 declaration rejected',PDB_Diagnostics::document('<?xml version="1.0" encoding="ISO-8859-1"?><x/>',true)===false);
    gate('UTF-16 BOM rejected',PDB_Diagnostics::document("\xff\xfe<\0x\0/\0>\0",true)===false);
    $before=libxml_use_internal_errors(false);
    PDB_Diagnostics::document('<x><y></x>',true);
    $restored=libxml_use_internal_errors($before);
    gate('libxml error mode restored',$restored===false);
    $r=PDB_Diagnostics::sitemap_xml('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>'.$h.'/</loc></url><url><loc>https://example.invalid/</loc></url></urlset>',0,2);
    gate('valid sitemap and disallowed destination marked',($r['xml_parsed']??false)&&($r['sitemap_structure_valid']??false)&&($r['total']??0)===2&&$r['entries'][0]['allowed']===true&&$r['entries'][1]['allowed']===false);
    $r=PDB_Diagnostics::sitemap_xml('<urlset xmlns="urn:wrong"><url><loc>'.$h.'/</loc></url></urlset>');
    gate('wrong namespace parsed but invalid', $r['xml_parsed']===true&&$r['sitemap_structure_valid']===false&&$r['entries']===[]);
    $r=PDB_Diagnostics::sitemap_xml('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url/></urlset>');
    gate('missing loc parsed but invalid', $r['xml_parsed']===true&&$r['sitemap_structure_valid']===false&&$r['entries']===[]);
    $ns='http://www.sitemaps.org/schemas/sitemap/0.9';
    foreach([
        'duplicate loc'=>'<url><loc>'.$h.'/</loc><loc>'.$h.'/atlante/</loc></url>',
        'empty loc'=>'<url><loc> </loc></url>',
        'relative loc'=>'<url><loc>/atlante/</loc></url>',
        'foreign loc'=>'<url><loc xmlns="urn:bad">'.$h.'/</loc></url>',
        'nested markup'=>'<url><loc><x>'.$h.'/</x></loc></url>',
        'wrong item'=>'<sitemap><loc>'.$h.'/</loc></sitemap>',
        'empty sitemap'=>''
    ] as $label=>$body){
        $r=PDB_Diagnostics::sitemap_xml('<urlset xmlns="'.$ns.'">'.$body.'</urlset>');
        gate($label.' invalid and no entries',$r['xml_parsed']===true&&$r['sitemap_structure_valid']===false&&$r['entries']===[]);
    }
    $r=PDB_Diagnostics::sitemap_xml('<s:sitemapindex xmlns:s="'.$ns.'"><s:sitemap><s:loc>'.$h.'/sitemap_index.xml</s:loc></s:sitemap></s:sitemapindex>');
    gate('prefixed valid sitemap index',$r['sitemap_structure_valid']===true&&$r['type']==='sitemapindex'&&$r['total']===1);
    $r=PDB_Diagnostics::html('<html><head><meta charset="UTF-8"><title>Éden — olivè</title></head><body><a href="/atlante/">שָׁלוֹם</a><h1 id="à">Éden</h1></body></html>',0,50,'à');
    gate('HTML UTF-8 declared title/link/anchor',($r['title']??null)==='Éden — olivè'&&($r['links'][0]['text']??null)==='שָׁלוֹם'&&($r['anchor_present']??false));
    $r=PDB_Diagnostics::html('<html><head><title>Éden — olivè</title></head><body><a href="/atlante/">שָׁלוֹם</a><h1 id="à">Éden</h1></body></html>',0,50,'à');
    gate('HTML UTF-8 without charset title/link/anchor',($r['title']??null)==='Éden — olivè'&&($r['links'][0]['text']??null)==='שָׁלוֹם'&&($r['anchor_present']??false));
    $r=PDB_Diagnostics::html('<html><head><title>Ἐλαία — Oléa</title></head><body><h1 id="ἐλαία">Ἐλαία</h1><a href="/piante/olivo/">שמן</a></body></html>',0,50,'ἐλαία');
    gate('Greek Hebrew and Latin UTF-8 no charset',($r['title']??null)==='Ἐλαία — Oléa'&&($r['links'][0]['text']??null)==='שמן'&&($r['anchor_present']??false));
} finally { unlink($path); }
echo "RESIDUAL RESULT $n checks, $fail failed\n";
exit($fail?1:0);
