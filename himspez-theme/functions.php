<?php
/**
 * Тема «ХимСпец». Без плагинов: каталог на иерархии страниц, раздел «Справочник», КП-форма, SEO-разметка.
 */
if (!defined('ABSPATH')) exit;

define('HS_VER', '1.0.0');

/* ---------- настройки по умолчанию (меняются в Внешний вид → Настроить → Контакты ХимСпец) ---------- */
function hs_opt($key) {
    $d = array(
        'phone1'  => '+7 (495) 749-20-44',
        'phone2'  => '+7 (925) 619-64-38',
        'phone3'  => '+7 (930) 978-69-13',
        'email'   => 'info@himspez.ru',
        'email_b' => 'buh@himspez.ru',
        'addr'    => '141196, Московская область, Щёлковский район, д. Богослово, стр. 100, 8а (Индустриальный парк)',
        'hours'   => 'с 9:00 до 17:00',
        'rfq_to'  => 'info@himspez.ru',
        'metrica' => '',
        'tg'      => '',
        'wa'      => '',
    );
    return get_theme_mod('hs_' . $key, isset($d[$key]) ? $d[$key] : '');
}
function hs_tel($s) { return 'tel:+' . preg_replace('/\D+/', '', preg_replace('/^8/', '7', $s)); }

add_action('customize_register', function ($c) {
    $c->add_section('hs_contacts', array('title' => 'Контакты ХимСпец', 'priority' => 30));
    $fields = array(
        'phone1' => 'Телефон 1 (основной)', 'phone2' => 'Телефон 2', 'phone3' => 'Телефон 3',
        'email' => 'E-mail для клиентов', 'email_b' => 'E-mail бухгалтерии', 'addr' => 'Адрес',
        'hours' => 'Часы работы', 'rfq_to' => 'Куда слать заявки КП',
        'metrica' => 'ID счётчика Яндекс.Метрики (цифры)', 'tg' => 'Telegram (ссылка)', 'wa' => 'WhatsApp (ссылка)',
    );
    foreach ($fields as $k => $label) {
        $c->add_setting('hs_' . $k, array('default' => hs_opt_default($k), 'sanitize_callback' => 'sanitize_text_field'));
        $c->add_control('hs_' . $k, array('label' => $label, 'section' => 'hs_contacts', 'type' => 'text'));
    }
});
function hs_opt_default($k) {
    $d = array('phone1' => '+7 (495) 749-20-44', 'phone2' => '+7 (925) 619-64-38', 'phone3' => '+7 (930) 978-69-13',
        'email' => 'info@himspez.ru', 'email_b' => 'buh@himspez.ru',
        'addr' => '141196, Московская область, Щёлковский район, д. Богослово, стр. 100, 8а (Индустриальный парк)',
        'hours' => 'с 9:00 до 17:00', 'rfq_to' => 'info@himspez.ru');
    return isset($d[$k]) ? $d[$k] : '';
}

/* ---------- базовая настройка темы ---------- */
add_action('after_setup_theme', function () {
    load_theme_textdomain('himspez', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    register_nav_menus(array('footer' => 'Подвал'));
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('hs-style', get_stylesheet_uri(), array(), HS_VER);
    wp_enqueue_script('hs-main', get_template_directory_uri() . '/assets/js/main.js', array(), HS_VER, array('strategy' => 'defer', 'in_footer' => true));
    wp_localize_script('hs-main', 'HS', array('metrica' => hs_opt('metrica')));
});
// чистим лишнее из <head> и отключаем эмодзи
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_action('wp_enqueue_scripts', function () { wp_dequeue_style('wp-block-library'); wp_dequeue_style('global-styles'); }, 100);
add_filter('wp_img_tag_add_auto_sizes', '__return_true');

/* ---------- CPT «Справочник» + таксономия «Раздел справочника» ---------- */
add_action('init', function () {
    register_post_type('spravochnik', array(
        'labels' => array('name' => 'Справочник', 'singular_name' => 'Статья справочника', 'add_new_item' => 'Добавить статью', 'edit_item' => 'Править статью', 'menu_name' => 'Справочник'),
        'public' => true, 'has_archive' => 'spravochnik', 'rewrite' => array('slug' => 'spravochnik', 'with_front' => false),
        'menu_icon' => 'dashicons-book-alt', 'show_in_rest' => true,
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'custom-fields'),
    ));
    register_taxonomy('hub_topic', 'spravochnik', array(
        'labels' => array('name' => 'Разделы справочника', 'singular_name' => 'Раздел справочника'),
        'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'hierarchical' => true, 'rewrite' => false,
    ));
    register_post_type('hs_lead', array(
        'labels' => array('name' => 'Заявки КП', 'singular_name' => 'Заявка'),
        'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'supports' => array('title', 'editor'),
        'capability_type' => 'post', 'capabilities' => array('create_posts' => 'do_not_allow'), 'map_meta_cap' => true,
    ));
    foreach (array('page', 'spravochnik') as $pt) {
        foreach (array('_hs_title', '_hs_desc', '_hs_h1') as $m) {
            register_post_meta($pt, $m, array('single' => true, 'type' => 'string', 'show_in_rest' => true, 'auth_callback' => function () { return current_user_can('edit_posts'); }));
        }
    }
});

