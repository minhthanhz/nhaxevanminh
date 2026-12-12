<?php get_header(); ?>
<main id="main-content" class="container content-main">
	<?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'content-card' ); ?>><span class="eyebrow">NHÀ XE VĂN MINH</span><h1><?php the_title(); ?></h1><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?><div class="entry-content"><?php the_content(); ?></div></article><?php endwhile; ?>
</main>
<?php get_footer(); ?>
