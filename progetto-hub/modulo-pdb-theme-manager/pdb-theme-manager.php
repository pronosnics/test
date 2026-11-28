<?php
/**
 * Plugin Name: PDB Theme Manager
 * Description: Inventario e staging controllato del prototipo editoriale PDB. Creazione di un tema inattivo solo dal pannello amministrativo.
 * Version: 0.1.0
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) exit;
final class PDB_Theme_Manager {
    const BASE='piante-della-bibbia-theme';
    const KEY='pdbtm01_review';
    const TTL=86400;
    const MAX_FILE=65536;
    const MAX_TREE=67108864;
    const MAX_COUNT=800;
    const PATHS=['front-page.php','header.php','footer.php','page-templates/hub.php','page-percorsi-tematici.php','assets/home-atlas.css','assets/hub-editorial.css','assets/editorial-shell.css'];
    static function err($s){return new WP_Error('pdbtm',$s);}
    static function permission($a=null){return is_user_logged_in() && current_user_can('manage_options') && current_user_can('switch_themes') && current_user_can('install_themes') && (!is_multisite() || is_super_admin());}
    static function root(){
        if(get_stylesheet()!==self::BASE || get_template()!==self::BASE) return self::err('Tema attivo diverso dal tema padre autorizzato.');
        $raw=get_stylesheet_directory(); $root=realpath($raw); $parent=realpath(get_theme_root(self::BASE));
        if(!$root || !$parent || is_link($raw) || $root!==$parent.DIRECTORY_SEPARATOR.self::BASE || !is_dir($root)) return self::err('Percorso tema non valido.');
        return $root;
    }
    static function tree($root){
        $files=[];$total=0;
        try {
            $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::SELF_FIRST);
            foreach($it as $item){
                $path=$item->getPathname(); $rel=substr($path,strlen($root)+1);
                if($item->isLink() || realpath($path)!==$path || !preg_match('~^[A-Za-z0-9._/-]+$~D',$rel)) return self::err('Percorso o collegamento simbolico non supportato.');
                if($item->isDir()) continue;
                if(!$item->isFile() || !is_readable($path) || count($files)>=self::MAX_COUNT) return self::err('File non regolare, illeggibile o limite inventario.');
                $size=$item->getSize();$total+=$size;
                if($total>self::MAX_TREE) return self::err('Tema oltre il limite di copia.');
                $hash=hash_file('sha256',$path);if(!$hash) return self::err('Hash file non disponibile.');
                $files[$rel]=['bytes'=>$size,'sha256'=>$hash];
            }
        } catch(Throwable $e){return self::err('Inventario non disponibile.');}
        ksort($files,SORT_STRING);
        if(!isset($files['style.css'],$files['index.php'])) return self::err('Tema classico incompleto.');
        return ['files'=>$files,'bytes'=>$total,'sha256'=>hash('sha256',wp_json_encode($files))];
    }
    static function inventory($a=[]){
        if(!self::permission()) return self::err('Non autorizzato.');
        $root=self::root();if(is_wp_error($root)) return $root;$tree=self::tree($root);if(is_wp_error($tree)) return $tree;
        return ['version'=>'0.1.0','active'=>self::BASE,'tree_sha256'=>$tree['sha256'],'bytes'=>$tree['bytes'],'files'=>$tree['files'],'allowed_paths'=>self::PATHS];
    }
    static function read($a){
        if(!self::permission() || !in_array($a['path']??'',self::PATHS,true))return self::err('Percorso non autorizzato.');
        $root=self::root();if(is_wp_error($root))return $root;$tree=self::tree($root);if(is_wp_error($tree))return $tree;
        $p=$a['path'];if(!isset($tree['files'][$p]))return ['path'=>$p,'exists'=>false];
        if($tree['files'][$p]['bytes']>self::MAX_FILE)return self::err('File troppo grande.');
        $bytes=file_get_contents($root.'/'.$p);if($bytes===false || !hash_equals($tree['files'][$p]['sha256'],hash('sha256',$bytes)))return self::err('File cambiato durante lettura.');
        return ['path'=>$p,'exists'=>true,'sha256'=>hash('sha256',$bytes),'base64'=>base64_encode($bytes)];
    }
    static function lock($fn){global $wpdb;$name='pdbtm_'.substr(hash('sha256',ABSPATH),0,48);
        if((string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)',$name))!=='1')return self::err('Lock non disponibile.');
        try{return $fn();}finally{$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$name));}
    }
    static function review($a){$m=get_option(self::KEY,false);if(!is_array($m)||($m['owner']??0)!==get_current_user_id()||($m['token']??'')!==($a['token']??'')||($m['expires']??0)<time())return self::err('Revisione assente, scaduta o non autorizzata.');return $m;}
    static function start($a){if(!self::permission())return self::err('Non autorizzato.');return self::lock(function()use($a){
        $old=get_option(self::KEY,false);if(is_array($old)&&($old['expires']??0)>=time())return self::err('Revisione già aperta; non viene sostituita.');
        if($old!==false)delete_option(self::KEY);
        $root=self::root();if(is_wp_error($root))return $root;$t=self::tree($root);if(is_wp_error($t))return $t;
        if(!hash_equals($t['sha256'],(string)($a['tree_sha256']??'')))return self::err('Inventario sorgente cambiato.');
        $m=['token'=>bin2hex(random_bytes(16)),'owner'=>get_current_user_id(),'expires'=>time()+self::TTL,'tree'=>$t['sha256'],'revision'=>0,'patches'=>[]];
        if(!add_option(self::KEY,$m,'',false))return self::err('Staging non disponibile.');return ['token'=>$m['token'],'expires'=>$m['expires'],'revision'=>0];
    });}
    static function stage($a){if(!self::permission())return self::err('Non autorizzato.');return self::lock(function()use($a){
        $m=self::review($a);if(is_wp_error($m))return $m;$p=$a['path']??'';
        if(!in_array($p,self::PATHS,true))return self::err('File non autorizzato.');
        $b64=$a['base64']??'';if(!is_string($b64)||strlen($b64)>87384)return self::err('Blocco troppo grande.');
        $raw=base64_decode($b64,true);if($raw===false||strlen($raw)<1||strlen($raw)>self::MAX_FILE||strpos($raw,"\0")!==false||!preg_match('//u',$raw))return self::err('Sorgente UTF-8 non valido.');
        $hash=hash('sha256',$raw);if(!hash_equals($hash,(string)($a['sha256']??'')))return self::err('SHA-256 errato.');
        if(substr($p,-4)==='.php' && strpos(ltrim($raw),'<?php')!==0)return self::err('Sorgente PHP non riconosciuto.');
        $root=self::root();if(is_wp_error($root))return $root;$t=self::tree($root);if(is_wp_error($t))return $t;
        if(!hash_equals($m['tree'],$t['sha256']))return self::err('Tema sorgente cambiato.');
        $base=$t['files'][$p]['sha256']??'absent';if(!hash_equals($base,(string)($a['expected_sha256']??'')))return self::err('Hash sorgente discordante.');
        $patch=['expected'=>$base,'sha256'=>$hash,'base64'=>$b64,'bytes'=>strlen($raw)];
        if(isset($m['patches'][$p])){if($m['patches'][$p]===$patch)return ['path'=>$p,'revision'=>$m['revision'],'sha256'=>$hash,'duplicate'=>true];return self::err('File già in revisione; annullare e ricreare la revisione per sostituirlo.');}
        $m['patches'][$p]=$patch;$m['revision']++;
        if(!update_option(self::KEY,$m,false))return self::err('Staging non salvato.');
        return ['path'=>$p,'sha256'=>$hash,'revision'=>$m['revision'],'bytes'=>strlen($raw)];
    });}
    static function status($a){if(!self::permission())return self::err('Non autorizzato.');$m=self::review($a);if(is_wp_error($m))return $m;foreach($m['patches'] as &$p)unset($p['base64']);unset($p);return $m;}
    static function abort($a){if(!self::permission())return self::err('Non autorizzato.');return self::lock(function()use($a){$m=self::review($a);if(is_wp_error($m))return $m;return ['aborted'=>delete_option(self::KEY)];});}
    static function sweep(){self::lock(function(){$m=get_option(self::KEY,false);if(is_array($m)&&($m['expires']??0)<time())delete_option(self::KEY);return true;});}
    static function create_file($dir,$rel,$bytes,$hash){
        $dest=$dir.'/'.$rel;$parent=dirname($dest);
        if(!is_dir($parent)&&!wp_mkdir_p($parent))throw new RuntimeException('Directory non creata.');
        if(is_link($dest)||realpath($parent)!==$parent||strpos($parent.'/', $dir.'/')!==0)throw new RuntimeException('Destinazione non sicura.');
        $fp=@fopen($dest,'xb');if(!$fp)throw new RuntimeException('File già esistente o non scrivibile.');
        try{if(fwrite($fp,$bytes)!==strlen($bytes))throw new RuntimeException('Scrittura incompleta.');}finally{fclose($fp);}
        if(!hash_equals($hash,hash_file('sha256',$dest)))throw new RuntimeException('Hash destinazione errato.');
    }
    // Deliberately not registered as an MCP ability. Only an authenticated WP admin POST.
    static function build($a){if(!self::permission() || !wp_is_file_mod_allowed('pdbtm_build'))return self::err('Modifiche ai file non autorizzate.');return self::lock(function()use($a){
        $m=self::review($a);if(is_wp_error($m))return $m;
        if(!$m['patches']||$m['revision']!==(int)($a['revision']??-1))return self::err('Revisione cambiata o vuota.');
        $root=self::root();if(is_wp_error($root))return $root;$t=self::tree($root);if(is_wp_error($t))return $t;if(!hash_equals($m['tree'],$t['sha256']))return self::err('Tema attivo cambiato; nuova revisione necessaria.');
        $slug='pdb-editorial-review-'.substr($m['token'],0,12);$dir=dirname($root).'/'.$slug;
        if(file_exists($dir)||is_link($dir)||!@mkdir($dir,0755))return self::err('Directory clone non disponibile; nessuna sovrascrittura.');
        try{
            $paths=array_unique(array_merge(array_keys($t['files']),array_keys($m['patches'])));$paths=array_values(array_diff($paths,['style.css']));$paths[]='style.css';
            foreach($paths as $p){
                if(isset($m['patches'][$p])){$q=$m['patches'][$p];$bytes=base64_decode($q['base64'],true);$hash=$q['sha256'];}
                else{$bytes=file_get_contents($root.'/'.$p);$hash=$t['files'][$p]['sha256'];}
                if(!is_string($bytes)||!hash_equals($hash,hash('sha256',$bytes)))throw new RuntimeException('Sorgente modificato durante la copia.');
                if($p==='style.css'){$bytes=preg_replace('/^(\s*\*?\s*Theme Name\s*:\s*).*$/mi','${1}PDB Editorial Review '.substr($m['token'],0,8),$bytes,1,$n);if($n!==1)throw new RuntimeException('Header tema non riconosciuto.');$hash=hash('sha256',$bytes);}
                self::create_file($dir,$p,$bytes,$hash);
            }
            $clone=self::tree($dir);if(is_wp_error($clone))throw new RuntimeException('Inventario clone non valido.');
            if(get_stylesheet()!==self::BASE)throw new RuntimeException('Tema attivo cambiato durante la copia.');
            delete_option(self::KEY);wp_clean_themes_cache(true);
            return ['created'=>true,'stylesheet'=>$slug,'active'=>get_stylesheet(),'files'=>count($clone['files']),'tree_sha256'=>$clone['sha256']];
        }catch(Throwable $e){
            // No recursive deletion of executable files: disable discovery of an incomplete clone.
            if(is_file($dir.'/style.css')&&!is_link($dir.'/style.css'))@unlink($dir.'/style.css');
            return self::err('Clone non completato: '.$e->getMessage().' Directory inattiva da verificare manualmente: '.$slug);
        }
    });}
    static function admin(){if(!self::permission())return;echo '<div class="wrap"><h1>PDB Theme Manager</h1><p>Il tema attivo non viene modificato. La copia inattiva può essere creata soltanto dopo aver controllato tutti i sorgenti qui sotto.</p>';
        $m=get_option(self::KEY,false);if(!is_array($m)||($m['owner']??0)!==get_current_user_id()||($m['expires']??0)<time()){echo '<p>Nessuna revisione valida per questo amministratore.</p></div>';return;}
        echo '<p>Revisione '.esc_html((string)$m['revision']).' — SHA inventario '.esc_html($m['tree']).'</p>';
        foreach($m['patches'] as $p=>$q){echo '<details><summary>'.esc_html($p).' — '.esc_html($q['sha256']).'</summary><p>Hash sorgente: '.esc_html($q['expected']).'</p><pre style="white-space:pre-wrap;overflow-wrap:anywhere;max-height:36em;overflow:auto">'.esc_html(base64_decode($q['base64'],true)).'</pre></details>';}
        if($m['patches']){echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="pdbtm_build"><input type="hidden" name="token" value="'.esc_attr($m['token']).'"><input type="hidden" name="revision" value="'.esc_attr((string)$m['revision']).'">';wp_nonce_field('pdbtm_build_'.$m['token'].'_'.$m['revision']);echo '<p><label><input type="checkbox" name="reviewed" value="1" required> Ho verificato il codice e autorizzo esclusivamente la creazione del clone inattivo.</label></p>';submit_button('Crea copia inattiva');echo '</form>';}
        echo '</div>';
    }
    static function admin_build(){if(!self::permission()||($_SERVER['REQUEST_METHOD']??'')!=='POST')wp_die('Non autorizzato.','',['response'=>403]);
        $token=sanitize_text_field(wp_unslash($_POST['token']??''));$rev=(int)($_POST['revision']??-1);check_admin_referer('pdbtm_build_'.$token.'_'.$rev);
        if(($_POST['reviewed']??'')!=='1')wp_die('Revisione esplicita necessaria.');
        $r=self::build(['token'=>$token,'revision'=>$rev]);if(is_wp_error($r))wp_die(esc_html($r->get_error_message()));
        wp_safe_redirect(admin_url('themes.php'));exit;
    }
    static function register(){if(!function_exists('wp_register_ability'))return;$token=['type'=>'string','pattern'=>'^[a-f0-9]{32}$'];$hash=['type'=>'string','pattern'=>'^[a-f0-9]{64}$'];$path=['type'=>'string','enum'=>self::PATHS];
        $defs=['inventory'=>[[],[]],'read'=>[['path'=>$path],['path']],'start'=>[['tree_sha256'=>$hash],['tree_sha256']],'stage'=>[['token'=>$token,'path'=>$path,'sha256'=>$hash,'expected_sha256'=>['type'=>'string','pattern'=>'^(absent|[a-f0-9]{64})$'],'base64'=>['type'=>'string','maxLength'=>87384]],['token','path','sha256','expected_sha256','base64']],'status'=>[['token'=>$token],['token']],'abort'=>[['token'=>$token],['token']]];
        foreach($defs as $op=>$d)wp_register_ability('pdbtheme/'.$op,['label'=>'PDB Theme '.$op,'description'=>'Gestione controllata del prototipo, solo staging; nessuna attivazione o scrittura sul tema attivo.','category'=>'site','input_schema'=>['type'=>'object','properties'=>$d[0],'required'=>$d[1],'additionalProperties'=>false],'output_schema'=>['type'=>'object','additionalProperties'=>true],'permission_callback'=>[self::class,'permission'],'execute_callback'=>[self::class,$op],'meta'=>['public'=>true,'show_in_rest'=>false,'mcp'=>['public'=>true],'annotations'=>['readonly'=>in_array($op,['inventory','read','status'],true),'destructive'=>false,'idempotent'=>in_array($op,['inventory','read','status','stage'],true)]]]);
    }
}
add_action('wp_abilities_api_init',[PDB_Theme_Manager::class,'register']);
add_action('admin_menu',static function(){add_management_page('PDB Theme Manager','PDB Theme Manager','manage_options','pdb-theme-manager',[PDB_Theme_Manager::class,'admin']);});
add_action('admin_post_pdbtm_build',[PDB_Theme_Manager::class,'admin_build']);
add_action('pdbtm_cleanup',[PDB_Theme_Manager::class,'sweep']);
register_activation_hook(__FILE__,static function(){if(!wp_next_scheduled('pdbtm_cleanup'))wp_schedule_event(time()+300,'hourly','pdbtm_cleanup');});
register_deactivation_hook(__FILE__,static function(){wp_clear_scheduled_hook('pdbtm_cleanup');});
