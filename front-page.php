<?php get_header(); ?>
<section class="hero sec-lg<?php echo dl_get('hero_image') ? '' : ' solo'; ?>"><div class="wrap">
<div><p class="eyebrow"><?php echo esc_html(dl_get('hero_eyebrow')); ?></p><h1><?php echo esc_html(dl_get('hero_title')); ?></h1><p class="lead"><?php echo esc_html(dl_get('hero_text')); ?></p>
<div class="actions"><a class="btn" href="#contact">Записаться на консультацию</a><a class="textlink" href="tel:<?php echo esc_attr(dl_tel()); ?>" data-goal="phone"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>Позвонить</a></div>
<p class="trust"><?php echo esc_html(dl_get('hero_trust')); ?></p></div>
<?php if (dl_get('hero_image')) : ?><div class="photo"><img src="<?php echo esc_url(dl_get('hero_image')); ?>" width="800" height="600" fetchpriority="high" alt="Лаборатория «Фэмили Лаб»"></div><?php endif; ?>
</div></section>

<?php if (dl_get('facts')) : ?><section class="facts-sec" aria-label="Преимущества"><div class="wrap"><ul class="facts"><?php foreach (dl_lines('facts', 2) as $p) : ?><li><h2 class="h3"><?php echo esc_html($p[0]); ?></h2><p><?php echo esc_html($p[1]); ?></p></li><?php endforeach; ?></ul></div></section><?php endif; ?>

<section id="gnathology" class="alt"><div class="wrap">
<div class="sec-head"><h2>Зачем нужно гнатологическое исследование</h2></div>
<?php if (dl_get('gnath_image')) : ?><div class="photo wide"><img src="<?php echo esc_url(dl_get('gnath_image')); ?>" alt="Гнатологическое исследование" loading="lazy" width="1200" height="675"></div><?php endif; ?>
<ol class="steps3">
<li><h3>Что оцениваем</h3><p>Движения нижней челюсти, особенности смыкания зубов и состояние височно-нижнечелюстного сустава.</p></li>
<li><h3>Какие данные получаем</h3><p>Сведения о том, как двигается нижняя челюсть пациента и как смыкаются зубы.</p></li>
<li><h3>Как используем при изготовлении</h3><p>Полученные данные помогают учитывать движения нижней челюсти при проектировании конструкции.</p></li>
</ol></div></section>

<section><div class="wrap"><div class="sec-head"><h2>Консультации для врачей</h2></div>
<div class="duo"><div><h3>Планируется новая конструкция</h3><p>Обсудим клиническую задачу, подберём конструкцию и материалы.</p><a class="btn ghost" href="#contact" data-topic="Новая работа">Обсудить задачу</a></div>
<div><h3>У пациента уже есть протез</h3><p>Оценим состояние протеза и расскажем о возможностях дальнейшего протезирования.</p><a class="btn ghost" href="#contact" data-topic="Протез пациента">Обсудить протез</a></div></div></div></section>

<section id="about" class="alt"><div class="wrap two<?php echo dl_get('about_image') ? '' : ' solo'; ?>">
<div><h2>О лаборатории</h2><?php foreach (preg_split('/\n\s*\n/', (string) dl_get('about_text')) as $par) { if (trim($par)) echo '<p>' . esc_html(trim($par)) . '</p>'; } ?><?php foreach (dl_lines('about_quote', 2) as $p) : ?><blockquote class="quote"><p><?php echo esc_html($p[0]); ?></p><footer><?php echo esc_html($p[1]); ?></footer></blockquote><?php endforeach; ?></div>
<?php if (dl_get('about_image')) : ?><div class="photo"><img src="<?php echo esc_url(dl_get('about_image')); ?>" alt="Команда и рабочее место «Фэмили Лаб»" loading="lazy" width="800" height="600"></div><?php endif; ?></div>
<?php if (dl_get('team')) : ?><div class="wrap"><h3 class="mt">Команда</h3><ul class="gallery team"><?php foreach (dl_lines('team', 4) as $p) : ?><li><img src="<?php echo esc_url($p[0]); ?>" alt="<?php echo esc_attr($p[1]); ?>" loading="lazy" width="320" height="240"><strong><?php echo esc_html($p[1]); ?></strong><span><?php echo esc_html($p[2]); ?></span><small><?php echo esc_html($p[3]); ?></small></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if (dl_get('docs')) : ?><div class="wrap"><h3 class="mt">Документы</h3><ul class="gallery docs"><?php foreach (dl_lines('docs', 2) as $p) : ?><li><figure><img src="<?php echo esc_url($p[0]); ?>" alt="<?php echo esc_attr($p[1]); ?>" loading="lazy" width="400" height="300"><figcaption><?php echo esc_html($p[1]); ?></figcaption></figure></li><?php endforeach; ?></ul></div><?php endif; ?>
</section>