/* ---------- SEO: title, description, canonical, OG, robots ---------- */
add_filter('pre_get_document_title', function ($t) {
    if (is_singular()) {
        $v = get_post_meta(get_queried_object_id(), '_hs_title', true);
        if ($v) return $v;
    }
    if (is_front_page()) return 'ХимСпец — производство технической химии, ЛКМ и моющих средств в Москве';
    return $t;
});
function hs_description() {
    if (is_singular()) {
        $id = get_queried_object_id();
        $d = get_post_meta($id, '_hs_desc', true);
        if (!$d) $d = has_excerpt($id) ? get_the_excerpt($id) : '';
        if (!$d && is_page($id) && hs_is_product($id)) {
            $t = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(strip_shortcodes(get_post_field('post_content', $id)))));
            $d = get_the_title($id) . ' от производителя ХимСпец' . ($t ? ': ' . mb_substr($t, 0, 95) : '') . '. Цена по запросу, доставка по России.';
        }
        if (!$d) {
            $d = wp_strip_all_tags(strip_shortcodes(get_post_field('post_content', $id)));
            $d = trim(preg_replace('/\s+/u', ' ', $d));
        }
        if ($d && mb_strlen($d) > 160) $d = mb_substr($d, 0, 157) . '…';
        return $d;
    }
    if (is_front_page()) return 'Производитель технической химии, лакокрасочных материалов и промышленных моющих средств. Кислоты, щёлочи, растворители, эмали, грунтовки. Отгрузка со склада, доставка по России.';
    if (is_post_type_archive('spravochnik')) return 'Справочник ХимСпец: свойства, применение и выбор технической химии, ЛКМ, растворителей, кислот и щёлочей.';
    return '';
}
add_action('wp_head', function () {
    $d = hs_description();
    if ($d) echo '<meta name="description" content="' . esc_attr($d) . '">' . "\n";
    if (is_front_page() && !is_paged()) echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '">' . "
";
    echo '<meta property="og:site_name" content="ХимСпец"><meta property="og:locale" content="ru_RU">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
    if ($d) echo '<meta property="og:description" content="' . esc_attr($d) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular('spravochnik') ? 'article' : 'website') . '">' . "\n";
    if (is_singular()) {
        $img = hs_product_img(get_queried_object_id());
        if ($img) echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
    }
    echo '<meta name="theme-color" content="#0b2f4a">' . "\n";
    echo '<link rel="icon" href="' . esc_url(get_theme_file_uri('assets/img/favicon.svg')) . '" type="image/svg+xml">' . "\n";
}, 1);
// не индексируем поиск и служебные страницы
add_filter('wp_robots', function ($r) {
    if (is_search() || is_404() || is_singular('hs_lead')) { $r['noindex'] = true; $r['follow'] = true; unset($r['max-image-preview']); }
    else $r['max-image-preview'] = 'large';
    return $r;
});
add_filter('robots_txt', function ($out) {
    $out  = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?s=\nDisallow: /search/\nDisallow: /*?sort=\nDisallow: /*?limit=\nDisallow: /*?order=\nDisallow: /*?filter\n\n";
    foreach (array('GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-User', 'PerplexityBot', 'YandexBot', 'YandexAdditional') as $bot) $out .= "User-agent: $bot
Allow: /

";
    $out .= "Sitemap: " . home_url('/wp-sitemap.xml') . "\n";
    return $out;
}, 10, 1);
// стандартный sitemap: убираем таксономии и пользователей, оставляем страницы и справочник
add_filter('wp_sitemaps_taxonomies', '__return_empty_array');
add_filter('wp_sitemaps_post_types', function ($t) { unset($t['post']); return $t; });
add_filter('wp_sitemaps_add_provider', function ($p, $name) { return $name === 'users' ? false : $p; }, 10, 2);
add_filter('wp_sitemaps_max_urls', function () { return 1000; });

/* ---------- хелперы каталога ---------- */
function hs_page_tpl($id) { return get_post_meta($id, '_wp_page_template', true); }
function hs_is_category($id) { return hs_page_tpl($id) === 'page-templates/template-category.php'; }
function hs_is_product($id) { return hs_page_tpl($id) === 'page-templates/template-product.php'; }

function hs_product_img($id) {
    if (has_post_thumbnail($id)) return get_the_post_thumbnail_url($id, 'large');
    $f = get_post_meta($id, '_hs_img', true);
    if (!$f) return '';
    if (preg_match('#^https?://#', $f)) return $f;
    return get_theme_file_uri('assets/catalog/' . $f);
}
function hs_cat_children($id) {
    return get_posts(array('post_type' => 'page', 'post_parent' => $id, 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'post_status' => 'publish'));
}
/** все карточки категории, включая вложенные подкатегории */
function hs_cat_products($id) {
    $out = array();
    foreach (hs_cat_children($id) as $ch) {
        if (hs_is_product($ch->ID)) $out[] = $ch;
        else $out = array_merge($out, hs_cat_products($ch->ID));
    }
    return $out;
}
function hs_top_categories() {
    $c = get_transient('hs_cats_v1');
    if ($c !== false) return $c;
    $q = get_posts(array('post_type' => 'page', 'post_parent' => 0, 'numberposts' => -1, 'meta_key' => '_hs_group', 'orderby' => 'menu_order title', 'order' => 'ASC', 'post_status' => 'publish'));
    $c = array();
    foreach ($q as $p) {
        $c[] = array('id' => $p->ID, 'title' => get_the_title($p), 'url' => get_permalink($p), 'group' => get_post_meta($p->ID, '_hs_group', true), 'n' => count(hs_cat_products($p->ID)));
    }
    set_transient('hs_cats_v1', $c, 6 * HOUR_IN_SECONDS);
    return $c;
}
add_action('save_post', function () { delete_transient('hs_cats_v1'); });
function hs_cat_groups() {
    $g = array();
    foreach (hs_top_categories() as $c) $g[$c['group']][] = $c;
    $order = array('ЛКМ и герметики', 'Растворители и спирты', 'Кислоты, щёлочи, реактивы', 'Моющие средства и автохимия');
    $out = array();
    foreach ($order as $o) if (isset($g[$o])) { $out[$o] = $g[$o]; unset($g[$o]); }
    return $out + $g;
}

/* ---------- хлебные крошки (HTML + данные для JSON-LD) ---------- */
function hs_crumbs() {
    $items = array(array('Главная', home_url('/')));
    if (is_singular('spravochnik')) {
        $items[] = array('Справочник', get_post_type_archive_link('spravochnik'));
        $hub = hs_article_hub(get_queried_object_id());
        if ($hub) $items[] = array(get_the_title($hub), get_permalink($hub));
        $items[] = array(get_the_title(), get_permalink());
    } elseif (is_post_type_archive('spravochnik')) {
        $items[] = array('Справочник', get_post_type_archive_link('spravochnik'));
    } elseif (is_page() && !is_front_page()) {
        $anc = array_reverse(get_post_ancestors(get_queried_object_id()));
        foreach ($anc as $a) $items[] = array(get_the_title($a), get_permalink($a));
        $items[] = array(get_the_title(), get_permalink());
    } elseif (is_search()) {
        $items[] = array('Поиск', '');
    } elseif (is_404()) {
        $items[] = array('Страница не найдена', '');
    }
    return $items;
}
function hs_breadcrumbs_html() {
    $items = hs_crumbs();
    if (count($items) < 2) return;
    echo '<nav class="crumbs" aria-label="Хлебные крошки">';
    $n = count($items);
    foreach ($items as $i => $it) {
        if ($i < $n - 1) echo '<a href="' . esc_url($it[1]) . '">' . esc_html($it[0]) . '</a><span class="sep">›</span>';
        else echo '<span>' . esc_html($it[0]) . '</span>';
    }
    echo '</nav>';
}
/** хаб статьи: пост-«хаб» с мета _hs_hub_term == слаг термина статьи */
function hs_article_hub($post_id) {
    if (get_post_meta($post_id, '_hs_is_hub', true)) return null;
    $terms = wp_get_post_terms($post_id, 'hub_topic');
    if (empty($terms) || is_wp_error($terms)) return null;
    $q = get_posts(array('post_type' => 'spravochnik', 'numberposts' => 1, 'post_status' => 'publish', 'meta_key' => '_hs_hub_term', 'meta_value' => $terms[0]->slug));
    return $q ? $q[0] : null;
}

/* ---------- JSON-LD ---------- */
add_action('wp_head', function () {
    $org = array(
        '@context' => 'https://schema.org', '@type' => 'Organization', '@id' => home_url('/#org'),
        'name' => 'ХимСпец', 'url' => home_url('/'), 'logo' => get_theme_file_uri('assets/img/himspezlogo.png'),
        'foundingDate' => '2009',
        'telephone' => hs_opt('phone1'), 'email' => hs_opt('email'),
        'address' => array('@type' => 'PostalAddress', 'postalCode' => '141196', 'addressRegion' => 'Московская область',
            'addressLocality' => 'Щёлковский район, д. Богослово', 'streetAddress' => 'стр. 100, 8а (Индустриальный парк)', 'addressCountry' => 'RU'),
    );
    $graph = array();
    if (is_front_page()) {
        $graph[] = $org;
        $graph[] = array('@context' => 'https://schema.org', '@type' => 'WebSite', 'url' => home_url('/'), 'name' => 'ХимСпец',
            'potentialAction' => array('@type' => 'SearchAction', 'target' => home_url('/?s={search_term_string}'), 'query-input' => 'required name=search_term_string'));
    }
    $crumbs = hs_crumbs();
    if (count($crumbs) > 1) {
        $li = array();
        foreach ($crumbs as $i => $c) {
            $e = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0]);
            if ($c[1]) $e['item'] = $c[1];
            $li[] = $e;
        }
        $graph[] = array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $li);
    }
    if (is_singular()) {
        $id = get_queried_object_id();
        if (is_page() && hs_is_product($id)) {
            $p = array('@context' => 'https://schema.org', '@type' => 'Product', 'name' => get_the_title($id),
                'description' => hs_description(), 'brand' => array('@type' => 'Brand', 'name' => 'ХимСпец'),
                'manufacturer' => array('@id' => home_url('/#org')), 'url' => get_permalink($id));
            $img = hs_product_img($id); if ($img) $p['image'] = $img;
            $code = get_post_meta($id, '_hs_code', true); if ($code) $p['sku'] = $code;
            $price = (float) get_post_meta($id, '_hs_price', true);
            if ($price > 0) $p['offers'] = array('@type' => 'Offer', 'priceCurrency' => 'RUB', 'price' => $price, 'availability' => 'https://schema.org/InStock', 'url' => get_permalink($id));
            $graph[] = $p;
        }
        if (is_singular('spravochnik') && !get_post_meta($id, '_hs_is_hub', true)) {
            $graph[] = array('@context' => 'https://schema.org', '@type' => 'Article', 'headline' => get_the_title($id),
                'description' => hs_description(), 'inLanguage' => 'ru',
                'datePublished' => get_the_date('c', $id), 'dateModified' => get_the_modified_date('c', $id),
                'author' => array('@type' => 'Organization', 'name' => 'ХимСпец'),
                'publisher' => array('@id' => home_url('/#org')), 'mainEntityOfPage' => get_permalink($id));
        }
        $faq = hs_faq($id);
        if ($faq) {
            $me = array();
            foreach ($faq as $f) $me[] = array('@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f[1]));
            $graph[] = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $me);
        }
    }
    foreach ($graph as $g) echo '<script type="application/ld+json">' . wp_json_encode($g, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}, 5);
