<?php
if (!defined('ABSPATH')) exit;

function dl_fields() {
	return [
		'phone' => ["Телефон", "8 (986) 762-91-70", 'text'],
		'email' => ["Email (на него приходят заявки)", "familylab@bk.ru", 'text'],
		'tg' => ["Ссылка на Telegram (если пусто — по номеру телефона)", "", 'text'],
		'max' => ["Ссылка на Max (если пусто — кнопка скрыта)", "", 'text'],
		'vk' => ["Ссылка на группу ВКонтакте", "https://vk.ru/familylabnn", 'text'],
		'address' => ["Адрес", "Нижний Новгород, ул. Интернациональная, д. 100", 'text'],
		'hours' => ["График работы (если пусто — не показывается)", "", 'text'],
		'howto' => ["Как добраться, парковка (если пусто — не показывается)", "", 'text'],
		'map' => ["Карта: вставьте код iframe из Яндекс.Карт целиком или только адрес из src", "", 'text'],
		'reply_note' => ["Что обещаем после заявки", "Мы свяжемся с вами в рабочее время.", 'text'],
		'legal' => ["Реквизиты для подвала (ИП/ООО, ИНН, ОГРН, лицензия) — каждая с новой строки", "", 'textarea'],
		'seo_title' => ["Заголовок страницы (title)", "Гнатологическая зуботехническая лаборатория в Нижнем Новгороде — Фэмили Лаб", 'text'],
		'seo_desc' => ["Описание для поисковиков (description)", "Гнатологическая зуботехническая лаборатория в Нижнем Новгороде. Работаем со стоматологами и клиниками: функциональные протезы после гнатологического исследования, консультации по выбору конструкции.", 'text'],
		'metrika' => ["Номер счётчика Яндекс Метрики (необязательно)", "", 'text'],
		'hero_eyebrow' => ["Надзаголовок на главной", "Гнатологическая зуботехническая лаборатория · Нижний Новгород", 'text'],
		'hero_title' => ["Заголовок на главной", "Функциональные протезы, рассчитанные на движения челюсти пациента", 'text'],
		'hero_text' => ["Подзаголовок на главной", "Работаем со стоматологами и клиниками. Изготавливаем протезы после гнатологического исследования и консультируем по выбору конструкции.", 'textarea'],
		'hero_trust' => ["Строка доверия под кнопками", "Консультируем по новому и уже имеющемуся протезу", 'text'],
		'hero_image' => ["Фото на первом экране 4:3 (техник за работой, артикулятор, модель; если пусто — первый экран без фото)", "", 'image'],
		'facts' => ["Три преимущества: «Заголовок | Описание»", "Гнатологическое исследование | Учитываем движения нижней челюсти и особенности смыкания зубов.\nИндивидуальное изготовление | Подбираем конструкцию и материалы под конкретную задачу.\nСистема Candulor | Применяем композитный зубной гарнитур швейцарского производства.", 'textarea'],
		'gnath_image' => ["Фото исследования или работы с артикулятором (если пусто — не показывается)", "", 'image'],
		'about_text' => ["О лаборатории (абзацы через пустую строку)", "«Фэмили Лаб» — зуботехническая лаборатория в Нижнем Новгороде, которая работает со стоматологами и клиниками. Мы специализируемся на гнатологическом и функциональном протезировании.\n\nПеред изготовлением учитываем результаты гнатологического исследования и обсуждаем клиническую задачу с врачом.", 'textarea'],
		'about_quote' => ["Цитата руководителя или ведущего техника: «Цитата | Имя, должность»", "", 'textarea'],
		'about_image' => ["Фото команды или рабочего места 4:3 (если пусто — не показывается)", "", 'image'],
		'team' => ["Команда: «URL фото | Имя | Роль | Стаж»", "", 'textarea'],
		'docs' => ["Документы, сертификаты: «URL фото | Подпись»", "", 'textarea'],
		'candulor_points' => ["Candulor, тезисы: «Заголовок | Описание»", "Для функциональных протезов | Гарнитур применяется в протезах, которые мы изготавливаем после гнатологического исследования.\nИндивидуальный подбор | Подбираем зубной гарнитур и вариант конструкции с учётом задачи пациента.\nШвейцарское производство | Гарнитур Candulor производится в Швейцарии.", 'textarea'],
		'candulor_image' => ["Фото используемых материалов (если пусто — не показывается)", "", 'image'],
		'candulor_url' => ["Сайт производителя Candulor (проверьте ссылку; выводится мелкой ссылкой-источником)", "https://www.candulor.com", 'text'],
		'technologies' => ["Технологии: «Название | Описание»", "CAD/CAM | Цифровое проектирование и изготовление конструкций.", 'textarea'],
		'works' => ["Примеры работ: «URL фото | Название | Задача | Решение | Материалы | URL детали 1 | URL детали 2 | URL детали 3» (только реальные работы)", "", 'textarea'],
		'services' => ["Направления: «Название | Описание». Первая строка — главное направление, остальные — дополнительные", "Функциональные протезы | Изготавливаем протезы после гнатологического исследования: данные о движениях нижней челюсти и смыкании зубов учитываются при проектировании конструкции.\nМеталлокерамические конструкции | Коронки и мосты с керамической облицовкой.\nБезметалловая керамика | Конструкции из E.max и диоксида циркония (ZrO₂).\nСъёмное протезирование | Бюгельные и телескопические конструкции.\nПротезирование на имплантах | Индивидуальные абатменты и балки.", 'textarea'],
		'faq' => ["Вопросы и ответы: «Вопрос | Ответ»", "Чем гнатологический подход отличается от обычной работы? | К обычной работе добавляется исследование: оцениваются движения нижней челюсти и смыкание зубов. Протез изготавливают с учётом результатов.\nЧто такое Candulor? | Candulor — композитный зубной гарнитур швейцарского производства. Мы применяем его в функциональных протезах.\nПринимаете ли вы пациентов напрямую? | Нет, пациентов мы принимаем только через лечащих врачей. Если вы пациент, обратитесь к своему стоматологу.\nМожно ли обсудить уже имеющийся протез пациента? | Да. Мы оценим состояние конструкции и расскажем о возможностях дальнейшего протезирования.\nКак обсудить работу? | Позвоните, напишите в Telegram или оставьте заявку на сайте. Мы свяжемся с вами.", 'textarea'],
		'reviews' => ["Отзывы: «Текст | Автор | Источник» (только реальные)", "", 'textarea'],
	];
}
function dl_get($k) {
	$f = dl_fields();
	return get_theme_mod('dl_' . $k, $f[$k][1] ?? '');
}
function dl_lines($k, $n = 2) {
	$out = [];
	foreach (preg_split('/\r\n|\r|\n/', (string) dl_get($k)) as $l) {
		$p = array_map('trim', explode('|', $l, $n));
		if ($p[0] === '') continue;
		$out[] = array_pad($p, $n, '');
	}
	return $out;
}
function dl_icon($i) {
	$a = [
		'<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3C5.500 3 4 5 4 7.500c0 2 1 3 1 6C5 17 6.500 21 8 21s1.500-4 4-4 2.500 4 4 4 3-4 3-7.500c0-3 1-4 1-6C20 5 18.500 3 16 3c-1.500 0-2.500 1-4 1S9.500 3 8 3z"/></svg>',
		'<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/></svg>',
		'<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h12l3 5-9 11L3 9z"/><path d="M3 9h18"/></svg>',
		'<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9c0-3 4-5 9-5s9 2 9 5v2H3z"/><path d="M7 11v3m3-3v4m4-4v4m3-4v3"/></svg>',
		'<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6v4H9z"/><path d="M8 9h8M9 12h6M10 15h4M11 18h2"/></svg>',
		'<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="6" width="12" height="12" rx="1"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></svg>'
	];
	return $a[$i % count($a)];
}
function dl_tel() {
	$d = preg_replace('/\D/', '', dl_get('phone'));
	if (strlen($d) == 11 && $d[0] == '8') $d = '7' . substr($d, 1);
	return '+' . $d;
}
function dl_tg() { return dl_get('tg') ?: 'https://t.me/' . dl_tel(); }

