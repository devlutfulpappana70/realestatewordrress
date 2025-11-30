<?php if(count($additionals) > 0):?>
    <div class="ps-project__block ps-property__additionals">
        <div class="ps-project__heading"><?php esc_html_e('Additional Details', 'finderland');?></div>
        <div class="ps-additionals">
            <ul class="list-2-cols list-unstyled">
                <?php foreach($additionals as $field):?>
                    <li><?php echo esc_html($field['title']);?>: <span><?php echo esc_html($field['value']);?></span></li>
                <?php endforeach;?>
            </ul>
        </div>
    </div>
<?php endif;?>