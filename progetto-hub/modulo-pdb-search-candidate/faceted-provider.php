<?php
/** B02-L03b read-only provider. Candidate, not a public endpoint. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/faceted-search.php';
require_once __DIR__.'/relational-provider.php';
final class PDB_B02_Faceted_Provider {
    const EXTRA=['pdb_testament','pdb_source_type','pdb_uses_nonmedical','pdb_historical_claim','pdb_evidence_level','pdb_part'];
    const MAX_TEXT_BYTES=16777216;
    static function snapshot($db,$r){
        $type=$r['kind']===null?$r['type']:'all';
        $posts=[];$bytes=0;
        foreach(PDB_B02_WordPress_Provider::rows($db,$r['query'],$type) as $p){
            if(isset($posts[$p['id']]))throw new RuntimeException('duplicate_post');
            $bytes+=strlen(serialize($p));
            if($bytes>self::MAX_TEXT_BYTES)throw new RuntimeException('snapshot_byte_cap');
            $posts[$p['id']]=$p;
        }
        // Fetch only documented fields needed by active facets, by batches of eligible IDs.
        $extra=[];$family=false;
        foreach($r['facets'] as $fields)foreach($fields as $key=>$v){
            $field=PDB_B02_Faceted::FACETS[$key][1];
            if($field==='family_ids')$family=true;
            elseif(in_array($field,self::EXTRA,true))$extra[$field]=true;
        }
        $keys=array_keys($extra);
        foreach(array_chunk(array_keys($posts),200) as $ids){
            $im=implode(',',array_fill(0,count($ids),'%d'));
            if($keys){
                $km=implode(',',array_fill(0,count($keys),'%s'));
                $rows=PDB_B02_WordPress_Provider::read($db,"SELECT pm.post_id,pm.meta_key,pm.meta_value
                    FROM {$db->postmeta} pm JOIN {$db->posts} p ON p.ID=pm.post_id
                    WHERE p.post_status='publish' AND p.post_password='' AND pm.post_id IN ($im)
                    AND pm.meta_key IN ($km) ORDER BY pm.post_id,pm.meta_id LIMIT 10001",array_merge($ids,$keys));
                if(count($rows)>10000)throw new RuntimeException('meta_cap');
                foreach($rows as $m){
                    $id=(int)$m['post_id'];$key=$m['meta_key'];$value=$m['meta_value'];
                    if(!isset($posts[$id])||!in_array($id,$ids,true)||!in_array($key,$keys,true)||!is_string($value)||strlen($value)>65536)throw new RuntimeException('invalid_meta');
                    $bytes+=strlen(serialize($m));if($bytes>self::MAX_TEXT_BYTES)throw new RuntimeException('snapshot_byte_cap');
                    $posts[$id]['meta'][$key][]=$value;
                }
            }
            if($family){
                $rows=PDB_B02_WordPress_Provider::read($db,"SELECT tr.object_id,tt.term_id
                    FROM {$db->term_relationships} tr JOIN {$db->term_taxonomy} tt ON tt.term_taxonomy_id=tr.term_taxonomy_id
                    JOIN {$db->terms} t ON t.term_id=tt.term_id JOIN {$db->posts} p ON p.ID=tr.object_id
                    WHERE tt.taxonomy=%s AND p.post_type='pdb_plant' AND p.post_status='publish'
                    AND p.post_password='' AND tr.object_id IN ($im) ORDER BY tr.object_id,tt.term_id LIMIT 10001",array_merge(['pdb_family'],$ids));
                if(count($rows)>10000)throw new RuntimeException('taxonomy_cap');
                foreach($rows as $m){
                    $id=(int)$m['object_id'];$term=(int)$m['term_id'];
                    if(!isset($posts[$id])||!in_array($id,$ids,true)||$term<1||$posts[$id]['type']!=='pdb_plant')throw new RuntimeException('invalid_taxonomy');
                    $bytes+=strlen(serialize($m));if($bytes>self::MAX_TEXT_BYTES)throw new RuntimeException('snapshot_byte_cap');
                    $posts[$id]['family_ids'][]=$term;
                }
            }
        }
        $relations=[];
        if($r['kind']!==null){
            [$public,$relations]=PDB_B02_Relation_Provider::snapshot($db,$r['kind'],$r['filters']);
            $expected=[];foreach($public as $p)$expected[$p['id']]=$p['type'];
            $actual=[];foreach($posts as $p)$actual[$p['id']]=$p['type'];
            if($expected!==$actual)throw new RuntimeException('endpoint_scope_changed');
        }
        return [array_values($posts),$relations];
    }
    static function run($db,$request,&$fingerprint=null){
        $fingerprint=null;
        $r=PDB_B02_Faceted::validate($request);
        if($r===null)return ['error'=>'invalid_faceted_request'];
        try{
            $first=self::snapshot($db,$r);
            $hash=hash('sha256',serialize($first));
            $result=PDB_B02_Faceted::search($first[0],$first[1],$r);
            unset($first);
            if(isset($result['error']))return $result;
            $second=self::snapshot($db,$r);
            if(!hash_equals($hash,hash('sha256',serialize($second))))return ['error'=>'faceted_scope_changed'];
            $fingerprint=$hash;
            return $result;
        }catch(RuntimeException $e){return ['error'=>'faceted_provider_read_failed'];}
    }
    // Request-local fingerprint only. Re-read the complete bounded scope after hydration.
    // The initial two snapshots still have to agree. No persistent cache, no transaction claim.
    static function unchanged($db,$request,$fingerprint){
        $r=PDB_B02_Faceted::validate($request);
        if($r===null||!is_string($fingerprint)||!preg_match('/\A[a-f0-9]{64}\z/',$fingerprint))return false;
        try{
            return hash_equals($fingerprint,hash('sha256',serialize(self::snapshot($db,$r))));
        }catch(RuntimeException $e){return false;}
    }
}
