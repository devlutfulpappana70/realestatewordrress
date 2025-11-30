<div data-id="<?php echo esc_attr($id);?>" id="property-amenities" class="ps-project__block ps-property__amenities">
    <h3 class="ps-project__heading" v-if="amenities.length > 0"><?php esc_html_e('Amenities', 'finderland');?></h3>
    <div class="amenitie-items row" v-if="amenities.length > 0">
        <div class="amenitie-item col-xl-3 col-lg-3 col-md-4 col-sm-6 col-6" v-for="(amenitie, index) in amenities">
            <span><i :class="amenitie.icon"></i></span>
            <a :href="amenitie.url" v-text="amenitie.title"></a>
        </div>
    </div>
</div>