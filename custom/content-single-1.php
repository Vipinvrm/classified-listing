<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.3.5 (modified: added Property Scores block)
 */

use radiustheme\HomListi\Helper;
use radiustheme\HomListi\Listing_Functions;
use radiustheme\HomListi\RDTheme;
use Rtcl\Helpers\Functions;

global $listing;

$custom_field_ids = Functions::get_custom_field_ids( $listing->get_last_child_category_id() );
$project_description = get_post_meta(get_the_ID(), '_project_description', true);

$video_urls = [];
if ( ! Functions::is_video_urls_disabled() ) {
	$video_urls = get_post_meta( $listing->get_id(), '_rtcl_video_urls', true );
	$video_urls = ! empty( $video_urls ) && is_array( $video_urls ) ? $video_urls : [];
}
$hide_listing_map   = get_post_meta( get_the_ID(), 'hide_map', true );
$group_id           = isset( RDTheme::$options['custom_group_individual'] ) ? RDTheme::$options['custom_group_individual'] : 0;
$get_class_by_title = get_post_field( 'post_name', $group_id );

?>

<div id="rtcl-listing-<?php the_ID(); ?>" <?php Functions::listing_class( $get_class_by_title, $listing ); ?>>

    <div class="container rtcl-widget-border-enable rtcl-widget-is-sticky mb-5">
        <div class="rtcl-main-content-wrapper">
            <!-- Content Sidebar -->

			<?php Helper::get_custom_listing_template( 'listing-float-menu' ); ?>

            <div class="rtcl-content-wrapper">
                <!--Listing Heading-->

				<?php
				echo !RDTheme::$options['listing_detail_sidebar'] ? '<div class="row"><div class="col-lg-10 offset-lg-1 col-md-12">' : NULL;
                Helper::get_custom_listing_template( 'listing-heading' );
				echo !RDTheme::$options['listing_detail_sidebar'] ? '</div></div>' : NULL;
                ?>
                <!--End Listing Heading-->

                <div class="row rtcl-listing-content-area">
                    <!-- Main content -->
                    <div class="<?php echo esc_attr( implode( ' ', $content_class ) ); ?>">
                        <div class="rtcl-single-listing-details">

							<?php do_action( 'rtcl_single_listing_content' ); ?>

                          <?php
$sunlight     = get_post_meta( $listing->get_id(), '_field_61521', true );
$connectivity = get_post_meta( $listing->get_id(), '_field_61522', true );
$locality     = get_post_meta( $listing->get_id(), '_field_61523', true );

if ( $sunlight || $connectivity || $locality ) : ?>

<div class="bol-prop-scores widget">
   <div class="bol-overview-header">
        <h3>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px;margin-top:-2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            Property Scores
        </h3>
    </div>
    <div class="bol-scores-grid">

        <?php if ( $sunlight ): ?>
        <div class="bol-score-item">
            <div class="bol-score-icon-wrap bol-score-sun">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2m-7.07-14.07 1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2m-4.93-7.07-1.41 1.41M6.34 17.66l-1.41 1.41"/></svg>
            </div>
            <div class="bol-score-content">
                <span class="bol-score-label">Sunlight</span>
                <span class="bol-score-value"><?php echo esc_html( $sunlight ); ?>/10</span>
            </div>
        </div>
        <?php endif; ?>

        <?php if ( $connectivity ): ?>
        <div class="bol-score-item">
            <div class="bol-score-icon-wrap bol-score-conn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h.01M2 8.82a15 15 0 0 1 20 0M5 12.859a10 10 0 0 1 14 0M8.5 16.429a5 5 0 0 1 7 0"/></svg>
            </div>
            <div class="bol-score-content">
                <span class="bol-score-label">Connectivity</span>
                <span class="bol-score-value"><?php echo esc_html( $connectivity ); ?>/10</span>
            </div>
        </div>
        <?php endif; ?>

        <?php if ( $locality ): ?>
        <div class="bol-score-item">
            <div class="bol-score-icon-wrap bol-score-loc">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div class="bol-score-content">
                <span class="bol-score-label">Locality</span>
                <span class="bol-score-value"><?php echo esc_html( $locality ); ?>/10</span>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<style>
