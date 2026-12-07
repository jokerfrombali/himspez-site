<?php
if (!defined('ABSPATH')) exit;
get_header(); ?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <div class="block" style="margin-top:8px">
    <h1>Поиск: «<?php echo esc_html(get_search_query()); ?>»</h1>
    <?php if (have_posts()): ?>
      <div class="grid">
        <?php while (have_posts()): the_post();
          if (get_post_type() === 'page' && hs_is_product(get_the_ID())) { get_template_part('template-parts/card'); continue; } ?>
          <a class="card" href="<?php the_permalink(); ?>"><div class="card__body"><span class="card__name"><?php the_title(); ?></span><span class="card__go"><?php echo get_post_type() === 'spravochnik' ? 'Справочник →' : 'Открыть →'; ?></span></div></a>
        <?php endwhile; ?>
      </div>
      <div class="pager"><?php echo paginate_links(array('prev_text' => '←', 'next_text' => '→')); ?></div>
    <?php else: ?>
      <p>По запросу ничего не найдено. Оставьте заявку — подберём продукт под вашу задачу.</p>
      <?php hs_form(array('product' => get_search_query())); ?>
    <?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
