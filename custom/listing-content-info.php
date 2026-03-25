<?php
/**
 * @var string $phone
 * @var string $whatsapp_number
 * @var string $email
 * @var string $website
 * @var array $phone_options
 * @var bool $has_contact_form
 * @var string $email_to_seller_form
 * @var Listing $listing
 * @var array $locations
 * @var int $listing_id Listing id
 * @author        RadiusTheme
 * @package       classified-listing/templates
 * @version       1.0.0
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use radiustheme\HomListi\Helper;
use Rtcl\Helpers\Functions;
use Rtcl\Helpers\Link;
use RtclPro\Helpers\Fns;
use \radiustheme\HomListi\RDTheme;

global $listing;
$phone                      = get_post_meta( $listing->get_id(), 'phone', true );
$whatsapp                   = get_post_meta( $listing->get_id(), '_rtcl_whatsapp_number', true );
$email                      = get_post_meta( $listing->get_id(), 'email', true );
$website                    = get_post_meta( $listing->get_id(), 'website', true );
$rating_count               = $listing->get_rating_count();
$average_rating             = $listing->get_average_rating();
$listing_owner_widget_title = RDTheme::$options['listing_owner_widget_title'];
$has_contact_form           = Functions::get_option_item( 'rtcl_moderation_settings', 'has_contact_form', false, 'checkbox' );


$first_name = esc_attr(get_user_meta(get_current_user_id(), 'first_name', true));
$user_phone = esc_attr(get_user_meta(get_current_user_id(), '_rtcl_phone', true))


?>

<div class="rtcl-listing-user-info">
	<?php if ( $phone || $email || $website || $whatsapp ) : ?>
        <div class="widget widget-contact-form list-group">
            <h6 class="widget-heading">
				<?php
				if ( $listing_owner_widget_title ) {
					echo esc_html( $listing_owner_widget_title );
				} else {
					echo esc_html__( "Get in touch with listing owner ", 'homlisti' );
				}
				?><span></span>(<?php echo esc_html( $listing->get_author_name() ); ?>) </span></span>to get more details.</span>
            </h6>

            <div class="rtcl-member-store-info">

                    <!-- <a class="mr-3"
                       href="<?php// echo method_exists( $listing, 'get_the_author_url' ) ? esc_url( $listing->get_the_author_url() ) : '#'; ?>">
						<?php// Helper::get_listing_author_iamge( $listing ); ?>
                    </a> -->
                        




                    <div class="custom-form">
    <?php
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        // Display the form if it hasn't been submitted
        ?>
        <form method="post" class="form-vertical" action="">
            <?php
            // Check if the user is logged in
            if (is_user_logged_in()) {
                // If the user is logged in, display the hidden fields
                ?>
                <div class="form-group">
                    <label for="custom_name" style="float: left;">Name:</label>
                    <?php
                    // Get the user's existing first name from meta
                    $user_first_name = get_user_meta(get_current_user_id(), 'first_name', true);

                    // Check if the user has a first name in meta
                    if (empty($user_first_name)) {
                        // If empty, use the submitted value from the form
                        $user_first_name = sanitize_text_field($_POST["custom_name"]);
                    }

                    // Output the input field with the user's first name
                    ?>
                    <input type="text" class="form-control" name="custom_name" id="custom_name" value="<?php echo esc_attr($user_first_name); ?>" required/>
                </div>
                <input type="hidden" name="custom_email" id="custom_email" value="<?php echo esc_attr(get_user_by('ID', get_current_user_id())->user_email); ?>"/>
                <input type="hidden" name="custom_phone" id="custom_phone" value="<?php echo esc_attr(get_user_meta(get_current_user_id(), '_rtcl_phone', true)); ?>"/>
                <div class="form-group">
                    <label for="custom_message" style="float: left;">Message (optional):</label>
                    <textarea name="custom_message" id="custom_message"></textarea>
                </div>
                <input type="hidden" name="page_permalink" id="page_permalink" value="<?php echo esc_url(get_permalink()); ?>">
                <input type="submit" value="View contact Details" style="width: 100%;">
                <?php
            } else {
                // If the user is not logged in, provide a login link
                ?>
                <p>Please <a href="#custom-login-modal" onclick="openCustomLoginModal();">log in</a> to view contact information.</p>
                <?php
            }
            ?>
        </form>
        <?php
    } else {
        // Your existing form processing code
        $custom_name = sanitize_text_field($_POST["custom_name"]);
        $custom_email = sanitize_email($_POST["custom_email"]);
        $custom_phone = sanitize_text_field($_POST["custom_phone"]);
        $custom_message = sanitize_text_field($_POST["custom_message"]);
        $page_permalink = sanitize_text_field($_POST["page_permalink"]);

        // Update the user meta for 'first_name' if it's empty
        $user_first_name = get_user_meta(get_current_user_id(), 'first_name', true);
        if (empty($user_first_name)) {
            update_user_meta(get_current_user_id(), 'first_name', $custom_name);
        }

        // Process the rest of the form data here, e.g., save it to the database.

        // Send an email to the recipient
        $to = $email; // Replace with the main recipient's email address
        $subject = 'Your contact information has been viewed';

        $message = '<html><body>';
        $message .= '<img src="https://buyorlease.in/wp-content/uploads/2023/05/imgpsh_fullsize_anim.png" alt="Buy or lease logo" style="width: 200px;">';
        $message .= '<h2>Your contact information has been viewed by</h2>';
        $message .= '<p><strong>Name:</strong> ' . $custom_name . '</p>';
        $message .= '<p><strong>Email:</strong> ' . $custom_email . '</p>';
        $message .= '<p><strong>Phone:</strong> ' . $custom_phone . '</p>';
        $message .= '<p><strong>Message:</strong> ' . $custom_message . '</p>';
        $message .= '<p><strong>For:</strong> <a href="' . $page_permalink . '">' . $page_permalink . '</a></p>';
        $message .= '</body></html>';

        // $headers = array(
        //     'Content-Type: text/html; charset=UTF-8',
        //     'From: Buy or Lease <admin@buyorlease.in>',
        //     'Reply-To: Buy or Lease <admin@buyorlease.in>',
        // );

        // // Send an email to the admin
        // $admin_email = 'admin@buyorlease.in'; // Replace with the admin's email address
        // $admin_subject = 'Agent Contact Information Viewed';
        // $admin_message = "The contact information of an agent has been viewed.\n\nName: $custom_name\nEmail: $custom_email\nPhone: $custom_phone\nMessage: $custom_message\nFor: $page_permalink";
        // wp_mail($admin_email, $admin_subject, $admin_message);
        
        // Send an email to the admin
        $admin_email = 'admin@buyorlease.in'; // Replace with the admin's email address
        $admin_subject = 'Agent Contact Information Viewed';
        $admin_message = "The contact information of an agent has been viewed.\r\n\r\nName: $custom_name\r\nEmail: $custom_email\r\nPhone: $custom_phone\r\nMessage: $custom_message\r\nFor: $page_permalink";
        wp_mail($admin_email, $admin_subject, $admin_message);


        if (wp_mail($to, $subject, $message, $headers)) {
            // Display your custom HTML instead of the success message.
            ?>
            <div class="media-body">
                <div class="item-number phone">
                    <i class="fa fa-phone-alt"></i>
                    <a href="tel:+<?php echo esc_html($phone); ?>"><div class="numbers">+<?php echo esc_html($phone); ?></div></a>
                </div>
                <div class="item-number whatsapp">
                    <i class="fab fa-whatsapp"></i>
                    <a href="https://wa.me/<?php echo esc_html($whatsapp); ?>"><div class="numbers">+<?php echo esc_html($whatsapp); ?></div></a>
                </div>
            </div>
            <?php
        }
    }
    ?>
    <script>
        function openCustomLoginModal() {
            document.getElementById('custom-login-modal').style.display = 'block';
        }

        function closeCustomLoginModal() {
            document.getElementById('custom-login-modal').style.display = 'none';
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function (event) {
            var modal = document.getElementById('custom-login-modal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        };
    </script>
</div>










            </div>

			<?php if ( class_exists('RtclPro') && Fns::registered_user_only( 'listing_seller_information' ) && ! is_user_logged_in() ) {
				//do something
			} else { ?>
                <div class="rtcl-chat-website-link">
					<?php
					if ( class_exists('RtclPro') && Fns::is_enable_chat() && is_user_logged_in() ):
						$chat_btn_class = [ 'rtcl-chat-link' ];
						$chat_url = Link::get_my_account_page_link( 'chat' );
						$is_chat = 'rtcl-contact-link';
						$chat_label = __( 'Live Chat', 'homlisti' );
						if ( is_user_logged_in() && $listing->get_author_id() !== get_current_user_id() ) {
							$chat_url   = '#';
							$chat_label = __( 'Quick Chat', 'homlisti' );
							$is_chat    = 'rtcl-contact-seller';
							array_push( $chat_btn_class, 'rtcl-contact-seller' );
						}
						?>
                        <div class='<?php echo esc_attr( $is_chat ); ?>'>
                            <a class="btn btn-primary <?php echo esc_attr( implode( ' ', $chat_btn_class ) ) ?>"
                               href="<?php echo esc_url( $chat_url ) ?>" data-listing_id="<?php the_ID() ?>">
                                <i class="fas fa-comment"></i>
								<?php echo esc_html( $chat_label ) ?>
                                <span class="rtcl-chat-unread-count"></span>
                            </a>
                        </div>
					<?php endif; ?>

					<?php if ( $website ) : ?>
                        <div class='rtcl-website'>
                            <a class="rtcl-website-link btn btn-primary" href="<?php echo esc_url( $website ); ?>"
                               target="_blank"<?php echo Functions::is_external( $website ) ? ' rel="nofollow"' : ''; ?>><span
                                        class='rtcl-icon rtcl-icon-globe text-white'></span><?php esc_html_e( "Visit Website", "homlisti" ) ?>
                            </a>
                        </div>
					<?php endif; ?>
                </div>

				<!-- <?php //if ( $has_contact_form && $email ) : ?>
                    <div class='rtcl-do-email'>
                        <h5>or Ask for a call back</h5>
						<?php// $listing->email_to_seller_form(); ?>
                    </div>
				<?php// endif; ?> -->
			<?php } ?>
        </div>
	<?php endif; ?>
</div>


<style>
.rtcl .listing-sidebar .rtcl-listing-user-info .list-group {
    padding: 25px 30px 30px;
    background: #F7F6F4;
    border: 1px solid #f0f0f0;
}
.post-views.content-post.entry-meta {
    display: none;
}
</style>



