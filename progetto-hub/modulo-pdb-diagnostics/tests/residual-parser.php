<?php
// Isolated parser gate, never load on WordPress production.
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
    gate('valid sitemap and disallowed destination marked',($r['xml_parsed']??false)&&($r['total']??0)===2&&$r['entries'][0]['allowed']===true&&$r['entries'][1]['allowed']===false);
    $r=PDB_Diagnostics::sitemap_xml('<urlset xmlns="urn:wrong"><url><loc>'.$h.'/</loc></url></urlset>');
    echo 'OBSERVATION wrong namespace accepted: '.(($r['xml_parsed']??false)?'yes':'no').PHP_EOL;
    $r=PDB_Diagnostics::sitemap_xml('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url/></urlset>');
    echo 'OBSERVATION missing loc parser accepted: '.(($r['xml_parsed']??false)?'yes':'no').PHP_EOL;
    $r=PDB_Diagnostics::html('<html><head><meta charset="UTF-8"><title>Éden — olivè</title></head><body><a href="/atlante/">שָׁלוֹם</a><h1 id="à">Éden</h1></body></html>',0,50,'à');
    gate('HTML UTF-8 declared title/link/anchor',($r['title']??null)==='Éden — olivè'&&($r['links'][0]['text']??null)==='שָׁלוֹם'&&($r['anchor_present']??false));
    $r=PDB_Diagnostics::html('<html><head><title>Éden — olivè</title></head><body><a href="/atlante/">שָׁלוֹם</a><h1 id="à">Éden</h1></body></html>',0,50,'à');
    gate('HTML UTF-8 without charset title/link/anchor',($r['title']??null)==='Éden — olivè'&&($r['links'][0]['text']??null)==='שָׁלוֹם'&&($r['anchor_present']??false));
} finally { unlink($path); }
echo "RESIDUAL RESULT $n checks, $fail failed\n";
exit($fail?1:0);
