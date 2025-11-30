<div data-id="<?php echo esc_attr($id);?>" id="property-floor-plan" class="ps-project__block">
    <h3 class="ps-project__heading" v-if="floors.length > 0"><?php esc_html_e('Floor Plan', 'finderland');?></h3>
    <div class="ps-block--floor-plan" v-if="floors.length > 0">
        <div :id="'accordionFloor' + index" class="ps-accordion ps-accordion--floor-plan" v-for="(floor, index) in floors">
            <div class="ps-accordion__header">
                <div class="ps-accordion__header-wrapper">
                    <p><strong v-text="floor.name"></strong></p>
                    <p class="ps-accordion__params">
                        <span v-if="floor.size"> <strong><?php esc_html_e('Size:', 'finderland');?></strong>:  {{ floor.size }}</span>
                        <span v-if="floor.bedroom"> <strong><?php esc_html_e('Bed:', 'finderland');?></strong>:  {{ floor.bedroom }}</span>
                        <span v-if="floor.bathroom"> <strong><?php esc_html_e('Bath:', 'finderland');?></strong>:  {{ floor.bathroom }}</span>
                        <span v-if="floor.price"> <strong><?php esc_html_e('Price:', 'finderland');?></strong>: {{ floor.price }}</span>
                    </p>
                </div>
                <div class="ps-accordion__icon"><i class="lnil lnil-chevron-down"></i></div>
            </div>
            <div class="ps-accordion__content">
                <img v-if="floor.image" :src="floor.image" class="finderland-lazy img-responsive" :alt="floor.name"/>
                <p v-text="floor.description"></p>
            </div>
        </div>
    </div>
</div>