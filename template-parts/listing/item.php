<div v-bind:class = "(view === 'list') ? '' : 'ps-grid__item'">
    <div v-bind:class = "(view === 'list') ? 'ps-project ps-project--list' : 'ps-project ps-project--grid'">
        <div class="ps-project__thumbnail">
            <div class="ps-project__image">
                <img src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo esc_url($property['image']);?>" class="finderland-lazy img-fluid wp-post-image" alt="<?php echo esc_attr($property['title']);?>" >
            </div>
            <a class="ps-project__overlay" href="<?php echo esc_url($property['url']);?>"></a>
            <?php if(!empty($property['labels'])){?>
                <div class="ps-project__badges"><?php echo finderland_esc($property['labels']);?></div>
            <?php }?>

            <?php if( !empty($property['video']) || !empty($property['gallery']) ):?>
                <div class="gallery-mixed-content gallery-wrap">
                    <?php if( !empty($property['video']) ):?>
                        <a class="item-video" data-lg-size="1280-720" data-iframe="true" href="<?php echo esc_attr($property['video']);?>"><i class="ln-play"></i> <span>1</span></a>
                    <?php endif;?>

                    <?php if( !empty($property['gallery']) ):?>
                        <?php foreach($property['gallery'] as $key => $url){
                            if($key == 0){
                                echo '<a class="item-galley" href="'.esc_url($url).'"><i class="ln-picture"></i> <span>'.esc_html(count($property['gallery'])).'</span></a>';
                            }else{
                                echo '<a class="hidden" href="'.esc_url($url).'"></a>';
                            }
                        }?>
                    <?php endif;?>
                </div>
            <?php endif;?>
        </div>
        <div class="ps-project__wrapper" v-if="view === 'list'">
            <div class="ps-project__top">
                <div class="ps-project__top-left">
                    <h4 class="ps-project__name"><a href="<?php echo esc_url($property['url']);?>"><?php echo esc_html($property['title']);?></a></h4>
                    <p class="ps-project__address"><?php echo esc_html($property['address']);?></p>
                </div>
                <div class="ps-project__top-right">
                    <?php echo finderland_esc($property['price_html']);?>
                </div>
            </div>
            <div class="ps-project__content">
                <div class="ps-project__meta">
                    
                    <?php if(!empty($property['agent_url'])):?>
                        <figure>
                            <figcaption><?php esc_html_e( 'Realtors', 'finderland' );?></figcaption>
                            <p><a href="<?php echo esc_url($property['agent_url']);?>"><?php echo esc_html($property['agent']);?></a></p>
                        </figure>
                    <?php endif;?>

                    <?php if(!empty($property['status'])):?>
                        <figure>
                            <figcaption><?php esc_html_e( 'Status', 'finderland' );?></figcaption>
                            <p><?php echo esc_html($property['status']);?></p>
                        </figure>
                    <?php endif;?>

                    <?php if(!empty($property['property_type'])):?>
                        <figure>
                            <figcaption><?php esc_html_e( 'Type', 'finderland' );?></figcaption>
                            <p><?php echo esc_html($property['property_type']);?></p>
                        </figure>
                    <?php endif;?>

                    <?php if(!empty($property['year_build'])):?>
                        <figure>
                            <figcaption><?php esc_html_e( 'Time', 'finderland' );?></figcaption>
                            <p><?php echo esc_html($property['year_build']);?></p>
                        </figure>
                    <?php endif;?>

                    <?php if(!empty($property['direction'])):?>
                        <figure>
                            <figcaption><?php esc_html_e( 'Direction', 'finderland' );?></figcaption>
                            <p><?php echo esc_html($property['direction']);?></p>
                        </figure>
                    <?php endif;?>

                </div>
                <div class="ps-project__services">
                    <?php if(!empty($property['size'])):?>
                        <p><span><i class="lnil lnil-size"></i><?php echo esc_html($property['size']);?></span></p>
                    <?php endif;?>

                    <?php if(!empty($property['beds'])):?>
                        <p><span><i class="lnil lnil-hospital-bed"></i><?php echo esc_html($property['beds']);?></span></p>
                    <?php endif;?>

                    <?php if(!empty($property['baths'])):?>
                        <p><span><i class="ln-bathtub"></i><?php echo esc_html($property['baths']);?></span></p>
                    <?php endif;?>

                    <?php if(!empty($property['gara'])):?>
                        <p><span><i class="lnil lnil-car"></i><?php echo esc_html($property['gara']);?></span></p>
                    <?php endif;?>

                    <?php if(!empty($property['pool'])):?>
                        <p><span><i class="ln-swim"></i><?php echo esc_html($property['pool']);?></span></p>
                    <?php endif;?>
                </div>
            </div>
        </div>
        <div class="ps-project__content" v-else>
            <h4 class="ps-project__name"><a href="<?php echo esc_url($property['url']);?>"><?php echo esc_html($property['title']);?></a></h4>
            <p class="ps-project__address"><?php echo esc_html($property['address']);?></p>
            <div><?php echo finderland_esc($property['price_html']);?></div>
            <div class="ps-project__meta">
                <?php if(!empty($property['agent_url'])):?>
                    <figure>
                        <figcaption><?php esc_html_e( 'Realtors', 'finderland' );?></figcaption>
                        <p><a href="<?php echo esc_url($property['agent_url']);?>"><?php echo esc_html($property['agent']);?></a></p>
                    </figure>
                <?php endif;?>

                <?php if(!empty($property['status'])):?>
                    <figure>
                        <figcaption><?php esc_html_e( 'Status', 'finderland' );?></figcaption>
                        <p><?php echo esc_html($property['status']);?></p>
                    </figure>
                <?php endif;?>

                <?php if(!empty($property['year_build'])):?>
                    <figure>
                        <figcaption><?php esc_html_e( 'Time', 'finderland' );?></figcaption>
                        <p><?php echo esc_html($property['year_build']);?></p>
                    </figure>
                <?php endif;?>
            </div>
            <div class="ps-project__services">
                <?php if(!empty($property['size'])):?>
                    <p><span><i class="lnil lnil-size"></i><?php echo esc_html($property['size']);?></span></p>
                <?php endif;?>

                <?php if(!empty($property['beds'])):?>
                    <p><span><i class="lnil lnil-hospital-bed"></i><?php echo esc_html($property['beds']);?></span></p>
                <?php endif;?>

                <?php if(!empty($property['baths'])):?>
                    <p><span><i class="ln-bathtub"></i><?php echo esc_html($property['baths']);?></span></p>
                <?php endif;?>
            </div>
        </div>
    </div>
</div>
