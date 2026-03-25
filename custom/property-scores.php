<?php
global $listing;
$post_id = $listing->get_id();

$scores_config = [
    'property_score_sunlight'     => ['label' => 'Sunlight',     'icon' => '☀️', 'color' => '#FFF8E1', 'border' => '#FFD54F'],
    'property_score_connectivity' => ['label' => 'Connectivity', 'icon' => '📶', 'color' => '#E3F2FD', 'border' => '#64B5F6'],
    'property_score_locality'     => ['label' => 'Locality',     'icon' => '📍', 'color' => '#E8F5E9', 'border' => '#66BB6A'],
];

$has_scores = false;
foreach ( $scores_config as $key => $config ) {
    if ( get_post_meta( $post_id, $key, true ) ) { $has_scores = true; break; }
}

if ( ! $has_scores ) return;
?>

<div class="product-scores widget bol-property-scores">
    <div class="item-heading">
        <h4 class="property-scores-title" style="font-size: 15px;padding-bottom: 10px;">Property Scores</h4>
    </div>
    <div class="bol-scores-grid">
        <?php foreach ( $scores_config as $key => $config ) :
            $score = get_post_meta( $post_id, $key, true );
            if ( ! $score ) continue;
            $percent = ( floatval($score) / 10 ) * 100;
        ?>
        <div class="bol-score-card" style="background:<?php echo $config['color']; ?>; border-left:4px solid <?php echo $config['border']; ?>;">
            <div class="bol-score-icon"><?php echo $config['icon']; ?></div>
            <div class="bol-score-info">
                <div class="bol-score-value"><?php echo esc_html($score); ?>/10</div>
                <div class="bol-score-label"><?php echo esc_html($config['label']); ?></div>
                <div class="bol-score-bar">
                    <div class="bol-score-bar-fill" style="width:<?php echo $percent; ?>%; background:<?php echo $config['border']; ?>;"></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.bol-scores-grid { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:20px; }
.bol-score-card { flex:1 1 calc(33% - 12px); min-width:140px; display:flex; align-items:center; gap:12px; padding:14px 16px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
.bol-score-icon { font-size:26px; }
.bol-score-value { font-size:18px; font-weight:700; color:#1a1a2e; }
.bol-score-label { font-size:11px; color:#666; text-transform:uppercase; letter-spacing:.5px; margin-bottom:5px; }
.bol-score-bar { height:4px; background:rgba(0,0,0,.1); border-radius:2px; overflow:hidden; width:100%; }
.bol-score-bar-fill { height:100%; border-radius:2px; }
@media(max-width:576px){ .bol-score-card{ flex:1 1 100%; } }
</style>