.bol-prop-scores {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #f97316;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 10px;
}
.bol-prop-scores .bol-overview-header {
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #f3f4f6;
}
.bol-prop-scores .bol-overview-header h3 {
    font-size: 16px;
    font-weight: 400;
    color: #000;
    margin: 0;
    
}
.bol-scores-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}
.bol-score-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 8px;
    background: #F7F6F4;
    border: 1px solid #f0f0f0;
}
.bol-score-icon-wrap {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.bol-score-sun  { background: #fff8ec; border: 1px solid #fde68a; color: #D89410; }
.bol-score-conn { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d6fb8; }
.bol-score-loc  { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
.bol-score-content {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.bol-score-label {
    font-size: 11px;
    color: #888;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.bol-score-value {
    font-size: 14px;
    font-weight: 500;
    color: #1a1a2e;
}
@media (max-width: 768px) {
    .bol-scores-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .bol-scores-grid { grid-template-columns: 1fr; }
}
</style>

<?php endif; ?>







<?php
$offer_arr = get_post_meta( $listing->get_id(), '_field_26490' );
$offer_labels = [
    'zero-brokerage'                         => 'Zero Brokerage',
    '15-gram-gold-coin'                      => '15 Gram Gold Coin',
    '20-off-brokerage-discount-upto-1-lakh'  => '20% off Brokerage upto 1 lakh',
    'buyorlease-gift-hamper'                 => 'BuyorLease Gift Hamper',
    '25-off-brokerage-discount-upto-1-lakh'  => '25% off Brokerage upto 1 lakh',
    '5-gram-gold-coin'                       => '5 Gram Gold Coin',
    'option-title-6'                         => '5 Gram Gold Coin',
];

$offer_icons = [
    'zero-brokerage'                         => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
    '15-gram-gold-coin'                      => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
    '20-off-brokerage-discount-upto-1-lakh'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
    'buyorlease-gift-hamper'                 => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12V22H4V12"/><path d="M22 7H2v5h20V7z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>',
    '25-off-brokerage-discount-upto-1-lakh'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
    '5-gram-gold-coin'                       => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
    'option-title-6'                         => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
];

if ( ! empty($offer_arr) ) : ?>

<div class="bol-offer-section widget">
    <div class="bol-overview-header">
        <h3>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px;margin-top:-2px;"><path d="M20 12V22H4V12"/><path d="M22 7H2v5h20V7z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
            Offer Zone
        </h3>
    </div>
    <div class="bol-offer-grid">
        <?php foreach( $offer_arr as $item ) :
            $label = isset($offer_labels[$item]) ? $offer_labels[$item] : ucwords(str_replace('-', ' ', $item));
            $icon  = isset($offer_icons[$item]) ? $offer_icons[$item] : $offer_icons['buyorlease-gift-hamper'];
        ?>
        <div class="bol-offer-card">
            <div class="bol-offer-icon-wrap">
                <?php echo $icon; ?>
            </div>
            <div class="bol-offer-card-content">
              
                <span class="bol-offer-card-value"><?php echo esc_html($label); ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.bol-offer-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #f97316;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 10px;
}
.bol-offer-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}
.bol-offer-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    background: #F7F6F4;
    border: 1px solid #f0f0f0;
    border-radius: 8px;
}
.bol-offer-icon-wrap {
    width: 32px;
    height: 32px;
    min-width: 32px;
    background: #fff8ec;
    border: 1px solid #fde68a;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.bol-offer-card-content {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.bol-offer-card-label {
    font-size: 11px;
    color: #888;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.bol-offer-card-value {
    font-size: 13px;
    font-weight: 600;
    color: #1a1a2e;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
@media (max-width: 768px) {
    .bol-offer-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .bol-offer-grid { grid-template-columns: 1fr; }
}
</style>

<?php endif; ?>



                            <!-- Features & Amenities -->
							<?php if ( RDTheme::$options['feature_aminities_show_hide'] && ! empty( $custom_field_ids ) ): ?>

                               <div class="product-overview widget bol-overview-section">
    <div class="bol-overview-header">
        <h3> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield h-5 w-5 text-accent" style="
    vertical-align: middle;
    margin-right: 8px;
    margin-top: -2px;
    color: #D89410;
    width: 19px;
"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path></svg> Overview</h3>
    </div>
    <div class="bol-overview-body">
        <?php $listing->the_custom_fields(); ?>
    </div>
</div>

<style>
.bol-overview-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #f97316;
    border-radius: 10px;
    padding: 16px 20px;
        margin-bottom: 10px ! IMPORTANT;
}
.bol-overview-header {
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #f3f4f6;
}
.bol-overview-header h3 {
    font-size: 16px;
    font-weight: 400;
    color: #000;
    margin: 0;
	
}
.bol-overview-body .overview-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0;
}
.single-product .product-overview .overview-list .field-title h5 span {
    font-size: 12px;
    font-weight: 500;
	    color: #000;
}
.single-product .amenities-group .product-overview .overview-list > div {
    flex: calc(49% - 15px);
    margin-left: 10px;
    display: flex;
    align-items: center;
    gap: 0px;
    padding: 5px 12px;
    background: #F7F6F4;
    border: 1px solid #f0f0f0;
    border-radius: 8px;
	    height: fit-content;
}
.rtcl .rtcl-slider-nav .rtcl-slider-thumb-item {
    height: 65px;
    border-radius: 3px;
    overflow: hidden;
    opacity: 1;
    position: relative;
    width: 65px !important;
    margin-right: 10px !important;
}


