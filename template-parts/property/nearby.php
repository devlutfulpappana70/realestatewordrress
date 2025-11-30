<?php
$yelp = finderland_get_option('yelp');
$yelp_api = finderland_get_option('yelp_api_key');

if( $yelp != 0 && $yelp_api != '' ) {
?>
<div data-id="<?php echo esc_attr($id);?>" id="property-nearby" class="ps-project__block ps-property__nearby">
    <div class="block-title-wrap d-flex justify-content-between align-items-center" v-if="nearbyItems.length > 0">
        <h3 class="ps-project__heading"><?php esc_html_e("What's Nearby?", 'finderland'); ?></h3>
        <div class="small-text grey nearby-logo"><?php echo esc_html__("Powered by", 'finderland'); ?> <i class="fa fa-yelp"></i> <strong><?php echo esc_html__("Yelp", 'finderland'); ?></strong></div>
    </div>
    <div class="ps-project__nearby" v-if="nearbyItems.length > 0">
        <div class="row">
            <div class="col-md-6 col-sm-12" v-for="(nearby, index) in nearbyItems">

                <div class="ps-block--project-nearby" v-if="nearby.items.length > 0">
                    <div class="ps-block__top">
                        <p class="ps-block__heading" v-html="nearby.title"></p>
                    </div>
                    <div class="ps-block__bottom">
                        <div class="ps-block__item" v-for="(n, i) in nearby.items">
                            <div class="ps-block__item-left"><p v-html="n.name"></p></div>
                            <div class="ps-block__item-right">
                                <div class="rating-wrap">
                                    <div class="rating">
                                        <select class="ps-rating" data-read-only="true">
                                            <option value="0">0</option>
                                            <option value="1" :selected="n.rating == 1">1</option>
                                            <option value="2" :selected="n.rating == 2">2</option>
                                            <option value="3" :selected="n.rating == 3">3</option>
                                            <option value="4" :selected="n.rating == 4">4</option>
                                            <option value="5" :selected="n.rating == 5">5</option>
                                        </select>
                                        <small class="count-review" v-text="n.review_count"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>    
                </div>

            </div>
        </div>
    </div>
</div>
<?php }?>