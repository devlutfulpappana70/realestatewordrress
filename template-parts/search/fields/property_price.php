<?php 
$min_price = isset($_GET['min-price']) ? finderland_clean(wp_unslash($_GET['min-price'])) : '';
$max_price = isset($_GET['max-price']) ? finderland_clean(wp_unslash($_GET['max-price'])) : '';
$searchForm = isset($searchForm) ? $searchForm : '';
$idMin = "{$searchForm}field_min_price";
$idMax = "{$searchForm}field_max_price";
?>
<div class="<?php echo esc_attr($class);?>">
    <div class="form-group form-price-range">
        <label><i class="lnil lnil-coin"></i> <?php esc_html_e('Price Range', 'finderland');?></label>
        <div class="price-range-wrap"><div class="price-range" data-max="<?php echo esc_attr(finderland_get_option('property_price_slider_max'));?>" data-min="<?php echo esc_attr(finderland_get_option('property_price_slider_min'));?>" data-currency="<?php echo esc_attr(finderland_get_option('currency_sign'));?>"></div></div>
        <div class="range-text">
            <input type="hidden" id="<?php echo esc_attr($idMin);?>" name="min-price" class="input-hidden form-control min-price-range-hidden range-input" value="<?php echo esc_attr($min_price);?>">
            <input type="hidden" id="<?php echo esc_attr($idMax);?>" name="max-price" class="input-hidden form-control max-price-range-hidden range-input" value="<?php echo esc_attr($max_price);?>">
            <span class="range-title range-title-from"><?php esc_html_e('From', 'finderland');?></span> <span class="min-price-range"></span> <span class="range-title range-title-to"><?php esc_html_e('To', 'finderland');?></span> <span class="max-price-range"></span>
        </div>
    </div>
</div>