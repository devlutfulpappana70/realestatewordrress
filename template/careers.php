<?php
/**
 * Template Name: Finderland - Careers
 */
get_header();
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
            <?php 
                if ( have_posts() ) :
                    while ( have_posts() ) : the_post();
                        the_content();
                    endwhile;
                endif;
            ?>

            <?php if (function_exists('finderland_link_taxonomy_terms')) {?>
                <div id="career-jobs-listing" class="ps-career-jobs">
                    <div class="container">
                        <div class="ps-section__header">
                            <?php
                            $locations = finderland_link_taxonomy_terms('flre_career_location', -1, true);
                            if(count($locations) > 0):
                            ?>
                            <figure class="ps-section__locations">
                                <figcaption><?php esc_html_e('By Locations', 'finderland');?></figcaption>
                                <ul class="ps-section__links">
                                    <li class="active"><a href="javascript:void(0)" @click="clickFilterLocation('all')" data-filter="all"><?php esc_html_e('All', 'finderland');?></a></li>
                                    <?php foreach($locations as $location):?>
                                        <li><a href="javascript:void(0)" @click="clickFilterLocation('<?php echo esc_attr($location['slug']);?>')" data-filter="<?php echo esc_attr($location['slug']);?>"><?php echo esc_html($location['name']);?></a></li>
                                    <?php endforeach;?>
                                </ul>
                            </figure>
                            <?php endif;?>

                            <?php
                            $departments = finderland_link_taxonomy_terms('flre_career_depart', -1, true);
                            if(count($departments) > 0):
                            ?>
                            <figure class="ps-section__jobs">
                                <figcaption><?php esc_html_e('By Jobs', 'finderland');?></figcaption>
                                <ul class="ps-section__links">
                                    <li class="active"><a href="javascript:void(0)" @click="clickFilterJob('all')" data-filter="all"><?php esc_html_e('All', 'finderland');?></a></li>
                                    <?php foreach($departments as $department):?>
                                        <li><a href="javascript:void(0)" @click="clickFilterJob('<?php echo esc_attr($department['slug']);?>')" data-filter="<?php echo esc_attr($department['slug']);?>"><?php echo esc_html($department['name']);?></a></li>
                                    <?php endforeach;?>
                                </ul>
                            </figure>
                            <?php endif;?>
                        </div>
                        <div class="ps-section__content">
                            <div class="ps-section__job-items">
                                <div class="row" v-if="jobItems.length > 0">
                                    
                                    <div class="col-md-6 col-12" v-for="(job, index) in jobItems">
                                        <div class="ps-block--job">
                                            <div class="ps-block__content">
                                                <h4 class="ps-block__name"><a :href="job.url">{{ job.title }}</a></h4>
                                                <p v-text="job.excerpt"></p>
                                            </div>
                                            <div class="ps-block__bottom">
                                                <p v-text="job.position"></p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row" v-else><div class="col-12"><p><?php esc_html_e('No jobs found.', 'finderland');?></p></div></div>
                            </div>

                            <?php $email_career = finderland_get_option('email_career'); ?>
                            <?php if(!empty($email_career)):?>
                                <div class="ps-section__bottom">
                                    <h4><?php esc_html_e('Can\'t find the position for you?', 'finderland');?></h4>
                                    <p><?php esc_html_e('We\'re always interested in meeting outstanding candidates, regardless of our open positions. Reach out to us with your resume at', 'finderland');?> <a class="ps-highlight" href="mailto:<?php echo esc_attr($email_career);?>"><?php echo esc_html($email_career);?></a></p>
                                </div>
                            <?php endif;?>
                        </div>
                    </div>
                </div>
            <?php }?>
        </div>
    </div>
<?php get_footer();?>