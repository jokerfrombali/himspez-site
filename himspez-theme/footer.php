<?php if (!defined('ABSPATH')) exit; ?>
</main>
<footer class="ftr">
  <div class="wrap">
    <div class="ftr__grid">
      <div>
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" style="color:#fff"><img src="<?php echo esc_url(get_theme_file_uri('assets/img/himspezlogo.png')); ?>" width="244" height="57" alt="ХимСпец" class="logo__img logo__img--chip"></a>
        <p style="margin-top:12px">Научная разработка, производство и реализация технической химии, лакокрасочных материалов и профессиональных моющих средств с 2009 года.</p>
      </div>
      <div>
        <h4>Каталог</h4>
        <ul>
          <?php foreach (array_slice(hs_top_categories(), 0, 8) as $c): ?>
            <li><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['title']); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h4>Компания</h4>
        <ul>
          <?php foreach (hs_top_nav() as $i) echo '<li><a href="' . esc_url($i[1]) . '">' . esc_html($i[0]) . '</a></li>'; ?>
          <li><a href="<?php echo esc_url(home_url('/zapros-kp/')); ?>">Запрос КП</a></li>
          <li><a href="<?php echo esc_url(home_url('/politika-konfidencialnosti/')); ?>">Политика конфиденциальности</a></li>
          <li><a href="<?php echo esc_url(home_url('/termins/')); ?>">Пользовательское соглашение</a></li>
        </ul>
      </div>
      <div>
        <h4>Контакты</h4>
        <ul>
          <li><a href="<?php echo esc_attr(hs_tel(hs_opt('phone1'))); ?>"><?php echo esc_html(hs_opt('phone1')); ?></a></li>
          <?php foreach (array('phone2', 'phone3') as $p) if (hs_opt($p)) echo '<li><a href="' . esc_attr(hs_tel(hs_opt($p))) . '">' . esc_html(hs_opt($p)) . '</a></li>'; ?>
          <li><a href="mailto:<?php echo esc_attr(hs_opt('email')); ?>"><?php echo esc_html(hs_opt('email')); ?></a></li>
          <li style="margin-top:8px"><?php echo esc_html(hs_opt('addr')); ?></li>
          <li>Работаем <?php echo esc_html(hs_opt('hours')); ?></li>
          <?php if (hs_opt('tg')) echo '<li><a href="' . esc_url(hs_opt('tg')) . '" rel="noopener">Telegram</a></li>'; ?>
          <?php if (hs_opt('wa')) echo '<li><a href="' . esc_url(hs_opt('wa')) . '" rel="noopener">WhatsApp</a></li>'; ?>
        </ul>
      </div>
    </div>
    <div class="ftr__bar">
      <span>© <?php echo (int) date('Y'); ?> ХимСпец. Информация на сайте не является публичной офертой.</span>
      <span>Сайт: <?php echo esc_html(wp_parse_url(home_url(), PHP_URL_HOST)); ?></span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
<?php if (hs_opt('metrica')): $m = (int) hs_opt('metrica'); ?>
<script>
(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,"script","https://mc.yandex.ru/metrika/tag.js","ym");
ym(<?php echo $m; ?>,"init",{clickmap:true,trackLinks:true,accurateTrackBounce:true,webvisor:false});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/<?php echo $m; ?>" style="position:absolute;left:-9999px" alt=""></div></noscript>
<?php endif; ?>
</body>
</html>