<section id="materials" class="band"><div class="wrap two">
<div><h2>Candulor и технологии</h2>
<p>При изготовлении функциональных протезов мы применяем композитный зубной гарнитур Candulor швейцарского производства.</p>
<?php if (dl_get('candulor_image')) : ?><div class="photo"><img src="<?php echo esc_url(dl_get('candulor_image')); ?>" alt="Используемые материалы" loading="lazy" width="800" height="600"></div><?php endif; ?>
<?php foreach (dl_lines('technologies', 2) as $p) : ?><p class="tech"><strong><?php echo esc_html($p[0]); ?>.</strong> <?php echo esc_html($p[1]); ?></p><?php endforeach; ?>
<?php if (dl_get('candulor_url')) : ?><p class="source"><a href="<?php echo esc_url(dl_get('candulor_url')); ?>" rel="noopener" target="_blank">Источник: сайт производителя Candulor</a></p><?php endif; ?></div>
<ul class="points"><?php foreach (dl_lines('candulor_points', 2) as $p) : ?><li><strong><?php echo esc_html($p[0]); ?></strong><span><?php echo esc_html($p[1]); ?></span></li><?php endforeach; ?></ul>
</div></section>

<?php if (dl_get('works')) : ?><section id="works"><div class="wrap"><div class="sec-head"><h2>Примеры работ</h2></div>
<?php foreach (dl_lines('works', 8) as $p) : ?><article class="case">
<div class="photo"><img src="<?php echo esc_url($p[0]); ?>" alt="<?php echo esc_attr($p[1]); ?>" loading="lazy" width="800" height="600"></div>
<div><h3><?php echo esc_html($p[1]); ?></h3><dl><dt>Задача</dt><dd><?php echo esc_html($p[2]); ?></dd><dt>Решение</dt><dd><?php echo esc_html($p[3]); ?></dd><dt>Материалы</dt><dd><?php echo esc_html($p[4]); ?></dd></dl></div>
<?php if ($p[5] !== '' || $p[6] !== '' || $p[7] !== '') : ?><div class="case-det"><?php foreach ([5, 6, 7] as $k) { if ($p[$k] !== '') echo '<img src="' . esc_url($p[$k]) . '" alt="' . esc_attr($p[1] . ', деталь') . '" loading="lazy" width="400" height="300">'; } ?></div><?php endif; ?>
</article><?php endforeach; ?></div></section><?php endif; ?>

<section id="services" class="alt"><div class="wrap"><div class="sec-head"><h2>Основные направления работы лаборатории</h2></div>
<?php $srv = dl_lines('services', 2); ?>
<?php if ($srv) : $p = $srv[0]; ?><div class="main-dir"><h3><?php echo esc_html($p[0]); ?></h3><p><?php echo esc_html($p[1]); ?></p><a class="btn" href="#contact" data-topic="Новая работа" data-note="<?php echo esc_attr($p[0]); ?>">Обсудить эту услугу</a></div><?php endif; ?>
<?php if (count($srv) > 1) : ?><h3 class="mt">Дополнительные направления</h3>
<div class="dirs"><?php foreach (array_slice($srv, 1) as $p) : ?><details class="dir"><summary><?php echo esc_html($p[0]); ?></summary><p><?php echo esc_html($p[1]); ?></p><a class="btn ghost" href="#contact" data-topic="Новая работа" data-note="<?php echo esc_attr($p[0]); ?>">Обсудить эту услугу</a></details><?php endforeach; ?></div><?php endif; ?>
</div></section>

<section id="process"><div class="wrap"><div class="sec-head"><h2>Как проходит работа</h2></div>
<ol class="steps">
<li><h3>Консультация и постановка задачи</h3><p>Обсуждаем клиническую ситуацию и ожидаемый результат.</p></li>
<li><h3>Исследование и выбор конструкции</h3><p>Проводим необходимое исследование, выбираем конструкцию и материалы.</p></li>
<li><h3>Изготовление в лаборатории</h3><p>Изготавливаем протез по согласованному плану.</p></li>
<li><h3>Проверка и передача работы</h3><p>Проверяем работу и передаём готовую конструкцию.</p></li>
</ol></div></section>

<?php if (dl_get('reviews')) : ?><section id="reviews" class="alt"><div class="wrap"><div class="sec-head"><h2>Отзывы</h2></div><ul class="reviews"><?php foreach (dl_lines('reviews', 3) as $p) : ?><li><blockquote><p><?php echo esc_html($p[0]); ?></p><footer><?php echo esc_html($p[1]); ?><?php if ($p[2] !== '') echo ', ' . esc_html($p[2]); ?></footer></blockquote></li><?php endforeach; ?></ul></div></section><?php endif; ?>

<section id="faq"<?php echo dl_get('reviews') ? '' : ' class="alt"'; ?>><div class="wrap two"><h2>Вопросы</h2><div class="faq"><?php foreach (dl_lines('faq', 2) as $p) : ?><details><summary><?php echo esc_html($p[0]); ?></summary><p><?php echo esc_html($p[1]); ?></p></details><?php endforeach; ?></div></div></section>

