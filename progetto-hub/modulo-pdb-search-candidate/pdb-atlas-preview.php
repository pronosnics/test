<?php
/**
 * Plugin Name: PDB Atlante — Anteprima B02
 * Description: Nuovo Atlante pubblico in collaudo; anteprima amministrativa separata.
 * Version: 0.1.7
 * Requires at least: 6.4
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) exit;
final class PDB_B02_Preview {
    const FLAG='pdb_atlas_preview';
    const NONCE='pdb_atlas_nonce';
    const ACTION='pdb_atlas_preview_b02';
    const PAGE=131;
    const THEME='pdb-erbario-biblico-1-1-2';
    const FIELDS=['q','type','mode','status','page','family_id','nonmedical_use','book','book_code','testament','testament_group','source_type','historical_use','evidence_level','medicine_part'];
    static $active=false;
    static $public_mode=false;
    static $route=[];
    static $state=[];
    static function compatible(){
        if(get_stylesheet()!==self::THEME||get_template()!==self::THEME)return false;
        foreach(['pdb_plant','pdb_quote','pdb_term','pdb_source','pdb_medicine'] as $type)if(!post_type_exists($type))return false;
        return true;
    }
    // Parse the raw query rather than trusting PHP's last-wins duplicate parsing.
    // Only the explicit preview GET namespace is accepted; no cookies, body or arbitrary keys.
    static function parse_query($raw){
        if(!is_string($raw)||strlen($raw)>8192||$raw==='')return null;
        $out=[];$state=[];$seen=[];
        foreach(explode('&',$raw) as $pair){
            if($pair===''||strpos($pair,'=')===false||preg_match('/%(?![0-9a-f]{2})/i',$pair))return null;
            [$key,$value]=array_map('urldecode',explode('=',$pair,2));
            if(isset($seen[$key])||!preg_match('//u',$value)||preg_match('/[\x00-\x1f\x7f]/',$value)||strlen($value)>480)return null;
            $seen[$key]=true;
            if($key===self::FLAG||$key===self::NONCE)$out[$key]=$value;
            elseif(preg_match('/\Apdb_search\[([a-z_]+)\]\z/',$key,$m)&&in_array($m[1],self::FIELDS,true))$state[$m[1]]=$value;
            else return null;
        }
        if(($out[self::FLAG]??null)!=='1'||!isset($out[self::NONCE])||!preg_match('/\A[a-zA-Z0-9]{10}\z/',$out[self::NONCE]))return null;
        return ['route'=>$out,'state'=>$state];
    }
    static function requested(){return array_key_exists(self::FLAG,$_GET);}
    static function headers(){
        nocache_headers();
        if(!headers_sent()){
            header('Cache-Control: private, no-store, max-age=0, must-revalidate',true);
            header('X-Robots-Tag: noindex, nofollow, noarchive',true);
            header('Referrer-Policy: no-referrer',true);
            header('Vary: Cookie',false);
        }
    }
    static function deny(){
        self::headers();
        wp_die('Anteprima non disponibile. Accedi come amministratore e aprila dal menu di amministrazione.', 'Anteprima Atlante', ['response'=>403,'back_link'=>false]);
    }
    static function gate(){
        if(!self::requested())return;
        if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
        if(($_SERVER['REQUEST_METHOD']??'')!=='GET'||!is_user_logged_in()||!current_user_can('manage_options')){self::deny();return;}
        $parsed=self::parse_query($_SERVER['QUERY_STRING']??'');
        if(!is_page(self::PAGE)||get_post_field('post_name',self::PAGE)!=='atlante'||get_post_status(self::PAGE)!=='publish'||get_post_field('post_password',self::PAGE)!==''||!self::compatible()||!$parsed||!wp_verify_nonce($parsed['route'][self::NONCE],self::ACTION)){self::deny();return;}
        self::$active=true;self::$route=$parsed['route'];self::$state=$parsed['state'];
        self::headers();
        add_filter('redirect_canonical','__return_false',PHP_INT_MAX);
        remove_action('wp_head','rel_canonical');
        add_filter('wpseo_canonical','__return_false',PHP_INT_MAX);
        add_filter('wpseo_robots',static function(){return 'noindex, nofollow, noarchive';},PHP_INT_MAX);
        add_filter('wpseo_robots_array',static function($robots){return ['index'=>'noindex','follow'=>'nofollow','archive'=>'noarchive'];},PHP_INT_MAX);
        add_filter('wp_robots',static function($robots){return ['noindex'=>true,'nofollow'=>true,'noarchive'=>true];},PHP_INT_MAX);
        add_filter('template_include',[__CLASS__,'template'],PHP_INT_MAX);
        add_action('wp_enqueue_scripts',[__CLASS__,'assets']);
    }
    // Only the canonical published atlas page; preserve legacy URLs not explicitly supported.
    static function public_state($raw){
        if(!is_string($raw)||strlen($raw)>8192)return null;
        if($raw==='')return [];
        $out=[];$legacy=[];$seen=[];
        foreach(explode('&',$raw) as $pair){
            if($pair===''||strpos($pair,'=')===false||preg_match('/%(?![0-9a-f]{2})/i',$pair))return null;
            [$key,$value]=array_map('urldecode',explode('=',$pair,2));
            if(isset($seen[$key])||!preg_match('//u',$value)||preg_match('/[\x00-\x1f\x7f]/',$value)||strlen($value)>480)return null;
            $seen[$key]=true;
            if($key==='atlas_q'||$key==='atlas_area'){$legacy[$key]=$value;continue;}
            if(preg_match('/\Apdb_search\[([a-z_]+)\]\z/',$key,$m)&&in_array($m[1],self::FIELDS,true))$out[$m[1]]=$value;
            else return null;
        }
        if(!$legacy)return $out;
        if($out)return null;
        if(count($legacy)===1&&array_key_exists('atlas_q',$legacy))return ['q'=>$legacy['atlas_q']];
        if(count($legacy)===1&&isset($legacy['atlas_area'])&&in_array($legacy['atlas_area'],['pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source'],true))return ['type'=>$legacy['atlas_area']];
        if(count($legacy)===2&&isset($legacy['atlas_q'],$legacy['atlas_area'])&&$legacy['atlas_area']==='all'&&trim($legacy['atlas_q'])!=='')return ['q'=>$legacy['atlas_q']];
        return null;
    }
    static function public_gate(){
        if(self::requested()||self::$active||!in_array($_SERVER['REQUEST_METHOD']??'',['GET','HEAD'],true))return;
        if(!is_page(self::PAGE)||get_post_field('post_name',self::PAGE)!=='atlante'||get_post_status(self::PAGE)!=='publish'||get_post_field('post_password',self::PAGE)!==''||!self::compatible()||is_preview()||is_feed()||is_embed())return;
        $raw=$_SERVER['QUERY_STRING']??'';
        $state=self::public_state($raw);
        // Existing legacy filtered URLs and tracking parameters remain handled by the old catalog.
        if($state===null){
            if(array_key_exists('pdb_search',$_GET)){
                self::headers();
                wp_die('Parametri di ricerca non validi.','Atlante',['response'=>400,'back_link'=>false]);
            }
            return;
        }
        self::$public_mode=true;self::$active=true;self::$state=$state;self::$route=[];
        if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
        if($raw!==''){
            nocache_headers();
            if(!headers_sent()){
                header('Cache-Control: no-store, max-age=0, must-revalidate',true);
                header('X-Robots-Tag: noindex, follow',true);
            }
            add_filter('redirect_canonical','__return_false',PHP_INT_MAX);
            add_filter('wpseo_canonical',static function(){return get_permalink(self::PAGE);},PHP_INT_MAX);
            add_filter('wpseo_robots',static function(){return 'noindex, follow';},PHP_INT_MAX);
            add_filter('wpseo_robots_array',static function($robots){return ['index'=>'noindex','follow'=>'follow'];},PHP_INT_MAX);
            add_filter('wp_robots',static function($robots){unset($robots['index'],$robots['nofollow']);$robots['noindex']=true;$robots['follow']=true;return $robots;},PHP_INT_MAX);
        }
        add_filter('template_include',[__CLASS__,'template'],PHP_INT_MAX);
        add_action('wp_enqueue_scripts',[__CLASS__,'assets']);
    }
    static function template($template){return self::$active?__DIR__.'/preview-template.php':$template;}
    static function assets(){
        if(!self::$active)return;
        wp_enqueue_style('pdb-b02-preview',plugins_url('interface.css',__FILE__),[], '0.1.7');
        wp_enqueue_script('pdb-b02-preview',plugins_url('interface.js',__FILE__),[], '0.1.7',true);
    }
    static function admin_bar($bar){
        if(is_admin()||!is_page(self::PAGE)||!current_user_can('manage_options')||!self::compatible())return;
        $url=add_query_arg([self::FLAG=>'1',self::NONCE=>wp_create_nonce(self::ACTION)],get_permalink(self::PAGE));
        $bar->add_node(['id'=>'pdb-b02-preview','title'=>'Anteprima nuovo Atlante','href'=>$url]);
    }
}
add_action('template_redirect',['PDB_B02_Preview','gate'],0);
add_action('template_redirect',['PDB_B02_Preview','public_gate'],1);
add_action('admin_bar_menu',['PDB_B02_Preview','admin_bar'],90);