/** FAQ хранится в мета _hs_faq как JSON [[вопрос, ответ], ...]; разметка только если вопросы реально есть на странице */
function hs_faq($id) {
    $j = get_post_meta($id, '_hs_faq', true);
    if (!$j) return array();
    $a = json_decode($j, true);
    return is_array($a) ? $a : array();
}

/* ---------- оглавление и якоря для статей ---------- */
add_filter('the_content', function ($html) {
    if (!is_singular('spravochnik') || !in_the_loop() || !is_main_query()) return $html;
    $toc = array(); $n = 0;
    $html = preg_replace_callback('#<h2([^>]*)>(.*?)</h2>#is', function ($m) use (&$toc, &$n) {
        $n++; $id = 's' . $n; $toc[] = array($id, wp_strip_all_tags($m[2]));
        return '<h2' . $m[1] . ' id="' . $id . '">' . $m[2] . '</h2>';
    }, $html);
    if (count($toc) >= 3) {
        $t = '<nav class="toc" aria-label="Содержание"><b>Содержание</b><ol>';
        foreach ($toc as $x) $t .= '<li><a href="#' . $x[0] . '">' . esc_html($x[1]) . '</a></li>';
        $html = $t . '</ol></nav>' . $html;
    }
    return $html;
}, 20);
// пробелы после предлогов не ломаем, но ставим lazy-loading картинок в карточках
add_filter('wp_lazy_loading_enabled', '__return_true');

