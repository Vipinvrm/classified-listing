<?php
/**
 * Property Scores Meta Box
 * Admin meta box for entering Sunlight, Connectivity, and Locality scores
 *
 * HOW TO USE:
 * Include this file in your theme's functions.php:
 *   require_once get_template_directory() . '/classified-listing/custom/property-scores-metabox.php';
 *
 * @package HomListi
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the meta box on the listing edit screen
 */
add_action( 'add_meta_boxes', 'bol_property_scores_add_meta_box' );
function bol_property_scores_add_meta_box() {
    add_meta_box(
        'bol_property_scores',
        __( 'Property Scores', 'homlisti' ),
        'bol_property_scores_meta_box_callback',
        'rtcl_listing',
        'normal',
        'high'
    );
}

/**
 * Meta box HTML callback
 */
function bol_property_scores_meta_box_callback( $post ) {
    wp_nonce_field( 'bol_property_scores_save', 'bol_property_scores_nonce' );

    $sunlight     = get_post_meta( $post->ID, '_bol_score_sunlight',     true );
    $connectivity = get_post_meta( $post->ID, '_bol_score_connectivity', true );
    $locality     = get_post_meta( $post->ID, '_bol_score_locality',     true );

    // Default to empty string if not set (admin can leave blank to hide the section)
    ?>
    <style>
        .bol-scores-table { width: 100%; border-collapse: collapse; }
        .bol-scores-table td { padding: 8px 10px; vertical-align: middle; }
        .bol-scores-table td:first-child { width: 160px; font-weight: 600; color: #444; }
        .bol-scores-table input[type="number"] {
            width: 90px;
            padding: 4px 8px;
            border: 1px solid #c3c4c7;
            border-radius: 4px;
            font-size: 14px;
        }
        .bol-scores-hint { color: #888; font-size: 12px; margin-top: 6px; }
    </style>
    <table class="bol-scores-table">
        <tr>
            <td><label for="bol_score_sunlight">☀️ <?php esc_html_e( 'Sunlight Score', 'homlisti' ); ?></label></td>
            <td>
                <input type="number" id="bol_score_sunlight" name="bol_score_sunlight"
                       value="<?php echo esc_attr( $sunlight ); ?>"
                       min="0" max="10" step="0.1" placeholder="e.g. 8">
                <span style="margin-left:6px;color:#666;">/ 10</span>
            </td>
        </tr>
        <tr>
            <td><label for="bol_score_connectivity">🔗 <?php esc_html_e( 'Connectivity Score', 'homlisti' ); ?></label></td>
            <td>
                <input type="number" id="bol_score_connectivity" name="bol_score_connectivity"
                       value="<?php echo esc_attr( $connectivity ); ?>"
                       min="0" max="10" step="0.1" placeholder="e.g. 8">
                <span style="margin-left:6px;color:#666;">/ 10</span>
            </td>
        </tr>
        <tr>
            <td><label for="bol_score_locality">📍 <?php esc_html_e( 'Locality Score', 'homlisti' ); ?></label></td>
            <td>
                <input type="number" id="bol_score_locality" name="bol_score_locality"
                       value="<?php echo esc_attr( $locality ); ?>"
                       min="0" max="10" step="0.1" placeholder="e.g. 7.5">
                <span style="margin-left:6px;color:#666;">/ 10</span>
            </td>
        </tr>
    </table>
    <p class="bol-scores-hint">
        <?php esc_html_e( 'Enter scores between 0 and 10 (decimals allowed, e.g. 7.5). Leave blank to hide the Property Scores section on the listing page.', 'homlisti' ); ?>
    </p>
    <?php
}

/**
 * Save meta box data
 */
add_action( 'save_post_rtcl_listing', 'bol_property_scores_save_meta', 10, 2 );
function bol_property_scores_save_meta( $post_id, $post ) {

    // Security checks
    if ( ! isset( $_POST['bol_property_scores_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bol_property_scores_nonce'] ) ), 'bol_property_scores_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = [
        'bol_score_sunlight'     => '_bol_score_sunlight',
        'bol_score_connectivity' => '_bol_score_connectivity',
        'bol_score_locality'     => '_bol_score_locality',
    ];

    foreach ( $fields as $post_key => $meta_key ) {
        if ( isset( $_POST[ $post_key ] ) && $_POST[ $post_key ] !== '' ) {
            $value = floatval( $_POST[ $post_key ] );
            // Clamp between 0 and 10
            $value = max( 0, min( 10, $value ) );
            update_post_meta( $post_id, $meta_key, $value );
        } else {
            delete_post_meta( $post_id, $meta_key );
        }
    }
}
