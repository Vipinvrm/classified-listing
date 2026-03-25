<?php
/**
 * Login Form
 *
 * @package classified-listing/Templates
 * @version 1.0.0
 */

use Rtcl\Helpers\Functions;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

Functions::print_notices();
?>

    <div class="row" id="rtcl-user-login-wrapper">
        <div class="col-md-<?php echo ( Functions::is_registration_enabled() ) ? "6" : '12'; ?> rtcl-login-form-wrap">
            <h3><?php esc_html_e( 'Login', 'homlisti' ); ?></h3>
            
        <?php echo do_shortcode('[idehweb_lwp]'); ?>
		
		
		</div>
		
    </div>
