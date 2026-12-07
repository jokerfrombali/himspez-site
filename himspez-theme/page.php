<?php
if (!defined('ABSPATH')) exit;
get_header();
the_post();
$h1 = get_post_meta(get_the_ID(), '_hs_h1', true) ?: get_the_title();
?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <article class="block" style="margin-top:8px">
    <h1><?php echo esc_html($h1); ?></h1>
    <div class="desc"><?php the_content(); ?></div>
  </article>
  <?php if (is_page(array('company', 'partners', 'kupim-bochki'))): ?>
    <section class="block" id="kp"><h2>Связаться с нами</h2><?php hs_form(); ?></section>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
