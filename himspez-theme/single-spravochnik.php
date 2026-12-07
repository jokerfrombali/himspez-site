<?php
if (!defined('ABSPATH')) exit;
get_header();
the_post();
$id = get_the_ID();
$is_hub = (bool) get_post_meta($id, '_hs_is_hub', true);
$h1 = get_post_meta($id, '_hs_h1', true) ?: get_the_title();
$expert = get_post_meta($id, '_hs_expert', true);
$target = get_post_meta($id, '_hs_target', true);
$hub = hs_article_hub($id);
$faq = hs_faq($id);
$related = array();
if ($is_hub) {
    $term = get_post_meta($id, '_hs_hub_term', true);
    $related = get_posts(array('post_type' => 'spravochnik', 'numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'title', 'order' => 'ASC',
        'tax_query' => array(array('taxonomy' => 'hub_topic', 'field' => 'slug', 'terms' => $term))));
} elseif ($hub) {
    $terms = wp_get_post_terms($id, 'hub_topic');
    $related = get_posts(array('post_type' => 'spravochnik', 'numberposts' => 6, 'post_status' => 'publish', 'post__not_in' => array($id), 'orderby' => 'rand',
        'tax_query' => array(array('taxonomy' => 'hub_topic', 'field' => 'term_id', 'terms' => $terms[0]->term_id))));
}
?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <div class="art">
    <article class="block" style="margin-top:8px">
      <h1><?php echo esc_html($h1); ?></h1>
      <?php if (!$is_hub): ?>
        <div class="art__by">
          <span>Обновлено: <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date('j F Y')); ?></time></span>
          <?php if ($expert): ?><span>Эксперт: <?php echo esc_html($expert); ?></span><?php endif; ?>
          <span>Материал подготовлен компанией ХимСпец</span>
        </div>
      <?php endif; ?>
      <div class="art__body desc"><?php the_content(); ?></div>

      <?php if ($is_hub && $related): ?>
        <h2>Материалы раздела</h2>
        <ul class="artlist">
          <?php foreach ($related as $p): if ((int) $p->ID === (int) $id) continue; ?>
            <li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?></a>
              <?php if ($p->post_excerpt): ?><p><?php echo esc_html($p->post_excerpt); ?></p><?php endif; ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if ($faq): ?>
        <h2>Частые вопросы</h2>
        <?php foreach ($faq as $f): ?><details class="faq"><summary><?php echo esc_html($f[0]); ?></summary><div><?php echo esc_html($f[1]); ?></div></details><?php endforeach; ?>
      <?php endif; ?>
    </article>

    <aside class="aside">
      <div class="cta" id="kp">
        <h3>Нужен продукт — запросите цену</h3>
        <p>Менеджер подготовит коммерческое предложение и пришлёт паспорт качества.</p>
        <?php if ($target): ?><p><a style="color:#fff;text-decoration:underline" href="<?php echo esc_url($target); ?>">Посмотреть продукт в каталоге →</a></p><?php endif; ?>
        <?php hs_form(array('product' => '')); ?>
      </div>
      <?php if (!$is_hub && $related): ?>
        <div class="block related" style="margin:0">
          <h3>Читайте также</h3>
          <?php foreach ($related as $p) echo '<a href="' . esc_url(get_permalink($p)) . '">' . esc_html(get_the_title($p)) . '</a>'; ?>
          <?php if ($hub) echo '<a href="' . esc_url(get_permalink($hub)) . '"><b>Весь раздел: ' . esc_html(get_the_title($hub)) . '</b></a>'; ?>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</div>
<?php get_footer(); ?>
