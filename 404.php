<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Finderland
 */

get_header();
?>
	<div class="ps-page--404">
        <div class="container">
            <div class="ps-block--404">
                <div class="ps-block__image"><img src="<?php echo esc_url(FINDERLAND_URL . '/assets/img/404.png');?>" alt=""></div>
                <div class="ps-block__content">
                    <h3><?php esc_html_e( 'Ohh! Page not found', 'finderland' ); ?></h3>
					<p><?php esc_html_e( 'You seem can’t to find the page you’re looking for', 'finderland' ); ?></p>
					<a class="ps-btn" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e( 'Back To Home Page', 'finderland' ); ?></a>
                </div>
            </div>
        </div>
	</div>
	
<?php
get_footer();
