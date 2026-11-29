</main>
<?php $h = esc_url(home_url('/')); ?>
<footer class="site-footer"><div class="wrap">
<div><a class="flogo" href="<?php echo $h; ?>"><img class="flogo-img" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo-dark.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="378" height="64" loading="lazy"></a><br><a href="tel:<?php echo esc_attr(dl_tel()); ?>"><?php echo esc_html(dl_get('phone')); ?></a><?php if (dl_get('email')) : ?><br><a href="<?php echo esc_url('mailto:' . dl_get('email')); ?>"><?php echo esc_html(dl_get('email')); ?></a><?php endif; ?><?php if (dl_get('address')) : ?><br><?php echo esc_html(dl_get('address')); ?><?php endif; ?></div>
<div><a href="<?php echo $h; ?>#gnathology">Гнатология</a><br><a href="<?php echo $h; ?>#about">О лаборатории</a><br><a href="<?php echo $h; ?>#materials">Материалы</a><br><a href="<?php echo $h; ?>#services">Направления</a><br><a href="<?php echo $h; ?>#faq">Вопросы</a><br><a href="<?php echo $h; ?>#contact">Контакты</a></div>
<div><?php if (dl_get('vk')) : ?><a href="<?php echo esc_url(dl_get('vk')); ?>" rel="noopener" target="_blank">Мы ВКонтакте</a><br><?php endif; ?><a href="<?php echo esc_url(get_privacy_policy_url() ?: '#'); ?>">Политика конфиденциальности</a><?php if (dl_get('legal')) : ?><p class="legal"><?php echo nl2br(esc_html(dl_get('legal'))); ?></p><?php endif; ?></div>
</div></footer>
<nav class="mbar" aria-label="Быстрая связь"><a href="tel:<?php echo esc_attr(dl_tel()); ?>" data-goal="phone"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>Позвонить</a><a href="<?php echo esc_url(dl_tg()); ?>" data-goal="telegram" aria-label="Написать в Telegram"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 4L3 11l6 2.5L11 20l3-4 5 4z"/></svg>Написать</a></nav>
<?php wp_footer(); ?>
</body>
</html>
