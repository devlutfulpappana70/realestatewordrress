<?php 
$rooms = finderland_get_option('bathrooms_list', '1,2,3,4,5,6,7,8,9,10');
if(!empty($rooms)):
    $rooms = explode(',', $rooms);
    $request_room = isset($_GET['bathrooms']) ? finderland_clean(wp_unslash($_GET['bathrooms'])) : '';
    $searchForm = isset($searchForm) ? $searchForm : '';
    $id = "{$searchForm}field_bathrooms";
?>
<div class="<?php echo esc_attr($class);?>">
    <div class="ps-form underline with-icon select"><i class="ln-bathtub ps-form__icon"></i>
        <select name="bathrooms" class="form-control" id="<?php echo esc_attr($id);?>">
            <option value=""><?php esc_html_e('Bathrooms', 'finderland');?></option>
            <?php foreach ($rooms as $room) {?>
                <option value="<?php echo esc_attr($room);?>" <?php selected($room, $request_room);?>><?php echo esc_html($room);?></option>
            <?php }?>
        </select><i class="lnil lnil-chevron-down ps-form__select-toggle"></i>
    </div>
</div>
<?php endif;?>