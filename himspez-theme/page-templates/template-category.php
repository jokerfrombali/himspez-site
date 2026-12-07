<?php
/* Template Name: Категория каталога */
if (!defined('ABSPATH')) exit;
get_header();
the_post();
$id = get_the_ID();
$kids = hs_cat_children($id);
$subs = array_filter($kids, function ($k) { return !hs_is_product($k->ID); });
$prods = array_filter($kids, function ($k) { return hs_is_product($k->ID); });
$h1 = get_post_meta($id, '_hs_h1', true) ?: get_the_title();
?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <div class="block">
    <h1><?php echo esc_html($h1); ?></h1>
    <?php if ($subs): ?>
      <div class="cats" style="margin-bottom:24px">
        <?php foreach ($subs as $s): ?>
          <a class="cat" href="<?php echo esc_url(get_permalink($s)); ?>"><div class="cat__body"><b><?php echo esc_html(get_the_title($s)); ?></b><span><?php echo count(hs_cat_products($s->ID)); ?> позиций</span></div></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($prods): ?>
      <div class="filter">
        <input id="prodfilter" type="search" placeholder="Найти в разделе «<?php echo esc_attr(get_the_title()); ?>»: название, марка, ГОСТ" aria-label="Фильтр по разделу">
        <span style="align-self:center;color:var(--muted)">Показано: <b id="prodcount"><?php echo count($prods); ?></b></span>
      </div>
      <div class="grid">
        <?php global $post; foreach ($prods as $post) { setup_postdata($post); get_template_part('template-parts/card'); } wp_reset_postdata(); ?>
      </div>
    <?php endif; ?>
    <?php $content = trim(get_the_content()); if ($content): ?>
      <div class="desc" style="margin-top:28px"><?php echo apply_filters('the_content', $content); ?></div>
    <?php endif; ?>
  </div>
  <section class="block" id="kp">
    <h2>Не нашли нужную позицию?</h2>
    <p>Производим и поставляем продукцию под задачу. Напишите, что нужно, — подберём состав и пришлём цену.</p>
    <?php hs_form(array('product' => get_the_title())); ?>
  </section>
</div>
<?php get_footer(); ?>
