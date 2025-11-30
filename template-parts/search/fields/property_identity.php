<?php 
$identity = isset($_GET['identity']) ? finderland_clean(wp_unslash($_GET['identity'])) : '';
$searchForm = isset($searchForm) ? $searchForm : '';
$id = "{$searchForm}field_identity";
?>
<div class="<?php echo esc_attr($class);?>">
    <div class="ps-form underline with-icon"><i class="lnil lnil-bank ps-form__icon"></i>
        <input id="<?php echo esc_attr($id);?>" type="text" name="identity" value="<?php echo esc_attr($identity);?>" class="form-control" placeholder="<?php esc_attr_e('Property ID', 'finderland');?>"/>
    </div>
</div>