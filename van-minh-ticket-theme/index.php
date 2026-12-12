<?php get_header(); ?>
<main id="main-content" class="container content-main">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'content-card' ); ?>><h1><?php the_title(); ?></h1><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?><div class="entry-content"><?php the_content(); ?></div></article>
	<?php endwhile; the_posts_pagination(); else : ?><div class="content-card"><h1><?php esc_html_e( 'Chưa có nội dung', 'van-minh-ticket' ); ?></h1><p><?php esc_html_e( 'Nội dung bạn tìm kiếm chưa được đăng.', 'van-minh-ticket' ); ?></p></div><?php endif; ?>
</main>
<?php get_footer(); ?>
