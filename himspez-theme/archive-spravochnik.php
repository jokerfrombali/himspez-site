<?php
if (!defined('ABSPATH')) exit;
get_header();
$hubs = get_posts(array('post_type' => 'spravochnik', 'numberposts' => -1, 'post_status' => 'publish', 'meta_key' => '_hs_is_hub', 'meta_value' => '1', 'orderby' => 'title', 'order' => 'ASC'));
?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <div class="block" style="margin-top:8px">
    <h1>Справочник ХимСпец</h1>
    <p>Свойства, применение и выбор технической химии, лакокрасочных материалов, растворителей, кислот и щёлочей. Материалы разбиты по темам.</p>
    <?php if ($hubs): ?>
      <div class="hubs">
        <?php foreach ($hubs as $h): $n = count(get_posts(array('post_type' => 'spravochnik', 'numberposts' => -1, 'fields' => 'ids', 'post_status' => 'publish', 'tax_query' => array(array('taxonomy' => 'hub_topic', 'field' => 'slug', 'terms' => get_post_meta($h->ID, '_hs_hub_term', true)))))); ?>
          <a class="hubcard" href="<?php echo esc_url(get_permalink($h)); ?>"><b><?php echo esc_html(get_the_title($h)); ?></b><span><?php echo (int) max(0, $n - 0); ?> материалов</span></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if (have_posts()): ?>
      <h2 style="margin-top:32px">Все материалы</h2>
      <ul class="artlist">
        <?php while (have_posts()): the_post(); if (get_post_meta(get_the_ID(), '_hs_is_hub', true)) continue; ?>
          <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><?php if (has_excerpt()) echo '<p>' . esc_html(get_the_excerpt()) . '</p>'; ?></li>
        <?php endwhile; ?>
      </ul>
      <div class="pager"><?php echo paginate_links(array('prev_text' => '←', 'next_text' => '→')); ?></div>
    <?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
