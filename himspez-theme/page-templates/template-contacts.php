<?php
/* Template Name: Контакты */
if (!defined('ABSPATH')) exit;
get_header();
the_post();
?>
<div class="wrap">
  <?php hs_breadcrumbs_html(); ?>
  <div class="block">
    <h1><?php the_title(); ?></h1>
    <div class="contacts">
      <dl>
        <dt>Телефоны</dt>
        <dd>
          <a href="<?php echo esc_attr(hs_tel(hs_opt('phone1'))); ?>"><?php echo esc_html(hs_opt('phone1')); ?></a><br>
          <?php foreach (array('phone2', 'phone3') as $p) if (hs_opt($p)) echo '<a href="' . esc_attr(hs_tel(hs_opt($p))) . '">' . esc_html(hs_opt($p)) . '</a><br>'; ?>
        </dd>
        <dt>E-mail</dt><dd><a href="mailto:<?php echo esc_attr(hs_opt('email')); ?>"><?php echo esc_html(hs_opt('email')); ?></a><br><a href="mailto:<?php echo esc_attr(hs_opt('email_b')); ?>"><?php echo esc_html(hs_opt('email_b')); ?></a> <span style="font-weight:400;color:var(--muted)">бухгалтерия</span></dd>
        <dt>Адрес</dt><dd><?php echo esc_html(hs_opt('addr')); ?></dd>
        <dt>Время работы</dt><dd><?php echo esc_html(hs_opt('hours')); ?></dd>
      </dl>
      <div class="desc"><?php the_content(); ?></div>
    </div>
  </div>
  <section class="block" id="kp"><h2>Написать нам</h2><?php hs_form(); ?></section>
</div>
<?php get_footer(); ?>