/* ---------- форма запроса КП ---------- */
function hs_form($args = array()) {
    $product = isset($args['product']) ? $args['product'] : '';
    $id = 'f' . wp_rand(100, 9999);
    if (isset($_GET['kp'])) {
        if ($_GET['kp'] === '1') echo '<div class="alert alert--ok" role="status">Спасибо! Заявка принята, мы свяжемся с вами в рабочее время.</div>';
        else echo '<div class="alert alert--err" role="alert">Не удалось отправить заявку. Проверьте поля или позвоните нам.</div>';
    }
    ?>
    <form class="form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-goal="kp_submit">
        <input type="hidden" name="action" value="hs_rfq">
        <?php wp_nonce_field('hs_rfq', 'hs_nonce'); ?>
        <input type="hidden" name="src" value="<?php echo esc_attr(home_url(add_query_arg(array()))); ?>">
        <div class="hp" aria-hidden="true"><label>Сайт <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="row">
            <label>Имя<input type="text" name="name" required autocomplete="name" placeholder="Как к вам обращаться"></label>
            <label>Телефон<input type="tel" name="phone" required autocomplete="tel" placeholder="+7 ___ ___-__-__"></label>
        </div>
        <div class="row">
            <label>E-mail<input type="email" name="email" autocomplete="email" placeholder="для коммерческого предложения"></label>
            <label>Продукт, марка или ГОСТ<input type="text" name="product" value="<?php echo esc_attr($product); ?>" placeholder="например, ПФ-115, соляная кислота"></label>
        </div>
        <label>Объём и сообщение<textarea name="msg" rows="3" placeholder="Нужный объём, фасовка, город доставки"></textarea></label>
        <label class="agree"><input type="checkbox" name="agree" value="1" required> <span>Согласен на обработку персональных данных согласно <a href="<?php echo esc_url(home_url('/politika-konfidencialnosti/')); ?>" target="_blank" rel="noopener">политике конфиденциальности</a>.</span></label>
        <button class="btn btn--lg" type="submit">Запросить коммерческое предложение</button>
    </form>
    <?php
}
add_action('admin_post_nopriv_hs_rfq', 'hs_rfq_handle');
add_action('admin_post_hs_rfq', 'hs_rfq_handle');
function hs_rfq_handle() {
    $back = wp_get_referer() ? remove_query_arg('kp', wp_get_referer()) : home_url('/');
    $fail = add_query_arg('kp', '0', $back) . '#kp';
    if (!isset($_POST['hs_nonce']) || !wp_verify_nonce($_POST['hs_nonce'], 'hs_rfq')) wp_safe_redirect($fail) && exit;
    if (!empty($_POST['website'])) wp_safe_redirect(add_query_arg('kp', '1', $back)) && exit; // бот
    $ip = isset($_SERVER['REMOTE_ADDR']) ? md5($_SERVER['REMOTE_ADDR']) : 'x';
    if (get_transient('hs_rl_' . $ip)) wp_safe_redirect($fail) && exit;
    $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $prod = sanitize_text_field(wp_unslash($_POST['product'] ?? ''));
    $msg = sanitize_textarea_field(wp_unslash($_POST['msg'] ?? ''));
    $src = esc_url_raw(wp_unslash($_POST['src'] ?? ''));
    if (!$name || strlen(preg_replace('/\D/', '', $phone)) < 6 || empty($_POST['agree'])) wp_safe_redirect($fail) && exit;
    set_transient('hs_rl_' . $ip, 1, 30);
    $body = "Имя: $name\nТелефон: $phone\nE-mail: $email\nПродукт: $prod\nСообщение: $msg\nСтраница: $src\n";
    wp_insert_post(array('post_type' => 'hs_lead', 'post_status' => 'private', 'post_title' => ($prod ?: 'Заявка') . ' — ' . $name . ' ' . $phone, 'post_content' => $body));
    $to = hs_opt('rfq_to') ?: get_option('admin_email');
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    if ($email) $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    wp_mail($to, 'Запрос КП с сайта: ' . ($prod ?: 'без указания продукта'), $body, $headers);
    wp_safe_redirect(add_query_arg('kp', '1', $back) . '#kp'); exit;
}

