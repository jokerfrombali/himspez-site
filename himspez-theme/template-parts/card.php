<?php
/** Карточка товара в списках. Ожидает глобальный $post (setup_postdata). */
if (!defined('ABSPATH')) exit;
$id = get_the_ID();
$img = hs_product_img($id);
$note = get_post_meta($id, '_hs_price_note', true);
?>
<a class="card" href="<?php the_permalink(); ?>" data-name="<?php echo esc_attr(mb_strtolower(get_the_title() . ' ' . get_post_meta($id, '_hs_code', true) . ' ' . get_post_meta($id, '_hs_gost', true))); ?>">
  <div class="card__img">
    <?php if ($img): ?><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="260" height="260" loading="lazy" decoding="async"><?php else: ?><span class="cat__ph" aria-hidden="true">🧪</span><?php endif; ?>
  </div>
  <div class="card__body">
    <span class="card__name"><?php the_title(); ?></span>
    <?php if ($note): ?><span class="card__price"><?php echo esc_html($note); ?></span><?php endif; ?>
    <span class="card__go">Подробнее →</span>
  </div>
</a>
