<?php
/**
 * PDB bibliographic SEO fallback candidate, 0.1.0.
 * Pure functions only. Deliberately no WordPress hooks, SQL, output, or writes.
 * Caller must verify actual core/Yoast hook order before integration.
 */
final class PDB_Bibliographic_SEO {
    const VERSION='0.1.0';
    static function plain($s){
        if(!is_string($s)||strlen($s)>16384||!preg_match('//u',$s))return '';
        $s=strip_tags(html_entity_decode($s,ENT_QUOTES|ENT_HTML5,'UTF-8'));
        $s=preg_replace('/[\p{Cc}\p{Z}\s]+/u',' ',$s);
        return is_string($s)?trim($s):'';
    }
    static function length($s){return preg_match_all('/./us',$s,$m);}
    static function key($s){$s=self::plain($s);return function_exists('mb_strtolower')?mb_strtolower($s,'UTF-8'):strtolower($s);}
    static function useful($s){return $s!==''&&strpos($s,'%%')===false&&self::length($s)>=8&&!preg_match('/^(?:fonti|bibliografia(?: biblica)?|piante della bibbia|fonte bibliografica)$/iu',$s);}
    static function generic($s){
        $s=self::plain($s);
        return $s===''||preg_match('/^[^|]+\|\s*(?:Bibliografia(?: biblica)?|Fonti(?: bibliografiche)?|Fonti Atlante Biblico|Piante nella Bibbia)\s*$/iu',$s)===1;
    }
    static function description($r){
        $full=self::plain($r['full_title']??'');$editorial=self::plain($r['post_title']??'');
        $edition=self::plain($r['edition']??'');$publisher=self::plain($r['publisher']??'');
        // Bibliographic labels are neutral; no invented authors, dates or claims.
        foreach([$full,$editorial] as $base){
            if(!self::useful($base)||preg_match('/(?:…|\.\.\.)$/u',$base))continue;
            $out='Fonte bibliografica: '.rtrim($base,'.').'.';
            if(self::length($out)>160)continue;
            foreach([$edition,$publisher] as $extra){
                if(!self::useful($extra)||preg_match('/(?:…|\.\.\.)$/u',$extra)||strpos(self::key($out),self::key($extra))!==false)continue;
                $candidate=$out.' '.rtrim($extra,'.').'.';
                if(self::length($candidate)<=160)$out=$candidate;
            }
            return $out;
        }
        return null;
    }
    static function propose(array $r){
        $oldTitle=$r['current_title']??null;$oldDesc=$r['current_description']??null;
        $out=['title'=>$oldTitle,'description'=>$oldDesc,'title_changed'=>false,'description_changed'=>false,'reason'=>[]];
        // Require an explicit, validated context and known empty saved values.
        if(($r['post_type']??null)!=='pdb_source'||($r['status']??null)!=='publish'||($r['password_protected']??true)!==false||($r['singular']??false)!==true||($r['preview']??true)!==false){$out['reason'][]='outside_scope';return $out;}
        foreach(['saved_title','saved_description'] as $k)if(!array_key_exists($k,$r)||(!is_null($r[$k])&&!is_string($r[$k]))){$out['reason'][]='unknown_saved_metadata';return $out;}
        if(($r['duplicate_meta']??true)!==false){$out['reason'][]='ambiguous_metadata';return $out;}
        $manualTitle=is_string($r['saved_title'])&&trim($r['saved_title'])!=='';
        $manualDesc=is_string($r['saved_description'])&&trim($r['saved_description'])!=='';
        $title=self::plain($r['post_title']??'');$full=self::plain($r['full_title']??'');
        if(!self::useful($title)||self::generic($title))$title=$full;
        if($manualTitle)$out['reason'][]='manual_title_preserved';
        elseif(self::generic($oldTitle)&&self::useful($title)&&!self::generic($title)&&!preg_match('/(?:…|\.\.\.)$/u',$title)&&self::key($title)!==self::key($oldTitle)){
            $out['title']=$title;$out['title_changed']=true;$out['reason'][]='editorial_title_fallback';
            if(self::length($title)>70)$out['reason'][]='title_length_review';
        }
        if($manualDesc)$out['reason'][]='manual_description_preserved';
        // Never replace a nonempty rendered description automatically: ellipsis may
        // conceal a safety qualifier; flag for review instead of losing information.
        elseif(self::plain($oldDesc)===''){
            $desc=self::description($r);
            if($desc!==null){$out['description']=$desc;$out['description_changed']=true;$out['reason'][]='bibliographic_description_fallback';}
        }elseif(preg_match('/(?:…|\.\.\.)\s*$/u',self::plain($oldDesc)))$out['reason'][]='description_review_required';
        return $out;
    }
}
