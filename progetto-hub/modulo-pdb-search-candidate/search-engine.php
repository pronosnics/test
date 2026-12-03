<?php
/**
 * PDB B02-L02 search candidate. Pure read-only ranking, no WP hooks or activation.
 * Input rows from an explicitly public provider; original metadata never altered.
 */
if (!defined('ABSPATH')) exit;
final class PDB_B02_Search {
    const TYPES=['pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source'];
    const MAX_ROWS=10000;
    const MAX_QUERY_BYTES=480;
    static function clean($s) {
        if(!is_string($s)||!preg_match('//u',$s))return '';
        $s=html_entity_decode(strip_tags($s),ENT_QUOTES|ENT_HTML5,'UTF-8');
        return trim(preg_replace('/\s+/u',' ',$s));
    }
    static function fold($s) {
        $s=self::clean($s);
        if (preg_match('/\A[\x20-\x7e]*\z/D', $s)) {
            return trim(preg_replace('/[^a-zA-Z0-9]+/', ' ', $s));
        }
        // Same deterministic supported Greek folding with or without intl; no script transliteration.
        $groups=['Α'=>'ΆἈἉἊἋἌἍἎἏᾈᾉᾊᾋᾌᾍᾎᾏᾸᾹᾺΆᾼ','Ε'=>'ΈἘἙἚἛἜἝῈΈ','Η'=>'ΉἨἩἪἫἬἭἮἯᾘᾙᾚᾛᾜᾝᾞᾟῊΉῌ','Ι'=>'ΊΪἸἹἺἻἼἽἾἿῘῙῚΊ','Ο'=>'ΌὈὉὊὋὌὍῸΌ','Υ'=>'ΎΫὙὛὝὟῨῩῪΎ','Ω'=>'ΏὨὩὪὫὬὭὮὯᾨᾩᾪᾫᾬᾭᾮᾯῺΏῼ','ι'=>'ΐίϊἰἱἲἳἴἵἶἷὶίῐῑῒΐῖῗ','α'=>'άἀἁἂἃἄἅἆἇὰάᾀᾁᾂᾃᾄᾅᾆᾇᾰᾱᾲᾳᾴᾶᾷ','ε'=>'έἐἑἒἓἔἕὲέ','η'=>'ήἠἡἢἣἤἥἦἧὴήᾐᾑᾒᾓᾔᾕᾖᾗῂῃῄῆῇ','υ'=>'ΰϋύὐὑὒὓὔὕὖὗὺύῠῡῢΰῦῧ','ο'=>'όὀὁὂὃὄὅὸό','ω'=>'ώὠὡὢὣὤὥὦὧὼώᾠᾡᾢᾣᾤᾥᾦᾧῲῳῴῶῷ','ρ'=>'ῤῥ','Ρ'=>'Ῥ'];
        foreach($groups as $base=>$chars)$s=preg_replace('/['.$chars.']/u',$base,$s);
        $s=strtr($s,['Ḥ'=>'H','ḥ'=>'h','Ḇ'=>'B','ḇ'=>'b','Ṣ'=>'S','ṣ'=>'s','Ṭ'=>'T','ṭ'=>'t','Ṯ'=>'T','ṯ'=>'t','Š'=>'Sh','š'=>'sh','Ś'=>'S','ś'=>'s','ʿ'=>'','ʾ'=>'','ʼ'=>'','ʽ'=>'','ʻ'=>'','Ā'=>'A','ā'=>'a','Ē'=>'E','ē'=>'e','Ī'=>'I','ī'=>'i','Ō'=>'O','ō'=>'o','Ū'=>'U','ū'=>'u','Ă'=>'A','ă'=>'a','ḍ'=>'d','ḏ'=>'d','ḫ'=>'kh','ġ'=>'gh']);
        $s=preg_replace('/\p{M}+/u','',$s);
        if(function_exists('remove_accents'))$s=remove_accents($s);
        // Keep word boundaries: two separate names cannot become a single exact name.
        return trim(preg_replace('/[^\p{L}\p{N}]+/u',' ',$s));
    }
    static function eq($a,$b){return $a!==''&&$b!==''&&preg_match('/\A'.preg_quote($b,'/').'\z/iu',$a)===1;}
    static function contains($a,$b){return $a!==''&&$b!==''&&preg_match('/'.preg_quote($b,'/').'/iu',$a)===1;}
    static function tokens($s){return preg_split('/[;,|\r\n]+/u',$s,-1,PREG_SPLIT_NO_EMPTY)?:[];}
    static function values($row,$key){
        $v=$row['meta'][$key]??[];
        if(!is_array($v))$v=[$v];
        return array_values(array_filter($v,'is_string'));
    }
    static function single($row,$key){
        $v=array_values(array_unique(self::values($row,$key)));
        return count($v)===1?$v[0]:null; // conflicting metadata is not silently reconciled
    }
    static function book($name){
        $groups=['GEN'=>['Genesi'],'EXO'=>['Esodo'],'LEV'=>['Levitico'],'NUM'=>['Numeri'],'DEU'=>['Deuteronomio'],'JOS'=>['Giosuè'],'JDG'=>['Giudici'],'RUT'=>['Rut'],'1SA'=>['1 Samuele'],'2SA'=>['2 Samuele'],'1KI'=>['1 Re'],'2KI'=>['2 Re'],'1CH'=>['1 Cronache'],'2CH'=>['2 Cronache'],'EZR'=>['Esdra'],'NEH'=>['Neemia'],'EST'=>['Ester'],'JOB'=>['Giobbe'],'PSA'=>['Salmi','Salmo'],'PRO'=>['Proverbi'],'ECC'=>['Ecclesiaste'],'SNG'=>['Cantico dei Cantici','Cantico'],'ISA'=>['Isaia'],'JER'=>['Geremia'],'LAM'=>['Lamentazioni'],'EZK'=>['Ezechiele','EZE'],'DAN'=>['Daniele'],'HOS'=>['Osea'],'JOL'=>['Gioele'],'AMO'=>['Amos'],'OBA'=>['Abdia'],'JON'=>['Giona'],'MIC'=>['Michea'],'NAM'=>['Naum'],'HAB'=>['Abacuc'],'ZEP'=>['Sofonia'],'HAG'=>['Aggeo'],'ZEC'=>['Zaccaria'],'MAL'=>['Malachia'],'TOB'=>['Tobia'],'JDT'=>['Giuditta'],'WIS'=>['Sapienza'],'SIR'=>['Siracide'],'BAR'=>['Baruc'],'1MA'=>['1 Maccabei'],'2MA'=>['2 Maccabei'],'MAT'=>['Matteo'],'MRK'=>['Marco'],'LUK'=>['Luca'],'JHN'=>['Giovanni'],'ACT'=>['Atti'],'ROM'=>['Romani'],'1CO'=>['1 Corinzi'],'1TI'=>['1 Timoteo'],'HEB'=>['Ebrei'],'JAS'=>['Giacomo'],'2JN'=>['2 Giovanni'],'3JN'=>['3 Giovanni'],'REV'=>['Apocalisse']];
        static $aliases_by_name = [];
        if (!$aliases_by_name) {
            foreach ($groups as $code => $aliases) {
                foreach (array_merge([$code], $aliases) as $alias) {
                    $aliases_by_name[strtolower(self::fold($alias))] = $code;
                }
            }
        }
        $normalized = strtolower(self::fold($name));
        if (isset($aliases_by_name[$normalized])) return $aliases_by_name[$normalized];
        // Non-ASCII case variants still use the original Unicode comparison.
        foreach ($aliases_by_name as $alias => $code) {
            if (self::eq($normalized, $alias)) return $code;
        }
        // Ambiguous Esdras traditions deliberately not mapped.
        return null;
    }
    static function reference($q){
        if(!preg_match('/\A(.+?)\s+([1-9][0-9]{0,2})\s*:\s*([1-9][0-9]{0,2})(?:\s*[-–—]\s*([1-9][0-9]{0,2}))?\z/u',$q,$m))return null;
        $book=self::book($m[1]);$start=(int)$m[3];$end=isset($m[4])?(int)$m[4]:$start;
        if(!$book||$end<$start)return null;
        return [$book,(int)$m[2],$start,$end];
    }
    static function intervals($row){
        $book=self::book(self::single($row,'pdb_bible_book')??'');
        $label=self::single($row,'pdb_reference_label');
        $ch=self::single($row,'pdb_chapter');$a=self::single($row,'pdb_verse_start');$b=self::single($row,'pdb_verse_end');
        foreach([$ch,$a,$b] as $n)if(!is_string($n)||!preg_match('/\A[1-9][0-9]{0,2}\z/',$n))return [];
        if(!$book||!$label||(int)$b<(int)$a)return [];
        // Primary label only. Parenthetical alternate versification remains visible in metadata,
        // never treated as another primary reference. Fail closed on ambiguous grammar.
        $primary=trim(explode('(',$label,2)[0]);
        if(!preg_match('/\A(.+?)\s+([1-9][0-9]{0,2})\s*:\s*(.+)\z/u',$primary,$m)||self::book($m[1])!==$book||(int)$m[2] !== (int)$ch)return [];
        $chapter=(int)$m[2];$out=[];
        foreach(preg_split('/\s*[,;]\s*/u',$m[3]) as $segment){
            if(!preg_match('/\A(?:([1-9][0-9]{0,2}):)?([1-9][0-9]{0,2})(?:\s*[-–—]\s*([1-9][0-9]{0,2}))?\z/u',$segment,$v))return [];
            if($v[1]!=='')$chapter=(int)$v[1];
            $lo=(int)$v[2];$hi=isset($v[3])?(int)$v[3]:$lo;
            if($hi<$lo)return [];
            $out[]=[$book,$chapter,$lo,$hi];
        }
        // First primary segment must agree with the structured start; end may be
        // envelope or first interval for discontinuous records. Never fill gaps.
        if(!$out||$out[0][2] !== (int)$a)return [];
        if(count($out)===1&&$out[0][3] !== (int)$b)return [];
        if(count($out)>1&&(int)$b!==$out[0][3]&&(int)$b!==$out[count($out)-1][3])return [];
        return $out;
    }
    static function score($row,$q,$needle,$ref){
        $best=['score'=>0,'match'=>'none'];
        $add=function($n,$why)use(&$best){if($n>$best['score'])$best=['score'=>$n,'match'=>$why];};
        $type=$row['type'];
        if($ref!==null){
            if($type!=='pdb_quote')return $best;
            foreach(self::intervals($row) as $r)if($r[0]===$ref[0]&&$r[1]===$ref[1]&&$r[2]<=$ref[3]&&$r[3]>=$ref[2])$add($r[2]===$ref[2]&&$r[3]===$ref[3]?700:680,'primary_reference_overlap');
            return $best;
        }
        $title=self::clean($row['title']??'');
        // A standalone Strong query is a lexical reference lookup, not a substring
        // search in prose. Neither title nor lexicon references assert equivalence.
        if(preg_match('/\A[HG][0-9]{1,5}\z/i',$q)){
            if($type!=='pdb_term')return $best;
            $pattern='/(?<![\p{L}\p{N}])'.preg_quote($q,'/').'(?![\p{L}\p{N}])/iu';
            if(preg_match($pattern,$title))$add(520,'lexicon_title_pertinence_unverified');
            foreach(self::values($row,'pdb_lexicon_ref') as $v)if(preg_match($pattern,$v))$add(530,'lexicon_reference_pertinence_unverified');
            return $best;
        }
        if(self::eq($title,$q))$add(580,'title_exact');
        elseif(self::eq(self::fold($title),$needle))$add(560,'title_folded');
        elseif(self::contains(self::fold($title),$needle))$add(360,'title_mention');
        $exact=['pdb_plant'=>['pdb_scientific_name','pdb_vernacular_names'],'pdb_term'=>['pdb_original_script','pdb_transliteration'],'pdb_quote'=>['pdb_reference_label'],'pdb_source'=>['pdb_title_full','pdb_doi','pdb_isbn'],'pdb_medicine'=>[]];
        foreach($exact[$type] as $key)foreach(self::values($row,$key) as $raw){
            $values=$key==='pdb_vernacular_names'?self::tokens($raw):[$raw];
            foreach($values as $v){
                $clean=self::clean($v);
                if(self::eq($clean,$q))$add(650,$key.'_exact');
                elseif(self::eq(self::fold($clean),$needle))$add(620,$key.'_folded');
                elseif(self::contains(self::fold($clean),$needle))$add(410,$key.'_mention');
            }
        }
        $related=['pdb_plant'=>['pdb_scientific_synonyms'],'pdb_term'=>['pdb_variants','pdb_gloss'],'pdb_source'=>['pdb_authors'],'pdb_quote'=>[],'pdb_medicine'=>[]];
        foreach($related[$type] as $key)foreach(self::values($row,$key) as $v)if(self::contains(self::fold($v),$needle))$add(390,$key.'_documented_mention');
        if(!empty($row['excerpt_match']))$add(140,'excerpt_mention');
        if(!empty($row['body_match']))$add(40,'body_mention');
        return $best;
    }
    static function search($rows,$query,$type='all',$page=1,$per=12){
        if(!is_string($query)||strlen($query)>self::MAX_QUERY_BYTES||!preg_match('//u',$query)||preg_match('/[\x00-\x1f\x7f]/',$query))return ['error'=>'invalid_query'];
        if($type!=='all'&&!in_array($type,self::TYPES,true))return ['error'=>'invalid_type'];
        if(!is_int($page)||$page<1||$page>100000||!is_int($per)||$per<1||$per>24)return ['error'=>'invalid_page'];
        $q=self::clean($query);$needle=self::fold($q);
        if($q===''||$needle==='')return ['error'=>'empty_query'];
        $ref=self::reference($q);$seen=[];$n=0;
        foreach($rows as $row){
            if(++$n>self::MAX_ROWS)return ['error'=>'candidate_limit_no_partial_results'];
            if(!in_array($row['type']??'',self::TYPES,true)||($type!=='all'&&$row['type']!==$type)||($row['status']??'')!=='publish'||($row['password']??null)!=='')continue;
            $id=$row['id']??0;if(!is_int($id)||$id<1)continue;
            $s=self::score($row,$q,$needle,$ref);
            if(!$s['score'])continue;
            if(isset($seen[$id]))return ['error'=>'duplicate_provider_id'];
            $seen[$id]=['id'=>$id,'title'=>self::clean($row['title']??''),'score'=>$s['score'],'match'=>$s['match']];
        }
        $matches=array_values($seen);
        usort($matches,function($a,$b){return ($b['score']<=>$a['score'])?:strcmp(self::fold($a['title']),self::fold($b['title']))?:($a['id']<=>$b['id']);});
        $total=count($matches);
        return ['total'=>$total,'pages'=>(int)ceil($total/$per),'page'=>$page,'items'=>array_slice($matches,($page-1)*$per,$per),'scope'=>'candidate_L02_only'];
    }
}
