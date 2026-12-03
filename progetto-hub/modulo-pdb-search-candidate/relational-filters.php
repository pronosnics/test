<?php
/** B02-L03: isolated, read-only relation filter candidate. No hooks or endpoints. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/search-engine.php';
final class PDB_B02_Relations {
    const FIELDS=['plant_id'=>'pdb_plant','quote_id'=>'pdb_quote','term_id'=>'pdb_term','source_id'=>'pdb_source'];
    const STATUS=['consolidata','probabile','controversa'];
    const BLOCKED_CITATIONS=[1056,1057,1058,1059];
    const MAX_ROWS=20000;
    static function id($x){
        if(is_int($x))return $x>0?$x:null;
        if(!is_string($x)||!preg_match('/\A[1-9][0-9]{0,17}\z/',$x))return null;
        $i=(int)$x;return $i>0&&(string)$i===$x?$i:null;
    }
    static function filters($kind,$input){
        $keys=['identifications'=>array_merge(array_keys(self::FIELDS),['status','missing_term','missing_quote']),
            'passage_terms'=>['quote_id','term_id'],
            'source_citations'=>['source_id','object_type','object_id']];
        if(!isset($keys[$kind])||!is_array($input))return null;
        $f=[];
        foreach($input as $k=>$v){
            if(!in_array($k,$keys[$kind],true))return null;
            if($k==='status'){if(!in_array($v,self::STATUS,true))return null;}
            elseif($k==='object_type'){if(!in_array($v,PDB_B02_Search::TYPES,true))return null;}
            elseif(in_array($k,['missing_term','missing_quote'],true)){if($v!==true)return null;}
            else{if(!is_int($v)||self::id($v)===null)return null;}
            $f[$k]=$v;
        }
        if((isset($f['missing_term'],$f['term_id']))||(isset($f['missing_quote'],$f['quote_id'])))return null;
        if($kind==='source_citations'&&isset($f['object_id'])&&!isset($f['object_type']))return null;
        return $f;
    }
    static function public_map($posts){
        $map=[];$n=0;
        foreach($posts as $p){
            if(++$n>PDB_B02_Search::MAX_ROWS)throw new RuntimeException('post_cap');
            $id=self::id($p['id']??null);
            if(!$id||isset($map[$id]))throw new RuntimeException('invalid_or_duplicate_post');
            $map[$id]=['type'=>$p['type']??null,'public'=>($p['status']??null)==='publish'&&($p['password']??null)===''&&in_array($p['type']??null,PDB_B02_Search::TYPES,true)];
        }
        return $map;
    }
    static function visible($map,$id,$type){return $id!==null&&isset($map[$id])&&$map[$id]['public']&&$map[$id]['type']===$type;}
    static function normalize($kind,$row,$map){
        $id=self::id($row['id']??null);if(!$id)return null;
        $out=['id'=>$id];
        if($kind==='identifications'){
            if(!in_array($row['status']??null,self::STATUS,true))return null;
            foreach(self::FIELDS as $k=>$type){
                if(!array_key_exists($k,$row))return null;
                if($row[$k]===null&&in_array($k,['quote_id','term_id'],true)){$out[$k]=null;continue;}
                $v=self::id($row[$k]);if(!self::visible($map,$v,$type))return null;
                $out[$k]=$v;
            }
            $out['status']=$row['status'];
        }elseif($kind==='passage_terms'){
            foreach(['quote_id'=>'pdb_quote','term_id'=>'pdb_term'] as $k=>$type){
                $v=self::id($row[$k]??null);if(!self::visible($map,$v,$type))return null;$out[$k]=$v;
            }
        }elseif($kind==='source_citations'){
            if(in_array($id,self::BLOCKED_CITATIONS,true))return null;
            $source=self::id($row['source_id']??null);$object=self::id($row['object_id']??null);$type=$row['object_type']??null;
            if(!in_array($type,PDB_B02_Search::TYPES,true)||!self::visible($map,$source,'pdb_source')||!self::visible($map,$object,$type))return null;
            $out+=['source_id'=>$source,'object_type'=>$type,'object_id'=>$object];
        }else return null;
        return $out;
    }
    static function matches($row,$f){
        foreach($f as $k=>$v){
            if($k==='missing_term'){if($row['term_id']!==null)return false;}
            elseif($k==='missing_quote'){if($row['quote_id']!==null)return false;}
            elseif(!array_key_exists($k,$row)||$row[$k]!==$v)return false;
        }
        return true;
    }
    static function query($kind,$posts,$relations,$input=[],$page=1,$per=12){
        $f=self::filters($kind,$input);
        if($f===null||!is_int($page)||$page<1||$page>100000||!is_int($per)||$per<1||$per>24)return ['error'=>'invalid_filter_or_page'];
        try{$map=self::public_map($posts);}catch(RuntimeException $e){return ['error'=>'invalid_post_provider'];}
        $rows=[];$seen=[];$n=0;
        foreach($relations as $r){
            if(++$n>self::MAX_ROWS)return ['error'=>'relation_limit_no_partial_results'];
            $id=self::id($r['id']??null);
            if(!$id||isset($seen[$id]))return ['error'=>'invalid_or_duplicate_relation_id'];
            $seen[$id]=true;
            $row=self::normalize($kind,$r,$map);
            if($row!==null&&self::matches($row,$f))$rows[]=$row;
        }
        usort($rows,static function($a,$b){return $a['id']<=>$b['id'];});
        $total=count($rows);
        return ['kind'=>$kind,'total'=>$total,'pages'=>(int)ceil($total/$per),'page'=>$page,'items'=>array_slice($rows,($page-1)*$per,$per)];
    }
    // Project only one endpoint from matched relation rows; distinct result IDs,
    // retain evidence IDs, never synthesize edges by traversing other tables.
    static function project($kind,$posts,$relations,$input,$target,$page=1,$per=12){
        $allowed=['identifications'=>array_keys(self::FIELDS),'passage_terms'=>['quote_id','term_id'],'source_citations'=>['source_id','object_id']];
        $f=self::filters($kind,$input);
        if($f===null||!in_array($target,$allowed[$kind]??[],true)||!is_int($page)||$page<1||$page>100000||!is_int($per)||$per<1||$per>24)return ['error'=>'invalid_projection'];
        try{$map=self::public_map($posts);}catch(RuntimeException $e){return ['error'=>'invalid_post_provider'];}
        $groups=[];$seen=[];$n=0;
        foreach($relations as $r){
            if(++$n>self::MAX_ROWS)return ['error'=>'relation_limit_no_partial_results'];
            $id=self::id($r['id']??null);if(!$id||isset($seen[$id]))return ['error'=>'invalid_or_duplicate_relation_id'];$seen[$id]=true;
            $row=self::normalize($kind,$r,$map);
            if(!$row||!self::matches($row,$f)||$row[$target]===null)continue;
            $groups[$row[$target]][]=$id;
        }
        ksort($groups,SORT_NUMERIC);$out=[];
        foreach($groups as $id=>$evidence){sort($evidence,SORT_NUMERIC);$out[]=['id'=>$id,'relation_ids'=>$evidence];}
        $total=count($out);
        return ['kind'=>$kind,'target'=>$target,'total'=>$total,'pages'=>(int)ceil($total/$per),'page'=>$page,'items'=>array_slice($out,($page-1)*$per,$per)];
    }
}
