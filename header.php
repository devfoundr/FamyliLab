<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Перейти к содержанию</a>
<header class="site-header"><div class="wrap">
<a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php if (has_custom_logo()) { echo wp_get_attachment_image(get_theme_mod('custom_logo'), 'full'); } else { echo '<img class="logo" src="' . esc_url(get_template_directory_uri() . '/assets/img/logo.png') . '" alt="' . esc_attr(get_bloginfo('name')) . '" width="307" height="52">'; } ?></a>
<a class="head-call btn ghost" href="tel:<?php echo esc_attr(dl_tel()); ?>" data-goal="phone"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg><span>Позвонить</span></a>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="nav">Меню</button>
<nav class="main-nav" id="nav" aria-label="Главное меню"><?php dl_menu(); ?></nav>
<a class="head-phone" href="tel:<?php echo esc_attr(dl_tel()); ?>" data-goal="phone"><?php echo esc_html(dl_get('phone')); ?></a>
<a class="btn head-cta" href="<?php echo esc_url(home_url('/#contact')); ?>">Записаться</a>
</div></header>
<main id="main">
