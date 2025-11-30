<?php 
$rooms = finderland_get_option('garage_list', '1,2,3,4,5,6,7,8,9,10');
if(!empty($rooms)):
    $rooms = explode(',', $rooms);
    $request_room = isset($_GET['garage']) ? finderland_clean(wp_unslash($_GET['garage'])) : '';
    $searchForm = isset($searchForm) ? $searchForm : '';
    $id = "{$searchForm}field_garage";
?>
    <div class="<?php echo esc_attr($class);?>">
        <div class="ps-form underline with-icon select"><i class="lnil lnil-car ps-form__icon"></i>
            <select name="garage" class="form-control" id="<?php echo esc_attr($id);?>">
                <option value=""><?php esc_html_e('Garages', 'finderland');?></option>
                <?php foreach ($rooms as $room) {?>
                    <option value="<?php echo esc_attr($room);?>" <?php selected($room, $request_room);?>><?php echo esc_html($room);?></option>
                <?php }?>
            </select><i class="lnil lnil-chevron-down ps-form__select-toggle"></i>
        </div>
    </div>
<?php endif;?>