<?php
/**
 * BuyOrLease - Property Scores Meta Box
 * 
 * File: wp-content/themes/homlisti/inc/bol-property-scores.php
 * 
 * functions.php mein add karo:
 * require_once get_template_directory() . '/inc/bol-property-scores.php';
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── 1. Meta Box Register ──────────────────────────────────────────
add_action( 'add_meta_boxes', 'bol_register_scores_meta_box' );

function bol_register_scores_meta_box() {
    add_meta_box(
        'bol_property_scores',
        '⭐ Property Scores',
        'bol_property_scores_html',
        'rtcl_listing',
        'normal',
        'high'
    );
}

// ── 2. Meta Box HTML ──────────────────────────────────────────────
function bol_property_scores_html( $post ) {
    wp_nonce_field( 'bol_scores_save', 'bol_scores_nonce' );

    $sunlight     = get_post_meta( $post->ID, '_bol_score_sunlight',     true );
    $connectivity = get_post_meta( $post->ID, '_bol_score_connectivity', true );
    $locality     = get_post_meta( $post->ID, '_bol_score_locality',     true );

    ?>
    <style>
        .bol-scores-wrap { display:flex; gap:20px; flex-wrap:wrap; padding:10px 0; }
        .bol-score-field { flex:1; min-width:150px; }
        .bol-score-field label { display:flex; align-items:center; gap:6px; font-weight:600; font-size:13px; margin-bottom:6px; color:#333; }
        .bol-score-field input { width:100%; padding:7px 10px; border:1px solid #ccc; border-radius:5px; font-size:14px; }
        .bol-score-hint { font-size:11px; color:#888; margin-top:4px; }
    </style>

    <div class="bol-scores-wrap">
        <div class="bol-score-field">
            <label>☀️ Sunlight Score</label>
            <input type="number" name="bol_score_sunlight"
                   value="<?php echo esc_attr( $sunlight ); ?>"
                   min="0" max="10" step="0.5" placeholder="e.g. 8" />
            <p class="bol-score-hint">0 se 10 ke beech (e.g. 8 or 7.5)</p>
        </div>
        <div class="bol-score-field">
            <label>📶 Connectivity Score</label>
            <input type="number" name="bol_score_connectivity"
                   value="<?php echo esc_attr( $connectivity ); ?>"
                   min="0" max="10" step="0.5" placeholder="e.g. 8" />
            <p class="bol-score-hint">0 se 10 ke beech (e.g. 8 or 7.5)</p>
        </div>
        <div class="bol-score-field">
            <label>📍 Locality Score</label>
            <input type="number" name="bol_score_locality"
                   value="<?php echo esc_attr( $locality ); ?>"
                   min="0" max="10" step="0.5" placeholder="e.g. 7.5" />
            <p class="bol-score-hint">0 se 10 ke beech (e.g. 8 or 7.5)</p>
        </div>
    </div>
    <?php
}

// ── 3. Save ───────────────────────────────────────────────────────
add_action( 'save_post_rtcl_listing', 'bol_save_scores_meta', 10, 2 );

function bol_save_scores_meta( $post_id, $post ) {
    if ( ! isset( $_POST['bol_scores_nonce'] ) ||
         ! wp_verify_nonce( $_POST['bol_scores_nonce'], 'bol_scores_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [ 'bol_score_sunlight', 'bol_score_connectivity', 'bol_score_locality' ];

    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            $value = floatval( wp_unslash( $_POST[ $field ] ) );
            $value = max( 0, min( 10, $value ) ); // clamp 0–10
            update_post_meta( $post_id, '_' . $field, $value );
        }
    }
}