.single-product .product-overview .overview-list li i {
    color: #36609d00;
    margin-right: 0;
    font-size: 18px;
}
.bol-overview-body .overview-list > div {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 6px;
   
}
.bol-overview-body .overview-list .field-title h5 {
    font-size: 13px;
    color: #6b7280;
    font-weight: 500;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.bol-overview-body .overview-list .cfp-value,
.bol-overview-body .overview-list .text-muted {
    font-size: 13px;
    font-weight: 600;
    color: #111;
}
.bol-overview-body .overview-list ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}
.bol-overview-body .overview-list ul li {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    color: #000;
    background: #d8941000;
    border: 0px solid #d8941038;
    border-radius: 20px;
    padding: 0px 0px;
    font-weight: 400;
}
.single-product .product-overview .overview-list li {
    margin-bottom: 8px;
    flex: 0 0 auto;
}
.bol-overview-body .overview-list ul li::before {
    content: '';
    display: inline-block;
    width: 0px;
    height: 0px;
    background-repeat: no-repeat;
    flex-shrink: 0;
}
@media (max-width: 768px) {
    .bol-overview-body .overview-list {
        grid-template-columns: repeat(2, 1fr);
    }
}
.single-product .amenities-group .product-overview .overview-list .rtcl-field-select li {
    flex: 0 0 auto;
  
}
.single-product .amenities-group .product-overview .overview-list > div[class*="checkbox"] ul li i {
    display: none;
}
.single-product .product-overview .overview-list .field-title h5 i {
    margin-right: 10px !important;
    width: 25px !important;
    height: 25px !important;
    font-size: 16px !important;
    background-color: #fff !important;
    color: #D89410 !important;
    border-radius: 0 !important;
    border: none !important;
    box-shadow: 0 0px 0px 0 rgba(188, 192, 202, 0.26) !important;
	    width: 32px !important;
    height: 32px !important;
    min-width: 32px;
    background: #fff8ec !important;
    border: 1px solid #fde68a !important;
    border-radius: 8px !important;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px !important;
}
</style>
							<?php endif; ?>
							
							
							
							
							
							
							
							
							
			<?php
