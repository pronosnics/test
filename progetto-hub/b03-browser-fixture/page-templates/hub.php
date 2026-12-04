<?php
/**
 * Template Name: Percorso tematico dell'Atlante
 * Template Post Type: page
 */
if (!defined('ABSPATH')) exit;
wp_enqueue_style('pdb-hub-editorial',get_theme_file_uri('/assets/hub-editorial.css'),array('erbario-biblico'),'1.1.2');
wp_enqueue_script('pdb-hub-tables',get_theme_file_uri('/assets/hub-tables.js'),array(),'1.1.2',true);
get_header();
while(have_posts()): the_post();
$index=get_page_by_path('percorsi-tematici',OBJECT,'page');
$atlas=get_post_status(131)==='publish'?get_permalink(131):home_url('/atlante/');
$id=get_the_ID();
$is_index=$index && (int)$index->ID===$id;
$media_id=(!$is_index && !post_password_required()) ? (int)get_post_thumbnail_id($id) : 0;
$plate=$media_id && wp_attachment_is_image($media_id) ? wp_get_attachment_image($media_id,'medium_large',false,array('class'=>'pdbhub-cover-image','decoding'=>'async','loading'=>'eager','sizes'=>'(max-width: 600px) 260px, (max-width: 850px) 30vw, 300px')) : '';
$caption=$plate?wp_get_attachment_caption($media_id):'';
?>
<article class="pdbhub">
<header class="pdbhub-head"><div class="pdbhub-wrap<?php echo $plate?' pdbhub-head-grid':''; ?>"><div class="pdbhub-head-text"><p class="pdbhub-kicker">Atlante botanico e biblico · Percorsi tematici</p><h1><?php the_title(); ?></h1><?php if(has_excerpt() && !post_password_required()): ?><p class="pdbhub-deck"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?></div><?php if($plate): ?><figure class="pdbhub-cover"><?php echo $plate; ?><?php if($caption): ?><figcaption><?php echo esc_html($caption); ?></figcaption><?php endif; ?></figure><?php endif; ?></div></header>
<div class="pdbhub-wrap pdbhub-body"><div class="pdbhub-content entry-content"><?php the_content(); wp_link_pages(); ?></div>
<nav class="pdbhub-return" aria-label="Altri percorsi"><?php if($index && $index->post_status==='publish' && $index->post_password==='' && !$is_index): ?><a href="<?php echo esc_url(get_permalink($index)); ?>">← Tutti i percorsi tematici</a><?php endif; ?><a href="<?php echo esc_url($atlas); ?>">Esplora l’Atlante →</a></nav></div></article>
<?php endwhile; get_footer(); ?>

