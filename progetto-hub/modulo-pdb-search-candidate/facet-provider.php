<?php
/** B02-L03b bounded read-only candidate; not attached to public routes. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/facet-search.php';
require_once __DIR__.'/relational-provider.php';
final class PDB_B02_Facet_Provider {
    const EXTRA=['pdb_testament','pdb_source_type','pdb_plant_id','pdb_evidence_level','pdb_historical_claim','pdb_reported_activity','pdb_reported_indication','pdb_uses_nonmedical'];
    static function snapshot($db,$q,$relation){
        $posts=[];foreach(PDB_B02_WordPress_Provider::rows($db,$q,'all') as $p){$p['family_ids']=[];$posts[$p['id']]=$p;}
        $km=implode(',',array_fill(0,count(self::EXTRA),'%s'));
        foreach(array_chunk(array_keys($posts),200) as $ids){
            $im=implode(',',array_fill(0,count($ids),'%d'));
            $meta=PDB_B02_WordPress_Provider::read($db,"SELECT pm.post_id,pm.meta_key,pm.meta_value
                FROM {$db->postmeta} pm JOIN {$db->posts} p ON p.ID=pm.post_id
                WHERE p.post_status='publish' AND p.post_password='' AND pm.post_id IN ($im)
                AND pm.meta_key IN ($km) ORDER BY pm.post_id,pm.meta_id LIMIT 10001",array_merge($ids,self::EXTRA));
            if(count($meta)>10000)throw new RuntimeException('meta_cap');
            foreach($meta as $m){
                $id=(int)$m['post_id'];$k=$m['meta_key'];$v=$m['meta_value'];
                if(!isset($posts[$id])||!in_array($k,self::EXTRA,true)||!is_string($v)||strlen($v)>65536)throw new RuntimeException('bad_meta');
                $posts[$id]['meta'][$k][]=$v;
            }
            $families=PDB_B02_WordPress_Provider::read($db,"SELECT DISTINCT tr.object_id,tt.term_id FROM {$db->term_relationships} tr
                JOIN {$db->term_taxonomy} tt ON tt.term_taxonomy_id=tr.term_taxonomy_id
                JOIN {$db->terms} t ON t.term_id=tt.term_id
                JOIN {$db->posts} p ON p.ID=tr.object_id
                WHERE tt.taxonomy=%s AND p.post_type='pdb_plant' AND p.post_status='publish' AND p.post_password=''
                AND tr.object_id IN ($im) ORDER BY tr.object_id,tt.term_id LIMIT 10001",array_merge(['pdb_family'],$ids));
            if(count($families)>10000)throw new RuntimeException('family_cap');
            foreach($families as $f){
                $id=(int)$f['object_id'];$tid=(int)$f['term_id'];
                if(!isset($posts[$id])||$posts[$id]['type']!=='pdb_plant'||$tid<1)throw new RuntimeException('bad_family');
                $posts[$id]['family_ids'][]=$tid;
            }
        }
        $relations=[];
        if($relation!==null){
            list($elig,$relations)=PDB_B02_Relation_Provider::snapshot($db,$relation['kind'],$relation['filters']);
            // Require identical eligibility across both independent reads, including types.
            $observed=[];foreach($elig as $p)$observed[$p['id']]=$p['type'];
            $expected=[];foreach($posts as $id=>$p)$expected[$id]=$p['type'];
            ksort($observed);ksort($expected);
            if($observed!==$expected)throw new RuntimeException('scope_changed');
        }
        return [array_values($posts),$relations];
    }
    static function run($db,$type,$q='',$direct=[],$relation=null,$page=1,$per=12){
        if(!PDB_B02_Facets::validate($type,$q,$direct,$relation,$page,$per))return ['error'=>'invalid_composition'];
        try{
            $first=self::snapshot($db,$q,$relation);
            $result=PDB_B02_Facets::search($first[0],$first[1],$type,$q,$direct,$relation,$page,$per);
            if(isset($result['error']))return $result;
            // Deliberately conservative for candidate; benchmark before release.
            if($first!==self::snapshot($db,$q,$relation))return ['error'=>'facet_scope_changed'];
            return $result;
        }catch(RuntimeException $e){return ['error'=>'facet_provider_failed'];}
    }
}
