<?php
if ( ! defined('ABSPATH') ) { exit; }
function pdb_theme_setup() {
    load_theme_textdomain('erbario-biblico', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('custom-logo',array('height'=>92,'width'=>260,'flex-width'=>true,'flex-height'=>true));
    add_theme_support('html5',array('comment-list','comment-form','search-form','gallery','caption','style','script'));
    register_nav_menus(array('primary'=>'Menu principale','footer'=>'Menu a piè di pagina'));
    add_image_size('pdb-card',660,460,true);
}
add_action('after_setup_theme','pdb_theme_setup');
function pdb_theme_settings() {
    if (class_exists('PDB_Content')) {return PDB_Content::get_settings();}
    return array('hero_title'=>'Le piante della Bibbia','hero_description'=>'Un viaggio tra botanica e Sacra Scrittura.','hero_cta'=>'Esplora le piante','about_title'=>'Natura e Parola','about_text'=>'Un archivio delle piante menzionate nella Bibbia.','footer_text'=>'Un progetto di studio botanico e biblico.','accent'=>'#42634a','accent_gold'=>'#ae8650','contact_email'=>'');
}
function pdb_theme_assets() {
    wp_enqueue_style('erbario-biblico',get_theme_file_uri('/assets/site.css'),array(), '1.0.3');
    $opts=pdb_theme_settings();
    $a=sanitize_hex_color($opts['accent'] ?? '') ?: '#42634a';
    $g=sanitize_hex_color($opts['accent_gold'] ?? '') ?: '#ae8650';
    wp_add_inline_style('erbario-biblico', ':root{--forest:' . esc_html($a) . ';--gold:' . esc_html($g) . ';}' );
}
add_action('wp_enqueue_scripts','pdb_theme_assets');
function pdb_theme_template($template) {
    if (!is_singular(array('post','page','pdb_plant'))) {return $template;}
    $choice = get_post_meta(get_queried_object_id(),'pdb_template',true);
    $files = array('fullwidth'=>'page-templates/fullwidth.php','landing'=>'page-templates/landing.php','editorial'=>'page-templates/editorial.php');
    if(isset($files[$choice])) {
        $file=locate_template($files[$choice]);
        if($file){return $file;}
    }
    return $template;
}
add_filter('template_include','pdb_theme_template',30);
function pdb_theme_archive_url() {
    return post_type_exists('pdb_plant') ? get_post_type_archive_link('pdb_plant') : home_url('/');
}
function pdb_theme_breadcrumbs() {
    if(is_front_page()){return;}
    echo '<nav class="breadcrumbs container" aria-label="Percorso di navigazione"><a href="' . esc_url(home_url('/')) . '">Home</a><span aria-hidden="true">/</span>';
    if (is_singular('pdb_plant')) {
        echo '<a href="' . esc_url(pdb_theme_archive_url()) . '">Catalogo piante</a><span aria-hidden="true">/</span>';
    }
    if (is_singular()) { echo '<span aria-current="page">' . esc_html(get_the_title()) . '</span>'; }
    elseif (is_post_type_archive('pdb_plant')) {echo '<span aria-current="page">Catalogo piante</span>';}
    elseif (is_search()) {echo '<span aria-current="page">Risultati di ricerca</span>';}
    else {echo '<span aria-current="page">' . esc_html(wp_get_document_title()) . '</span>';}
    echo '</nav>';
}
function pdb_theme_card($post_id=0) {
    $post_id=$post_id ?: get_the_ID();
    $type=get_post_type($post_id);
    $sci=($type==='pdb_plant') ? get_post_meta($post_id,'pdb_scientific_name',true) : '';
    echo '<article class="item-card"><a class="card-image" href="' . esc_url(get_permalink($post_id)) . '" aria-label="' . esc_attr(get_the_title($post_id)) . '">';
    if(has_post_thumbnail($post_id)) {echo get_the_post_thumbnail($post_id,'pdb-card',array('loading'=>'lazy'));}
    else {echo '<span class="plant-placeholder" aria-hidden="true">❦</span>';}
    echo '</a><div class="card-body"><p class="eyebrow">' . (array('pdb_plant'=>'Scheda botanica','pdb_quote'=>'Passo biblico','pdb_term'=>'Nome biblico','pdb_source'=>'Fonte bibliografica')[$type] ?? 'Approfondimento') . '</p><h3><a href="' . esc_url(get_permalink($post_id)) . '">' . esc_html(get_the_title($post_id)) . '</a></h3>';
    if($sci){echo '<p class="latin">' . esc_html($sci) . '</p>';}
    $excerpt=get_the_excerpt($post_id);
    if($excerpt){echo '<p class="card-excerpt">' . esc_html(wp_trim_words(wp_strip_all_tags($excerpt),20)) . '</p>';}
    echo '<a class="text-link" href="' . esc_url(get_permalink($post_id)) . '">' . esc_html($type==='pdb_plant'?'Leggi la scheda':'Leggi l’approfondimento') . ' <span aria-hidden="true">→</span></a></div></article>';
}
add_action('pre_get_posts',function($q){
    if (is_admin() || !$q->is_main_query() || !$q->is_post_type_archive('pdb_plant')) {return;}
    if(isset($_GET['famiglia']) && is_string($_GET['famiglia']) && $_GET['famiglia'] !== '') {
        $q->set('tax_query',array(array('taxonomy'=>'pdb_family','field'=>'slug','terms'=>sanitize_title(wp_unslash($_GET['famiglia'])))));
    }
    if(isset($_GET['pdb_q']) && is_string($_GET['pdb_q'])) { $q->set('s',sanitize_text_field(wp_unslash($_GET['pdb_q']))); }
    $q->set('posts_per_page',12);
});

/**
 * SEO e accessibilita archivi Atlante, tema Erbario Biblico 1.0.3.
 * Non modifica i contenuti WordPress o il plugin pdb-atlante 0.2.4.
 */
function pdb_theme_atlas_types() {
    return array('pdb_plant', 'pdb_quote', 'pdb_term', 'pdb_medicine', 'pdb_source');
}

/**
 * Le viste del plugin includono un loro <main>. Evita due landmark main annidati.
 */
function pdb_theme_atlas_owns_main() {
    if (!function_exists('pdba_content_types')) return false;
    return is_singular(pdb_theme_atlas_types()) || is_post_type_archive(pdb_theme_atlas_types());
}

function pdb_theme_atlas_archive_type() {
    if (!is_post_type_archive(pdb_theme_atlas_types())) return '';
    $queried = get_queried_object();
    if ($queried instanceof WP_Post_Type) return $queried->name;
    $type = get_query_var('post_type', '');
    return is_string($type) ? sanitize_key($type) : '';
}

/**
 * Metadati statici dedicati agli archivi: impedisce descrizioni duplicate e
 * lascia a Yoast la gestione di canonical, robots, sitemap e JSON-LD.
 */
function pdb_theme_atlas_archive_seo() {
    return array(
        'pdb_plant' => array(
            'title' => 'Piante della Bibbia: catalogo botanico e biblico',
            'description' => 'Esplora le piante citate nella Bibbia: schede botaniche, nomi scientifici, versetti e fonti storiche documentate con Moldenke e Duke.',
            'intro' => 'Scopri le specie botaniche, i riferimenti biblici e le fonti storiche documentate nell’Atlante.'
        ),
        'pdb_quote' => array(
            'title' => 'Passi biblici: versetti, piante e interpretazioni',
            'description' => 'Consulta i passi della Bibbia che citano alberi, fiori, frutti e piante: testi commentati, identificazioni botaniche e fonti storiche.',
            'intro' => 'Leggi i versetti e confronta le identificazioni botaniche proposte nelle fonti.'
        ),
        'pdb_term' => array(
            'title' => 'Nomi biblici delle piante: ebraico e greco',
            'description' => 'Scopri i nomi ebraici e greci delle piante nella Bibbia: significato dei termini, passi originali, traduzioni e identificazioni botaniche.',
            'intro' => 'Esplora i nomi antichi e le differenze fra termini biblici, traduzioni e specie botaniche.'
        ),
        'pdb_medicine' => array(
            'title' => 'Usi medicinali delle piante bibliche: storia e fonti',
            'description' => 'Approfondisci gli usi medicinali storici delle piante bibliche, con riferimenti a Duke, studi scientifici e informazioni sui limiti delle prove e sulla sicurezza.',
            'intro' => 'Una ricerca storica e documentale sugli usi delle piante, con limiti delle prove e avvertenze sulla sicurezza.'
        ),
        'pdb_source' => array(
            'title' => 'Fonti delle piante bibliche: bibliografia e studi',
            'description' => 'Consulta fonti botaniche e bibliche dell’Atlante: bibliografia, studi storici, Moldenke, Duke e risorse scientifiche di riferimento.',
            'intro' => 'Consulta le opere e le fonti che documentano identificazioni, storia e botanica dell’Atlante.'
        )
    );
}

function pdb_theme_atlas_seo_description($description) {
    $type = pdb_theme_atlas_archive_type();
    $seo = pdb_theme_atlas_archive_seo();
    return isset($seo[$type]) ? $seo[$type]['description'] : $description;
}
add_filter('wpseo_metadesc', 'pdb_theme_atlas_seo_description', 30);

function pdb_theme_atlas_seo_title($title) {
    $type = pdb_theme_atlas_archive_type();
    $seo = pdb_theme_atlas_archive_seo();
    return isset($seo[$type]) ? $seo[$type]['title'] : $title;
}
add_filter('wpseo_title', 'pdb_theme_atlas_seo_title', 30);
add_filter('wpseo_opengraph_title', 'pdb_theme_atlas_seo_title', 30);
add_filter('wpseo_opengraph_desc', 'pdb_theme_atlas_seo_description', 30);

/**
 * Gli archivi del plugin (priorita 99) vengono sovrascritti SOLO per le
 * viste pubbliche di archivio e soltanto se l'Atlante e disponibile.
 * Le schede singole e gli shortcode continuano a usare il plugin originale.
 */
function pdb_theme_atlas_archive_template($template) {
    if (!pdb_theme_atlas_archive_type()) return $template;
    if (!function_exists('pdba_v2_atlas_card') || !function_exists('pdba_content_types')) return $template;
    $file = get_theme_file_path('/archive-atlante-seo.php');
    return is_file($file) ? $file : $template;
}
add_filter('template_include', 'pdb_theme_atlas_archive_template', 120);

/**
 * Per le schede botaniche, mostra la didascalia breve del media
 * anziché il testo generico e ripetuto generato dal plugin Atlante.
 * Il plugin continua a gestire l'intera pagina; solo il figcaption
 * della tavola principale viene sostituito in modo non distruttivo.
 */
function pdb_theme_botanical_plate_caption_template($template) {
    if (!is_singular('pdb_plant') || !function_exists('pdba_render_single')) return $template;
    $override = get_theme_file_path('/pdb-plant-plate-caption.php');
    return is_readable($override) ? $override : $template;
}
add_filter('template_include', 'pdb_theme_botanical_plate_caption_template', 121);