$usps_raw = get_post_meta( $listing->get_id(), '_field_61526', true );
if ( ! empty($usps_raw) ) :
    $usps = array_filter( array_map( 'trim', preg_split( '/[\n,]+/', $usps_raw ) ) );
?>

<div class="bol-usp-section widget">
    <div class="bol-overview-header">
        <h3>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px;margin-top:-2px;"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            Why Buy This Property?
        </h3>
    </div>
    <div class="bol-usp-grid">
        <?php foreach( $usps as $usp ) : ?>
        <div class="bol-usp-card">
            <div class="bol-usp-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="10" fill="#D89410"/><path d="M6 10.5l3 3 5-5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <span class="bol-usp-card-value"><?php echo esc_html($usp); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.bol-usp-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #f97316;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 10px;
    overflow: hidden;
}
.bol-usp-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-top: 4px;
}
.bol-usp-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    background: #F7F6F4;
    border: 1px solid #F7F6F4;
    border-radius: 8px;
}
.bol-usp-icon-wrap {
    width: 32px;
    height: 32px;
    min-width: 32px;
    background: #fff8ec;
    border: 1px solid #fde68a;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.bol-usp-card-value {
    font-size: 13px;
    font-weight: 500;
    color: #1a1a2e;
}
@media (max-width: 768px) {
    .bol-usp-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .bol-usp-grid { grid-template-columns: 1fr; }
}
</style>

<?php endif; ?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* Restate Premium Font */
.single-rtcl_listing .product-title,
.single-rtcl_listing .bol-overview-header h3,
.single-rtcl_listing .bol-usp-header h4,
.single-rtcl_listing .bol-faq-header h4,
.single-rtcl_listing .bol-offer-title,
.single-rtcl_listing .property-scores-title,
.single-rtcl_listing .product-price,
.single-rtcl_listing h1,
.single-rtcl_listing h2,
.single-rtcl_listing h3,
.single-rtcl_listing h4 {
   font-family: 'Inter', sans-serif !important;
}

.single-rtcl_listing body,
.single-rtcl_listing p,
.single-rtcl_listing span,
.single-rtcl_listing li,
.single-rtcl_listing div,
.single-rtcl_listing .bol-amenity-name,
.single-rtcl_listing .bol-amenity-value,
.single-rtcl_listing .score-label,
.single-rtcl_listing .score-value,
.single-rtcl_listing .bol-usp-item span,
.single-rtcl_listing .bol-faq-question,
.single-rtcl_listing .bol-faq-answer p,
.single-rtcl_listing .bol-offer-pill,
.single-rtcl_listing .entry-meta li {
    font-family: 'Inter', sans-serif !important;
}

body.iti-mobile {
    overflow: auto !important;
    position: relative !important;
    width: 100% !important;
    height: 100% !important;
}
</style>	
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							

                            <!-- Description -->
							<?php if ( $listing->get_the_content() ) : ?>
<div class="product-description widget bol-description-section">
    <div class="bol-overview-header">
        <h3>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px;margin-top:-2px;"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
            About This Listing
        </h3>
    </div>
    <div class="bol-description-body">
        <?php $listing->the_content(); ?>
    </div>
</div>

<style>
.bol-description-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #f97316;
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 20px;
}
.bol-description-body {
    font-size: 14px;
    color: #000;
    line-height: 30px;
}
.bol-description-body p {
    margin-bottom: 10px;
}
</style>
<?php endif; ?>

                            <!-- Overview -->
							<?php if ( RDTheme::$options['overview_show_hide'] && ! empty( $custom_field_ids ) ): ?>
                                <div class="product-overview widget" id="list-info">
									<?php if ( RDTheme::$options['overview_text'] ) : ?>
                                        <!--<div class="item-heading">-->
                                        <!--    <div class="row">-->
                                        <!--        <div class="col-12">-->
                                        <!--            <h3 class="heading-title"><?php //echo esc_html( RDTheme::$options['overview_text'] ); ?></h3>-->
                                        <!--        </div>-->
                                        <!--    </div>-->
                                        <!--</div>-->
									<?php endif; ?>
									<?php Helper::get_custom_listing_template( 'cfg-amenities' ); ?>
									
                                </div>
							<?php endif; ?>










