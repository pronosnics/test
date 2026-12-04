<?php
/**
 * Plugin Name: PDB Bibliographic SEO
 * Description: Fallback conservativo dei soli metadati SEO pubblici delle fonti.
 * Version: 0.1.1
 * Requires PHP: 7.4
 * Author: Piante della Bibbia
 */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/generator.php';

final class PDB_Bibliographic_SEO_Adapter {
    const CORE_VERSIONS=['0.2.15','0.2.16'];
    const YOAST_VERSION='28.9';
    const MAX_TITLE=70;

    static function compatible(){
        return defined('PDBA_VERSION') && in_array(PDBA_VERSION,self::CORE_VERSIONS,true)
            && defined('WPSEO_VERSION') && WPSEO_VERSION===self::YOAST_VERSION
            && has_filter('wpseo_title','pdba_seo_title_fallback')===35
            && has_filter('wpseo_metadesc','pdba_seo_meta_fallback')===35;
    }
    static function context(){
        if(!self::compatible()||is_admin()||wp_doing_ajax()||wp_doing_cron()
            ||(defined('REST_REQUEST')&&REST_REQUEST)
            ||(defined('XMLRPC_REQUEST')&&XMLRPC_REQUEST)
            ||(function_exists('wp_is_json_request')&&wp_is_json_request())
            ||is_preview()||is_feed()||is_embed()||is_search()||!is_singular('pdb_source'))return null;
        $p=get_queried_object();
        if(!($p instanceof WP_Post)||$p->post_type!=='pdb_source'||$p->post_status!=='publish'
            ||$p->post_password!==''||(int)$p->ID<=0)return null;
        return $p;
    }
    // Fail closed on ambiguous or malformed values. Absence is an empty array.
    static function fields($p){
        $r=['post_type'=>$p->post_type,'status'=>$p->post_status,'password_protected'=>false,
            'singular'=>true,'preview'=>false,'duplicate_meta'=>false,'post_title'=>$p->post_title];
        foreach(['saved_title'=>'_yoast_wpseo_title','saved_description'=>'_yoast_wpseo_metadesc',
            'full_title'=>'pdb_title_full','edition'=>'pdb_edition','publisher'=>'pdb_publisher'] as $name=>$key){
            $values=get_post_meta($p->ID,$key,false);
            if(!is_array($values)||count($values)>1)return null;
            if($values===[])$r[$name]='';
            elseif(!is_string($values[0])||strlen($values[0])>16384||!preg_match('//u',$values[0]))return null;
            else $r[$name]=$values[0];
        }
        return $r;
    }
    static function title($current){
        if(!is_string($current)||!PDB_Bibliographic_SEO::generic($current))return $current;
        $p=self::context();if(!$p)return $current;
        $r=self::fields($p);if($r===null)return $current;
        $r['current_title']=$current;$r['current_description']=null;
        $v=PDB_Bibliographic_SEO::propose($r);
        if(!$v['title_changed']||PDB_Bibliographic_SEO::length($v['title'])>self::MAX_TITLE)return $current;
        return $v['title'];
    }
    static function description($current){
        if(!is_string($current)||trim($current)!=='')return $current;
        $p=self::context();if(!$p)return $current;
        $r=self::fields($p);if($r===null)return $current;
        $r['current_title']=null;$r['current_description']=$current;
        $v=PDB_Bibliographic_SEO::propose($r);
        return $v['description_changed']?$v['description']:$current;
    }
}
// No activation hook, persistent setting, SQL, REST endpoint or MCP ability.
// No changes to canonical, robots, schema, Open Graph, X, H1 or content.
add_filter('wpseo_title',[PDB_Bibliographic_SEO_Adapter::class,'title'],36);
add_filter('wpseo_metadesc',[PDB_Bibliographic_SEO_Adapter::class,'description'],36);
