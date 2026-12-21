<?php
/** Single article layout for the Văn Minh site. */
get_header();
?>
<main id="main-content" class="article-page">
	<?php while ( have_posts() ) : the_post();
		$article_categories = get_the_category();
		$article_category = ! empty( $article_categories ) ? $article_categories[0] : null;
		$vehicle_rows = false;
		if ( function_exists( 'get_field_objects' ) ) {
			$article_custom_fields = get_field_objects( get_the_ID() );
			if ( is_array( $article_custom_fields ) ) {
				foreach ( $article_custom_fields as $article_custom_field ) {
					if ( isset( $article_custom_field['label'] ) && 'thong-tin' === sanitize_title( $article_custom_field['label'] ) ) {
						$vehicle_rows = isset( $article_custom_field['value'] ) ? $article_custom_field['value'] : false;
						break;
					}
				}
			}
		}
		if ( false === $vehicle_rows && function_exists( 'get_field' ) ) { $vehicle_rows = get_field( 'thong_tin', get_the_ID() ); }
		if ( false === $vehicle_rows ) { $vehicle_rows = get_post_meta( get_the_ID(), 'thong_tin', true ); }
		if ( ! is_array( $vehicle_rows ) ) { $vehicle_rows = array(); }
	?>
	<article <?php post_class( 'article-detail' ); ?>>
		<nav class="article-breadcrumb" aria-label="Đường dẫn">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a><span aria-hidden="true">»</span>
			<?php if ( $article_category ) : ?><a href="<?php echo esc_url( get_category_link( $article_category->term_id ) ); ?>"><?php echo esc_html( $article_category->name ); ?></a><?php else : ?><span>Tin tức</span><?php endif; ?>
			<span aria-hidden="true">»</span><span aria-current="page"><?php the_title(); ?></span>
		</nav>
		<div class="article-shell">
			<header class="article-header">
				<h1><?php the_title(); ?></h1>
				<div class="article-rating"><span>Đánh giá:</span><span class="article-rating-stars" aria-label="5 trên 5 sao">★★★★★</span></div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?><figure class="article-featured-image"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></figure><?php endif; ?>
			<?php if ( $vehicle_rows ) : ?>
				<aside class="article-vehicle-card" aria-label="Thông tin xe">
					<dl>
						<?php foreach ( $vehicle_rows as $vehicle_row ) :
							$vehicle_icon = isset( $vehicle_row['icon'] ) ? $vehicle_row['icon'] : '';
							$vehicle_title = isset( $vehicle_row['title'] ) ? $vehicle_row['title'] : '';
							$vehicle_text = isset( $vehicle_row['text'] ) ? $vehicle_row['text'] : '';
							if ( '' === trim( (string) $vehicle_title ) && '' === trim( (string) $vehicle_text ) ) { continue; }
						?>
						<div class="article-vehicle-row"><span class="article-vehicle-icon" aria-hidden="true"><?php echo wp_kses( $vehicle_icon, array( 'i' => array( 'class' => true, 'aria-hidden' => true ) ) ); ?></span><dt><?php echo esc_html( $vehicle_title ); ?></dt><dd><?php echo esc_html( $vehicle_text ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
					<a class="article-call-button" href="tel:1900575725">Gọi ngay 1900 57 57 25</a>
					<a class="article-call-button" href="tel:0941859966">Gọi ngay 0941 859 966</a>
				</aside>
			<?php endif; ?>
			<div class="article-body entry-content"><?php the_content(); ?></div>
		</div>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>