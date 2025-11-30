<?php
$type = '';
$status = '';

$direction = $property->get_direction() ? $property->get_direction() : '';
$id = $property->get_property_identity() ? $property->get_property_identity() : get_the_ID();
$year = $property->get_year_build() ? $property->get_year_build() : '';
$size = $property->get_size() ? $property->get_size() : '';
$bed = $property->get_bedrooms() ? $property->get_bedrooms() : '';
$bath = $property->get_bathrooms() ? $property->get_bathrooms() : '';
$garage = $property->get_garage() ? $property->get_garage() : '';
$pool = $property->get_pool() ? $property->get_pool() : '';

if(function_exists('finderland_taxonomy_terms')){
    $status = finderland_taxonomy_terms($property->get_ID(), 'flre_property_status', 'flre_property');
    $type = finderland_taxonomy_terms($property->get_ID(), 'flre_property_type', 'flre_property');
}

?>
<?php if(!empty($status)):?>
    <div class="ps-project__meta">

        <?php if(!empty($status)):?>
            <figure>
                <figcaption><?php esc_html_e('Status', 'finderland');?></figcaption>
                <p><?php echo esc_html($status);?></p>
            </figure>
        <?php endif;?>

        <?php if(!empty($year)):?>
            <figure>
                <figcaption><?php esc_html_e('Year Built', 'finderland');?></figcaption>
                <p><?php echo esc_html($year);?></p>
            </figure>
        <?php endif;?>

        <?php if(!empty($type)):?>
            <figure>
                <figcaption><?php esc_html_e('Type', 'finderland');?></figcaption>
                <p><?php echo esc_html($type);?></p>
            </figure>
        <?php endif;?>

        <?php if(!empty($direction)):?>
            <figure>
                <figcaption><?php esc_html_e('Direction', 'finderland');?></figcaption>
                <p><?php echo esc_html($direction);?></p>
            </figure>
        <?php endif;?>

        <?php if(!empty($id)):?>
            <figure>
                <figcaption><?php esc_html_e('Property ID', 'finderland');?></figcaption>
                <p><?php echo esc_html($id);?></p>
            </figure>
        <?php endif;?>

    </div>

    <?php if(!empty($size) || !empty($bed) || !empty($bath) || !empty($garage) || !empty($pool)):?>
        <div class="ps-project__services">

            <?php if(!empty($size)):?>
                <p><span><i class="lnil lnil-size"></i><?php echo esc_html($size);?></span></p>
            <?php endif;?>

            <?php if(!empty($bed)):?>
                <p>
                    <span><i class="lnil lnil-hospital-bed"></i>
                        <?php
                        printf( _nx( '1 Bedroom', '%1$s Bedrooms', esc_html($bed), 'bedrooms number', 'finderland' ),
                                number_format_i18n( esc_html($bed) ), get_the_title() );
                        ?>
                    </span>
                </p>
            <?php endif;?>
            
            <?php if(!empty($bath)):?>
                <p>
                    <span><i class="ln-bathtub"></i>
                        <?php
                        printf( _nx( '1 Bathoom', '%1$s Bathooms', esc_html($bath), 'bathooms number', 'finderland' ),
                                number_format_i18n( esc_html($bath) ), get_the_title() );
                        ?>
                    </span>
                </p>
            <?php endif;?>

            <?php if(!empty($garage)):?>
                <p>
                    <span><i class="lnil lnil-car"></i>
                        <?php
                        printf( _nx( '1 Gara', '%1$s Garages', esc_html($garage), 'garage number', 'finderland' ),
                                number_format_i18n( esc_html($garage) ), get_the_title() );
                        ?>
                    </span>
                </p>
            <?php endif;?>

            <?php if(!empty($pool)):?>
                <p>
                    <span><i class="ln-swim"></i>
                        <?php
                        printf( _nx( '1 Pool', '%1$s Pools', esc_html($pool), 'pools number', 'finderland' ),
                                number_format_i18n( esc_html($pool) ), get_the_title() );
                        ?>
                    </span>
                </p>
            <?php endif;?>

        </div>
    <?php endif;?>
<?php endif;?>