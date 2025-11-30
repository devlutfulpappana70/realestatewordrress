<?php
$walkscore = finderland_get_option('walkscore');
$walkscore_api = finderland_get_option('walkscore_api');

if( $walkscore != 0 && $walkscore_api != '' ) {
    if ( function_exists('finderland_walkscore' ) ) {
    ?>
        <div class="ps-property__walkscore">
            <h3><?php esc_html_e('Walkscore', 'finderland');?></h3>
            <div class="ps-property__walkscore-content"><?php finderland_walkscore($property->get_ID());?></div>
        </div>
    <?php }?>
<?php }?>