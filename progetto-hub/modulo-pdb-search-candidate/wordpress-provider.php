<?php
/** Optional candidate provider; no hooks, no endpoint, no automatic execution. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/search-engine.php';
final class PDB_B02_WordPress_Provider {
    const BATCH_SIZE = 400;
    const KEYS=['pdb_scientific_name','pdb_vernacular_names','pdb_scientific_synonyms','pdb_original_script','pdb_transliteration','pdb_variants','pdb_gloss','pdb_lexicon_ref','pdb_bible_book','pdb_chapter','pdb_verse_start','pdb_verse_end','pdb_reference_label','pdb_title_full','pdb_authors','pdb_doi','pdb_isbn'];
    static function read($db,$sql,$args) {
        $statement=$db->prepare($sql,$args);
        if(!is_string($statement)||$statement==='')throw new RuntimeException('prepare_failed');
        $rows=$db->get_results($statement,ARRAY_A);
        if(!is_array($rows)||$db->last_error!=='')throw new RuntimeException('read_failed');
        return $rows;
    }
    static function rows($db,$q,$type){
        $types=$type==='all'?PDB_B02_Search::TYPES:[$type];
        $marks=implode(',',array_fill(0,count($types),'%s'));
        $like='%'.$db->esc_like(PDB_B02_Search::clean($q)).'%';
        $after=0;$count=0;
        do{
            $posts=self::read($db,"SELECT ID,post_type,post_status,post_password,post_title,
                (post_excerpt LIKE %s) AS excerpt_match,(post_content LIKE %s) AS body_match
                FROM {$db->posts} WHERE post_status='publish' AND post_password=''
                AND post_type IN ($marks) AND ID>%d ORDER BY ID ASC LIMIT %d",
                array_merge([$like,$like],$types,[$after,self::BATCH_SIZE]));
            if(!$posts)break;
            $mapped=[];
            foreach($posts as $p){
                $id=(int)$p['ID'];
                if($id<=$after||isset($mapped[$id]))throw new RuntimeException('unstable_cursor');
                $after=$id;
                if(++$count>PDB_B02_Search::MAX_ROWS)throw new RuntimeException('candidate_limit_no_partial_results');
                $mapped[$id]=['id'=>$id,'type'=>$p['post_type'],'status'=>$p['post_status'],'password'=>$p['post_password'],'title'=>$p['post_title'],'excerpt_match'=>(bool)$p['excerpt_match'],'body_match'=>(bool)$p['body_match'],'meta'=>[]];
            }
            $im=implode(',',array_fill(0,count($mapped),'%d'));
            $km=implode(',',array_fill(0,count(self::KEYS),'%s'));
            // Recheck public eligibility on metadata query; no raw body or arbitrary metadata returned.
            foreach (array_chunk(array_keys($mapped), 200) as $meta_ids) {
                $meta_marks = implode(',', array_fill(0, count($meta_ids), '%d'));
                $meta=self::read($db,"SELECT pm.post_id,pm.meta_key,pm.meta_value
                    FROM {$db->postmeta} pm JOIN {$db->posts} p ON p.ID=pm.post_id
                    WHERE p.post_status='publish' AND p.post_password='' AND pm.post_id IN ($meta_marks)
                    AND pm.meta_key IN ($km) ORDER BY pm.post_id,pm.meta_id LIMIT 10001",
                    array_merge($meta_ids,self::KEYS));
                if(count($meta)>10000)throw new RuntimeException('metadata_limit_no_partial_results');
                foreach($meta as $m){
                    $id=(int)$m['post_id'];$key=$m['meta_key'];$value=$m['meta_value'];
                    if(!isset($mapped[$id])||!in_array($key,self::KEYS,true)||!is_string($value)||strlen($value)>65536)throw new RuntimeException('metadata_invalid_or_oversize');
                    $mapped[$id]['meta'][$key][]=$value;
                }
            }
            // Revalidate the page's public records after the two reads. This is not a transaction.
            $eligible=self::read($db,"SELECT ID FROM {$db->posts} WHERE post_status='publish' AND post_password='' AND post_type IN ($marks) AND ID IN ($im)",array_merge($types,array_keys($mapped)));
            $ids=array_map(static function($r){return (int)$r['ID'];},$eligible);
            if(count($ids)!==count($mapped)||array_diff(array_keys($mapped),$ids))throw new RuntimeException('public_scope_changed');
            foreach($mapped as $row)yield $row;
        }while(count($posts)===self::BATCH_SIZE);
    }
    static function search($db,$q,$type='all',$page=1,$per=12){
        $valid=PDB_B02_Search::search([],$q,$type,$page,$per);
        if(isset($valid['error']))return $valid;
        try{
            $result=PDB_B02_Search::search(self::rows($db,$q,$type),$q,$type,$page,$per);
            if(isset($result['error']))return $result;
            if($result['items']){
                $ids=array_column($result['items'],'id');$im=implode(',',array_fill(0,count($ids),'%d'));
                $types=$type==='all'?PDB_B02_Search::TYPES:[$type];$tm=implode(',',array_fill(0,count($types),'%s'));
                $eligible=self::read($db,"SELECT ID FROM {$db->posts} WHERE post_status='publish' AND post_password='' AND post_type IN ($tm) AND ID IN ($im)",array_merge($types,$ids));
                if(count($eligible)!==count($ids)||array_diff($ids,array_map(static function($r){return (int)$r['ID'];},$eligible)))return ['error'=>'public_scope_changed'];
            }
            return $result;
        }catch(RuntimeException $e){return ['error'=>'provider_read_or_scope_failed'];}
    }
}
