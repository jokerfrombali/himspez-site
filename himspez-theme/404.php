<?php
if (!defined('ABSPATH')) exit;
get_header(); ?>
<div class="wrap">
  <div class="block" style="margin-top:22px">
    <h1>Страница не найдена</h1>
    <p>Возможно, адрес изменился. Найдите продукт через поиск или откройте каталог.</p>
    <form class="search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="max-width:560px;margin:18px 0">
      <input type="search" name="s" placeholder="Название, марка, ГОСТ или CAS" aria-label="Поиск">
      <button type="submit">Найти</button>
    </form>
    <div class="cats">
      <?php foreach (array_slice(hs_top_categories(), 0, 8) as $c): ?>
        <a class="cat" href="<?php echo esc_url($c['url']); ?>"><div class="cat__body"><b><?php echo esc_html($c['title']); ?></b><span><?php echo (int) $c['n']; ?> позиций</span></div></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php get_footer(); ?>
