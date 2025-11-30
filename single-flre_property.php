<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Finderland
 */
get_header();
?>
<?php 
global $post;
$property = finderland_get_property($post);
finderland_set_count_viewed(get_the_ID());
?>
    <div class="ps-page--single-property">
        <div class="ps-page__header">
            <div class="container">
                <?php finderland_breadcrumbs();?>
            </div>
        </div>
        <div class="ps-page__content">
            <div class="container">
                <div class="ps-section--single-project">
                    <div class="ps-section__left">
                        <div class="ps-project ps-project--detail">
                            <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/content', ['property' => $property]);}?>
                        </div>
                    </div>
                    <div class="ps-section__right">
                        <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/agent', ['property' => $property]);}?>
                        <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/mortgage_calculator', ['property' => $property]);}?>
                    </div>
                </div>
                <div class="ps-section with-carousel ps-project-listing">
                    <div class="container">
                        <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/similar_listing', ['property' => $property]);}?>
                    </div>
                </div>
                <div class="ps-section with-carousel ps-project-listing">
                    <div class="container">
                    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/property/recently_viewed', ['property' => $property]);}?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
get_footer();
