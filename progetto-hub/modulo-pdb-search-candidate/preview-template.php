<?php
if (!defined('ABSPATH')||!PDB_B02_Preview::$active||!current_user_can('manage_options')) exit;
require_once __DIR__.'/interface.php';
global $wpdb;
$path=PDB_B02_Presentation::local_url(get_permalink(PDB_B02_Preview::PAGE),home_url('/'));
if($path===null){PDB_B02_Preview::deny();return;}
get_header();
?>
<main id="contenuto" class="pdb-b02-preview-shell">
  <div class="pdb-b02-preview-banner">
    <strong>Anteprima riservata agli amministratori — B02-L04c</strong>
    <a href="<?php echo esc_url(get_permalink(PDB_B02_Preview::PAGE)); ?>">Torna all’Atlante pubblico</a>
  </div>
  <h1 class="pdb-b02-preview-title">Atlante delle piante della Bibbia</h1>
  <?php echo PDB_B02_Interface::wordpress($wpdb,$path,PDB_B02_Preview::$state,PDB_B02_Preview::$route); ?>
</main>
<?php get_footer(); ?>
