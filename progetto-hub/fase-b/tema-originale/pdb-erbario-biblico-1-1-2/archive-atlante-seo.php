<?php
/**
 * Archivio accessibile del plugin Atlante.
 * Caricato dal tema con priorita 120; i dati e gli helper restano nel plugin.
 * Card: un H2 per ciascuna voce, sotto l'H1 principale.
 */
if (!defined('ABSPATH')) { exit; }
get_header();
$type = pdb_theme_atlas_archive_type();
$types = pdba_content_types();
$label = isset($types[$type][1]) ? $types[$type][1] : 'Archivio';
$seo = pdb_theme_atlas_archive_seo();
$intro = isset($seo[$type]['intro']) ? $seo[$type]['intro'] : 'Schede documentate, con testi e relazioni verificabili.';
?>
<main id="main" class="pdba pdba-v2 pdba-container pdba-archive" role="main">
  <header class="pdba-v2-simple-hero">
    <p class="pdba-v2-eyebrow">Atlante integrato</p>
    <h1><?php echo esc_html($label); ?></h1>
    <p><?php echo esc_html($intro); ?></p>
  </header>
  <?php if (have_posts()) : ?>
    <div class="pdba-v2-results">
      <?php while (have_posts()) : the_post(); ?>
        <?php
        // L'helper ufficiale emette un unico H3 per card. Solo in questi
        // archivi lo eleviamo a H2, preservando link, immagini e excerpt.
        $card = pdba_v2_atlas_card(get_post());
        echo str_replace(array('<h3>', '</h3>'), array('<h2>', '</h2>'), $card); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        ?>
      <?php endwhile; ?>
    </div>
    <?php $pagination = get_the_posts_pagination(); ?>
    <?php if ($pagination) : ?><div class="pdba-pagination"><?php echo wp_kses_post($pagination); ?></div><?php endif; ?>
  <?php else : ?>
    <p>Nessuna scheda pubblicata in questa sezione.</p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