<?php
$faq_raw = get_post_meta( $listing->get_id(), '_field_61528', true );

if ( ! empty($faq_raw) ) :
    // Parse Q&A pairs
    $faqs = [];
    $blocks = preg_split( '/\n\s*\n/', trim($faq_raw) );
    foreach ( $blocks as $block ) {
        $lines = array_filter( array_map( 'trim', explode( "\n", $block ) ) );
        $q = '';
        $a = '';
        foreach ( $lines as $line ) {
            if ( preg_match( '/^Q:\s*(.+)/i', $line, $m ) ) {
                $q = $m[1];
            } elseif ( preg_match( '/^A:\s*(.+)/i', $line, $m ) ) {
                $a = $m[1];
            }
        }
        if ( $q && $a ) {
            $faqs[] = [ 'q' => $q, 'a' => $a ];
        }
    }
?>

<?php if ( ! empty($faqs) ) : ?>
<div class="bol-faq-section">
    <div class="bol-faq-header">
    <h4 style="font-size: 16px;font-weight: 400;color: #000;margin: 0;display: flex;align-items: center;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px;margin-top:-2px;"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
        FAQ
    </h4>
</div>
    <div class="bol-faq-list">
        <?php foreach( $faqs as $i => $faq ) : ?>
        <div class="bol-faq-item" id="faq-<?php echo $i; ?>">
            <div class="bol-faq-question" onclick="bolToggleFaq('faq-<?php echo $i; ?>')">
                <span><?php echo esc_html($faq['q']); ?></span>
                <svg class="bol-faq-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M4 6l4 4 4-4" stroke="#888" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="bol-faq-answer">
                <p><?php echo esc_html($faq['a']); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.bol-faq-section {
    background: #fff;
    border: 1px solid #e8e8e8;
   
    border-radius: 12px;
    padding: 0;
    margin-bottom: 10px;
    box-shadow: 0 1px 6px rgba(0,0,0,.05);
    overflow: hidden;
}
.bol-faq-header {
    padding: 14px 20px;
    border-bottom: 1px solid #f0f0f0;
}
.bol-faq-header h4 {
    font-size: 15px;
    font-weight: 700;
    color: #1a1a2e;
    margin: 0;
}
.bol-faq-list {
    padding: 8px 0;
}
.bol-faq-item {
    border-bottom: 1px solid #f5f5f5;
}
.bol-faq-item:last-child {
    border-bottom: none;
}
.bol-faq-question {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    color: #1a1a2e;
    gap: 12px;
    user-select: none;
}
.bol-faq-question:hover {
    background: #fffbf5;
}
.bol-faq-arrow {
    flex-shrink: 0;
    transition: transform 0.3s ease;
}
.bol-faq-item.is-open .bol-faq-arrow {
    transform: rotate(180deg);
}

.bol-faq-answer {
    display: none;
    padding: 10px 23px 10px;
}
.bol-faq-item.is-open .bol-faq-answer {
    display: block;
}
.bol-faq-answer p {
    font-size: 14px;
    color: #555;
    line-height: 1.7;
    margin: 0;
}
.single-product .rtcl-slider-wrapper .rtcl-slider-item img {
   
    border-radius: 10px;
}
</style>

