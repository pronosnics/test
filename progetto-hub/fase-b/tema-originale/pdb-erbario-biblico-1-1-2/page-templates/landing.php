<?php /* Template Name: Pagina introduttiva */ get_header();while(have_posts()){the_post(); ?>
<article class="landing-page"><header class="landing-head"><div class="container narrow"><p class="eyebrow eyebrow-light">APPROFONDIMENTI</p><h1><?php the_title(); ?></h1><?php if(has_excerpt()){echo '<p>' . esc_html(get_the_excerpt()) . '</p>';} ?></div></header><div class="container narrow article-body"><div class="entry-content"><?php the_content();wp_link_pages(); ?></div></div></article>
<?php }get_footer(); ?>
