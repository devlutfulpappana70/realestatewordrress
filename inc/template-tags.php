<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Finderland
 */

if ( ! function_exists( 'finderland_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function finderland_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'finderland' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'finderland_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function finderland_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'finderland' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'finderland_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function finderland_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'finderland' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'finderland' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'finderland' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'finderland' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'finderland' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'finderland' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;

if ( ! function_exists( 'finderland_terms_of_use' ) ) :
	function finderland_terms_of_use() {
		$terms_of_use = sprintf(
			esc_html_x( 'By submitting this form I agree to %s', 'terms of use', 'finderland' ),
			'<a href="' . esc_url( get_permalink(finderland_get_option('term_page_id')) ) . '" target="_blank">' . esc_html__('Terms of Use', 'finderland') . '</a>'
		);
		echo finderland_esc($terms_of_use);
	}
endif;

//Make the rating required.
add_filter( 'preprocess_comment', 'finderland_comment_rating_require_rating' );
function finderland_comment_rating_require_rating( $commentdata ) {
	if ( is_singular( 'flre_property' ) || is_singular( 'flre_agent' ) ) {
		if ( ! is_admin() && ( ! isset( $_POST['rating'] ) || 0 === intval( $_POST['rating'] ) ) )
		wp_die( esc_html__( 'Error: You did not add a rating. Hit the Back button on your Web browser and resubmit your comment with a rating.', 'finderland' ), '', ['back_link' => true] );
	}
	return $commentdata;
}

add_action( 'comment_post', 'finderland_save_comment_rating' );
function finderland_save_comment_rating( $comment_id ) {
	
	if ( !empty( $_POST['review_title'] ) ){
		$review_title = sanitize_text_field( $_POST['review_title'] );
		add_comment_meta( $comment_id, 'review_title', $review_title );
	}

	if ( ( isset( $_POST['rating'] ) ) && ( '' !== $_POST['rating'] ) ){
		$rating = intval( sanitize_text_field($_POST['rating']) );
		add_comment_meta( $comment_id, 'rating', $rating );
	}
}

function finderland_rating_field_select($rating = 0, $read_only = false, $echo = false) {
	$html = '
	<select name="rating" class="ps-rating" data-read-only="'. ($read_only ? 'true' : 'false') .'">
		<option value="0">0</option>
		<option value="1" '. selected($rating, 1, false) .'>1</option>
		<option value="2" '. selected($rating, 2, false) .'>2</option>
		<option value="3" '. selected($rating, 3, false) .'>3</option>
		<option value="4" '. selected($rating, 4, false) .'>4</option>
		<option value="5" '. selected($rating, 5, false) .'>5</option>
	</select>
	';

	if($echo){
		echo finderland_esc($html);
	}

	return $html;
}

function finderland_rating_field () {
	if ( is_singular( 'flre_property' ) || is_singular( 'flre_agent' ) ) {
		return '
		<div class="form-group form-group__rating">
			<label>'.esc_html__('Your Rating', 'finderland').'</label>
			'. finderland_rating_field_select() .'
		</div>
		';
	}

	return '';
}

/**
* Function Comment callback for product
* 
* @author nouthemes [nouthemes@gmail.com]
* @since 1.0
* @code Nam
*/
function finderland_comment_callback_post( $comment, $args, $depth ){
    global $comment_depth;
	$author = get_comment_author( get_comment_ID() );
	$title = get_comment_meta(get_comment_ID(), 'review_title', true);
    ?>
    <div class="ps-block-post-comment" id="comment-<?php comment_ID() ?>" data-id="<?php comment_ID() ?>">
		<div class="ps-block__left"><?php echo get_avatar($comment, 70); ?></div>
		<div class="ps-block__right">
			<div class="ps-block__top">
				<h4><?php echo esc_html($author);?></h4><span class="ps-block__created"><?php printf( _x( '%s ago', '%s = human-readable time difference', 'finderland' ), human_time_diff( get_comment_time( 'U' ), current_time( 'timestamp' ) ) ); ?></span>
			</div>
			<div class="ps-block__bottom">
				<div class="ps-block__content"><?php comment_text() ?></div>
				<?php comment_reply_link(array_merge( $args, array('reply_text' => esc_html__('Reply', 'finderland'), 'add_below' => 'comment', 'depth' => $depth, 'max_depth' => $args['max_depth']))) ?>

				<div class="ps-block__children">
    <?php
}

add_filter( 'comment_reply_link', 'finderland_comment_reply_link_class' );
function finderland_comment_reply_link_class( $html ) {
	$html = str_replace('comment-reply-link', 'ps-block__action comment-reply-link', $html);
	$html = str_replace('comment-reply-login', 'ps-block__action comment-reply-login', $html);
	return $html;
}

function finderland_comment_callback_property( $comment, $args, $depth ){
    global $comment_depth;
	$author = get_comment_author( get_comment_ID() );
	$title = get_comment_meta(get_comment_ID(), 'review_title', true);
	?>
	<div class="ps-block--agent-review" id="comment-<?php comment_ID() ?>" data-id="<?php comment_ID() ?>">
		<div class="ps-block__left"><?php echo get_avatar($comment, 70); ?></div>
		<div class="ps-block__right">
			<div class="ps-block__header">
				<?php if($title):?>
					<h4><?php echo esc_html($title);?></h4>
				<?php endif;?>
				<div class="ps-block__rating">
					<?php $rating = intval( get_comment_meta( get_comment_ID(), 'rating', true ) ); ?>
					<?php if($rating > 0){finderland_rating_field_select($rating, true, true);}?>
				</div>
			</div>
			<div class="ps-block__content"><?php comment_text() ?></div>
			<div class="ps-block__bottom">
				<p>
					<strong> <?php echo esc_html( $author );?></strong>. <?php esc_html_e('on', 'finderland');?> <?php comment_date(get_option('date_format'));?>

					<?php comment_reply_link(array_merge( $args, array('reply_text' => esc_html__('Reply', 'finderland'), 'add_below' => 'comment', 'depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
				</p>
			</div>
		</div>
	</div>
    <?php
}

function finderland_comment_end_callback_property($comment, $args, $depth) {
	echo '';
}


function finderland_comment_end_callback_post($comment, $args, $depth) {
	echo '</div></div></div></div>';
}

function finderland_pagination_style()
{
	$pagination = 'number';

	if ( 
		is_tax( 'flre_property_type' ) || 
		is_tax( 'flre_property_status' ) || 
		is_tax( 'flre_property_feature' ) || 
		is_tax( 'flre_property_label' ) || 
		is_tax( 'flre_property_state' ) || 
		is_tax( 'flre_property_city' ) || 
		is_tax( 'flre_property_neighborhood' )
	) {
		$pagination = finderland_get_option('taxonomy_pagination', 'number');
	}

	if(is_post_type_archive( 'flre_agent' )){
		$pagination = finderland_get_option('agent_pagination', 'number');
	}

	if(finderland_is_listings_template()){
		$pagination = finderland_get_option('search_pagination', 'number');
	}

	return $pagination;
}

function finderland_pagination($wp_query = null)
{	
	if(empty($wp_query)){
		global $wp_query;
	}

	if ( $wp_query->max_num_pages <= 1 ) {
		return;
	}

	$pagination = finderland_pagination_style();
	
	?>
	
	<div class="pagination-wrap">
			<?php if($pagination === 'infinite'):?>
				<div id="vue-eternal-loading" class="infinite">
					<vue-eternal-loading :load="infiniteHandler"><?php get_template_part( 'template-parts/listing/infinite-slot' );?></vue-eternal-loading>
				</div>
			<?php else:?>
			<div class="ps-projects__pagination">
				<?php
					$page_links = paginate_links( apply_filters( 'finderland_pagination_args', array(
						'base'         => esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) ),
						'format'       => '',
						'add_args'     => false,
						'current'      => max( 1, get_query_var( 'paged' ) ),
						'total'        => $wp_query->max_num_pages,
						'prev_text'    => '<i class="lnil lnil-chevron-left"></i>',
						'next_text'    => '<i class="lnil lnil-chevron-right"></i>',
						'type' 		   => 'array',
						'end_size'     => 3,
						'mid_size'     => 3
					) ) );
					$r  = "<ul class='ps-pagination'>\n\t<li class='page-item'>";
					$r .= implode( "</li>\n\t<li class='page-item'>", $page_links );
					$r .= "</li>\n</ul>\n";
					$r = apply_filters( 'finderland_pagination_links_output', $r );
					echo wp_kses($r, array(
						'ul' => array(
							'class' => []
						),
						'li' => array(
							'class' => []
						),
						'i' => array(
							'class' => []
						),
						'span' => array(
							'class' => [],
							'aria-current' => []
						),
						'a' => array(
							'class' => [],
							'href' => [],
							'title' => [],
							'target' => []
						)
					));
				?>
			</div>
		<?php endif;?>
	</div>
	<?php
}

add_filter('finderland_pagination_links_output', 'finderland_pagination_output');
function finderland_pagination_output($r)
{
	return str_replace('page-numbers', 'page-link', $r);
}

function finderland_agent_avatar($agent, $width = 353, $height = 353)
{
	if(!empty($agent['avatar'])){
		return '<img class="finderland-lazy rounded" src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="'.esc_url($agent['avatar']).'" alt="'.esc_attr($agent['name']).'">';
	}

	return '<canvas data-name="'.esc_attr($agent['name']).'" class="canvas-avatar rounded" id="agent-icon-'.esc_attr($agent['id']).'" width="'.esc_attr($width).'" height="'.esc_attr($height).'"></canvas>';
}

function finderland_agency_avatar($url, $name, $width = 353, $height = 353)
{
	if(!empty($url)){
		return '<img class="finderland-lazy rounded" src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="'.esc_url($url).'" alt="'.esc_attr($name).'">';
	}

	return '<canvas data-name="'.esc_attr($name).'" class="canvas-avatar rounded" id="agent-icon-'.esc_attr(uniqid('agency_')).'" width="'.esc_attr($width).'" height="'.esc_attr($height).'"></canvas>';
}


add_action( 'show_user_profile', 'finderland_extra_user_profile_fields');
add_action( 'edit_user_profile', 'finderland_extra_user_profile_fields');
add_action( 'personal_options_update', 'finderland_save_extra_user_profile_fields');
add_action( 'edit_user_profile_update', 'finderland_save_extra_user_profile_fields');

function finderland_extra_user_profile_fields( $user ){
	?>
	<table class="form-table">
		<tr>
			<th><label for="position"><?php esc_html_e("Position", 'finderland'); ?></label></th>
			<td>
				<input type="text" name="position" id="position" class="regular-text" 
					value="<?php echo esc_attr( get_the_author_meta( 'position', $user->ID ) ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="facebook"><?php esc_html_e("Facebook", 'finderland'); ?></label></th>
			<td>
				<input type="text" name="facebook" id="facebook" class="regular-text" 
					value="<?php echo esc_attr( get_the_author_meta( 'facebook', $user->ID ) ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="twitter"><?php esc_html_e("Twitter", 'finderland'); ?></label></th>
			<td>
				<input type="text" name="twitter" id="twitter" class="regular-text" 
					value="<?php echo esc_attr( get_the_author_meta( 'twitter', $user->ID ) ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="pinterest"><?php esc_html_e("Pinterest", 'finderland'); ?></label></th>
			<td>
				<input type="text" name="pinterest" id="pinterest" class="regular-text" 
					value="<?php echo esc_attr( get_the_author_meta( 'pinterest', $user->ID ) ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="instagram"><?php esc_html_e("Instagram", 'finderland'); ?></label></th>
			<td>
				<input type="text" name="instagram" id="instagram" class="regular-text" 
					value="<?php echo esc_attr( get_the_author_meta( 'instagram', $user->ID ) ); ?>" />
			</td>
		</tr>
	</table>
	<?php
}

function finderland_save_extra_user_profile_fields( $user_id ) {
	$saved = false;
	if ( current_user_can( 'edit_user', $user_id ) ) {
		update_user_meta( $user_id, 'position', $_POST['position'] );
		update_user_meta( $user_id, 'facebook', $_POST['facebook'] );
		update_user_meta( $user_id, 'twitter', $_POST['twitter'] );
		update_user_meta( $user_id, 'pinterest', $_POST['pinterest'] );
		update_user_meta( $user_id, 'instagram', $_POST['instagram'] );
		$saved = true;
	}
	return true;
}


function finderland_logo($class = '')
{
	$logo = FINDERLAND_URL . '/assets/img/logo.png';
	$logoLight = FINDERLAND_URL . '/assets/img/logo-white.png';

	$logoSetting = finderland_get_option('logo');
	$logoLightSetting = finderland_get_option('logo_light');
	
	if(!empty($logoSetting) && !empty($logoSetting['url'])){
		$logo = $logoSetting['url'];
	}
	
	if(!empty($logoLightSetting) && !empty($logoLightSetting['url'])){
		$logoLight = $logoLightSetting['url'];
	}

	if($class == 'light'){
		?>
		<a class="ps-logo light" href="<?php echo esc_url(home_url('/')); ?>">
			<img src="<?php echo esc_url($logoLight); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"/>
		</a>
		<?php
	}else{
		?>
		<a class="ps-logo" href="<?php echo esc_url(home_url('/')); ?>">
			<img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"/>
		</a>
		<?php
	}
}

add_action('finderland_pagination', 'finderland_pagination', 10 );
add_filter( 'post_thumbnail_html', 'finderland_remove_width_attribute', 10 );
add_filter( 'image_send_to_editor', 'finderland_remove_width_attribute', 10 );
function finderland_remove_width_attribute( $html ) {
	$html = preg_replace( '/(width|height)="\d*"\s/', "", $html );
	return $html;
}