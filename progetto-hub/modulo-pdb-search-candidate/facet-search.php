<?php
/** B02-L03b: explicit facet scopes, same-edge composition, no hooks. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/relational-filters.php';
final class PDB_B02_Facets {
    const DIRECT=[
        'pdb_plant'=>['family_id','nonmedical_mention'],
        'pdb_quote'=>['book_raw','testament_raw'],
        'pdb_source'=>['source_type_raw'],
        'pdb_medicine'=>['medicine_plant_id','evidence_raw','historical_mention'],
        'pdb_term'=>[]
    ];
    const ENDPOINT=['family_id'=>'plant_id','nonmedical_mention'=>'plant_id','book_raw'=>'quote_id','testament_raw'=>'quote_id','source_type_raw'=>'source_id'];
    const META=['book_raw'=>'pdb_bible_book','testament_raw'=>'pdb_testament','source_type_raw'=>'pdb_source_type','evidence_raw'=>'pdb_evidence_level'];
    static function validate($type,$q,$direct,$relation,$page,$per){
        if(!is_string($type)||!isset(self::DIRECT[$type])||!is_string($q)||strlen($q)>480||!preg_match('//u',$q)||preg_match('/[\x00-\x1f\x7f]/',$q)||!is_int($page)||$page<1||$page>100000||!is_int($per)||$per<1||$per>24)return false;
        if(trim($q)!==''&&PDB_B02_Search::fold($q)==='')return false;
        if(!self::valid_facets($direct,self::DIRECT[$type]))return false;
        if($relation===null)return true;
        if(!is_array($relation)||array_diff(array_keys($relation),['kind','filters','facets','target'])||!isset($relation['kind'],$relation['filters'],$relation['facets'],$relation['target']))return false;
        $kind=$relation['kind'];$target=$relation['target'];
        if(!is_string($kind)||!is_string($target)||PDB_B02_Relations::filters($kind,$relation['filters'])===null)return false;
        if($kind==='identifications'){
            if((PDB_B02_Relations::FIELDS[$target]??null)!==$type)return false;
            return self::valid_facets($relation['facets'],array_keys(self::ENDPOINT));
        }
        if($kind==='passage_terms'){
            if((['quote_id'=>'pdb_quote','term_id'=>'pdb_term'][$target]??null)!==$type)return false;
            return self::valid_facets($relation['facets'],['book_raw','testament_raw']);
        }
        if($kind==='source_citations'){
            if($target==='source_id'&&$type!=='pdb_source')return false;
            if(!in_array($target,['source_id','object_id'],true))return false;
            // Deliberately only source-side type facet for this relation family.
            return self::valid_facets($relation['facets'],['source_type_raw']);
        }
        return false;
    }
    static function valid_facets($f,$allowed){
        if(!is_array($f))return false;
        foreach($f as $k=>$v){
            if(!in_array($k,$allowed,true))return false;
            if(in_array($k,['family_id','medicine_plant_id'],true)){if(!is_int($v)||$v<1)return false;}
            elseif(!is_string($v)||$v===''||strlen($v)>480||!preg_match('//u',$v)||preg_match('/[\x00-\x1f\x7f]/',$v)||trim($v)!==$v)return false;
            elseif(in_array($k,['historical_mention','nonmedical_mention'],true)&&PDB_B02_Search::fold($v)==='')return false;
        }return true;
    }
    static function match($row,$key,$v,$map,$posts){
        if(isset(self::META[$key]))return PDB_B02_Search::single($row,self::META[$key])===$v;
        if($key==='family_id')return in_array($v,$row['family_ids']??[],true);
        if($key==='medicine_plant_id'){
            $id=PDB_B02_Relations::id(PDB_B02_Search::single($row,'pdb_plant_id'));
            return $id===$v&&PDB_B02_Relations::visible($map,$id,'pdb_plant');
        }
        $keys=$key==='historical_mention'?['pdb_historical_claim','pdb_reported_activity','pdb_reported_indication']:['pdb_uses_nonmedical'];
        foreach($keys as $field)foreach(PDB_B02_Search::values($row,$field) as $raw)
            if(PDB_B02_Search::contains(PDB_B02_Search::fold($raw),PDB_B02_Search::fold($v)))return true;
        return false;
    }
    static function search($posts,$relations,$type,$q='',$direct=[],$relation=null,$page=1,$per=12){
        if(!self::validate($type,$q,$direct,$relation,$page,$per))return ['error'=>'invalid_composition'];
        try{$map=PDB_B02_Relations::public_map($posts);}catch(RuntimeException $e){return ['error'=>'invalid_posts'];}
        $by=[];foreach($posts as $p)$by[PDB_B02_Relations::id($p['id'])]=$p;
        $eligible=null;
        if($relation!==null){
            $eligible=[];$seen=[];$n=0;$kind=$relation['kind'];$target=$relation['target'];
            foreach($relations as $r){
                if(++$n>PDB_B02_Relations::MAX_ROWS)return ['error'=>'relation_cap'];
                $id=PDB_B02_Relations::id($r['id']??null);
                if(!$id||isset($seen[$id]))return ['error'=>'invalid_relation_id'];$seen[$id]=true;
                $edge=PDB_B02_Relations::normalize($kind,$r,$map);
                if(!$edge||!PDB_B02_Relations::matches($edge,$relation['filters'])||$edge[$target]===null||!PDB_B02_Relations::visible($map,$edge[$target],$type))continue;
                foreach($relation['facets'] as $k=>$v){
                    $endpoint=self::ENDPOINT[$k];
                    $eid=$edge[$endpoint]??null;
                    if($eid===null||!isset($by[$eid])||!self::match($by[$eid],$k,$v,$map,$by))continue 2;
                }
                $eligible[$edge[$target]][]=$id;
            }
        }
        $out=[];$clean=PDB_B02_Search::clean($q);$needle=PDB_B02_Search::fold($clean);$ref=PDB_B02_Search::reference($clean);
        foreach($by as $id=>$p){
            if(!PDB_B02_Relations::visible($map,$id,$type)||($eligible!==null&&!isset($eligible[$id])))continue;
            foreach($direct as $k=>$v)if(!self::match($p,$k,$v,$map,$by))continue 2;
            $s=$clean===''?['score'=>0,'match'=>'facet_only']:PDB_B02_Search::score($p,$clean,$needle,$ref);
            if($clean!==''&&!$s['score'])continue;
            $e=$eligible[$id]??[];sort($e,SORT_NUMERIC);
            $out[]=['id'=>$id,'title'=>PDB_B02_Search::clean($p['title']??''),'score'=>$s['score'],'match'=>$s['match'],'relation_ids'=>$e];
        }
        usort($out,static function($a,$b){return ($b['score']<=>$a['score'])?:strcmp(PDB_B02_Search::fold($a['title']),PDB_B02_Search::fold($b['title']))?:($a['id']<=>$b['id']);});
        $total=count($out);return ['total'=>$total,'pages'=>(int)ceil($total/$per),'page'=>$page,'items'=>array_slice($out,($page-1)*$per,$per),'relation_kind'=>$relation['kind']??null];
    }
}