<script>
function bolToggleFaq(id) {
    var item = document.getElementById(id);
    if ( item.classList.contains('is-open') ) {
        item.classList.remove('is-open');
    } else {
        // Close all open
        document.querySelectorAll('.bol-faq-item.is-open').forEach(function(el) {
            el.classList.remove('is-open');
        });
        item.classList.add('is-open');
    }
}
</script>
<?php endif; ?>
<?php endif; ?>






























                            <!-- Details -->
							<?php if ( RDTheme::$options['details_show_hide'] && ! empty( $custom_field_ids ) ): ?>
                                <div class="product-overview widget details-wrapper">
									<?php if ( RDTheme::$options['details_text'] ) : ?>
                                        <div class="item-heading">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h3 class="heading-title"><?php echo esc_html( RDTheme::$options['details_text'] ); ?></h3>
                                                </div>
                                            </div>
                                        </div>
									<?php endif; ?>
									<?php Helper::get_custom_listing_template( 'cfg-details' ); ?>
                                </div>
							<?php endif; ?>

                            <!-- Floor Plan -->
							<?php Helper::get_custom_listing_template( 'floor-plan' ); ?>

                            <!-- Map -->
							<?php if ( method_exists( 'Rtcl\Helpers\Functions', 'has_map' ) && Functions::has_map() && ! $hide_listing_map ): ?>
                               <div class="product-map widget" id="map">
    <div class="item-heading">
        <h4 style="font-size: 16px;font-weight: 400;color: #000;margin: 0;display: flex;align-items: center;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px;margin-top:-2px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <?php esc_html_e( 'Map Location', 'homlisti' ); ?>
        </h4>
    </div>
    <?php //$listing->the_map(); ?>
    <?php do_action( 'rtcl_single_listing_content_end', $listing ); ?>
</div>
							<?php endif; ?>

                            <!-- Video -->
							<?php if ( ! empty( $video_urls ) ): ?>
                                <div class="product-video widget" id="video">
                                    <div class="item-heading">
                                        <h3 class="heading-title"><?php esc_html_e( 'Property Video', 'homlisti' ); ?></h3>
                                    </div>
                                    <div class="item-img">
										<?php $listing->the_thumbnail( 'rtcl-gallery' ); ?>
                                        <div class="video-icon">
                                            <a class="play-btn popup-youtube" href="<?php echo esc_url( $video_urls[0] ); ?>">
                                                <i class="rt-play-circle"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
							<?php endif; ?>

                            <!-- Yelp Nearby Place -->
                            <div id="list-review">
								<?php
								if ( Listing_Functions::is_enable_yelp_review() ) {
									Helper::get_custom_listing_template( 'yelp-review' );
								}
								?>
                            </div>

                            <!-- 360 degree view -->
							<?php
							if ( Listing_Functions::is_enable_panorama_view() ) {
								Helper::get_custom_listing_template( 'panorama-view' );
							}
							?>

							<?php do_action( 'rtcl_single_listing_social_profiles' ) ?>

                            <!-- Walk Score -->
							<?php if ( ! empty( $listing->user_contact_location_at_single() ) && RDTheme::$options['walkscore_control'] ): ?>
								<?php
								$location = implode( ', ', $listing->user_contact_location_at_single() );
								do_action( 'homlisti_walkscore', $location );
								?>
							<?php endif; ?>

							<?php do_action( 'rtcl_single_listing_review' ); ?>

							<?php if ( RDTheme::$options['listing_detail_sidebar'] && $sidebar_position === "bottom" ): ?>
                                <!-- Sidebar -->
								<?php do_action( 'rtcl_single_listing_sidebar' ); ?>
							<?php endif; ?>
							<?php do_action( 'rtcl_single_listing_inner_sidebar' ); ?>
                        </div>
                        <!-- Related Listing -->
                    </div>

					<?php if ( RDTheme::$options['listing_detail_sidebar'] && in_array( $sidebar_position, [ 'left', 'right' ] ) ): ?>
						<?php do_action( 'rtcl_single_listing_sidebar' ); ?>
					<?php endif; ?>
                </div>
            </div>
        </div>
    </div>

	<?php if ( RDTheme::$options['show_related_listing'] ) : ?>
        <div class="container">
            <div class="row">
                <div class="col-12 mb-5 listing-title-wrap-enable">
					<?php $listing->the_related_listings(); ?>
                </div>
            </div>
        </div>
	<?php endif; ?>
</div>
