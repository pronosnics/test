<?php
// Test-only substitutes for the unavailable theme functions.php. Never package.
function pdb_theme_archive_url(){return home_url('/atlante/');}
function pdb_theme_settings(){return [];}
function pdb_theme_breadcrumbs(){echo '<nav aria-label="Breadcrumb"><a href="'.esc_url(home_url('/')).'">Home</a></nav>';}
function pdb_theme_atlas_owns_main(){return is_page(131);}
add_action('wp_enqueue_scripts',static function(){wp_enqueue_style('erbario-biblico',get_stylesheet_uri());});
register_nav_menus(['primary'=>'Primary','footer'=>'Footer']);
