<div class="ps-project__top">

    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/gallery', ['property' => $property]);}?>

    <div class="ps-project__header">
        <div class="ps-project__header-left">
            <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/title', ['title' => $property->get_title()]);}?>
            <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/address', ['address' => $property->get_address()]);}?>
            <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/price', ['property' => $property]);}?>
        </div>
        <div class="ps-project__header-right">
            <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/tools', ['property' => $property]);}?>
        </div>
    </div>

    <div class="ps-project__information">
        <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/overview', ['property' => $property]);}?>
    </div>

</div>
<div class="ps-project__content">
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/description', ['property' => $property]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/additionals', ['additionals' => $property->get_additionals()]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/amenities', ['id' => $property->get_ID()]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/floor_plan', ['id' => $property->get_ID()]);}?>

    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/schedule', ['property' => $property]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/localtion', ['property' => $property]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/media', ['property' => $property]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/walkscore', ['property' => $property]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/nearby', ['id' => $property->get_ID()]);}?>
    
    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/comments', ['property' => $property]);}?>
</div>
<div class="ps-project__review"></div>