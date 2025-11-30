
<div v-bind:class = "(view === 'list') ? 'ps-project ps-project--list' : 'ps-project ps-project--grid'" v-for="(property, index) in propertyItems" v-bind:key="property.key">
    <div class="ps-project__thumbnail">
        <div class="ps-project__image">
            <img src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" :data-src="property.image" class="finderland-lazy img-fluid wp-post-image" :alt="property.title" >
        </div>
        <a class="ps-project__overlay" :href="property.url"></a>
        <div class="ps-project__badges" v-html="property.labels"></div>
        
        <div class="gallery-mixed-content gallery-wrap" v-if="property.video != '' || property.gallery.length > 0">
            <a v-if="property.video" class="item-video" data-lg-size="1280-720" data-iframe="true" :href="property.video"><i class="ln-play"></i> <span>1</span></a>
            <a v-if="property.gallery.length > 0" class="item-galley" :href="property.gallery[0]"><i class="ln-picture"></i> <span v-text="property.gallery.length"></span></a>
            <a v-if="property.gallery.length > 1"class="hidden" v-for="img in property.gallery" :href="img"></a>
        </div>
    </div>
    <div class="ps-project__wrapper" v-if="view === 'list'">
        <div class="ps-project__top">
            <div class="ps-project__top-left">
                <h4 class="ps-project__name"><a :href="property.url" v-html="property.title"></a></h4>
                <p class="ps-project__address" v-html="property.address"></p>
            </div>
            <div class="ps-project__top-right" v-html="property.price_html"></div>
        </div>
        <div class="ps-project__content">
            <div class="ps-project__meta">
                <figure v-if="property.agent_url">
                    <figcaption><?php esc_html_e( 'Realtors', 'finderland' );?></figcaption>
                    <p><a :href="property.agent_url" v-html="property.agent"></a></p>
                </figure>
                <figure v-if="property.status">
                    <figcaption><?php esc_html_e( 'Status', 'finderland' );?></figcaption>
                    <p v-html="property.status"></p>
                </figure>
                <figure v-if="property.property_type">
                    <figcaption><?php esc_html_e( 'Type', 'finderland' );?></figcaption>
                    <p v-html="property.property_type"></p>
                </figure>
                <figure v-if="property.year_build">
                    <figcaption><?php esc_html_e( 'Time', 'finderland' );?></figcaption>
                    <p v-html="property.year_build"></p>
                </figure>
                <figure v-if="property.direction">
                    <figcaption><?php esc_html_e( 'Direction', 'finderland' );?></figcaption>
                    <p v-html="property.direction"></p>
                </figure>
            </div>
            <div class="ps-project__services">
                <p class="h-size" v-if="property.size"><span><i class="lnil lnil-size"></i>{{property.size}}</span></p>
                <p class="h-beds" v-if="property.beds"><span><i class="lnil lnil-hospital-bed"></i>{{property.beds}}</span></p>
                <p class="h-baths" v-if="property.baths"><span><i class="ln-bathtub"></i>{{property.baths}}</span></p>
                <p class="h-gara" v-if="property.gara"><span><i class="lnil lnil-car"></i>{{property.gara}}</span></p>
                <p class="h-pool" v-if="property.pool"><span><i class="ln-swim"></i>{{property.pool}}</span></p>
            </div>
        </div>
    </div>
    <div class="ps-project__content" v-else>
        <h4 class="ps-project__name"><a :href="property.url" v-html="property.title"></a></h4>
        <p class="ps-project__address" v-html="property.address"></p>
        <div v-html="property.price_html"></div>
        <div class="ps-project__meta">
            <figure v-if="property.agent_url">
                <figcaption><?php esc_html_e( 'Realtors', 'finderland' );?></figcaption>
                <p><a :href="property.agent_url" v-html="property.agent"></a></p>
            </figure>
            <figure v-if="property.status">
                <figcaption><?php esc_html_e( 'Status', 'finderland' );?></figcaption>
                <p v-html="property.status"></p>
            </figure>
            <figure v-if="property.year_build">
                <figcaption><?php esc_html_e( 'Time', 'finderland' );?></figcaption>
                <p v-html="property.year_build"></p>
            </figure>
        </div>
        <div class="ps-project__services">
            <p class="h-size" v-if="property.size"><span><i class="lnil lnil-size"></i>{{property.size}}</span></p>
            <p class="h-beds" v-if="property.beds"><span><i class="lnil lnil-hospital-bed"></i>{{property.beds}}</span></p>
            <p class="h-baths" v-if="property.baths"><span><i class="ln-bathtub"></i>{{property.baths}}</span></p>
        </div>
    </div>
</div>