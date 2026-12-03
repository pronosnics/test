<?php
/** B02-L03: database adapter, no hooks, no endpoint, no writes. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/relational-filters.php';
require_once __DIR__.'/wordpress-provider.php';
final class PDB_B02_Relation_Provider {
    static function snapshot($db,$kind,$filters){
        $f=PDB_B02_Relations::filters($kind,$filters);
        if($f===null)throw new RuntimeException('invalid_filters');
        if(!is_string($db->prefix)||!preg_match('/\A[A-Za-z0-9_]+\z/',$db->prefix))throw new RuntimeException('invalid_prefix');
        $types=PDB_B02_Search::TYPES;$marks=implode(',',array_fill(0,count($types),'%s'));
        $posts=PDB_B02_WordPress_Provider::read($db,"SELECT ID,post_type,post_status,post_password FROM {$db->posts}
            WHERE post_status='publish' AND post_password='' AND post_type IN ($marks) ORDER BY ID LIMIT 10001",$types);
        if(count($posts)>PDB_B02_Search::MAX_ROWS)throw new RuntimeException('post_cap');
        $map=[];
        foreach($posts as $p)$map[]=['id'=>(int)$p['ID'],'type'=>$p['post_type'],'status'=>$p['post_status'],'password'=>$p['post_password']];
        $cols=['identifications'=>'id,plant_id,quote_id,term_id,source_id,status','passage_terms'=>'id,quote_id,term_id','source_citations'=>'id,source_id,object_type,object_id'];
        $table=$db->prefix.'pdb_'.$kind;
        $where=[];$args=[];
        foreach($f as $k=>$v){
            if($k==='missing_term'){$where[]='term_id IS NULL';continue;}
            if($k==='missing_quote'){$where[]='quote_id IS NULL';continue;}
            $where[]=$k.(is_int($v)?'=%d':'=%s');$args[]=$v;
        }
        // LIMIT is bound even for unfiltered queries. All column names and table suffixes
        // are selected from fixed lists, never supplied by a caller.
        $sql="SELECT ".$cols[$kind]." FROM ".$table.($where?' WHERE '.implode(' AND ',$where):'')." ORDER BY id ASC LIMIT %d";
        $args[]=PDB_B02_Relations::MAX_ROWS+1;
        $rows=PDB_B02_WordPress_Provider::read($db,$sql,$args);
        if(count($rows)>PDB_B02_Relations::MAX_ROWS)throw new RuntimeException('relation_cap');
        return [$map,$rows];
    }
    static function run($db,$kind,$filters=[],$page=1,$per=12,$target=null){
        if(PDB_B02_Relations::filters($kind,$filters)===null||!is_int($page)||$page<1||$page>100000||!is_int($per)||$per<1||$per>24)return ['error'=>'invalid_filter_or_page'];
        $targets=['identifications'=>array_keys(PDB_B02_Relations::FIELDS),'passage_terms'=>['quote_id','term_id'],'source_citations'=>['source_id','object_id']];
        if($target!==null&&!in_array($target,$targets[$kind]??[],true))return ['error'=>'invalid_projection'];
        try{
            $evaluate=static function($snapshot)use($kind,$filters,$page,$per,$target){
                return $target===null?PDB_B02_Relations::query($kind,$snapshot[0],$snapshot[1],$filters,$page,$per):
                    PDB_B02_Relations::project($kind,$snapshot[0],$snapshot[1],$filters,$target,$page,$per);
            };
            $first=self::snapshot($db,$kind,$filters);
            $result=$evaluate($first);
            if(isset($result['error']))return $result;
            // Re-read the same bounded scope before returning; detect observed changes
            // in endpoint eligibility and relation rows, not a transactional guarantee.
            $second=self::snapshot($db,$kind,$filters);
            if($first!==$second)return ['error'=>'relation_scope_changed'];
            return $result;
        }catch(RuntimeException $e){return ['error'=>'relation_provider_read_failed'];}
    }
}
