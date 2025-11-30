<?php
$show_viewed_properties = finderland_get_option( 'viewed_properties', '1' );
if($show_viewed_properties == '1'){
$sliderConfig = finderland_slider_config();
?>
    <div id="property-viewed-properties" data-id="<?php echo esc_attr($property->get_ID());?>" class="ps-block__single-properties" v-if="properties.length > 0">
        <div class="ps-section__header" v-if="properties.length > 0">
            <h3 class="ps-section__heading"><?php esc_html_e( 'Recently Viewed', 'finderland' );?></h3>
            <div class="ps-section__carousel-navigation ps-block__navigation" v-if="properties.length > 4">
                <a class="ps-btn--carouse-arrow prev ps-carousel__prev" href="#viewed-properties"><i class="lnil lnil-chevron-left"></i></a>
                <a class="ps-btn--carouse-arrow next ps-carousel__next" href="#viewed-properties"><i class="lnil lnil-chevron-right"></i></a>
            </div>
        </div>
        <div class="ps-section__content" v-if="properties.length > 0">
            <div id="viewed-properties" class="owl-slider not-auto-slider ps-carousel"  
            data-owl-auto="<?php echo esc_attr($sliderConfig['auto']);?>" 
            data-owl-loop="<?php echo esc_attr($sliderConfig['loop']);?>" 
            data-owl-speed="<?php echo esc_attr($sliderConfig['speed']);?>" 
            data-owl-gap="<?php echo esc_attr($sliderConfig['gap']);?>" 
            data-owl-item="<?php echo esc_attr($sliderConfig['item']);?>" 
            data-owl-item-xs="<?php echo esc_attr($sliderConfig['item_xs']);?>" 
            data-owl-item-sm="<?php echo esc_attr($sliderConfig['item_sm']);?>" 
            data-owl-item-md="<?php echo esc_attr($sliderConfig['item_md']);?>" 
            data-owl-item-lg="<?php echo esc_attr($sliderConfig['item_lg']);?>" 
            data-owl-duration="<?php echo esc_attr($sliderConfig['duration']);?>" 
            data-owl-mousedrag="<?php echo esc_attr($sliderConfig['mousedrag']);?>" 
            data-owl-nav="true" 
            data-owl-dots="false" 
            >
                <div class="ps-project ps-project--grid" v-for="(property, index) in properties">
                    <div class="ps-project__thumbnail">
                        <div class="ps-project__image">
                            <img class="finderland-lazy owl-lazy" src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" :data-src="property.image" :alt="property.title" />
                        </div>
                        <a class="ps-project__overlay" :href="property.url"></a>
                        <div class="ps-project__badges" v-html="property.labels"></div>
                        <div class="ps-project__actions"></div>
                    </div>
                    <div class="ps-project__content">
                        <h4 class="ps-project__name"><a :href="property.url" v-text="property.title"></a></h4>
                        <p class="ps-project__address" v-text="property.address"></p>
                        <div v-html="property.price_html"></div>
                        <div class="ps-project__meta">
                            <figure v-if="property.agent_url">
                                <figcaption><?php esc_html_e( 'Realtors', 'finderland' );?></figcaption>
                                <p><a :href="property.agent_url" v-text="property.agent"></a></p>
                            </figure>
                            <figure v-if="property.status">
                                <figcaption><?php esc_html_e( 'Status', 'finderland' );?></figcaption>
                                <p v-text="property.status"></p>
                            </figure>
                            <figure v-if="property.year_build">
                                <figcaption><?php esc_html_e( 'Time', 'finderland' );?></figcaption>
                                <p v-text="property.year_build"></p>
                            </figure>
                        </div>
                        <div class="ps-project__services">
                            <p v-if="property.size"><span><i class="lnil lnil-size"></i>{{ property.size }}</span></p>
                            <p v-if="property.beds"><span><i class="lnil lnil-hospital-bed"></i>{{ property.beds }}</span></p>
                            <p v-if="property.baths"><span><i class="ln ln-bathtub"></i>{{ property.baths }}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php }?>