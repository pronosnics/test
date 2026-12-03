<?php
if(PHP_SAPI!=='cli')exit(2);
define('ABSPATH',__DIR__);
define('ARRAY_A','ARRAY_A');
function remove_accents($s){return strtr($s,['é'=>'e','è'=>'e','à'=>'a','ò'=>'o','ì'=>'i','ù'=>'u','Á'=>'A','á'=>'a','É'=>'E']);}
require dirname(__DIR__).'/wordpress-provider.php';
$n=0;$fail=0;
function gate($name,$ok){global $n,$fail;++$n;if(!$ok)++$fail;echo ($ok?'PASS ':'FAIL ').$name.PHP_EOL;}
function row($id,$type,$title,$meta=[],$extra=[]){return array_merge(['id'=>$id,'type'=>$type,'title'=>$title,'status'=>'publish','password'=>'','meta'=>$meta],$extra);}
function search($rows,$q,$type='all',$page=1,$per=12){return PDB_B02_Search::search($rows,$q,$type,$page,$per);}
function ids($r){return array_column($r['items']??[],'id');}
$rows=[
row(129,'pdb_plant','Olea europaea',['pdb_scientific_name'=>'Olea europaea','pdb_vernacular_names'=>'Olivo; ulivo','pdb_scientific_synonyms'=>'Per la sottospecie nominale: Olea oleaster']),
row(143,'pdb_plant','Vite',[],['body_match'=>true]),
row(140,'pdb_term','Zayit',['pdb_original_script'=>'זַיִת','pdb_transliteration'=>'zayit','pdb_lexicon_ref'=>'BDB/Strong H2132; H8081']),
row(145,'pdb_term','Ámpelos',['pdb_original_script'=>'ἄμπελος','pdb_transliteration'=>'ámpelos']),
row(999,'pdb_term','Other',['pdb_lexicon_ref'=>'H21320']),
row(998,'pdb_plant','ulivo',['pdb_vernacular_names'=>'ulivo'],['password'=>'secret']),
row(997,'pdb_plant','ulivo',['pdb_vernacular_names'=>'ulivo'],['status'=>'draft']),
row(996,'pdb_plant','ulivo',['pdb_vernacular_names'=>'ulivo'],['password'=>null]),
row(995,'post','ulivo',[]),
];
$r=search($rows,'ulivo','pdb_plant');
gate('exact vernacular ranked before incidental body mention',ids($r)===[129,143]&&$r['items'][0]['match']==='pdb_vernacular_names_exact');
gate('password draft missing eligibility and non CPT excluded',!array_intersect([998,997,996,995],ids($r)));
gate('scientific exact field',search($rows,'Olea europaea')['items'][0]['match']==='pdb_scientific_name_exact');
gate('qualified synonym not promoted to equivalence',search($rows,'Olea oleaster')['items'][0]['match']==='pdb_scientific_synonyms_documented_mention');
gate('Hebrew exact',ids(search($rows,'זַיִת','pdb_term'))===[140]);
gate('Hebrew unpointed',ids(search($rows,'זית','pdb_term'))===[140]);
gate('Greek original',ids(search($rows,'ἄμπελος','pdb_term'))===[145]);
gate('Greek uppercase unaccented',ids(search($rows,'ΑΜΠΕΛΟΣ','pdb_term'))===[145]);
gate('Greek decomposed',ids(search($rows,"α\u{0313}\u{0301}μπελος",'pdb_term'))===[145]);
gate('Latin transliteration',ids(search($rows,'ampelos','pdb_term'))===[145]);
gate('Strong whole token not numeric prefix',ids(search($rows,'H2132','pdb_term'))===[140]);
$strongRows=array_merge($rows,[row(992,'pdb_term','Other H21320',['pdb_lexicon_ref'=>'H21320'],['body_match'=>true]),row(994,'pdb_term','Other lexical mention',[],['body_match'=>true]),row(993,'pdb_plant','Other H2132',[])]);
gate('Strong title prefix and generic body matches excluded',!array_intersect([992,994,993],ids(search($strongRows,'H2132'))));
gate('Strong relevance not equivalence',search($rows,'H2132','pdb_term')['items'][0]['match']==='lexicon_reference_pertinence_unverified');
gate('word boundaries retained',!PDB_B02_Search::eq(PDB_B02_Search::fold('ab cd'),PDB_B02_Search::fold('abcd')));
gate('invalid type',isset(search($rows,'ulivo','x')['error']));
gate('invalid query array',isset(search($rows,[])['error']));
gate('invalid utf8',isset(search($rows,"\xff")['error']));
gate('invalid control',isset(search($rows,"x\n")['error']));
gate('invalid page',isset(search($rows,'ulivo','all',0)['error']));
gate('invalid huge query',isset(search($rows,str_repeat('x',481))['error']));
gate('literal punctuation not match-all',isset(search($rows,'%_')['error']));
gate('duplicate matched ID fails closed',isset(search([$rows[0],$rows[0]],'ulivo')['error']));
$many=[];for($i=1;$i<=151;$i++)$many[]=row($i,'pdb_plant','Olivo',['pdb_vernacular_names'=>'ulivo']);
$r=search($many,'ulivo','pdb_plant',13,12);
gate('normalized >100 total no silent cap',$r['total']===151&&$r['pages']===13&&ids($r)===range(145,151));
gate('out of range stays empty',ids(search($many,'ulivo','pdb_plant',14,12))===[]);
gate('stable ID tiebreak',ids(search(array_reverse($many),'ulivo','pdb_plant',1,12))===range(1,12));
function overcap(){for($i=0;$i<=PDB_B02_Search::MAX_ROWS;$i++)yield row($i+1,'pdb_plant','unrelated');}
gate('explicit overcap not partial',search(overcap(),'ulivo')['error']==='candidate_limit_no_partial_results');
function quote($id,$book,$chapter,$start,$end,$label,$extra=[]){return row($id,'pdb_quote',$label,['pdb_bible_book'=>$book,'pdb_chapter'=>$chapter,'pdb_verse_start'=>$start,'pdb_verse_end'=>$end,'pdb_reference_label'=>$label],$extra);}
$quotes=[quote(144,'JHN','15','1','6','Giovanni 15:1–6'),quote(2123,'1 Re','7','19','26','1 Re 7:19, 22, 26'),quote(2144,'Levitico','14','4','52','Levitico 14:4–6; 14:49–52'),quote(274,'PSA','92','12','12','Salmi 92:12 (Diodati; 92:13 CEI 2008)'),quote(5875,'GEN','41','5','7','Genesi 41:5–7,22–24'),quote(9001,'JHN','15','1','9','Giovanni 15:1–6'),quote(9002,'JHN','15','1','6','Giovanni 15:1–6',['password'=>'hidden'])];
gate('John interval',ids(search($quotes,'Giovanni 15:5','pdb_quote'))===[144]);
gate('book code alias',ids(search($quotes,'JHN 15:5'))===[144]);
gate('range overlap',ids(search($quotes,'Giovanni 15:5–8'))===[144]);
gate('discontinuous exact',ids(search($quotes,'1 Re 7:22'))===[2123]);
gate('discontinuous gap excluded',ids(search($quotes,'1 Re 7:20'))===[]);
gate('second separate interval',ids(search($quotes,'Levitico 14:50'))===[2144]);
gate('gap in separate intervals',ids(search($quotes,'Levitico 14:25'))===[]);
gate('primary not alternate versification',ids(search($quotes,'Salmi 92:13'))===[]);
gate('primary variant preserved',ids(search($quotes,'Salmo 92:12'))===[274]);
gate('second range outside numeric envelope accepted from explicit label',ids(search($quotes,'Genesi 41:23'))===[5875]);
gate('ambiguous Esdras not mapped',PDB_B02_Search::reference('2 Esdra 9:26')===null);
gate('reversed range rejected',PDB_B02_Search::reference('Giovanni 15:6-1')===null);
gate('unknown book rejected',PDB_B02_Search::reference('Unknown 15:5')===null);
gate('conflicting duplicate meta excluded',PDB_B02_Search::intervals(quote(90,'JHN','15',['1','2'],'6','Giovanni 15:1–6'))===[]);
// Real historical G02 data; password isn't in inventory, fixture explicitly assumes empty.
// No body flags and only exported metadata, so this is not public engine integration.
$base=$argv[1]??null;
if(!$base)exit(2);
$all=[];
foreach(PDB_B02_Search::TYPES as $t){
    $parts=$t==='pdb_source'?[$t.'_B01',$t.'_B02',$t.'_B03',$t.'_B04']:[$t];
    foreach($parts as $part){
        $j=json_decode(file_get_contents($base.'/APPARATI_A8_P06_G02_INV_'.$part.'_2026-12-03.json'),true);
        if(!$j||!isset($j['pages']))exit(2);
        foreach($j['pages'] as $p)foreach($p['rows'] as $r)$all[]=row((int)$r['ID'],$t,$r['post_title'],$r['meta_values'],['status'=>$r['post_status']]);
    }
}
gate('snapshot count 3758',count($all)===3758);
$r=search($all,'ulivo','pdb_plant');
gate('G02 vernacular top #129',ids($r)[0]===129&&$r['items'][0]['match']==='pdb_vernacular_names_exact');
$r=search($all,'זית','pdb_term');
gate('G02 Hebrew #140 first',ids($r)[0]===140);
$r=search($all,'ΑΜΠΕΛΟΣ','pdb_term');
gate('G02 Greek #145 included',in_array(145,ids($r),true));
gate('G02 John 15:5 #144 included',in_array(144,ids(search($all,'Giovanni 15:5','pdb_quote')),true));
gate('G02 1 Re 7:20 #2123 excluded',!in_array(2123,ids(search($all,'1 Re 7:20','pdb_quote')),true));
gate('G02 1 Re 7:22 #2123 included',in_array(2123,ids(search($all,'1 Re 7:22','pdb_quote')),true));
gate('G02 H2132 #140 included',in_array(140,ids(search($all,'H2132','pdb_term')),true));
gate('G02 two drafts not returned',!array_intersect([5599,3415],ids(search($all,'piante','all'))));
class FakeDB{
    public $posts='wp_posts',$postmeta='wp_postmeta',$last_error='',$calls=[],$i=0,$deny=false,$bad=false;
    function esc_like($s){return addcslashes($s,'_%\\');}
    function prepare($sql,$args){$this->calls[]=[$sql,$args];return $sql;}
    function get_results($sql,$fmt){
        ++$this->i;
        if($this->bad){$this->last_error='fixture failure';return [];}
        if($this->i===1)return [['ID'=>'129','post_type'=>'pdb_plant','post_status'=>'publish','post_password'=>'','post_title'=>'Olea','excerpt_match'=>'0','body_match'=>'0']];
        if($this->i===2)return [['post_id'=>'129','meta_key'=>'pdb_vernacular_names','meta_value'=>'Olivo; ulivo']];
        return $this->deny?[]:[['ID'=>'129']];
    }
}
$db=new FakeDB;$r=PDB_B02_WordPress_Provider::search($db,'ulivo','pdb_plant');
gate('provider read fixture',ids($r)===[129]&&count($db->calls)===4);
gate('prepared SELECT only and public guard',count(array_filter($db->calls,static function($c){return strpos(trim($c[0]),'SELECT')===0&&strpos($c[0],"post_status='publish'")!==false&&strpos($c[0],"post_password=''")!==false;}))===4);
gate('literal query bound separately',$db->calls[0][1][0]==='%ulivo%'&&strpos($db->calls[0][0],'ulivo')===false);
$db=new FakeDB;$db->deny=true;gate('provider concurrent status change fails closed',isset(PDB_B02_WordPress_Provider::search($db,'ulivo')['error']));
$db=new FakeDB;$db->bad=true;gate('provider SQL error fails closed',isset(PDB_B02_WordPress_Provider::search($db,'ulivo')['error']));
$db=new FakeDB;gate('invalid request no queries',isset(PDB_B02_WordPress_Provider::search($db,[] )['error'])&&count($db->calls)===0);
echo "RESULT $n checks, $fail failed\n";
exit($fail?1:0);
