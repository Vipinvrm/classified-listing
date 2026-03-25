<?php
/**
 *Manage Listing by user
 *
 * @var WP_Query $rtcl_query
 * @package       homlisti/templates
 * @version       1.0.0
 *
 * @author        RadiusTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use Rtcl\Helpers\Functions;
use Rtcl\Helpers\Link;
use Rtcl\Helpers\Pagination;

global $post;
?>

<div class="rtcl rtcl-listings manage-listing product-grid">

    <!-- header here -->
    <div class="action-wrap mb-2 listing-search-wrapper">
        <div class="float-sm-left">
            <form action="<?php echo esc_url( Link::get_account_endpoint_url( "listings" ) ); ?>" class="form-inline">
                <label class="sr-only" for="search-ml"><?php esc_html_e( "Name", 'homlisti' ) ?></label>
                <input type="text" id="search-ml" name="u" class="form-control mb-2 mr-sm-2"
                       placeholder="<?php esc_attr_e( "Search by title", 'homlisti' ); ?>"
                       value="<?php echo isset( $_GET['u'] ) ? esc_attr( wp_unslash( $_GET['u'] ) ) : ''; ?>">
                <button type="submit"
                        class="btn btn-primary mb-2"><?php esc_html_e( "Search", 'homlisti' ); ?></button>
				<?php Functions::query_string_form_fields( null, [ 'submit', 'paged', 'u' ] ); ?>
            </form>
        </div>
        <div class="float-sm-right">
            <a href="<?php echo esc_url( Link::get_listing_form_page_link() ); ?>"
               class="btn btn-success"><?php esc_html_e( 'Add New Listing', 'homlisti' ); ?></a>
        </div>
        <div class="clearfix"></div>
    </div>

	<div class="rtcl-my-listing-menu-wrapper">
		<?php do_action( 'rtcl_my_account_before_my_listing', $rtcl_query ); ?>
    </div>
	<?php if ( $rtcl_query->have_posts() ): ?>
        <div class="rtcl-list-view">
            <!-- the loop -->
			<?php while ( $rtcl_query->have_posts() ) : $rtcl_query->the_post();
				$post_meta = get_post_meta( $post->ID );
				$listing   = rtcl()->factory->get_listing( $post->ID );
				?>
                <div class="listing-item rtcl-listing-item product-box">
                    <div class="listing-thumb">
                        <a href="<?php the_permalink(); ?>"><?php $listing->the_thumbnail(); ?></a>
                    </div>
                    <div class="listing-details">
                        <div class="item-content">
                            <div class="rtcl-listings-title-block">
								<?php $listing->the_badges(); ?>
                                <h3 class="listing-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            </div>
							
							

                            <div class="list-expires-wrap">
                                <p class="mb-0">
                                    <strong><?php esc_html_e( 'Status', 'homlisti' ); ?></strong>:
									<?php echo Functions::get_status_i18n( $post->post_status ); ?>
                                </p>
								<?php if ( $listing->get_status() !== 'pending' ) { ?>
									<?php if ( get_post_meta( $listing->get_id(), 'never_expires', true ) ) : ?>
                                        <p class="rtcl-never-expired">
                                            <strong><?php esc_html_e( 'Expires on', 'homlisti' ); ?></strong>:
											<?php esc_html_e( 'Never Expires', 'homlisti' ); ?>
                                        </p>
									<?php elseif ( $expiry_date = get_post_meta( $listing->get_id(), 'expiry_date', true ) ) : ?>
                                        <p class="rtcl-expired-on">
                                            <strong><?php esc_html_e( 'Expires on', 'homlisti' ); ?></strong>:
											<?php echo date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ),
												strtotime( $expiry_date ) ); ?>
                                        </p>
										
										
										
                            
                     
										
										
										
										
										
										
										
										
										
									<?php endif; ?>
								<?php } ?>
								
								 <?php echo do_shortcode("[post-views]"); ?>
                            </div>

							<?php do_action( 'rtcl_listing_loop_extra_meta', $listing ); ?>

                        </div>
                        <div class="rtcl-actions">
							<?php do_action( 'rtcl_my_listing_actions', $listing ); ?>
                        </div>
                    </div>
                </div>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
            <!-- end of the loop -->
        </div>
        <!-- pagination here -->
		<?php Pagination::pagination( $rtcl_query ); ?>
	<?php else: ?>
        <p><?php esc_html_e( "No listing found.", 'homlisti' ); ?></p>
	<?php endif; ?>

	<?php do_action( 'rtcl_my_account_after_my_listing', $rtcl_query ); ?>
</div>

<style>

@media only screen and (min-width: 600px) {
	.list-expires-wrap {
    display: flex;
    align-items: flex-start;
}
	.post-views.entry-meta>span {
    margin-right: 0!important;
    font-size: 14px;
}
	}
	
	</style>