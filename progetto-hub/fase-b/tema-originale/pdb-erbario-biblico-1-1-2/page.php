<?php get_header(); while(have_posts()){the_post(); ?>
<article class="article-layout"><header class="article-head"><div class="container narrow"><p class="eyebrow">PAGINA</p><h1><?php the_title(); ?></h1><?php if(has_excerpt()){echo '<p class="article-excerpt">' . esc_html(get_the_excerpt()) . '</p>';} ?></div></header><div class="container narrow article-body"><div class="entry-content"><?php the_content();wp_link_pages(); ?></div></div></article>
<?php } get_footer(); ?>
