<?php
/**
 * BuyOrLease - Property Scores Display
 * 
 * Yahan paste karo: listing-heading.php ke andar,
 * closing </div> se pehle (product-heading div ke end mein)
 * 
 * Ya alag file banaao: bol-property-scores-display.php
 * Aur listing-heading.php mein include karo:
 *   <?php include( get_template_directory() . '/classified-listing/custom/bol-property-scores-display.php' ); ?>
 */

global $listing;

$sunlight     = get_post_meta( $listing->get_id(), '_bol_score_sunlight',     true );
$connectivity = get_post_meta( $listing->get_id(), '_bol_score_connectivity', true );
$locality     = get_post_meta( $listing->get_id(), '_bol_score_locality',     true );

// Koi bhi score set nahi toh section nahi dikhega
if ( ! $sunlight && ! $connectivity && ! $locality ) return;

$scores = [
    [
        'label' => 'Sunlight',
        'value' => $sunlight,
        'icon'  => '☀️',
        'color' => '#fff8e1',
        'border'=> '#ffe082',
        'text'  => '#b45309',
    ],
    [
        'label' => 'Connectivity',
        'value' => $connectivity,
        'icon'  => '📶',
        'color' => '#e3f2fd',
        'border'=> '#90caf9',
        'text'  => '#1565c0',
    ],
    [
        'label' => 'Locality',
        'value' => $locality,
        'icon'  => '📍',
        'color' => '#e8f5e9',
        'border'=> '#a5d6a7',
        'text'  => '#2e7d32',
    ],
];
?>

<style>
.bol-prop-scores { margin: 16px 0 4px; }
.bol-prop-scores-title {
    font-size: 13px;
    font-weight: 700;
    color: #333;
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-bottom: 10px;
}
.bol-scores-row {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.bol-score-card {
    flex: 1;
    min-width: 120px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid;
}
.bol-score-icon { font-size: 20px; line-height: 1; }
.bol-score-val  { font-size: 18px; font-weight: 700; line-height: 1; }
.bol-score-den  { font-size: 12px; font-weight: 400; opacity: .7; }
.bol-score-lbl  { font-size: 12px; margin-top: 2px; opacity: .8; }

@media (max-width: 480px) {
    .bol-score-card { min-width: 100%; }
}
</style>

<div class="bol-prop-scores">
    <div class="bol-prop-scores-title">Property Scores</div>
    <div class="bol-scores-row">
        <?php foreach ( $scores as $score ) :
            if ( ! $score['value'] ) continue; ?>
        <div class="bol-score-card"
             style="background:<?php echo esc_attr( $score['color'] ); ?>;
                    border-color:<?php echo esc_attr( $score['border'] ); ?>;
                    color:<?php echo esc_attr( $score['text'] ); ?>;">
            <span class="bol-score-icon"><?php echo $score['icon']; ?></span>
            <div>
                <div class="bol-score-val">
                    <?php echo esc_html( $score['value'] ); ?><span class="bol-score-den">/10</span>
                </div>
                <div class="bol-score-lbl"><?php echo esc_html( $score['label'] ); ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
