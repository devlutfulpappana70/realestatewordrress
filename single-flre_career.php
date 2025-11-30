<?php 
get_header();
finderland_set_count_viewed(get_the_ID());
$location = '';
if(function_exists('finderland_taxonomy_terms')){
    $location = finderland_taxonomy_terms(get_the_ID(), 'flre_career_location', 'flre_career');
}

$position = get_post_meta(get_the_ID(), 'flre_career_position', true);

$jobPosition = '';
if(!empty($location)){
    if(!empty($position)){
        $jobPosition = "{$location} / {$position}";
    }
}else{
    if(!empty($position)){
        $jobPosition = "{$position}";
    }
}
?>

    <div class="ps-page--inner" id="careers">
        <div class="container">
            <div class="ps-page__header">
                <?php finderland_breadcrumbs();?>
                
                <?php if( has_post_thumbnail( get_the_ID() ) ){?>
					<div class="ps-page__hero">
						<?php finderland_post_thumbnail(get_the_ID(), 'finderland_1540x700');?>	
					</div>
				<?php }?>
            </div>
        </div>
        <div class="ps-page__content">
            <div class="ps-career-detail">
                <div class="container">
                    <div class="ps-layout--with-sidebar">
                        <div class="ps-layout__left">
                            <div class="ps-block--career-detail">
                                <div class="ps-block__top">
                                    <h3><?php the_title();?></h3>
                                    
                                    <?php if(!empty($jobPosition)):?>
                                        <p><?php echo esc_html($jobPosition);?></p>
                                    <?php endif;?>

                                </div>
                                <div class="ps-block__content ps-document">
                                    <?php 
                                        if ( have_posts() ) :
                                            while ( have_posts() ) : the_post();
                                                the_content();
                                            endwhile;
                                        endif;
                                    ?>
                                </div>
                                
                                <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/career/form'); }?>

                            </div>
                        </div>

                        <?php 
                        if (function_exists('finderland_link_taxonomy_terms')) {
                            $departments = finderland_link_taxonomy_terms('flre_career_depart');
                            if(count($departments) > 0){
                        ?>
                            <div class="ps-layout__right">
                                <div class="ps-widget ps-widget--blog ps-widget--deparments">
                                    <h3 class="ps-widget__heading"><?php esc_html_e('Departments', 'finderland');?></h3>
                                    <div class="ps-widget__content">
                                        <ul class="ps-widget__links">
                                            <?php foreach($departments as $department):?>
                                                <li><a href="<?php echo esc_url($department['url']);?>"><?php echo esc_html($department['name']);?> <span><?php echo esc_html($department['count']);?></span></a></li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            }
                        }
                        ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php get_footer();?>