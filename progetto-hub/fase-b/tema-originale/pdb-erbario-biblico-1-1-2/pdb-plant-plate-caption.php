<?php
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()) : the_post();
    $plant = get_post();
    $markup = pdba_render_single($plant);
    $attachment_id = (int) get_post_thumbnail_id($plant);
    $caption = $attachment_id ? trim((string) wp_get_attachment_caption($attachment_id)) : '';
    if ($caption === '') {
        $scientific = trim((string) get_post_meta($plant->ID, 'pdb_scientific_name', true));
        $caption = ($scientific !== '' ? $scientific : get_the_title($plant)) . ' — Tavola botanica';
    }
    // Il testo e le fonti del contenuto NON vengono modificati.
    $markup = preg_replace_callback(
        '~(<figure class="pdba-plate">.*?<figcaption>).*?(</figcaption>)~s',
        static function($matches) use ($caption) {
            return $matches[1] . esc_html($caption) . $matches[2];
        },
        $markup,
        1
    );
    echo '<main id="main" class="pdba pdba-container" role="main">' . $markup . '</main>';
endwhile;
get_footer();
