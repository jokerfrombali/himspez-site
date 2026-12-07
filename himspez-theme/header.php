<?php if (!defined('ABSPATH')) exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="topbar">
  <div class="wrap">
    <nav class="topbar__nav" aria-label="Информация">
      <?php foreach (hs_top_nav() as $i) echo '<a href="' . esc_url($i[1]) . '">' . esc_html($i[0]) . '</a>'; ?>
    </nav>
    <div class="topbar__right">
      <span><?php echo esc_html('Работаем ' . hs_opt('hours')); ?></span>
      <a class="topbar__phone" href="<?php echo esc_attr(hs_tel(hs_opt('phone1'))); ?>"><?php echo esc_html(hs_opt('phone1')); ?></a>
    </div>
  </div>
</div>
<header class="hdr">
  <div class="wrap">
    <div class="hdr__main">
      <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="ХимСпец — на главную">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/img/himspezlogo.png')); ?>" width="244" height="57" alt="ХимСпец — торгово-производственная компания" class="logo__img">
      </a>
      <div class="catbtn" id="catbtn">
        <button type="button" aria-expanded="false" aria-controls="mega"><span aria-hidden="true">☰</span> Каталог</button>
        <div class="mega" id="mega">
          <?php foreach (hs_cat_groups() as $g => $cats): ?>
            <div>
              <h4><?php echo esc_html($g); ?></h4>
              <?php foreach ($cats as $c): ?>
                <a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['title']); ?> <span>(<?php echo (int) $c['n']; ?>)</span></a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <form class="search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <label class="sr" for="s">Поиск по каталогу</label>
        <input id="s" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Название, марка, ГОСТ или CAS">
        <button type="submit">Найти</button>
      </form>
      <a class="btn btn--blue hdr__cta" href="<?php echo esc_url(home_url('/zapros-kp/')); ?>">Запросить КП</a>
    </div>
  </div>
  <div class="quick"><div class="wrap">
    <?php foreach (hs_quick_nav() as $i) echo '<a href="' . esc_url($i[1]) . '">' . esc_html($i[0]) . '</a>'; ?>
  </div></div>
</header>
<main id="main">