/* Карта: принимаем и весь код iframe, и просто ссылку */
function dl_sanitize_map($v) {
	$v = trim((string) $v);
	if (preg_match('/src=["\']([^"\']+)["\']/i', $v, $m)) $v = html_entity_decode($m[1]);
	return esc_url_raw($v);
}

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('custom-logo', ['height' => 60, 'width' => 220, 'flex-width' => true, 'flex-height' => true]);
	add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
	register_nav_menu('main', 'Главное меню');
});

add_action('init', function () {
	register_post_type('dl_lead', [
		'labels' => ['name' => 'Заявки', 'singular_name' => 'Заявка'],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt',
		'supports' => ['title', 'editor'], 'capability_type' => 'post', 'map_meta_cap' => true,
	]);
});

add_action('wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get('Version');
	wp_enqueue_style('dental-lab', get_stylesheet_uri(), [], $v);
	wp_enqueue_script('dental-lab', get_template_directory_uri() . '/assets/main.js', [], $v, true);
});

/* Сайт целиком на русском: если в WP выбран другой язык админки, атрибут lang всё равно должен быть ru */
add_filter('language_attributes', function ($o) { return preg_replace('/lang="[^"]*"/', 'lang="ru-RU"', $o); });

add_filter('pre_get_document_title', function ($t) { return is_front_page() && dl_get('seo_title') ? dl_get('seo_title') : $t; });

