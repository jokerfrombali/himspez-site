<?php
if (!defined('ABSPATH')) exit;
get_header(); ?>
<div class="wrap">
  <div class="block" style="margin-top:22px">
    <?php if (have_posts()): while (have_posts()): the_post(); ?>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <?php the_excerpt(); ?>
    <?php endwhile; the_posts_pagination(); else: ?>
      <h1>Ничего не найдено</h1>
    <?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
