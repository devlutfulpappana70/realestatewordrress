<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Finderland
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}

global $post;
$comments_number = get_comments_number();
?>

<div id="comments" class="ps-block--project-reviews">

	<div class="ps-section__top">
        <h3><?php esc_html_e('Customer Reviews', 'finderland');?></h3>
		<p>
			<?php $ratingAvg = finderland_get_average_rating_by_post_id( $post->ID, $comments_number ); ?>
			<strong><?php echo sprintf("%s/5", $ratingAvg);?></strong>
			<?php finderland_rating_field_select(round($ratingAvg), true, true);?>
			<small>(<?php
			printf( _nx( '1 Review', '%1$s Reviews', $comments_number, 'comments title', 'finderland' ),
					number_format_i18n( $comments_number ), get_the_title() );
			?>)</small>
		</p>
	</div>

	<div class="ps-section__content">
		<?php if ( have_comments() ) : ?>
			<?php wp_list_comments(array('callback' => 'finderland_comment_callback_property', 'end-callback' => 'finderland_comment_end_callback_property', 'short_ping'  => true, 'style' => 'div'));?>
			<?php the_comments_pagination( array('prev_text' => '<i class="fa fa-angle-left"></i>', 'next_text' => '<i class="fa fa-angle-right"></i>',) );?>
		<?php endif;?>  

		<?php
		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() && $comments_number && post_type_supports( get_post_type(), 'comments' ) ) :
		?>
			<div class="alert alert-info"><p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'finderland' ); ?></p></div>
		<?php endif; ?>

		<?php
			$req       = get_option( 'require_name_email' );
			$commenter = wp_get_current_commenter();
			$fields =  array(
				'author' =>
					'<div class="row"><div class="col-6"><div class="form-group"><div class="ps-form underline"><input placeholder=" " id="author" class="form-control" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) .
					'" required/><label>'.esc_attr__('Your name', 'finderland').' <span class="required">*</span></label></div></div></div>',
				'email' =>
					'<div class="col-6"><div class="form-group"><div class="ps-form underline"><input placeholder=" " id="email" class="form-control" name="email" type="text" value="' . esc_attr(  $commenter['comment_author_email'] ) .
				'" required/><label>'.esc_attr__('Your email', 'finderland').' <span class="required">*</span></label></div></div></div>',
				'url' 	=> '</div>'
			);

			if ( has_action( 'set_comment_cookies', 'wp_set_comment_cookies' ) && get_option( 'show_comments_cookies_opt_in' ) ) {
				$consent = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';
		
				$fields['cookies'] = sprintf(
					'<div class="form-group"><div class="ps-checkbox">%s<label for="wp-comment-cookies-consent">%s</label></div></div>',
					sprintf(
						'<input id="wp-comment-cookies-consent" class="form-control" name="wp-comment-cookies-consent" type="checkbox" value="yes"%s />',
						$consent
					),
					esc_html__( 'Save my name, email, and website in this browser for the next time I comment.', 'finderland' )
				);
		
				// Ensure that the passed fields include cookies consent.
				if ( isset( $args['fields'] ) && ! isset( $args['fields']['cookies'] ) ) {
					$args['fields']['cookies'] = $fields['cookies'];
				}
			}
			
			$commentField = '<div class="ps-form__content"><div class="row"><div class="col-sm-12 col-xs-12">'.finderland_esc(finderland_rating_field()).'</div><div class="col-sm-12 col-xs-12"><div class="form-group"><div class="ps-form underline"><input id="review_title" class="form-control" name="review_title" type="text" placeholder=" "/><label>'.esc_html__('Give your review a title ', 'finderland').'</label></div></div></div><div class="col-sm-12 col-xs-12"><div class="form-group"><div class="ps-form text-area underline"><textarea placeholder=" " class="ps-form form-control underline" name="comment" id="comment" aria-required="true" rows="4"></textarea><label>'.esc_html__('Write your review here', 'finderland').'</label></div></div></div></div>';
			$label_submit = esc_html__( 'Submit Review', 'finderland' );
			$title_reply = esc_html__( 'Add A Review', 'finderland' );

			$note = sprintf(
				'<p>%s <sup>*</sup></p>',
				esc_html__( 'Your email address will not be published. Required fields are marked', 'finderland' )
			);

			$args = array(
				'class_container' 	=> 'comment-respond ps-form--agent-review',
				'id_form'           => 'commentform',
				'class_form'        => 'comment-form',
				'id_submit'         => 'submit',
				'class_submit'      => 'submit',
				'name_submit'       => 'submit',
				'comment_notes_before' => '',
				'comment_notes_after' => '',
				'title_reply_before' => '<div class="ps-form__top"><h4 id="reply-title" class="comment-reply-title">',
				'title_reply_after' => '</h4>'.$note.'</div>',
				'title_reply'       => $title_reply,
				'title_reply_to'    => esc_html__( 'Leave a Reply to %s', 'finderland' ),
				'cancel_reply_link' => esc_html__( 'Cancel Reply', 'finderland' ),
				'format'            => 'xhtml',
				'comment_field' 	=> $commentField,
				'label_submit' 		=> $label_submit,
				'submit_button'     => '<button type="submit" id="%2$s" name="%1$s" class="%3$s ps-btn">%4$s</button>',
				'submit_field'      => '</div><div class="ps-form__bottom">%1$s %2$s</div>',
				'fields' 			=> apply_filters( 'comment_form_default_fields', $fields ),
			);
			comment_form($args); 
		?>
	</div>

</div><!-- #comments -->
