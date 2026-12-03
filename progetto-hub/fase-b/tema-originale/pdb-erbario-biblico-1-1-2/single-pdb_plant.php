<?php get_header(); while(have_posts()){the_post(); $id=get_the_ID(); $fields=array(); if(class_exists('PDB_Content')){foreach(PDB_Content::PLANT_FIELDS as $key=>$label){$fields[$key]=get_post_meta($id,'pdb_'.$key,true);}} $sci=$fields['scientific_name'] ?? ''; ?>
<section class="page-head plant-head"><div class="container narrow"><p class="eyebrow">SCHEDA BOTANICO-BIBLICA</p><h1><?php the_title(); ?></h1><?php if($sci){echo '<p class="latin plant-subtitle">' . esc_html($sci) . '</p>';} ?><?php if(has_excerpt()){echo '<p>' . esc_html(get_the_excerpt()) . '</p>';} ?></div></section>
<article class="container plant-layout"><div class="plant-main">
<?php if(has_post_thumbnail()){echo '<figure class="plant-cover">';the_post_thumbnail('large',array('loading'=>'eager'));echo '<figcaption>Immagine illustrativa della scheda botanica</figcaption></figure>';} ?>
<div class="entry-content"><?php the_content();wp_link_pages(); ?></div>
<?php
$sections=array('bible_references'=>'Riferimenti nella Bibbia','bible_passages'=>'Passi biblici e traduzioni','identification_notes'=>'Identificazione botanica','historical_context'=>'Contesto storico e culturale','sources'=>'Fonti e bibliografia');
foreach($sections as $key=>$label){$value=$fields[$key] ?? '';if(!$value){continue;}
 echo '<section class="plant-section"><h2>' . esc_html($label) . '</h2>';
 if($key==='bible_references'){$refs=preg_split('/\r?\n/',trim($value));echo '<div class="scripture-refs">';foreach($refs as $ref){if(trim($ref)){echo '<span>' . esc_html(trim($ref)) . '</span>';}}echo '</div>';}
 else {echo '<div class="text-preline">' . esc_html($value) . '</div>';}
 echo '</section>';
}
?>
<p class="source-disclaimer">Nota metodologica: alcune specie citate nelle traduzioni bibliche hanno identificazioni botaniche discusse. La scheda distingue le ipotesi dalle identificazioni accertate e riporta le fonti disponibili.</p>
</div><aside class="plant-sidebar" aria-label="Informazioni sintetiche"><div class="fact-box"><p class="eyebrow">IN SINTESI</p><h2>Identikit</h2><?php
$fact_keys=array('scientific_name'=>'Nome scientifico','common_names'=>'Altri nomi','hebrew_name'=>'Ebraico','greek_name'=>'Greco','habitat'=>'Habitat','moldenke_pages'=>'Pagine fonte');
foreach($fact_keys as $key=>$label){if(!empty($fields[$key])){echo '<dl class="fact"><dt>' . esc_html($label) . '</dt><dd>' . nl2br(esc_html($fields[$key])) . '</dd></dl>';}}
foreach(array('pdb_family'=>'Famiglia botanica','pdb_book'=>'Libri biblici') as $tax=>$label){$terms=get_the_terms($id,$tax);if($terms && !is_wp_error($terms)){echo '<dl class="fact"><dt>' . esc_html($label) . '</dt><dd>' . esc_html(implode(', ',wp_list_pluck($terms,'name'))) . '</dd></dl>';}}
?></div><a class="text-link" href="<?php echo esc_url(pdb_theme_archive_url()); ?>">← Torna al catalogo</a></aside></article>
<?php } get_footer(); ?>
