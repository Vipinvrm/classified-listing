<?php
/**
 * @var WP_Query $rtcl_related_query
 * @var array    $slider_options
 * @version       1.0.0
 *
 * @author        RadiusTheme
 * @package       classified-listing/templates
 */

if ( ! $rtcl_related_query->have_posts() ) {
	return;
}

?>
<div class="related-product product-grid mt-5">
    <!-- Header -->
    <div class="row">
        <div class="col-md-12">
            <div class="section-title-wrapper">
                <div class="bg-title-wrap">
                    <span class="background-title solid"><?php echo esc_html__( 'Properties', 'homlisti' ); ?></span>
                </div>

                <div class="title-inner-wrapper">
                    <div class="top-sub-title-wrap">
                        <span class="top-sub-title">
                            <i class="fas fa-circle" aria-hidden="true"></i>
                            <?php echo esc_html__( 'Similar Properties', 'homlisti' ); ?>
                        </span>
                    </div>
                    <h2 class="main-title"><?php echo esc_html__( 'Related Properties', 'homlisti' ); ?></h2>
                </div>

              <?php
$categories = get_the_terms( get_the_ID(), 'rtcl_category' );
$archive_url = get_post_type_archive_link( 'rtcl_listing' );
?>

<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
    <?php foreach ( $categories as $category ) : ?>
        <?php
        $button_url = add_query_arg(
            array(
                'rtcl_category' => $category->slug,
                'rtcl_location' => '',
                's'             => '',
            ),
            $archive_url
        );
        ?>
        <a class="title-link-button rt-animation-btn" href="<?php echo esc_url( $button_url ); ?>">
            All Properties
        </a>
    <?php endforeach; ?>
<?php else : ?>
    <a class="title-link-button rt-animation-btn" href="<?php echo esc_url( $archive_url ); ?>">
        <?php echo esc_html__( 'All Properties', 'homlisti' ); ?>
    </a>
<?php endif; ?>
						
						
			
            </div>
        </div>
    </div>

    <!-- Properties Content -->
    <div class="row">
		<?php
		global $post;
		while ( $rtcl_related_query->have_posts() ):
			$rtcl_related_query->the_post();
			$listing = rtcl()->factory->get_listing( get_the_ID() );
			?>
            <div class="col-lg-4 col-md-6">
                <div class="product-box style2">
					<?php do_action( 'rtcl_listing_loop_item_start' ); ?>
					<?php do_action( 'rtcl_listing_loop_item' ); ?>
                </div>
            </div>
		<?php endwhile;
		wp_reset_postdata();
		?>
    </div>
</div>