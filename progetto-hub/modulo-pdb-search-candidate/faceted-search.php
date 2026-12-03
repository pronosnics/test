<?php
/** B02-L03b candidate. No hooks, endpoints, writes or automatic execution. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/relational-filters.php';
final class PDB_B02_Faceted {
    const FACETS=[
        'family_id'=>['pdb_plant','family_ids','id'],
        'book'=>['pdb_quote','pdb_bible_book','raw'],
        'book_code'=>['pdb_quote','pdb_bible_book','book_code'],
        'testament'=>['pdb_quote','pdb_testament','raw'],
        'testament_group'=>['pdb_quote','pdb_testament','testament_group'],
        'source_type'=>['pdb_source','pdb_source_type','raw'],
        'nonmedical_use'=>['pdb_plant','pdb_uses_nonmedical','mention'],
        'historical_use'=>['pdb_medicine','pdb_historical_claim','mention'],
        'evidence_level'=>['pdb_medicine','pdb_evidence_level','raw'],
        'medicine_part'=>['pdb_medicine','pdb_part','raw']
    ];
    const TESTAMENT_GROUPS=['AT'=>['AT','OT','Antico Testamento'],'NT'=>['NT','Nuovo Testamento'],'deuterocanonical'=>['Antico Testamento (deuterocanonico)','Antico Testamento deuterocanonico'],'apocryphal'=>['Tradizione apocrifa']];
    const ENDPOINTS=['identifications'=>PDB_B02_Relations::FIELDS,
        'passage_terms'=>['quote_id'=>'pdb_quote','term_id'=>'pdb_term'],
        'source_citations'=>['source_id'=>'pdb_source','object_id'=>null]];
    static function validate($r){
        if(!is_array($r)||array_diff(array_keys($r),['type','query','kind','filters','target','text_scope','facets','page','per']))return null;
        $r+=['type'=>'all','query'=>'','kind'=>null,'filters'=>[],'target'=>null,'text_scope'=>'target','facets'=>[],'page'=>1,'per'=>12];
        if(!in_array($r['type'],array_merge(['all'],PDB_B02_Search::TYPES),true)||
            !is_int($r['page'])||$r['page']<1||$r['page']>100000||!is_int($r['per'])||$r['per']<1||$r['per']>24||
            !is_string($r['query'])||strlen($r['query'])>480||!preg_match('//u',$r['query'])||preg_match('/[\x00-\x1f\x7f]/',$r['query'])||
            !is_array($r['facets'])||!is_array($r['filters']))return null;
        $r['query']=trim($r['query']);
        if($r['query']!==''&&isset(PDB_B02_Search::search([],$r['query'])['error']))return null;
        if($r['kind']===null){
            if($r['filters']!==[]||$r['target']!==null||$r['text_scope']!=='target')return null;
            $endpoints=['target'=>$r['type']];
        }else{
            if(!is_string($r['kind'])||!isset(self::ENDPOINTS[$r['kind']])||
                PDB_B02_Relations::filters($r['kind'],$r['filters'])===null)return null;
            $endpoints=self::ENDPOINTS[$r['kind']];
            // A citation object must have an explicit type, never infer from the ID.
            if($r['kind']==='source_citations')$endpoints['object_id']=$r['filters']['object_type']??null;
            if(!is_string($r['target'])||!isset($endpoints[$r['target']])||
                ($r['type']!=='all'&&$r['type']!==$endpoints[$r['target']]))return null;
            $endpoints['target']=$endpoints[$r['target']];
            if(!is_string($r['text_scope'])||!isset($endpoints[$r['text_scope']]))return null;
        }
        foreach($r['facets'] as $scope=>$fields){
            if(!isset($endpoints[$scope])||!is_array($fields)||!$fields)return null;
            foreach($fields as $key=>$v){
                $def=self::FACETS[$key]??null;
                if(!$def||$endpoints[$scope]!==$def[0])return null; // direct all requires explicit type
                if($def[2]==='id'){if(!is_int($v)||$v<1)return null;}
                else{
                    if(!is_string($v)||$v===''||strlen($v)>480||!preg_match('//u',$v)||preg_match('/[\x00-\x1f\x7f]/',$v))return null;
                    if($def[2]==='book_code'&&PDB_B02_Search::book($v)!==$v)return null;
                    if($def[2]==='testament_group'&&!isset(self::TESTAMENT_GROUPS[$v]))return null;
                    if($def[2]==='mention'&&PDB_B02_Search::fold($v)==='')return null;
                }
            }
        }
        return $r;
    }
    static function facet_match($row,$fields){
        foreach($fields as $key=>$value){
            [$type,$field,$mode]=self::FACETS[$key];
            if($row['type']!==$type)return false;
            if($mode==='id'){if(!in_array($value,$row['family_ids']??[],true))return false;}
            elseif($mode==='book_code'){
                $raw=PDB_B02_Search::single($row,$field);if($raw===null||PDB_B02_Search::book($raw)!==$value)return false;
            }elseif($mode==='testament_group'){
                if(!in_array(PDB_B02_Search::single($row,$field),self::TESTAMENT_GROUPS[$value],true))return false;
            }elseif($mode==='raw'){
                // No canonical or evidence-level inference. Conflicting single-value metadata fails closed.
                if(PDB_B02_Search::single($row,$field)!==$value)return false;
            }else{
                $v=PDB_B02_Search::single($row,$field);
                if($v===null||!PDB_B02_Search::contains(PDB_B02_Search::fold($v),PDB_B02_Search::fold($value)))return false;
            }
        }
        return true;
    }
    static function search($posts,$relations,$request){
        $r=self::validate($request);if($r===null||!is_array($posts)||!is_array($relations))return ['error'=>'invalid_faceted_request'];
        try{$map=PDB_B02_Relations::public_map($posts);}catch(RuntimeException $e){return ['error'=>'invalid_post_provider'];}
        $rows=[];foreach($posts as $p){$id=PDB_B02_Relations::id($p['id']);if($map[$id]['public']){$p['id']=$id;$rows[$id]=$p;}}
        $q=PDB_B02_Search::clean($r['query']);$needle=PDB_B02_Search::fold($q);$ref=PDB_B02_Search::reference($q);
        $scores=[];$results=[];
        $score=function($id)use(&$scores,$rows,$q,$needle,$ref){
            if(!isset($rows[$id]))return ['score'=>0,'match'=>'none'];
            if(!isset($scores[$id]))$scores[$id]=$q===''?['score'=>1,'match'=>'browse']:PDB_B02_Search::score($rows[$id],$q,$needle,$ref);
            return $scores[$id];
        };
        $add=function($id,$s,$edge,$matched)use(&$results,$rows){
            if(!isset($results[$id]))$results[$id]=['id'=>$id,'type'=>$rows[$id]['type'],'title'=>PDB_B02_Search::clean($rows[$id]['title']??''),'score'=>$s['score'],'match'=>$s['match'],'evidence'=>[],'evidence_matches'=>[],'matched_endpoint_ids'=>[]];
            elseif($s['score']>$results[$id]['score']){$results[$id]['score']=$s['score'];$results[$id]['match']=$s['match'];}
            if($edge!==null){$results[$id]['evidence'][]=$edge;$results[$id]['evidence_matches'][]=['relation_id'=>$edge,'matched_endpoint_id'=>$matched];}
            $results[$id]['matched_endpoint_ids'][$matched]=true;
        };
        if($r['kind']===null){
            foreach($rows as $id=>$p){
                if($r['type']!=='all'&&$p['type']!==$r['type'])continue;
                if(!self::facet_match($p,$r['facets']['target']??[]))continue;
                $s=$score($id);if($s['score'])$add($id,$s,null,$id);
            }
        }else{
            $seen=[];$n=0;
            foreach($relations as $raw){
                if(++$n>PDB_B02_Relations::MAX_ROWS)return ['error'=>'relation_limit_no_partial_results'];
                $rid=PDB_B02_Relations::id($raw['id']??null);
                if(!$rid||isset($seen[$rid]))return ['error'=>'invalid_or_duplicate_relation_id'];$seen[$rid]=true;
                $edge=PDB_B02_Relations::normalize($r['kind'],$raw,$map);
                if(!$edge||!PDB_B02_Relations::matches($edge,$r['filters']))continue;
                $id=$edge[$r['target']]??null;
                if(!$id||!isset($rows[$id])||($r['type']!=='all'&&$rows[$id]['type']!==$r['type']))continue;
                foreach($r['facets'] as $scope=>$fields){
                    $endpoint=$scope==='target'?$id:($edge[$scope]??null);
                    if(!$endpoint||!isset($rows[$endpoint])||!self::facet_match($rows[$endpoint],$fields))continue 2;
                }
                $matched=$r['text_scope']==='target'?$id:($edge[$r['text_scope']]??null);
                // Empty text does not require the selected text endpoint to exist.
                if($q==='')$matched=$id;
                if(!$matched)continue;
                $s=$score($matched);if($s['score'])$add($id,$s,$edge['id'],$matched);
            }
        }
        $items=array_values($results);
        foreach($items as &$item){
            sort($item['evidence'],SORT_NUMERIC);
            usort($item['evidence_matches'],static function($a,$b){return $a['relation_id']<=>$b['relation_id'];});
            $item['matched_endpoint_ids']=array_keys($item['matched_endpoint_ids']);sort($item['matched_endpoint_ids'],SORT_NUMERIC);
        }unset($item);
        usort($items,static function($a,$b){return ($b['score']<=>$a['score'])?:strcmp(PDB_B02_Search::fold($a['title']),PDB_B02_Search::fold($b['title']))?:($a['id']<=>$b['id']);});
        $total=count($items);
        return ['scope'=>$r['kind']??'direct','target'=>$r['target'],'text_scope'=>$r['text_scope'],'total'=>$total,'pages'=>(int)ceil($total/$r['per']),'page'=>$r['page'],'items'=>array_slice($items,($r['page']-1)*$r['per'],$r['per'])];
    }
}
