<?php
if (!defined('ABSPATH')||!PDB_B02_Preview::$active||!current_user_can('manage_options')) exit;
require_once __DIR__.'/interface.php';
global $wpdb;
$path=PDB_B02_Presentation::local_url(get_permalink(PDB_B02_Preview::PAGE),home_url('/'));
if($path===null){PDB_B02_Preview::deny();return;}
$owns= function_exists('pdb_theme_atlas_owns_main') && pdb_theme_atlas_owns_main();
get_header();
?>
<?php echo $owns ? '<main class="pdb-b02-preview-shell">' : '<section class="pdb-b02-preview-shell">'; ?>
  <div class="pdb-b02-preview-banner">
    <strong>Anteprima riservata agli amministratori — Professional UI 0.1.1</strong>
    <a href="<?php echo esc_url(get_permalink(PDB_B02_Preview::PAGE)); ?>">Torna all’Atlante pubblico</a>
  </div>
  <h1 class="pdb-b02-preview-title">Atlante delle piante della Bibbia</h1>
  <?php echo PDB_B02_Interface::wordpress($wpdb,$path,PDB_B02_Preview::$state,PDB_B02_Preview::$route); ?>
<?php echo $owns ? '</main>' : '</section>'; ?>
<?php get_footer(); ?>
