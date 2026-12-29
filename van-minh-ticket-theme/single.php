<?php
/** Single article layout for the Van Minh site. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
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
		$vehicle_icon_shapes = array(
			'fa-tachometer-alt-slow' => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="2.2"/><path d="M12 3.5v6.3m0 4.4v6.3M3.5 12h6.3m4.4 0h6.3"/>',
			'fa-car' => '<path d="m4 14 1.5-5a2 2 0 0 1 1.9-1.4h9.2a2 2 0 0 1 1.9 1.4L20 14v5h-2v-2H6v2H4v-5Z"/><path d="M5.2 13h13.6M7 16h.01M17 16h.01"/>',
			'fa-users' => '<circle cx="9" cy="8" r="2.5"/><circle cx="17" cy="9" r="2"/><path d="M3.8 18a5.2 5.2 0 0 1 10.4 0v1H3.8v-1Zm11.2 1v-1a4.2 4.2 0 0 0-1.4-3.1 4 4 0 0 1 6.6 3V19H15Z"/>',
			'fa-tag' => '<path d="M12 3 21 12l-9 9-9-9V3h9Z"/><circle cx="8" cy="8" r="1"/>',
			'fa-palette' => '<path d="M12 3a9 9 0 1 0 0 18h1.2a2 2 0 0 0 1.5-3.3 1.5 1.5 0 0 1 1.1-2.5H18a3 3 0 0 0 3-3A9 9 0 0 0 12 3Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7.5" r="1"/><circle cx="15" cy="8" r="1"/>',
			'fa-usd-square' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M12 7v10m3-7.5c-.6-.8-1.5-1.2-3-1.2-1.7 0-2.8.8-2.8 2s1 1.8 2.8 2.2 2.8 1 2.8 2.2-1.1 2-2.8 2c-1.4 0-2.5-.5-3.2-1.4"/>',
			'fa-circle-info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/>',
		);
		$vehicle_icons_by_title = array( 'hang-xe' => 'fa-tachometer-alt-slow', 'kieu-xe' => 'fa-car', 'so-cho' => 'fa-users', 'doi-xe' => 'fa-tag', 'mau-xe' => 'fa-palette', 'gia-tu' => 'fa-usd-square' );
	?>
	<article <?php post_class( 'article-detail' ); ?>>
		<nav class="article-breadcrumb" aria-label="Đường dẫn">
			<a class="article-home-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><svg class="article-home-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Trang chủ</span></a><span aria-hidden="true">»</span>
			<?php if ( $article_category ) : ?><a href="<?php echo esc_url( get_category_link( $article_category->term_id ) ); ?>"><?php echo esc_html( $article_category->name ); ?></a><?php else : ?><span>Tin tức</span><?php endif; ?>
			<span aria-hidden="true">»</span><a aria-current="page" href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a>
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
			$vehicle_icon_key = '';
			if ( preg_match( '/\bfa-[a-z0-9-]+\b/i', (string) $vehicle_icon, $icon_match ) ) { $vehicle_icon_key = strtolower( $icon_match[0] ); }
			if ( ! isset( $vehicle_icon_shapes[ $vehicle_icon_key ] ) ) { $vehicle_icon_key = isset( $vehicle_icons_by_title[ sanitize_title( $vehicle_title ) ] ) ? $vehicle_icons_by_title[ sanitize_title( $vehicle_title ) ] : 'fa-circle-info'; }
							if ( '' === trim( (string) $vehicle_title ) && '' === trim( (string) $vehicle_text ) ) { continue; }
						?>
						<div class="article-vehicle-row"><span class="article-vehicle-icon" aria-hidden="true"><?php echo '<svg viewBox="0 0 24 24">' . $vehicle_icon_shapes[ $vehicle_icon_key ] . '</svg>'; ?></span><dt><?php echo esc_html( $vehicle_title ); ?></dt><dd><?php echo esc_html( $vehicle_text ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
					<a class="article-call-button" href="tel:1900575725">Gọi ngay 1900 57 57 25</a>
					<a class="article-call-button article-zalo-button" href="https://zalo.me/2790028924321259756" target="_blank" rel="noopener noreferrer"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Zalo.png' ); ?>" alt="">Chat Zalo</a>
				</aside>
			<?php endif; ?>
			<div class="article-body entry-content"><?php the_content(); ?></div>
		</div>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>