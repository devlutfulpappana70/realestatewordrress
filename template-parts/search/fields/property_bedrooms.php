<?php 
$bedrooms = finderland_get_option('bedrooms_list', '1,2,3,4,5,6,7,8,9,10');
if(!empty($bedrooms)):
    $bedrooms = explode(',', $bedrooms);
    $request_room = isset($_GET['bedrooms']) ? finderland_clean(wp_unslash($_GET['bedrooms'])) : '';
    $searchForm = isset($searchForm) ? $searchForm : '';
    $id = "{$searchForm}field_bedrooms";
?>
<div class="<?php echo esc_attr($class);?>">
    <div class="ps-form underline with-icon select"><i class="lnil lnil-hospital-bed ps-form__icon"></i>
        <select name="bedrooms" class="form-control" id="<?php echo esc_attr($id);?>">
            <option value=""><?php esc_html_e('Bedrooms', 'finderland');?></option>
            <?php foreach ($bedrooms as $room) {?>
                <option value="<?php echo esc_attr($room);?>" <?php selected($room, $request_room);?>><?php echo esc_html($room);?></option>
            <?php }?>
        </select><i class="lnil lnil-chevron-down ps-form__select-toggle"></i>
    </div>
</div>
<?php endif;?>