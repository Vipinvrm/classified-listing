<?php
/**
 * @var array $fields
 * @var int   $listing_id
 * @version       1.0.0
 *
 * @author        RadiusTheme
 * @package       classified-listing/views/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use radiustheme\HomListi\RDTheme;
use Rtcl\Helpers\Functions;
use Rtcl\Models\RtclCFGField;

$group_id = isset( RDTheme::$options['custom_group_individual'] ) ? RDTheme::$options['custom_group_individual'] : 0;

if ( $group_id ) {
	$field_list = Functions::get_cf_ids_by_cfg_id( $group_id );
}


if ( count( $fields ) ):
	ob_start();
	foreach ( $fields as $field ):
		if ( ! empty( $field_list ) && in_array( $field->ID, $field_list ) && is_singular('rtcl_listing') ) {
    continue;
}

// Skip property score fields
if ( in_array( $field->ID, [ 61521, 61522, 61523, 18647, 26490, 61526, 61528 ] ) ) {
    continue;
}

		$field = new RtclCFGField( $field->ID );
		$value = $field->getFormattedCustomFieldValue( $listing_id );
		$field_title = $field->getLabel();
		$field_icon  = $field->getIconClass();

		if ( ! empty( $value ) ): ?>
            <div class="rtcl-field-<?php echo esc_attr( $field->getType() ) ?>">

				<?php if ( $field_title ) : ?>
                    <div class="field-title">
                        <h5>
                            <i class="rtcl-icon rtcl-icon-<?php echo esc_attr( $field_icon ? $field_icon : 'clone'  ) ?>"></i>
                            <span><?php echo esc_html( $field_title ); ?>:</span>
                        </h5>
                    </div>
				<?php endif; ?>

				<?php if ( $field->getType() === 'url' ):
					$nofollow = ! empty( $field->getNofollow() ) ? ' rel="nofollow"' : ''; ?>
                    <a href="<?php echo esc_url( $value ); ?>"
                       target="<?php echo esc_attr( $field->getTarget() ) ?>"
						<?php echo esc_html( $nofollow ) ?>>
						<?php echo esc_html( $field->getLabel() ) ?>
                    </a>
				<?php else: ?>
                    <div class="text-muted cfp-value">
						<?php
						$c_val = explode( ',', $value );
						echo "<ul>";
						foreach ( $c_val as $val ) {
							echo "<li><i class='fas fa-check-circle'></i>" . esc_html( $val ) . "</li>";
						}
						echo "</ul>";
						?>
                    </div>
				<?php endif; ?>
            </div>
		<?php endif; ?>
	<?php endforeach;
	$fieldData = ob_get_clean();
	?>
	<?php
	if ( $fieldData ):
		printf( '<div class="overview-list">%s</div>', $fieldData );
	endif; ?>
<?php endif;