<section id="contact"><div class="wrap two">
<div><h2>Контакты</h2><p>Пациентов мы принимаем только через лечащих врачей.</p><h3 class="h4">Связаться</h3><div class="cbtns"><a class="btn" href="tel:<?php echo esc_attr(dl_tel()); ?>" data-goal="phone"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>Позвонить</a><a class="btn ghost" href="<?php echo esc_url(dl_tg()); ?>" data-goal="telegram"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 4L3 11l6 2.5L11 20l3-4 5 4z"/></svg>Telegram</a><?php if (dl_get('max')) : ?><a class="btn ghost" href="<?php echo esc_url(dl_get('max')); ?>" data-goal="max"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg>Max</a><?php endif; ?></div>
<ul class="contact-list">
<?php if (dl_get('email')) : ?><li><span>Email</span><a href="<?php echo esc_url('mailto:' . dl_get('email')); ?>"><?php echo esc_html(dl_get('email')); ?></a></li><?php endif; ?>
<?php if (dl_get('vk')) : ?><li><span>ВКонтакте</span><a href="<?php echo esc_url(dl_get('vk')); ?>" rel="noopener" target="_blank">Наша группа</a></li><?php endif; ?>
<?php if (dl_get('address')) : ?><li><span>Адрес</span><strong><?php echo esc_html(dl_get('address')); ?></strong><br><a href="<?php echo esc_url('https://yandex.ru/maps/?rtext=~' . rawurlencode(dl_get('address'))); ?>" rel="noopener" target="_blank">Построить маршрут</a></li><?php endif; ?>
<?php if (dl_get('hours')) : ?><li><span>График работы</span><strong><?php echo esc_html(dl_get('hours')); ?></strong></li><?php endif; ?>
<?php if (dl_get('howto')) : ?><li><span>Как добраться</span><strong><?php echo esc_html(dl_get('howto')); ?></strong></li><?php endif; ?>
</ul>
<?php if (dl_get('map')) : ?><iframe class="map" src="<?php echo esc_url(dl_get('map')); ?>" title="Карта проезда" loading="lazy"></iframe><?php endif; ?></div>
<div><form class="lead-form" id="lead-form" novalidate method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" <?php if (isset($_GET['sent'])) echo 'hidden'; ?>><h3>Записаться на консультацию</h3>
<div class="notice err" id="form-error" role="alert" <?php if (!isset($_GET['err'])) echo 'hidden'; ?>>Не получилось отправить. Проверьте поля или позвоните нам.</div><input type="hidden" name="action" value="dl_form"><?php wp_nonce_field('dl_form', 'dl_n'); ?><input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
<div class="field"><label for="f-topic">Тема обращения</label><select id="f-topic" name="topic"><option>Новая работа</option><option>Протез пациента</option><option>Сотрудничество</option><option>Другое</option></select></div>
<div class="field"><label for="f-name">Имя</label><input id="f-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name"><p class="err" id="e-name" hidden></p></div>
<div class="field"><label for="f-clinic">Клиника или практика (необязательно)</label><input id="f-clinic" name="clinic" type="text" autocomplete="organization"></div>
<div class="field"><label for="f-phone">Телефон</label><input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required aria-describedby="h-phone e-phone"><p class="hint" id="h-phone">Формат: +7 (912) 345-67-89</p><p class="err" id="e-phone" hidden></p></div>
<div class="field"><label for="f-way">Удобный способ связи</label><select id="f-way" name="way"><option value="">Не важно</option><option>Звонок</option><option>Telegram</option><?php if (dl_get('max')) : ?><option>Max</option><?php endif; ?></select></div>
<div class="field"><label for="f-msg">Комментарий</label><textarea id="f-msg" name="message" rows="3"></textarea><p class="hint">Не присылайте через форму персональные данные пациентов, медицинские документы и фотографии.</p></div>
<div class="field check"><input id="f-consent" name="consent" type="checkbox" aria-describedby="e-consent"><label for="f-consent">Я согласен(на) на обработку персональных данных и ознакомлен(а) с <a href="<?php echo esc_url(get_privacy_policy_url() ?: '#'); ?>" target="_blank" rel="noopener">политикой конфиденциальности</a></label></div><p class="err" id="e-consent" hidden></p>
<button class="btn" type="submit">Отправить заявку</button><p class="hint"><?php echo esc_html(dl_get('reply_note')); ?></p></form>
<div class="success" id="success" role="status" tabindex="-1" <?php if (!isset($_GET['sent'])) echo 'hidden'; ?>><h3>Заявка отправлена</h3><p>Заявка получена, ответим по указанному номеру. <?php echo esc_html(dl_get('reply_note')); ?></p><p>Если вопрос срочный, позвоните: <a href="tel:<?php echo esc_attr(dl_tel()); ?>"><?php echo esc_html(dl_get('phone')); ?></a></p></div></div>
</div></section>
<?php get_footer(); ?>
