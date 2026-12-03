<?php get_header(); ?>
<section class="page-head"><div class="container narrow"><p class="eyebrow">ARCHIVIO</p><h1><?php the_archive_title(); ?></h1><?php the_archive_description('<p>','</p>'); ?></div></section><section class="section"><div class="container"><div class="card-grid"><?php if(have_posts()){while(have_posts()){the_post();pdb_theme_card();}}else{echo '<p class="empty-state">Nessun articolo disponibile.</p>';} ?></div><div class="pagination"><?php the_posts_pagination(); ?></div></div></section>
<?php get_footer(); ?>
