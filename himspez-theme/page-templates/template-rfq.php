<?php
/* Template Name: Запрос КП */
if (!defined('ABSPATH')) exit;
get_header();
the_post();
$pre = isset($_GET['p']) ? sanitize_text_field(wp_unslash($_GET['p'])) : '';
?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <div class="block" id="kp">
    <div class="contacts">
      <div>
        <h1><?php the_title(); ?></h1>
        <div class="desc"><?php the_content(); ?></div>
      </div>
      <div><?php hs_form(array('product' => $pre)); ?></div>
    </div>
  </div>
</div>
<?php get_footer(); ?>
