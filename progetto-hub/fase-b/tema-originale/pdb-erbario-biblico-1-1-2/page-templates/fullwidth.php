<?php /* Template Name: A larghezza piena */ get_header();while(have_posts()){the_post(); ?>
<article class="page-wide"><div class="container"><header class="article-head inner-head"><p class="eyebrow">ESPLORA</p><h1><?php the_title(); ?></h1></header><div class="entry-content"><?php the_content();wp_link_pages(); ?></div></div></article>
<?php }get_footer(); ?>
