<?php
// Isolated WordPress fixture: relevant callbacks transcribed from uploaded
// 0.2.15 includes/search-seo.php and frontend-layout.php. Not the full core.
$fixture_core=getenv('PDBSEO_CORE_VERSION');
if(!in_array($fixture_core,['0.2.15','0.2.16'],true))throw new RuntimeException('Unexpected fixture core version');
define('PDBA_VERSION',$fixture_core);
function pdba_content_types(){return array_fill_keys(['pdb_plant','pdb_quote','pdb_term','pdb_medicine','pdb_source'],[]);}
add_action('init',function(){foreach(array_keys(pdba_content_types()) as $type)register_post_type($type,['public'=>true,'show_in_rest'=>false]);},12);
function pdba_v2_title_parts($post) {
    $title=wp_strip_all_tags(get_the_title($post));
    $parts=preg_split('/\s+[—–-]\s+/u',$title,2);
    if (!is_array($parts) || count($parts)<2) {
        if ($post->post_type==='pdb_medicine') $parts=preg_split('/:\s+/u',$title,2);
        else $parts=array($title,'');
    }
    return array(trim($parts[0]),trim(isset($parts[1])?$parts[1]:''));
}
function pdba_seo_excerpt($post) {
    $candidate=trim((string)$post->post_excerpt);
    if ($candidate==='') {
        if ($post->post_type==='pdb_plant') $candidate=get_post_meta($post->ID,'pdb_biblical_overview',true);
        elseif ($post->post_type==='pdb_quote') $candidate=get_post_meta($post->ID,'pdb_public_summary',true);
        elseif ($post->post_type==='pdb_term') $candidate=get_post_meta($post->ID,'pdb_gloss',true);
        elseif ($post->post_type==='pdb_medicine') $candidate=get_post_meta($post->ID,'pdb_evidence_summary',true);
        elseif ($post->post_type==='pdb_source') $candidate=get_post_meta($post->ID,'pdb_title_full',true);
    }
    if ($candidate==='') $candidate=wp_strip_all_tags((string)$post->post_content);
    $candidate=html_entity_decode(wp_strip_all_tags((string)$candidate),ENT_QUOTES|ENT_HTML5,'UTF-8');
    $candidate=preg_replace('/^ATL-\d{3,5}\s*[—–:-]\s*/u','',$candidate);
    $candidate=trim(preg_replace('/\s+/u',' ',$candidate));
    if (function_exists('mb_strlen') && mb_strlen($candidate,'UTF-8')>158) {
        $slice=mb_substr($candidate,0,157,'UTF-8');
        $candidate=preg_replace('/\s+\S*$/u','',$slice).'…';
    } elseif (strlen($candidate)>158) {
        $slice=substr($candidate,0,157);
        $candidate=preg_replace('/\s+\S*$/u','',$slice).'…';
    }
    return $candidate;
}
function pdba_seo_meta_fallback($description) {
    $raw=(string)$description;
    if (!is_singular(array_keys(pdba_content_types()))) return $description;
    if (trim($raw)!=='') return preg_replace('/^ATL-\d{3,5}\s*[—–:-]\s*/u','',$raw);
    $post=get_queried_object();
    return ($post instanceof WP_Post)?pdba_seo_excerpt($post):$description;
}
add_filter('wpseo_metadesc','pdba_seo_meta_fallback',35);
add_filter('wpseo_opengraph_desc','pdba_seo_meta_fallback',35);
function pdba_seo_title_fallback($title) {
    if (!is_singular(array_keys(pdba_content_types()))) return $title;
    $post=get_queried_object();
    if (!($post instanceof WP_Post)) return $title;
    if (trim((string)get_post_meta($post->ID,'_yoast_wpseo_title',true))!=='') return $title;
    $length=function_exists('mb_strlen')?mb_strlen((string)$title,'UTF-8'):strlen((string)$title);
    if ($length<=64) return $title;
    list($short,$unused)=pdba_v2_title_parts($post);
    if ($post->post_type==='pdb_plant') {
        $scientific=trim((string)get_post_meta($post->ID,'pdb_scientific_name',true));
        $option=$scientific?$short.' — '.$scientific.' | Botanica biblica':$short.' | Botanica biblica';
        $n=function_exists('mb_strlen')?mb_strlen($option,'UTF-8'):strlen($option);
        if ($n>64) $option=$scientific?$short.' — '.$scientific:$short.' | Piante della Bibbia';
    } elseif ($post->post_type==='pdb_quote') $option=$short.' | Piante nella Bibbia';
    elseif ($post->post_type==='pdb_term') $option=$short.' | Nomi biblici';
    elseif ($post->post_type==='pdb_medicine') $option=$short.' | Usi medicinali storici';
    else $option=$short.' | Bibliografia biblica';
    $n=function_exists('mb_strlen')?mb_strlen($option,'UTF-8'):strlen($option);
    return $n<=64?$option:$short;
}
add_filter('wpseo_title','pdba_seo_title_fallback',35);
