<?php
if (!defined('ABSPATH')) exit;
get_header();
$cats = hs_top_categories();
usort($cats, function ($a, $b) { return $b['n'] <=> $a['n']; });
$tiles = array_slice($cats, 0, 8);
$hubs = get_posts(array('post_type' => 'spravochnik', 'numberposts' => 6, 'post_status' => 'publish', 'meta_key' => '_hs_is_hub', 'meta_value' => '1', 'orderby' => 'title', 'order' => 'ASC'));
$latest = get_posts(array('post_type' => 'spravochnik', 'numberposts' => 6, 'post_status' => 'publish', 'meta_query' => array(array('key' => '_hs_is_hub', 'compare' => 'NOT EXISTS')), 'orderby' => 'date', 'order' => 'DESC'));
$featured = get_posts(array('post_type' => 'page', 'numberposts' => 8, 'post_status' => 'publish', 'meta_key' => '_hs_featured', 'meta_value' => '1', 'orderby' => 'menu_order title'));
?>
<div class="wrap">
  <section class="hero">
    <div class="hero__main" style="--hero-img:url('<?php echo esc_url(hs_photo('warehouse-barrels')); ?>')">
      <h1>Химия и лакокрасочные материалы от производителя</h1>
      <p>Собственное производство и научно-исследовательская база с 2009 года. Кислоты, щёлочи, растворители, эмали, грунтовки, промышленные моющие средства. Отгрузка со склада в Подмосковье, доставка по России.</p>
      <div class="hero__cta">
        <a class="btn btn--lg" data-rfq href="<?php echo esc_url(home_url('/zapros-kp/')); ?>">Запросить коммерческое предложение</a>
        <a class="btn btn--lg btn--ghost" style="color:#fff;border-color:#fff" href="<?php echo esc_attr(hs_tel(hs_opt('phone1'))); ?>"><?php echo esc_html(hs_opt('phone1')); ?></a>
      </div>
    </div>
    <div class="hero__side">
      <div class="promo promo--a"><div><h3>Нужна консультация технолога?</h3><p style="margin:0;font-size:15px">Подберём состав под задачу и режим применения.</p></div><a href="<?php echo esc_url(home_url('/zapros-kp/')); ?>">Задать вопрос →</a></div>
      <div class="promo promo--b"><div><h3>Справочник по химии</h3><p style="margin:0;font-size:15px">Свойства, применение и выбор материалов.</p></div><a href="<?php echo esc_url(get_post_type_archive_link('spravochnik')); ?>">Открыть справочник →</a></div>
    </div>
  </section>

  <section class="trust" aria-label="Преимущества">
    <div><i>🏭</i><span><b>Собственное производство</b>разработка и выпуск с 2009 года</span></div>
    <div><i>📦</i><span><b>Отгрузка в день заказа</b>при наличии продукции на складе</span></div>
    <div><i>📄</i><span><b>Паспорта и сертификаты</b>документы на продукцию по запросу</span></div>
    <div><i>🚚</i><span><b>Доставка по России</b>транспортными компаниями</span></div>
  </section>

  <section class="block">
    <div class="block__head"><h2>Каталог продукции</h2><span class="more"><?php echo (int) array_sum(array_column($cats, 'n')); ?> позиций</span></div>
    <div class="cats">
      <?php foreach ($tiles as $c):
        $kids = hs_cat_products($c['id']); $img = '';
        foreach ($kids as $k) { $img = hs_product_img($k->ID); if ($img) break; } ?>
        <a class="cat" href="<?php echo esc_url($c['url']); ?>">
          <div class="cat__img"><?php if ($img): ?><img src="<?php echo esc_url($img); ?>" alt="" loading="lazy" decoding="async"><?php else: ?><span class="cat__ph" aria-hidden="true">🧪</span><?php endif; ?></div>
          <div class="cat__body"><b><?php echo esc_html($c['title']); ?></b><span><?php echo (int) $c['n']; ?> позиций</span></div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="block about">
    <div class="about__img"><img src="<?php echo esc_url(hs_photo('lab-team')); ?>" alt="Технологи ХимСпец в лаборатории за работой над составом" width="800" height="533" loading="lazy" decoding="async"></div>
    <div class="about__txt">
      <h2>За каждой партией — люди и лаборатория</h2>
      <p>Технологи разрабатывают составы, лаборатория проверяет каждую партию, склад в Подмосковье отгружает заказы. Если стандартного продукта мало, подберём или доработаем рецептуру под вашу задачу.</p>
      <ul class="about__stats"><li><b>с 2009</b><span>года на рынке</span></li><li><b>500+</b><span>позиций в каталоге</span></li><li><b>1 день</b><span>отгрузка со склада</span></li></ul>
      <a class="btn" href="<?php echo esc_url(home_url('/company/')); ?>">О компании</a>
    </div>
  </section>

  <section class="strip" aria-label="Производство и склад">
    <figure><img src="<?php echo esc_url(hs_photo('worker-suit')); ?>" alt="Сотрудник склада в защитном костюме с канистрами" loading="lazy" decoding="async"><figcaption>Фасовка и хранение по правилам безопасности</figcaption></figure>
    <figure><img src="<?php echo esc_url(hs_photo('warehouse-shelves')); ?>" alt="Склад химической продукции со стеллажами" loading="lazy" decoding="async"><figcaption>Склад в Подмосковье</figcaption></figure>
    <figure><img src="<?php echo esc_url(hs_photo('mixing')); ?>" alt="Лаборант проверяет состав в колбах" loading="lazy" decoding="async"><figcaption>Контроль качества в лаборатории</figcaption></figure>
  </section>

  <?php if ($featured): ?>
  <section class="block">
    <div class="block__head"><h2>Популярные позиции</h2></div>
    <div class="grid">
      <?php global $post; foreach ($featured as $post) { setup_postdata($post); get_template_part('template-parts/card'); } wp_reset_postdata(); ?>
    </div>
  </section>
  <?php endif; ?>

  <section class="block">
    <div class="block__head"><h2>Как мы работаем</h2></div>
    <div class="steps">
      <div class="step"><b>Заявка</b><p>Позвоните, напишите или оставьте запрос на сайте: назовите продукт, марку или ГОСТ и объём.</p></div>
      <div class="step"><b>Коммерческое предложение</b><p>Менеджер уточняет задачу, фасовку и город доставки и присылает цену.</p></div>
      <div class="step"><b>Договор и оплата</b><p>Согласуем условия и отгрузочные документы, выставляем счёт.</p></div>
      <div class="step"><b>Отгрузка</b><p>Отправляем со склада в Подмосковье, при наличии продукции — в течение одного дня.</p></div>
    </div>
  </section>

  <?php if ($hubs || $latest): ?>
  <section class="block">
    <div class="block__head"><h2>Справочник ХимСпец</h2><a class="more" href="<?php echo esc_url(get_post_type_archive_link('spravochnik')); ?>">Все материалы →</a></div>
    <?php if ($latest): ?>
      <ul class="artlist"><?php foreach ($latest as $p): ?><li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?></a></li><?php endforeach; ?></ul>
    <?php else: ?>
      <div class="hubs"><?php foreach ($hubs as $h): ?><a class="hubcard" href="<?php echo esc_url(get_permalink($h)); ?>"><b><?php echo esc_html(get_the_title($h)); ?></b></a><?php endforeach; ?></div>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <section class="block" id="kp">
    <div class="contacts">
      <div>
        <h2>Запросить коммерческое предложение</h2>
        <p>Укажите продукт и объём — подготовим цену и пришлём паспорт качества.</p>
        <dl>
          <dt>Телефон</dt><dd><a href="<?php echo esc_attr(hs_tel(hs_opt('phone1'))); ?>"><?php echo esc_html(hs_opt('phone1')); ?></a></dd>
          <dt>E-mail</dt><dd><a href="mailto:<?php echo esc_attr(hs_opt('email')); ?>"><?php echo esc_html(hs_opt('email')); ?></a></dd>
          <dt>Адрес</dt><dd><?php echo esc_html(hs_opt('addr')); ?></dd>
          <dt>Время работы</dt><dd><?php echo esc_html(hs_opt('hours')); ?></dd>
        </dl>
      </div>
      <div><?php hs_form(); ?></div>
    </div>
  </section>
</div>
<?php get_footer(); ?>
