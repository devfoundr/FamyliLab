<?php get_header(); ?>
<div class="wrap"><div class="content">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
	<article <?php post_class('entry'); ?>>
		<?php if (is_singular()) : ?>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		<?php else : ?>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
			<a class="more" href="<?php the_permalink(); ?>">Читать дальше</a>
		<?php endif; ?>
	</article>
<?php endwhile; the_posts_pagination(); else : ?>
	<h1>Страница не найдена</h1>
	<p>Такой страницы нет. <a href="<?php echo esc_url(home_url('/')); ?>">Вернуться на главную</a></p>
<?php endif; ?>
</div></div>
<?php get_footer(); ?>
