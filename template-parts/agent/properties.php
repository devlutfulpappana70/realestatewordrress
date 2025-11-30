<?php 
$sliderConfig = finderland_slider_config();
?>
<div id="agent-properties" data-id="<?php echo esc_attr($agent['id']);?>">
    <div class="ps-section__header">
        <div class="ps-section__header-left">
            <h3 class="ps-section__heading"><?php esc_html_e( 'Properties', 'finderland' );?> ({{found_posts}})</h3>
            <div class="ps-section__links" v-if="status.length > 0">
                <a v-bind:class="(filter === 'all') ? 'active' : ''" href="javascript:;" @click="clickFilter('all')"><?php esc_html_e('All', 'finderland');?></a>
                <a v-bind:class="(filter === s.slug) ? 'active' : ''" href="javascript:;" @click="clickFilter(s.slug)" v-for="(s, index) in status" :key="s.id" v-text="s.name"></a>
            </div>
        </div>
        <div class="ps-section__header-right">
            <div class="ps-section__carousel-navigation">
                <a class="ps-carousel__prev ps-btn--carouse-arrow prev" href="#similar-properties"><i class="lnil lnil-chevron-left"></i></a>
                <a class="ps-carousel__next ps-btn--carouse-arrow next" href="#similar-properties"><i class="lnil lnil-chevron-right"></i></a>
            </div>
        </div>
    </div>
    <div class="ps-section__content">
        <div v-if="propertyItems.length > 0">
            <div id="similar-properties" class="owl-slider not-auto-slider ps-carousel" 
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
                <div class="ps-project ps-project--grid" v-for="(property, index) in propertyItems">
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
                            <p v-if="property.size"><span><i class="lnil lnil-size"></i>{{property.size}}</span></p>
                            <p v-if="property.beds"><span><i class="lnil lnil-hospital-bed"></i>{{property.beds}}</span></p>
                            <p v-if="property.baths"><span><i class="ln ln-bathtub"></i>{{property.baths}}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="justify-content-between align-items-center">
                <p><?php esc_html_e('No Results Found!', 'finderland');?></p>
            </div>
        </div>
    </div>
</div>