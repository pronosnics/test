<?php
/**
 * Plugin Name: PDB Diagnostics
 * Description: Diagnostica proprietaria in sola lettura per Piante della Bibbia.
 * Version: 0.1.3
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) exit;
final class PDB_Diagnostics {
    const VERSION='0.1.3';
    const HOST='piantedellabibbia.altervista.org';
    const THEME='pdb-erbario-biblico-1-1-2';
    const PATHS=['front-page.php','header.php','footer.php','page-templates/hub.php','page-percorsi-tematici.php','assets/home-atlas.css','assets/hub-editorial.css','assets/editorial-shell.css','assets/hub-tables.js','style.css'];
    const HUBS=[778,8770,8771,8772,8773,8774,8775,8776,8767,131,2035];
    const MAX_BODY=1048576;
    static function error($code){return new WP_Error('pdbdiag_'.$code,$code);}
    static function permission($a=null){return is_user_logged_in() && current_user_can('manage_options') && (!is_multisite() || is_super_admin());}
    static function guard(){return self::permission()?null:self::error('forbidden');}
    static function health($a=[]){if($e=self::guard())return $e;return ['version'=>self::VERSION,'theme'=>get_stylesheet(),'template'=>get_template(),'dom'=>class_exists('DOMDocument'),'dns'=>function_exists('dns_get_record'),'read_only_abilities'=>9,'http_origin_verified'=>false,'http_scope'=>'server HTTP response; not independent browser'];}
    static function root(){
        if(get_stylesheet()!==self::THEME || get_template()!==self::THEME)return self::error('theme_not_allowed');
        $raw=get_stylesheet_directory();$root=realpath($raw);$parent=realpath(get_theme_root(self::THEME));
        if(!$root||!$parent||is_link($raw)||$root!==$parent.DIRECTORY_SEPARATOR.self::THEME||!is_dir($root))return self::error('theme_root_invalid');
        return $root;
    }
    static function tree($root){
        $files=[];$total=0;
        try{$it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::SELF_FIRST);
            foreach($it as $f){if($f->isLink())return self::error('symlink');if($f->isDir())continue;if(!$f->isFile())return self::error('not_regular');
                $path=$f->getPathname();$real=realpath($path);if(!$real||strpos($real,$root.DIRECTORY_SEPARATOR)!==0)return self::error('outside_root');
                $size=$f->getSize();$total+=$size;if(count($files)>=800||$total>67108864)return self::error('tree_limit');
                $hash=hash_file('sha256',$path);if(!$hash)return self::error('hash_failed');$files[substr($path,strlen($root)+1)]=['bytes'=>$size,'sha256'=>$hash];
            }
        }catch(Throwable $e){return self::error('tree_failed');}
        ksort($files,SORT_STRING);return ['files'=>$files,'bytes'=>$total,'tree_sha256'=>hash('sha256',wp_json_encode($files))];
    }
    static function theme_inventory($a=[]){if($e=self::guard())return $e;$root=self::root();if(is_wp_error($root))return $root;$t=self::tree($root);if(is_wp_error($t))return $t;return array_merge(['theme'=>self::THEME,'version'=>wp_get_theme()->get('Version'),'allowed_paths'=>self::PATHS],$t);}
    static function theme_read($a=[]){
        if($e=self::guard())return $e;$p=$a['path']??null;if(!is_string($p)||!in_array($p,self::PATHS,true))return self::error('path_not_allowed');
        $root=self::root();if(is_wp_error($root))return $root;$t=self::tree($root);if(is_wp_error($t))return $t;
        if(!isset($t['files'][$p]))return ['path'=>$p,'exists'=>false];if($t['files'][$p]['bytes']>65536)return self::error('file_limit');
        $full=$root.'/'.$p;$real=realpath($full);if($real!==$full||is_link($full))return self::error('path_changed');
        $data=file_get_contents($full,false,null,0,65537);if(!is_string($data)||strlen($data)>65536||!hash_equals($t['files'][$p]['sha256'],hash('sha256',$data)))return self::error('file_changed');
        return ['path'=>$p,'exists'=>true,'sha256'=>hash('sha256',$data),'base64'=>base64_encode($data)];
    }
    static function public_post($p){return $p && $p->post_status==='publish' && $p->post_password==='';}
    static function page_data($id){$p=get_post($id);if(!self::public_post($p)||$p->post_type!=='page')return ['id'=>$id,'public_candidate'=>false];return ['id'=>$id,'public_candidate'=>true,'slug'=>$p->post_name,'url'=>get_permalink($id),'canonical_saved'=>(string)get_post_meta($id,'_yoast_wpseo_canonical',true)];}
    static function navigation($a=[]){
        if($e=self::guard())return $e;$menus=[];$count=0;
        foreach(get_nav_menu_locations() as $location=>$id){if(!$id)continue;$items=[];foreach((array)wp_get_nav_menu_items($id) as $item){if(++$count>300)return self::error('menu_limit');
            $target=$item->type==='post_type'?get_post((int)$item->object_id):null;$visible=$item->type!=='post_type'||self::public_post($target);
            $items[]=['id'=>(int)$item->ID,'parent'=>(int)$item->menu_item_parent,'position'=>(int)$item->menu_order,'type'=>$item->type,'object_id'=>(int)$item->object_id,'title'=>$visible?$item->title:null,'url'=>$visible?$item->url:null,'object_url'=>$target&&$visible?get_permalink($target):null,'public_candidate'=>$visible];
        }$menus[]=['location'=>$location,'menu_id'=>(int)$id,'items'=>$items];}
        return ['home'=>home_url('/'),'show_on_front'=>get_option('show_on_front'),'page_on_front'=>(int)get_option('page_on_front'),'permalink_structure'=>get_option('permalink_structure'),'menus'=>$menus,'pages'=>array_map([self::class,'page_data'],self::HUBS),'http_verified'=>false];
    }
    static function hub_audit($a=[]){
        if($e=self::guard())return $e;$rows=[];$manifest=function_exists('pdbhub_manifest')?pdbhub_manifest():[];$hubs=$manifest['hubs']??[];if(!is_array($hubs)||count($hubs)>32)return self::error('manifest_limit');
        foreach($hubs as $h){$id=(int)($h['id']??0);if(!in_array($id,self::HUBS,true))continue;$p=self::page_data($id);$members=$h['members']??[];if(!is_array($members)||count($members)>200)return self::error('member_limit');$ok=0;
            foreach($members as $m){if(function_exists('pdbhub_resolve_member')&&pdbhub_resolve_member($m))$ok++;}
            $rows[]=['id'=>$id,'slug_match'=>($p['slug']??null)===($h['slug']??null),'public_candidate'=>$p['public_candidate'],'url'=>$p['url']??null,'members'=>count($members),'resolved_members'=>$ok];
        }
        return ['shortcodes'=>['pdb_hub_index'=>shortcode_exists('pdb_hub_index'),'pdb_hub_related'=>shortcode_exists('pdb_hub_related'),'pdb_atlante'=>shortcode_exists('pdb_atlante')],'manifest_sha256'=>hash('sha256',wp_json_encode($manifest)),'manifest_hash_scope'=>'runtime decoded JSON, not file bytes','template_candidate'=>(bool)locate_template('page-templates/hub.php',false,false),'hubs'=>$rows,'http_verified'=>false];
    }
    static function url($url){
        if(!is_string($url)||strlen($url)>2048||preg_match('/[\\x00-\\x20\\x7f\\\\]/',$url))return false;
        $u=parse_url($url);if(!$u||($u['scheme']??'')!=='https'||($u['host']??'')!==self::HOST||isset($u['port'])||isset($u['user'])||isset($u['pass'])||isset($u['fragment']))return false;
        $path=$u['path']??'/';if(preg_match('/%(?![0-9a-f]{2})|%(?:2f|5c|25|00)/i',$path))return false;$decoded=rawurldecode($path);
        if(preg_match('/[\\x00-\\x20\\x7f\\\\?#]/',$decoded)||preg_match('~(?:^|/)\\.{1,2}(?:/|$)~',$decoded))return false;
        if(!preg_match('~^/(?:[\\p{L}\\p{M}\\p{N}_-]+(?:/[\\p{L}\\p{M}\\p{N}_-]+)*/?|[a-z0-9_-]*sitemap[a-z0-9_-]*\\.xml|sitemap_index\\.xml)?$~u',$decoded))return false;
        if(preg_match('~^/(?:wp-(?:admin|json|content|includes|login|cron|signup|activate)|xmlrpc|admin|feed|author)(?:/|$)~i',$decoded))return false;
        $segments=explode('/',trim($decoded,'/'));$first=$segments[0];$page_slugs=['atlante','percorsi-tematici','identificazioni-botaniche-controverse-bibbia','sette-piante-terra-promessa-bibbia','quattro-specie-sukkot-piante-festa-capanne','cereali-legumi-bibbia','spezie-aromi-resine-bibbia','alberi-da-frutto-bibbia','nomi-lingue-antiche-piante-bibbia','medicina-storica-piante-bibbia','fonti-e-metodologia-dellatlante-delle-piante-della-bibbia'];
        if($first!==''&&!preg_match('/^[a-z0-9_-]*sitemap[a-z0-9_-]*\\.xml$/D',$first)&&!in_array($first,['piante','citazioni','nomi-biblici','usi-medicinali','fonti-bibliografiche','famiglia','famiglie'],true)&&!(count($segments)===1&&in_array($first,$page_slugs,true)))return false;
        if(count($segments)>3)return false;
        if(isset($u['query'])){if(strlen($u['query'])>512)return false;$seen=[];foreach(explode('&',$u['query']) as $kv){$parts=explode('=',$kv,2);if(count($parts)!==2)return false;[$k,$v]=$parts;if(isset($seen[$k])||!in_array($k,['atlas_area','atlas_q','atlas_page','paged','page_id','p'],true))return false;$seen[$k]=true;
                $v=urldecode($v);if($k==='atlas_area'){if(!in_array($v,['all','pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source'],true))return false;}
                elseif($k==='atlas_q'){if(!preg_match('/^[\\p{L}\\p{M}\\p{N} .,:;_\\-]+$/u',$v)||strlen($v)>160)return false;}
                elseif(!preg_match('/^[1-9][0-9]{0,8}$/D',$v))return false;
            }}
        return $url;
    }
    static function redirect($base,$location){
        if(!is_string($location)||$location===''||strlen($location)>2048)return false;
        if(strpos($location,'https://')===0)return self::url($location);
        if(strpos($location,'//')===0)return false;
        if($location[0]==='/')return self::url('https://'.self::HOST.$location);
        if($location[0]==='?')return self::url('https://'.self::HOST.(parse_url($base,PHP_URL_PATH)?:'/').$location);
        if(preg_match('~^[a-zA-Z][a-zA-Z0-9+.-]*:~',$location))return false;
        $p=parse_url($base,PHP_URL_PATH)?:'/';return self::url('https://'.self::HOST.substr($p,0,strrpos($p,'/')+1).$location);
    }
    static function public_ip($ip){
        if(!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))return false;
        if(defined('FILTER_FLAG_GLOBAL_RANGE')&&!filter_var($ip,FILTER_VALIDATE_IP,constant('FILTER_FLAG_GLOBAL_RANGE')))return false;
        $b=inet_pton($ip);if(strlen($b)===16){$h=bin2hex($b);return (ord($b[0])&224)===32&&!preg_match('/^(?:20010|2002|20010db8|3fff)/',$h);}
        $x=array_values(unpack('C*',$b));return !($x[0]===0||$x[0]>=224||($x[0]===100&&$x[1]>=64&&$x[1]<=127)||($x[0]===192&&in_array($x[1],[0,88],true))||($x[0]===198&&in_array($x[1],[18,19,51],true))||($x[0]===203&&$x[1]===0&&$x[2]===113));
    }
    static function dns_ok(){if(!function_exists('dns_get_record'))return false;$rows=@dns_get_record(self::HOST,DNS_A|DNS_AAAA);if(!is_array($rows))return false;$n=0;foreach($rows as $r){$ip=$r['ip']??$r['ipv6']??null;if($ip!==null){$n++;if(!self::public_ip($ip))return false;}}return $n>0;}
    static function fetch($url,$transport=null){
        $chain=[];$seen=[];$url=self::url($url);if(!$url)return ['verified'=>false,'error'=>'url_not_allowed','chain'=>[]];
        for($i=0;$i<=5;$i++){
            if(isset($seen[$url]))return ['verified'=>false,'error'=>'redirect_loop','chain'=>$chain];$seen[$url]=true;
            if($transport===null&&(!self::dns_ok()||!wp_http_validate_url($url)))return ['verified'=>false,'error'=>'dns_or_wp_validation','chain'=>$chain];
            $args=['timeout'=>4,'redirection'=>0,'sslverify'=>true,'reject_unsafe_urls'=>true,'limit_response_size'=>self::MAX_BODY+1,'cookies'=>[],'headers'=>['Accept'=>'text/html, application/xml, text/xml;q=0.9'],'user-agent'=>'PDB-Diagnostics/'.self::VERSION];
            $r=$transport===null?wp_safe_remote_get($url,$args):$transport($url,$args);
            if(is_wp_error($r))return ['verified'=>false,'error'=>'transport','transport_code'=>$r->get_error_code(),'transport_kind'=>stripos($r->get_error_message(),'CONNECT tunnel')!==false?'proxy_connect':(stripos($r->get_error_message(),'timed out')!==false?'timeout':'other'),'chain'=>$chain];
            $code=(int)wp_remote_retrieve_response_code($r);$loc=wp_remote_retrieve_header($r,'location');$chain[]=['url'=>$url,'status'=>$code,'location'=>is_string($loc)&&$loc!==''?(self::redirect($url,$loc)?$loc:'[destinazione non consentita]'):null];
            if(in_array($code,[301,302,303,307,308],true)){if($i===5)return ['verified'=>false,'error'=>'redirect_limit','chain'=>$chain];$next=self::redirect($url,$loc);if(!$next)return ['verified'=>false,'error'=>'redirect_rejected','chain'=>$chain];$url=$next;continue;}
            $body=wp_remote_retrieve_body($r);$truncated=strlen($body)>self::MAX_BODY;return ['verified'=>$code>=100&&$code<=599,'final_url'=>$url,'status'=>$code,'chain'=>$chain,'truncated'=>$truncated,'content_type'=>(string)wp_remote_retrieve_header($r,'content-type'),'body_sha256'=>$truncated?null:hash('sha256',$body),'body'=>$truncated?'':$body];
        }return ['verified'=>false,'error'=>'redirect_limit','chain'=>$chain];
    }
    static function document($body,$xml){
        if(!class_exists('DOMDocument')||$body===''||strpos($body,"\0")!==false||!preg_match('//u',$body)||($xml&&preg_match('/<!\\s*(?:DOCTYPE|ENTITY)/i',$body)))return false;
        if($xml&&preg_match('/<\\?xml[^>]*encoding\\s*=\\s*["\']([^"\']+)["\']/i',$body,$m)&&strtolower($m[1])!=='utf-8')return false;
        $prev=libxml_use_internal_errors(true);try{$dom=new DOMDocument('1.0','UTF-8');
            // Input bytes already passed strict UTF-8 validation. Supply encoding before HTML parsing.
            $ok=$xml?$dom->loadXML($body,LIBXML_NONET):$dom->loadHTML('<?xml encoding="UTF-8">'.$body,LIBXML_NONET);
            if(!$ok)return false;
            if(!$xml){foreach(iterator_to_array($dom->childNodes) as $node){if($node->nodeType===XML_PI_NODE&&$node->nodeName==='xml'){$dom->removeChild($node);break;}}$dom->encoding='UTF-8';}
            return $dom;}catch(Throwable $e){return false;}finally{libxml_clear_errors();libxml_use_internal_errors($prev);}
    }
    static function clip($s,$limit){$s=(string)$s;if(!preg_match('//u',$s))return '';if(strlen($s)<=$limit)return $s;$s=substr($s,0,$limit);while($s!==''&&!preg_match('//u',$s))$s=substr($s,0,-1);return $s;}
    static function window($a){$o=$a['offset']??0;$l=$a['limit']??50;if(!is_int($o)||!is_int($l)||$o<0||$o>100000||$l<1||$l>100)return self::error('window_invalid');return [$o,$l];}
    static function html($body,$offset=0,$limit=50,$anchor=null){
        $dom=self::document($body,false);if(!$dom)return ['parsed'=>false];$xp=new DOMXPath($dom);$links=[];$n=0;
        foreach($xp->query('//a[@href]') as $a){$href=$a->getAttribute('href');if($n++<$offset||count($links)>=$limit)continue;$links[]=['href'=>strlen($href)<=2048?$href:null,'href_oversize'=>strlen($href)>2048,'text'=>self::clip(trim($a->textContent),200)];}
        $canon=[];$cn=0;foreach($xp->query('//head/link[@rel]') as $el){if(in_array('canonical',preg_split('/\\s+/',strtolower($el->getAttribute('rel'))),true)){$cn++;if(count($canon)<20)$canon[]=self::clip($el->getAttribute('href'),2048);}}
        $robots=[];$rn=0;foreach($xp->query('//head/meta[@name]') as $el){if(in_array(strtolower($el->getAttribute('name')),['robots','googlebot'],true)){$rn++;if(count($robots)<20)$robots[]=self::clip($el->getAttribute('content'),500);}}
        $title=trim($dom->getElementsByTagName('title')->item(0)->textContent??'');$h1=[];foreach($dom->getElementsByTagName('h1') as $el){if(count($h1)<10)$h1[]=self::clip(trim($el->textContent),300);}
        $anchor_found=null;if($anchor!==null){$anchor_found=false;foreach($xp->query('//*[@id] | //a[@name]') as $el){if($el->getAttribute('id')===$anchor||($el->tagName==='a'&&$el->getAttribute('name')===$anchor)){$anchor_found=true;break;}}}
        return ['parsed'=>true,'canonical'=>$canon,'canonical_total'=>$cn,'robots'=>$robots,'robots_total'=>$rn,'title'=>self::clip($title,300),'h1_count'=>$dom->getElementsByTagName('h1')->length,'h1'=>$h1,'soft_404_candidate'=>(bool)preg_match('/(?:404|pagina non trovata|page not found)/iu',$title.' '.implode(' ',$h1)),'links_total'=>$n,'offset'=>$offset,'next_offset'=>$offset+count($links)<$n?$offset+count($links):null,'links'=>$links,'anchor'=>$anchor,'anchor_present'=>$anchor_found];
    }
    static function http_audit($a=[]){
        if($e=self::guard())return $e;$w=self::window($a);if(is_wp_error($w))return $w;$anchor=$a['anchor']??null;if($anchor!==null&&(!is_string($anchor)||$anchor===''||strlen($anchor)>256||!preg_match('//u',$anchor)))return self::error('anchor_invalid');
        $r=self::fetch($a['url']??null);$body=$r['body']??'';unset($r['body']);$r['html']=stripos($r['content_type']??'','text/html')!==false?self::html($body,$w[0],$w[1],$anchor):['parsed'=>false];$r['browser_verified']=false;return $r;
    }
    static function sitemap_xml($body,$offset=0,$limit=50){
        $dom=self::document($body,true);
        if(!$dom||!$dom->documentElement)return ['xml_parsed'=>false,'sitemap_structure_valid'=>false,'sitemap_error'=>'xml_parse_failed'];
        $root=$dom->documentElement;$type=$root->localName;$ns='http://www.sitemaps.org/schemas/sitemap/0.9';
        $invalid=function($reason)use($type){return ['xml_parsed'=>true,'sitemap_structure_valid'=>false,'sitemap_error'=>$reason,'type'=>$type,'entries'=>[]];};
        if(!in_array($type,['sitemapindex','urlset'],true))return $invalid('root_invalid');
        if($root->namespaceURI!==$ns)return $invalid('namespace_invalid');
        $item=$type==='sitemapindex'?'sitemap':'url';$locations=[];
        foreach($root->childNodes as $child){
            if($child->nodeType===XML_TEXT_NODE&&trim($child->textContent)!=='')return $invalid('root_text_invalid');
            if($child->nodeType!==XML_ELEMENT_NODE)continue;
            if($child->namespaceURI!==$ns||$child->localName!==$item)return $invalid('item_invalid');
            $locs=[];
            foreach($child->childNodes as $field){
                if($field->nodeType===XML_TEXT_NODE&&trim($field->textContent)!=='')return $invalid('item_text_invalid');
                if($field->nodeType!==XML_ELEMENT_NODE||$field->localName!=='loc')continue;
                if($field->namespaceURI!==$ns)return $invalid('loc_namespace_invalid');
                foreach($field->childNodes as $part)if($part->nodeType===XML_ELEMENT_NODE)return $invalid('loc_markup_invalid');
                $locs[]=trim($field->textContent);
            }
            if(count($locs)!==1||$locs[0]==='')return $invalid('loc_count_or_empty');
            $loc=$locs[0];$u=parse_url($loc);
            if(strlen($loc)>2048||preg_match('/[\\x00-\\x20\\x7f]/',$loc)||!is_array($u)||!in_array($u['scheme']??'',['http','https'],true)||empty($u['host'])||isset($u['user'])||isset($u['pass']))return $invalid('loc_url_invalid');
            $locations[]=$loc;
            if(count($locations)>50000)return $invalid('entry_limit');
        }
        if(!$locations)return $invalid('empty_sitemap');
        $rows=[];foreach(array_slice($locations,$offset,$limit) as $loc)$rows[]=['loc'=>$loc,'allowed'=>self::url($loc)!==false];
        $total=count($locations);
        return ['xml_parsed'=>true,'sitemap_structure_valid'=>true,'sitemap_validation_scope'=>'root namespace, item and single nonempty absolute loc; not full XSD validation','type'=>$type,'total'=>$total,'offset'=>$offset,'next_offset'=>$offset+count($rows)<$total?$offset+count($rows):null,'entries'=>$rows];
    }
    static function sitemap_audit($a=[]){
        if($e=self::guard())return $e;$w=self::window($a);if(is_wp_error($w))return $w;$url=$a['url']??('https://'.self::HOST.'/sitemap_index.xml');if(!self::url($url)||!preg_match('~^/[a-z0-9_-]*sitemap[a-z0-9_-]*\\.xml$~i',parse_url($url,PHP_URL_PATH)??'')||parse_url($url,PHP_URL_QUERY)!==null)return self::error('sitemap_url_not_allowed');
        $r=self::fetch($url);$body=$r['body']??'';unset($r['body']);$xml=($r['status']??0)===200&&preg_match('~^/[a-z0-9_-]*sitemap[a-z0-9_-]*\\.xml$~i',parse_url($r['final_url']??'',PHP_URL_PATH)??'')?self::sitemap_xml($body,$w[0],$w[1]):['xml_parsed'=>false,'sitemap_structure_valid'=>false,'sitemap_error'=>'http_or_final_url_invalid'];return array_merge($r,$xml);
    }

    const SEO_PAGE_BYTES=524288;
    const SEO_TYPES=['pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source'];
    const SEO_KEYS=['_yoast_wpseo_title','_yoast_wpseo_metadesc','_yoast_wpseo_focuskw','_yoast_wpseo_canonical','_yoast_wpseo_meta-robots-noindex','_yoast_wpseo_meta-robots-nofollow','_yoast_wpseo_meta-robots-adv'];
    static function seo_query($sql){
        global $wpdb;
        $old=$wpdb->suppress_errors(true);
        try{$rows=$wpdb->get_results($sql,ARRAY_A);return $wpdb->last_error===''&&is_array($rows)?$rows:self::error('seo_query_failed');}
        finally{$wpdb->suppress_errors($old);}
    }
    static function seo_url_key($url){
        if(!is_string($url)||!self::url($url)||parse_url($url,PHP_URL_QUERY)!==null)return null;
        return rtrim(rawurldecode($url),'/');
    }
    static function seo_title_key($title){
        if(!is_string($title)||trim($title)===''||strpos($title,'%%')!==false)return null;
        $s=trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags($title),ENT_QUOTES|ENT_HTML5,'UTF-8')));
        if($s==='')return null;
        return hash('sha256',function_exists('mb_strtolower')?mb_strtolower($s,'UTF-8'):strtolower($s));
    }
    static function seo_inventory($a=[]){
        if($e=self::guard())return $e;
        if(!is_array($a)||array_diff(array_keys($a),['kind','after_id','limit','upper_id']))return self::error('seo_input_invalid');
        $kind=$a['kind']??null;$after=$a['after_id']??0;$limit=$a['limit']??100;$upper=$a['upper_id']??null;
        if(!in_array($kind,self::SEO_TYPES,true)||!is_int($after)||$after<0||!is_int($limit)||$limit<1||$limit>200||($upper!==null&&(!is_int($upper)||$upper<$after)))return self::error('seo_input_invalid');
        global $wpdb;
        $table=$wpdb->prefix.'yoast_indexable';
        foreach([$wpdb->posts,$wpdb->postmeta,$table] as $t)if(!preg_match('/^[A-Za-z0-9_]+$/D',$t))return self::error('seo_table_invalid');
        if($upper===null){
            $max=self::seo_query($wpdb->prepare("SELECT MAX(ID) AS max_id FROM $wpdb->posts WHERE post_type=%s AND post_status='publish' AND post_password=''",$kind));
            if(is_wp_error($max))return $max;
            $upper=max($after,(int)($max[0]['max_id']??0));
        }
        $posts=self::seo_query($wpdb->prepare("SELECT ID, LEFT(post_title,4097) AS post_title, post_name, post_modified_gmt FROM $wpdb->posts WHERE post_type=%s AND post_status='publish' AND post_password='' AND ID>%d AND ID<=%d ORDER BY ID ASC LIMIT %d",$kind,$after,$upper,$limit+1));
        if(is_wp_error($posts))return $posts;
        $more=count($posts)>$limit;if($more)array_pop($posts);
        $ids=array_map('intval',array_column($posts,'ID'));
        $result=['kind'=>$kind,'after_id'=>$after,'upper_id'=>$upper,'limit'=>$limit,'next_after_id'=>$ids?end($ids):$after,'complete'=>!$more,'rows'=>[],'public_http_verified'=>false,'scope'=>'Published password-free records; raw Yoast postmeta and existing indexable rows only. No rendering, HTTP, indexing or repairs. Upper ID bounds inserts, not concurrent updates.'];
        if(!$ids)return $result;
        $ph=implode(',',array_fill(0,count($ids),'%d'));
        $kp=implode(',',array_fill(0,count(self::SEO_KEYS),'%s'));
        $meta=self::seo_query($wpdb->prepare("SELECT post_id,meta_key,LEFT(meta_value,4097) AS value,OCTET_LENGTH(meta_value) AS bytes FROM $wpdb->postmeta WHERE post_id IN ($ph) AND meta_key IN ($kp) ORDER BY post_id,meta_key,meta_id LIMIT 3001",array_merge($ids,self::SEO_KEYS)));
        if(is_wp_error($meta))return $meta;if(count($meta)>3000)return self::error('seo_meta_limit');
        $map=[];foreach($meta as $m)$map[(int)$m['post_id']][$m['meta_key']][]=$m;
        $index=[];$state='unavailable';
        $exists=self::seo_query($wpdb->prepare('SHOW TABLES LIKE %s',$wpdb->esc_like($table)));
        if(!is_wp_error($exists)&&$exists&&in_array($table,array_values($exists[0]),true)){
            $ix=self::seo_query($wpdb->prepare("SELECT object_id,object_sub_type,post_status,LEFT(title,4097) AS title,LEFT(description,4097) AS description,LEFT(canonical,4097) AS canonical,LEFT(permalink,4097) AS permalink,is_robots_noindex,is_robots_nofollow FROM $table WHERE object_type='post' AND object_id IN ($ph) ORDER BY object_id,id LIMIT 401",$ids));
            if(!is_wp_error($ix)&&count($ix)<=400){$state='read';foreach($ix as $i)$index[(int)$i['object_id']][]=$i;}
            else $state='query_failed_or_limit';
        }
        $result['indexable_state']=$state;
        $seen=[];$page_bytes=0;
        foreach($posts as $p){
            $id=(int)$p['ID'];$flags=[];$raw=[];$duplicates=[];$oversize=[];
            foreach(self::SEO_KEYS as $k){
                $vals=$map[$id][$k]??[];
                if(count($vals)>1)$duplicates[$k]=count($vals);
                foreach($vals as $v)if((int)$v['bytes']>4096)$oversize[]=$k;
                $raw[$k]=count($vals)===1&&(int)$vals[0]['bytes']<=4096?(string)$vals[0]['value']:null;
            }
            if($duplicates)$flags[]='duplicate_saved_meta';if($oversize)$flags[]='oversize_saved_meta';
            $fingerprint=null;
            if(!$duplicates&&!$oversize){$encoded=wp_json_encode($raw);if(is_string($encoded))$fingerprint=hash('sha256',$encoded);}
            $ix=$index[$id]??[];$cached=count($ix)===1?$ix[0]:null;
            if($state==='read'&&!$ix)$flags[]='indexable_missing';
            if(count($ix)>1)$flags[]='indexable_multiple';
            if($cached&&($cached['object_sub_type']!==$kind||$cached['post_status']!=='publish'))$flags[]='indexable_state_mismatch';
            if($cached)foreach(['title','description','canonical','permalink'] as $k)if(is_string($cached[$k])&&strlen($cached[$k])>4096){$cached[$k]=null;$flags[]='oversize_indexable_'.$k;}
            $post=get_post($id);
            if(!self::public_post($post)||$post->post_type!==$kind||$post->post_modified_gmt!==$p['post_modified_gmt']||$post->post_name!==$p['post_name']){$result['rows'][]=['id'=>$id,'flags'=>['record_changed_during_read'],'public_http_verified'=>false];continue;}
            $permalink=get_permalink($post);$pk=self::seo_url_key($permalink);
            if($pk===null)$flags[]='permalink_not_comparable';
            foreach(['saved'=>$raw['_yoast_wpseo_canonical'],'indexable'=>$cached['canonical']??null] as $origin=>$value){
                if(is_string($value)&&$value!==''){$ck=self::seo_url_key($value);if($ck===null||$pk===null)$flags[]=$origin.'_canonical_not_comparable';elseif($ck!==$pk)$flags[]=$origin.'_canonical_differs';}
            }
            if(!empty($cached['permalink'])&&self::seo_url_key($cached['permalink'])!==$pk)$flags[]='indexable_permalink_differs';
            $title=$raw['_yoast_wpseo_title'];$desc=$raw['_yoast_wpseo_metadesc'];
            $title_origin='saved';if($title===null||trim($title)===''){$title=$cached['title']??null;$title_origin='indexable';}
            $desc_origin='saved';if($desc===null||trim($desc)===''){$desc=$cached['description']??null;$desc_origin='indexable';}
            if($title===null||trim($title)===''){$flags[]='title_unavailable';$title_origin='none';}
            elseif(strpos($title,'%%')!==false)$flags[]='title_template_unresolved';
            elseif(preg_match('/^[^|]+\|\s*(?:Bibliografia(?: biblica)?|Fonti(?: bibliografiche)?|Nomi biblici|Usi medicinali(?: storici)?|Piante nella Bibbia)\s*$/iu',$title))$flags[]='generic_title_candidate';
            if($desc===null||trim($desc)===''){$flags[]='description_unavailable';$desc_origin='none';}
            elseif(strpos($desc,'%%')!==false)$flags[]='description_template_unresolved';
            elseif(preg_match('/(?:…|\.\.\.)\s*$/u',$desc))$flags[]='description_truncation_candidate';
            if($raw['_yoast_wpseo_meta-robots-noindex']==='1'||(string)($cached['is_robots_noindex']??'')==='1')$flags[]='noindex_candidate';
            $key=self::seo_title_key($title);
            $row=['id'=>$id,'post_title'=>self::clip($p['post_title'],4096),'post_modified_gmt'=>$p['post_modified_gmt'],'permalink'=>$permalink,'saved'=>$raw,'saved_sha256'=>$fingerprint,'fingerprint_scope'=>'raw allowlisted postmeta incl null; not atlas-seo-update fingerprint','duplicate_meta_counts'=>$duplicates,'indexable'=>$cached,'title_candidate'=>$title,'title_origin'=>$title_origin,'description_candidate'=>$desc,'description_origin'=>$desc_origin,'title_key'=>$key,'flags'=>array_values(array_unique($flags)),'public_http_verified'=>false];
            $bytes=wp_json_encode($row);if(!is_string($bytes))return self::error('seo_encoding_failed');
            if($page_bytes+strlen($bytes)>self::SEO_PAGE_BYTES){$result['complete']=false;$result['next_after_id']=(int)end($result['rows'])['id'];$result['byte_limit_reached']=true;break;}
            $page_bytes+=strlen($bytes);$result['rows'][]=$row;if($key!==null)$seen[$key][]=$id;
        }
        $result['duplicate_title_groups_page']=array_values(array_filter($seen,function($v){return count($v)>1;}));
        $result['page_sha256']=hash('sha256',wp_json_encode($result['rows']));
        return $result;
    }


    const LINK_TYPES=['pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source','page','post'];
    static function link_inventory($a=[]){
        if($e=self::guard())return $e;
        if(!class_exists('WP_HTML_Tag_Processor'))return self::error('link_parser_missing');
        if(!is_array($a)||array_diff(array_keys($a),['type','after_id','limit','max_id']))return self::error('link_input_invalid');
        $type=$a['type']??null;$after=$a['after_id']??0;$limit=$a['limit']??10;$ceiling=$a['max_id']??null;
        if(!in_array($type,self::LINK_TYPES,true)||!is_int($after)||$after<0||!is_int($limit)||$limit<1||$limit>20||($ceiling!==null&&(!is_int($ceiling)||$ceiling<$after)))return self::error('link_input_invalid');
        global $wpdb;
        if(!preg_match('/^[A-Za-z0-9_]+$/D',$wpdb->posts))return self::error('link_table_invalid');
        $where="post_type=%s AND post_status='publish' AND post_password=''";
        if($ceiling===null){
            $max=self::seo_query($wpdb->prepare("SELECT COALESCE(MAX(ID),0) AS max_id FROM $wpdb->posts WHERE $where",$type));
            if(is_wp_error($max))return $max;
            $ceiling=max($after,(int)($max[0]['max_id']??0));
        }
        $ids=self::seo_query($wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE $where AND ID>%d AND ID<=%d ORDER BY ID ASC LIMIT %d",$type,$after,$ceiling,$limit+1));
        if(is_wp_error($ids))return $ids;
        $out=['type'=>$type,'after_id'=>$after,'max_id'=>$ceiling,'rows'=>[],'next_after_id'=>$after,'complete'=>false,'blocked'=>null,'scope'=>'Stored post_content A/AREA href; no renderer, shortcode execution or HTTP'];
        foreach(array_slice($ids,0,$limit) as $entry){
            $id=(int)$entry['ID'];
            $p=self::seo_query($wpdb->prepare("SELECT ID,post_modified_gmt,post_name,OCTET_LENGTH(post_content) AS body_bytes,CASE WHEN OCTET_LENGTH(post_content)<=2097152 THEN post_content ELSE NULL END AS body FROM $wpdb->posts WHERE ID=%d AND $where",$id,$type));
            if(is_wp_error($p))return $p;
            if(count($p)!==1){$out['blocked']=['id'=>$id,'reason'=>'record_changed'];break;}
            $p=$p[0];
            if($p['body']===null){$out['blocked']=['id'=>$id,'reason'=>'body_over_2MiB'];break;}
            $body=(string)$p['body'];
            $parser=new WP_HTML_Tag_Processor($body);$links=[];$count=0;
            while($parser->next_tag()){
                $tag=$parser->get_tag();
                if($tag!=='A'&&$tag!=='AREA')continue;
                $href=$parser->get_attribute('href');
                if($href===null)continue;
                if(++$count>2000)break;
                if(!is_string($href))$links[]=['tag'=>$tag,'href'=>null,'issue'=>'non_string'];
                elseif(strlen($href)>2048)$links[]=['tag'=>$tag,'href'=>null,'issue'=>'oversize','bytes'=>strlen($href),'sha256'=>hash('sha256',$href)];
                else $links[]=['tag'=>$tag,'href'=>$href];
            }
            if($count>2000||(method_exists($parser,'paused_at_incomplete_token')&&$parser->paused_at_incomplete_token())){
                $out['blocked']=['id'=>$id,'reason'=>$count>2000?'too_many_links':'incomplete_html_token'];break;
            }
            $post=get_post($id);
            if(!self::public_post($post)||$post->post_type!==$type||$post->post_modified_gmt!==$p['post_modified_gmt']||$post->post_name!==$p['post_name']||hash('sha256',(string)$post->post_content)!==hash('sha256',$body)){
                $out['blocked']=['id'=>$id,'reason'=>'record_changed'];break;
            }
            $row=['id'=>$id,'modified_gmt'=>$p['post_modified_gmt'],'url'=>get_permalink($post),'body_sha256'=>hash('sha256',$body),'body_bytes'=>(int)$p['body_bytes'],'hrefs'=>$links];
            $trial=$out;$trial['rows'][]=$row;$trial['next_after_id']=$id;
            $json=wp_json_encode($trial,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
            if(!is_string($json)||strlen($json)>47000){
                if(!$out['rows'])$out['blocked']=['id'=>$id,'reason'=>'response_budget'];
                break;
            }
            $out=$trial;
        }
        $out['complete']=!$out['blocked']&&count($out['rows'])===count($ids);
        return $out;
    }

    static function register(){if(!function_exists('wp_register_ability'))return;$url=['type'=>'string','maxLength'=>2048];$window=['offset'=>['type'=>'integer','minimum'=>0,'maximum'=>100000],'limit'=>['type'=>'integer','minimum'=>1,'maximum'=>100]];$defs=['link-inventory'=>['link_inventory',['type'=>['type'=>'string','enum'=>self::LINK_TYPES],'after_id'=>['type'=>'integer','minimum'=>0],'max_id'=>['type'=>'integer','minimum'=>0],'limit'=>['type'=>'integer','minimum'=>1,'maximum'=>20]],['type']],'seo-inventory'=>['seo_inventory',['kind'=>['type'=>'string','enum'=>self::SEO_TYPES],'after_id'=>['type'=>'integer','minimum'=>0],'upper_id'=>['type'=>'integer','minimum'=>0],'limit'=>['type'=>'integer','minimum'=>1,'maximum'=>200]],['kind']],'health'=>['health',[],[]],'theme-inventory'=>['theme_inventory',[],[]],'theme-read'=>['theme_read',['path'=>['type'=>'string','enum'=>self::PATHS]],['path']],'navigation'=>['navigation',[],[]],'hub-audit'=>['hub_audit',[],[]],'http-audit'=>['http_audit',array_merge(['url'=>$url,'anchor'=>['type'=>'string','maxLength'=>256]],$window),['url']],'sitemap-audit'=>['sitemap_audit',array_merge(['url'=>$url],$window),[]]];
        foreach($defs as $name=>$d)wp_register_ability('pdbdiag/'.$name,['label'=>'PDB Diagnostics '.$name,'description'=>'Diagnostica amministrativa in sola lettura; nessuna modifica WordPress.','category'=>'site','input_schema'=>['type'=>'object','properties'=>$d[1],'required'=>$d[2],'additionalProperties'=>false],'output_schema'=>['type'=>'object','additionalProperties'=>true],'permission_callback'=>[self::class,'permission'],'execute_callback'=>[self::class,$d[0]],'meta'=>['public'=>true,'show_in_rest'=>false,'mcp'=>['public'=>true],'annotations'=>['readonly'=>true,'destructive'=>false,'idempotent'=>true]]]);
    }
}
add_action('wp_abilities_api_init',[PDB_Diagnostics::class,'register']);