add_action('wp_head', function () {
	$ym = preg_replace('/\D/', '', dl_get('metrika'));
	if ($ym) {
		echo '<script>window.dlYm=' . (int) $ym . ';(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,"script","https://mc.yandex.ru/metrika/tag.js","ym");ym(' . (int) $ym . ',"init",{clickmap:true,trackLinks:true,accurateTrackBounce:true});</script>' . "\n";
	}
	if (!has_site_icon()) echo '<link rel="icon" type="image/png" href="' . esc_url(get_template_directory_uri() . '/assets/img/favicon.png') . '">' . "\n";
	if (!is_front_page()) return;
	$img = dl_get('hero_image') ?: (has_custom_logo() ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : get_template_directory_uri() . '/assets/img/og.png');
	echo '<meta name="description" content="' . esc_attr(dl_get('seo_desc')) . '">' . "\n";
	echo '<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU"><meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '"><meta property="og:title" content="' . esc_attr(dl_get('seo_title')) . '"><meta property="og:description" content="' . esc_attr(dl_get('seo_desc')) . '"><meta property="og:url" content="' . esc_url(home_url('/')) . '">';
	if ($img) echo '<meta property="og:image" content="' . esc_url($img) . '">';
	echo "\n";
	if (dl_get('address')) {
		/* город уже указан отдельным полем — убираем его из начала адреса, чтобы не дублировался */
		$street = trim(preg_replace('/^\s*(г\.?\s*)?Нижний\s+Новгород\s*,?\s*/iu', '', dl_get('address')));
		$ld = ['@context' => 'https://schema.org', '@type' => 'LocalBusiness', 'name' => get_bloginfo('name'), 'url' => home_url('/'), 'telephone' => dl_tel(), 'email' => dl_get('email'), 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Нижний Новгород', 'streetAddress' => $street ?: dl_get('address'), 'addressCountry' => 'RU']];
		if (dl_get('vk')) $ld['sameAs'] = [dl_get('vk')];
		if ($img) $ld['image'] = $img;
		echo '<script type="application/ld+json">' . wp_json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
	}
});

add_action('customize_register', function ($c) {
	$c->add_section('dl', ['title' => 'Зуботехническая лаборатория', 'priority' => 30]);
	foreach (dl_fields() as $k => $f) {
		$img = $f[2] === 'image';
		if ($k === 'map') $cb = 'dl_sanitize_map';
		elseif ($img) $cb = 'esc_url_raw';
		elseif ($f[2] === 'textarea') $cb = 'sanitize_textarea_field';
		else $cb = 'sanitize_text_field';
		$c->add_setting('dl_' . $k, ['default' => $f[1], 'sanitize_callback' => $cb]);
		if ($img) $c->add_control(new WP_Customize_Image_Control($c, 'dl_' . $k, ['label' => $f[0], 'section' => 'dl']));
		else $c->add_control('dl_' . $k, ['label' => $f[0], 'section' => 'dl', 'type' => $f[2]]);
	}
});

function dl_menu() {
	if (has_nav_menu('main')) { wp_nav_menu(['theme_location' => 'main', 'container' => false]); return; }
	$h = esc_url(home_url('/'));
	$items = ['gnathology' => 'Гнатология', 'about' => 'О лаборатории', 'materials' => 'Материалы', 'services' => 'Направления', 'faq' => 'Вопросы', 'contact' => 'Контакты'];
	echo '<ul>';
	foreach ($items as $id => $t) echo '<li><a href="' . $h . '#' . $id . '">' . esc_html($t) . '</a></li>';
	echo '</ul>';
}

function dl_handle_form() {
	$ajax = !empty($_POST['ajax']);
	$back = remove_query_arg(['sent', 'err'], wp_get_referer() ?: home_url('/'));
	$fail = function ($m) use ($ajax, $back) {
		if ($ajax) wp_send_json(['ok' => false, 'message' => $m]);
		wp_safe_redirect(add_query_arg('err', 1, $back) . '#contact');
		exit;
	};
	if (!isset($_POST['dl_n']) || !wp_verify_nonce($_POST['dl_n'], 'dl_form')) $fail('Не удалось отправить форму. Обновите страницу и попробуйте ещё раз.');
	if (!empty($_POST['website'])) { if ($ajax) wp_send_json(['ok' => true]); wp_safe_redirect($back); exit; }
	$name   = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
	$phone  = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
	$topic  = sanitize_text_field(wp_unslash($_POST['topic'] ?? ''));
	$way    = sanitize_text_field(wp_unslash($_POST['way'] ?? ''));
	$clinic = sanitize_text_field(wp_unslash($_POST['clinic'] ?? ''));
	$msg    = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
	if (!$name || strlen(preg_replace('/\D/', '', $phone)) < 10 || empty($_POST['consent'])) $fail('Проверьте имя, телефон и отметку согласия.');
	$body = "Имя: $name\nКлиника: " . ($clinic ?: 'не указана') . "\nТелефон: $phone\nТема: " . ($topic ?: 'не указана') . "\nУдобный способ связи: " . ($way ?: 'не указан') . "\n\n$msg\n\nСогласие на обработку персональных данных: да";

	/* Сначала письмо, потом сохраняем заявку. Если письмо не ушло — заявка всё равно в админке, с пометкой ⚠ */
	$mailed = wp_mail(dl_get('email') ?: get_option('admin_email'), 'Заявка с сайта: ' . $name, $body);
	$id = wp_insert_post([
		'post_type'    => 'dl_lead',
		'post_status'  => 'private',
		'post_title'   => ($mailed ? '' : '⚠ письмо не ушло — ') . $name . ', ' . $phone,
		'post_content' => $body,
	], true);
	$saved = $id && !is_wp_error($id);

	if (!$mailed && !$saved) $fail('Не получилось отправить. Позвоните нам, пожалуйста.');
	if ($ajax) wp_send_json(['ok' => true]);
	wp_safe_redirect(add_query_arg('sent', 1, $back) . '#contact');
	exit;
}
add_action('admin_post_nopriv_dl_form', 'dl_handle_form');
add_action('admin_post_dl_form', 'dl_handle_form');
