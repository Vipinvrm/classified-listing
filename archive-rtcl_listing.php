<?php
/**
 * @package ClassifiedListing/Templates
 * @version 1.5.4
 */

use radiustheme\HomListi\Helper;
use radiustheme\HomListi\RDTheme;
use Rtcl\Helpers\Functions;
use RtclPro\Helpers\Fns;

defined( 'ABSPATH' ) || exit;

get_header( 'listing' );

/**
 * Hook: rtcl_before_main_content.
 *
 * @hooked rtcl_output_content_wrapper - 10 (outputs opening divs for the content)
 */
do_action( 'rtcl_before_main_content' );
$full_width = isset( $_GET['layout'] ) ? sanitize_text_field( wp_unslash($_GET['layout'])) : null;

?>

    <div class="container rtcl-widget-border-enable rtcl-widget-is-sticky listing-title-wrap-enable">
		<?php
		do_action( 'homlisti_listing_loop_top_actions' );

		// Render H1, description, and intro text on BOL SEO URL pages.
		if ( function_exists( 'is_bol_seo_url' ) && is_bol_seo_url() ) {
			$bol      = BOL_SEO_URLs::instance();
			$bol_h1   = $bol->get_seo_h1();
			$bol_intro = $bol->get_seo_intro_text();
			if ( $bol_h1 ) :
				?>
				<div class="bol-seo-page-header" style="padding:16px 0 8px">
					<h1 class="rtcl-listings-header-title page-title" style="margin:0 0 8px"><?php echo esc_html( $bol_h1 ); ?></h1>
					<?php if ( $bol_intro ) : ?>
						<div class="bol-seo-intro-text" style="margin:0 0 4px;color:#555;font-size:.95em"><?php echo wp_kses_post( $bol_intro ); ?></div>
					<?php endif; ?>
				</div>
				<?php
			endif;
		}
		if ( 'fullwidth' == $full_width || ! Helper::has_sidebar() ) {
			echo "<div class='listing-inner rt-advanced-search-wrapper'>";
			echo "<h4>" . esc_html__( 'Advanced Search', 'homlisti' ) . "</h4>";
			do_action( 'homlisti_listing_grid_search_filer' );
			echo "</div>";
		}
		?>
        <div class="row product-grid product-grid-inner pb-5">
            <div class="<?php if ( $full_width == 'fullwidth' ) {
				echo "col-sm-12 col-12";
			} else {
				Helper::the_layout_class();
			} ?>">
				<div id="bol-ajax-results">
				<?php
				if ( rtcl()->wp_query()->have_posts() ) {
					?>
                    <div class="product-wrap">
						<?php
						/**
						 * Hook: rtcl_before_listing_loop.
						 *
						 * @hooked TemplateHooks::output_all_notices() - 10
						 * @hooked TemplateHooks::listings_actions - 20
						 *
						 */
						do_action( 'rtcl_before_listing_loop' );


						Functions::listing_loop_start();

						/**
						 * Top listings
						 */
						if ( class_exists('RtclPro') && Fns::is_enable_top_listings() ) {
							do_action( 'rtcl_listing_loop_prepend_data' );
						}

						while ( rtcl()->wp_query()->have_posts() ) : rtcl()->wp_query()->the_post();

							/**
							 * Hook: rtcl_listing_loop.
							 */
							do_action( 'rtcl_listing_loop' );

							Functions::get_template_part( 'content', 'listing' );
						endwhile;

						Functions::listing_loop_end();
						?>
                    </div>
					<?php
					/**
					 * Hook: rtcl_after_listing_loop.
					 *
					 * @hooked TemplateHook::pagination() - 10
					 */
					do_action( 'rtcl_after_listing_loop' );
				} else {
					/**
					 * Top listings
					 */
					if ( class_exists('RtclPro') && Fns::is_enable_top_listings() ) {
						Functions::listing_loop_start();
						do_action( 'rtcl_top_listings' );
						Functions::listing_loop_end();
					}

					/**
					 * Hook: rtl_no_listings_found.
					 *
					 * @hooked no_listings_found - 10
					 */
					do_action( 'rtcl_no_listings_found' );
				}
				?>
				</div><!-- #bol-ajax-results -->
            </div>
			<?php
			if ( Helper::has_sidebar() && $full_width != 'fullwidth' ) {
				do_action( 'rtcl_sidebar' );
			}
			?>
        </div>

    </div>

<?php

if ( function_exists( '_mc4wp_load_plugin' ) && RDTheme::$options['newsletter_section'] ) {
	get_template_part( 'template-parts/rt', 'newsletter' );
}

/**
 * Hook: rtcl_after_main_content.
 *
 * @hooked rtcl_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'rtcl_after_main_content' );

get_footer( 'listing' );
