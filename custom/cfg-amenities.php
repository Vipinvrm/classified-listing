<?php
/**
 * This file is for showing listing header
 *
 * @version 1.0
 */
use radiustheme\HomListi\RDTheme;
use Rtcl\Helpers\Functions;
use Rtcl\Models\RtclCFGField;
global $listing;
$group_id = isset( RDTheme::$options['custom_group_individual'] ) ? RDTheme::$options['custom_group_individual'] : 0;
if ( $group_id ) {
	$field_ids   = Functions::get_cf_ids_by_cfg_id( $group_id );
	$group_title = get_the_title( $group_id );
}
?>
<div class="bol-amenities-wrap">
    <?php
    if ( ! empty( $field_ids ) ) {
        $count = 1;
        foreach ( $field_ids as $single_field ) {

            // Skip property score fields
            if ( in_array( $single_field, [ 61521, 61522, 61523, 18647, 26490, 61525, 61526 ] ) ) {
                $count++;
                continue;
            }

            $field = new RtclCFGField( $single_field );
            $value = $field->getFormattedCustomFieldValue( $listing->get_id() );
            $icon  = $field->getIconClass() ? $field->getIconClass() : 'home';

            if ( ! $value || empty( $value ) ) {
                $count++;
                continue;
            }

            if ( $field->getType() === 'checkbox' ) {
                $amenities = Functions::get_cf_data( $single_field );
                $data      = $amenities['value'];
                $options   = $amenities['options']['choices'];
                ?>
               <div class="bol-amenity-item bol-amenity-checkbox">
    <div class="bol-amenity-label" style="margin-bottom: 12px;padding-bottom: 8px;border-bottom: 1px solid #f3f4f6;width: 100%;">
        <h3 style="font-size:16px;font-weight:400;color:#000;margin:0;display:flex;align-items:center;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D89410" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px;margin-top:-2px;"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <?php echo esc_html( $field->getLabel() ); ?>
        </h3>
    </div>
    <div class="bol-amenity-pills">
        <?php foreach ( $options as $key => $val ) {
            if ( in_array( $key, $data ) === true ) {
                printf( "<span class='bol-amenity-pill'><span class='bol-amenity-pill-icon'><svg width='12' height='12' viewBox='0 0 20 20' fill='none'><circle cx='10' cy='10' r='10' fill='#D89410'/><path d='M6 10.5l3 3 5-5' stroke='#fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg></span> %s</span>", esc_html( $val ) );
            }
        } ?>
    </div>
</div>
                <?php
            } else {
                ?>
                <div class="bol-amenity-item">
                    <div class="bol-amenity-icon">
                        <i class="rtcl-icon rtcl-icon-<?php echo esc_attr( $icon ); ?>"></i>
                    </div>
                    <div class="bol-amenity-content">
                        <span class="bol-amenity-name"><?php echo esc_html( $field->getLabel() ); ?></span>
                        <span class="bol-amenity-value">
                            <?php
                            if ( $field->getType() === 'url' ) {
                                $nofollow = ! empty( $field->getNofollow() ) ? ' rel="nofollow"' : '';
                                printf( '<a href="%s" target="%s"%s>%s</a>',
                                    esc_url( $value ),
                                    esc_attr( $field->getTarget() ),
                                    $nofollow,
                                    esc_html( $field->getLabel() )
                                );
                            } else {
                                Functions::print_html( $value );
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <?php
            }
            $count++;
        }
    }
    ?>
</div>

<style>

.bol-amenities-wrap {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}
.bol-amenity-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0px 0px;
    background: #f9fafb12;
    border: 0px solid #f0f0f0;
    border-radius: 8px;
}
.bol-amenity-checkbox {
    grid-column: 1 / -1;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
}
.bol-amenity-icon {
    width: 32px;
    height: 32px;
    background: #fff8ec;
    border: 1px solid #fde68a;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.bol-amenity-icon i {
    color: #D89410;
    font-size: 14px;
}
.bol-amenity-content {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.bol-amenity-name {
    font-size: 11px;
    color: #888;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.bol-amenity-value {
    font-size: 14px;
    font-weight: 700;
    color: #1a1a2e;
}
.bol-amenity-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #1a1a2e;
}
.bol-amenity-label i {
    color: #D89410;
    font-size: 14px;
}
.bol-amenity-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.bol-amenity-pill {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 5px 12px;
    background: #F7F6F4;
    border: 1px solid #F7F6F4;
    border-radius: 8px;
}

@media (max-width: 768px) {
    .bol-amenities-wrap {
        grid-template-columns: repeat(2, 1fr);
    }
}
span.bol-amenity-pill-icon {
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
.single-product .rtcl-single-listing-details .widget {
    margin-bottom: -1px;
    background: #fff;
    border: 1px solid #e5e7eb;
    /* border-left: 2px solid #f97316; */
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 10px;
	box-shadow: 0 2px 12px #19222e0a;
}
</style>