/* ---------- мета-боксы: SEO и ТЗ из семантического ядра ---------- */
add_action('add_meta_boxes', function () {
    foreach (array('page', 'spravochnik') as $pt) {
        add_meta_box('hs_seo', 'SEO (Title, Description, H1)', 'hs_seo_box', $pt, 'normal', 'high');
        add_meta_box('hs_extra', 'Данные карточки / статьи', 'hs_extra_box', $pt, 'side');
    }
    add_meta_box('hs_tz', 'ТЗ из семантического ядра', 'hs_tz_box', 'spravochnik', 'normal', 'default');
});
function hs_seo_box($post) {
    wp_nonce_field('hs_meta', 'hs_meta_nonce');
    foreach (array('_hs_title' => 'Title (до ~70 знаков)', '_hs_h1' => 'H1 (если отличается от заголовка)', '_hs_desc' => 'Description (120–160 знаков)') as $k => $l) {
        $v = get_post_meta($post->ID, $k, true);
        echo '<p><label><b>' . esc_html($l) . '</b><br><input type="text" style="width:100%" name="' . $k . '" value="' . esc_attr($v) . '"></label></p>';
    }
}
function hs_extra_box($post) {
    $fields = array('_hs_code' => 'Код товара / марка', '_hs_price' => 'Цена, ₽ (число; пусто = по запросу)', '_hs_price_note' => 'Подпись к цене', '_hs_gost' => 'ГОСТ/ТУ', '_hs_img' => 'Имя файла фото (assets/catalog/…)', '_hs_target' => 'URL целевого товара/категории (для CTA статьи)', '_hs_expert' => 'Эксперт (ФИО, должность)');
    foreach ($fields as $k => $l) {
        $v = get_post_meta($post->ID, $k, true);
        echo '<p><label>' . esc_html($l) . '<br><input type="text" style="width:100%" name="' . $k . '" value="' . esc_attr($v) . '"></label></p>';
    }
    echo '<p><label>FAQ (JSON: [["Вопрос","Ответ"],…]) — только если вопросы есть на странице<br><textarea style="width:100%" rows="3" name="_hs_faq">' . esc_textarea(get_post_meta($post->ID, '_hs_faq', true)) . '</textarea></label></p>';
}
function hs_tz_box($post) {
    $tz = get_post_meta($post->ID, '_hs_tz', true);
    echo $tz ? wp_kses_post($tz) : '<p>ТЗ не загружено.</p>';
}
add_action('save_post', function ($id) {
    if (!isset($_POST['hs_meta_nonce']) || !wp_verify_nonce($_POST['hs_meta_nonce'], 'hs_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $id)) return;
    foreach (array('_hs_title', '_hs_h1', '_hs_desc', '_hs_code', '_hs_price', '_hs_price_note', '_hs_gost', '_hs_img', '_hs_target', '_hs_expert') as $k) {
        if (isset($_POST[$k])) update_post_meta($id, $k, sanitize_text_field(wp_unslash($_POST[$k])));
    }
    if (isset($_POST['_hs_faq'])) {
        $j = trim(wp_unslash($_POST['_hs_faq']));
        if ($j === '' || is_array(json_decode($j, true))) update_post_meta($id, '_hs_faq', $j);
    }
});

/* ---------- поиск: по названию, коду, ГОСТ и CAS, только страницы каталога и справочник ---------- */
add_action('pre_get_posts', function ($q) {
    if (is_admin() || !$q->is_main_query()) return;
    if ($q->is_search()) {
        $q->set('post_type', array('page', 'spravochnik'));
        $q->set('posts_per_page', 24);
    }
    if ($q->is_post_type_archive('spravochnik')) { $q->set('posts_per_page', 60); $q->set('orderby', 'title'); $q->set('order', 'ASC'); }
});
add_filter('posts_search', function ($search, $q) {
    global $wpdb;
    if (is_admin() || !$q->is_main_query() || !$q->is_search() || empty($q->get('s'))) return $search;
    $like = '%' . $wpdb->esc_like($q->get('s')) . '%';
    $sql = $wpdb->prepare(" AND ({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_content LIKE %s OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id={$wpdb->posts}.ID AND pm.meta_key IN ('_hs_code','_hs_gost') AND pm.meta_value LIKE %s)) ", $like, $like, $like);
    return $sql;
}, 10, 2);

/* ---------- прочее ---------- */
// разрешаем загрузку svg только администраторам
add_filter('upload_mimes', function ($m) { if (current_user_can('manage_options')) $m['svg'] = 'image/svg+xml'; return $m; });
// удаляем «Рубрики» из меню: сайт без блога
add_action('admin_menu', function () { remove_menu_page('edit.php'); remove_menu_page('edit-comments.php'); });
add_filter('excerpt_length', function () { return 28; });
add_filter('excerpt_more', function () { return '…'; });
add_filter('document_title_separator', function () { return '|'; });
/** раздел «Справочник» показываем в меню, только когда в нём есть опубликованные материалы */
function hs_has_articles() {
    $n = wp_count_posts('spravochnik');
    return $n && (int) $n->publish > 0;
}
function hs_top_nav() {
    $a = array(array('О компании', home_url('/company/')));
    if (hs_has_articles()) $a[] = array('Справочник', get_post_type_archive_link('spravochnik'));
    $a[] = array('Партнёрам', home_url('/partners/'));
    $a[] = array('Наши потребности', home_url('/kupim-bochki/'));
    $a[] = array('Контакты', home_url('/kontakty/'));
    return $a;
}
function hs_quick_nav() {
    $out = array();
    foreach (array('emali', 'gruntovki', 'kisloty', 'shhelochi', 'rastvoriteli', 'zhidkie-texnicheskie-moyushhie-sredstva', 'avtoximiya-i-avtokosmetika') as $slug) {
        $p = get_page_by_path($slug);
        if ($p) $out[] = array(get_the_title($p), get_permalink($p));
    }
    if (hs_has_articles()) $out[] = array('Справочник', get_post_type_archive_link('spravochnik'));
    return $out;
}

function hs_photo($name) { return get_template_directory_uri() . '/assets/photos/' . $name . '.jpg'; }

add_filter('language_attributes', function ($o) { return preg_replace('/lang="[^"]*"/', 'lang="ru-RU"', $o); });

/* llms.txt: краткая карта сайта для ИИ-ассистентов (ChatGPT, Claude, Алиса и др.) */
add_action('template_redirect', function () {
    if (!isset($_SERVER['REQUEST_URI']) || strtok($_SERVER['REQUEST_URI'], '?') !== '/llms.txt') return;
    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    echo "# ХимСпец

> Производитель технической химии, лакокрасочных материалов и промышленных моющих средств. Москва, с 2009 года.

";
    echo "- Телефон: " . hs_opt('phone1') . "
- E-mail: " . hs_opt('email') . "
- Адрес: " . hs_opt('addr') . "
- Время работы: " . hs_opt('hours') . "

";
    echo "## Разделы
";
    foreach (hs_top_categories() as $c) echo "- [" . $c['title'] . "](" . $c['url'] . "): " . (int) $c['n'] . " позиций
";
    echo "- [Справочник](" . get_post_type_archive_link('spravochnik') . "): свойства, применение и выбор материалов
- [Запрос КП](" . home_url('/zapros-kp/') . ")
";
    exit;
});
