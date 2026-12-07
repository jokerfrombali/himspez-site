<?php
/* Template Name: Карточка товара */
if (!defined('ABSPATH')) exit;
get_header();
the_post();
$id = get_the_ID();
$img = hs_product_img($id);
$code = get_post_meta($id, '_hs_code', true);
$gost = get_post_meta($id, '_hs_gost', true);
$price = (float) get_post_meta($id, '_hs_price', true);
$note = get_post_meta($id, '_hs_price_note', true);
$spec = get_post_meta($id, '_hs_spec', true);
$h1 = get_post_meta($id, '_hs_h1', true) ?: get_the_title();
$sibs = array();
if ($post->post_parent) {
    foreach (hs_cat_children($post->post_parent) as $s) { if ($s->ID !== $id && hs_is_product($s->ID)) $sibs[] = $s; }
    $sibs = array_slice($sibs, 0, 4);
}
?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <article class="block">
    <h1><?php echo esc_html($h1); ?></h1>
    <div class="prod">
      <div class="prod__img">
        <?php if ($img): ?><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="420" height="360" decoding="async"><?php else: ?><span class="cat__ph" aria-hidden="true">🧪</span><?php endif; ?>
      </div>
      <div>
        <dl class="prod__meta">
          <?php if ($code): ?><dt>Марка / код</dt><dd><?php echo esc_html($code); ?></dd><?php endif; ?>
          <?php if ($gost): ?><dt>ГОСТ / ТУ</dt><dd><?php echo esc_html($gost); ?></dd><?php endif; ?>
          <dt>Производитель</dt><dd>ХимСпец, Россия</dd>
          <dt>Наличие</dt><dd><?php echo esc_html(get_post_meta($id, '_hs_stock', true) ?: 'уточняйте у менеджера'); ?></dd>
        </dl>
        <div class="prod__price"><?php echo $price > 0 ? esc_html(number_format($price, 0, ',', ' ') . ' ₽') : esc_html($note ?: 'Цена по запросу'); ?></div>
        <?php if ($price > 0 && $note): ?><div class="prod__note"><?php echo esc_html($note); ?></div><?php else: ?><div class="prod__note">Цена зависит от объёма и фасовки — рассчитаем по запросу.</div><?php endif; ?>
        <div class="prod__cta">
          <a class="btn btn--lg" data-rfq href="<?php echo esc_url(add_query_arg('p', rawurlencode(get_the_title()), home_url('/zapros-kp/'))); ?>">Запросить цену</a>
          <a class="btn btn--lg btn--ghost" href="<?php echo esc_attr(hs_tel(hs_opt('phone1'))); ?>"><?php echo esc_html(hs_opt('phone1')); ?></a>
        </div>
        <ul class="badges"><li>Производитель</li><li>Паспорт качества</li><li>Доставка по России</li></ul>
      </div>
    </div>
    <?php $content = trim(get_the_content()); if ($content): ?>
      <div class="tabs desc" style="margin-top:30px"><h2>Описание</h2><?php echo apply_filters('the_content', $content); ?></div>
    <?php endif; ?>
    <?php if ($spec): ?><div class="desc" style="margin-top:20px"><h2>Характеристики</h2><?php echo wp_kses_post($spec); ?></div><?php endif; ?>
  </article>
  <?php if ($sibs): ?>
  <section class="block">
    <div class="block__head"><h2>Другие позиции раздела</h2></div>
    <div class="grid"><?php global $post; foreach ($sibs as $post) { setup_postdata($post); get_template_part('template-parts/card'); } wp_reset_postdata(); ?></div>
  </section>
  <?php endif; ?>
  <section class="block" id="kp">
    <h2>Запросить цену: <?php the_title(); ?></h2>
    <?php hs_form(array('product' => get_the_title())); ?>
  </section>
</div>
<?php get_footer(); ?>
