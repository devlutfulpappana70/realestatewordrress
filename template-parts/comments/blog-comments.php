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

<div id="comments" class="comments-area">

    <div class="ps-block--post-comments">
        <?php if ( have_comments() ) : ?>
        <?php wp_list_comments(array('callback' => 'finderland_comment_callback_post', 'end-callback' => 'finderland_comment_end_callback_post', 'short_ping'  => true, 'style' => 'div'));?>
        <?php the_comments_pagination( array('prev_text' => '<i class="fa fa-angle-left"></i>', 'next_text' => '<i class="fa fa-angle-right"></i>',) );?>
        <?php endif;?>

        <?php
		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() && $comments_number && post_type_supports( get_post_type(), 'comments' ) ) :
		?>
        <div class="alert alert-info">
            <p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'finderland' ); ?></p>
        </div>
        <?php endif; ?>
    </div>

    <?php
		$req       = get_option( 'require_name_email' );
		$commenter = wp_get_current_commenter();
		$fields =  array(
			'author' =>
				'<div class="row"><div class="col-sm-6"><div class="form-group"><div class="ps-form underline"><input placeholder=" " id="author" class="form-control" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) .
				'" required/><label>'.esc_attr__('Your name', 'finderland').'<span class="required">*</span></label></div></div></div>',
			'email' =>
				'<div class="col-sm-6"><div class="form-group"><div class="ps-form underline"><input placeholder=" " id="email" class="form-control" name="email" type="text" value="' . esc_attr(  $commenter['comment_author_email'] ) .
			'" required/><label>'.esc_attr__('Your email', 'finderland').'<span class="required">*</span></label></div></div></div></div>',
			'url' 	=> ''
		);

		if ( has_action( 'set_comment_cookies', 'wp_set_comment_cookies' ) && get_option( 'show_comments_cookies_opt_in' ) ) {
			$consent = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';
	 
			$fields['cookies'] = sprintf(
				'<label class="control control--checkbox comment-form-cookies-consent" for="wp-comment-cookies-consent">%s %s <span class="control__indicator"></span></label>',
				sprintf(
					'<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"%s />',
					$consent
				),
				esc_html__( 'Save my name, email, and website in this browser for the next time I comment.', 'finderland' )
			);
	 
			// Ensure that the passed fields include cookies consent.
			if ( isset( $args['fields'] ) && ! isset( $args['fields']['cookies'] ) ) {
				$args['fields']['cookies'] = $fields['cookies'];
			}
		}
		
		$commentField = '<div class="form-group"><div class="ps-form underline text-area"><textarea placeholder=" " class="form-control" name="comment" id="comment" aria-required="true" rows="4"></textarea><label>'.esc_html__('Write your comment here', 'finderland').'<span class="required">*</span></label></div></div>';
		
		$args = array(
			'id_form'           => 'commentform',
			'class_form'        => 'ps-form--post-comment',
			'id_submit'         => 'submit',
			'class_submit'      => 'submit',
			'name_submit'       => 'submit',
			'title_reply'       => esc_html__( 'Leave a Reply', 'finderland' ),
			'title_reply_to'    => esc_html__( 'Leave a Reply to %s', 'finderland' ),
			'cancel_reply_link' => esc_html__( 'Cancel Reply', 'finderland' ),
			'format'            => 'xhtml',
			'comment_field' 	=> $commentField,
			'label_submit' 		=> esc_html__( 'Post a comment', 'finderland' ),
			'submit_button'     => '<button type="submit" id="%2$s" name="%1$s" class="%3$s ps-btn ps-contact__submit">%4$s</button>',
			'submit_field'      => '<div class="form-submit">%1$s %2$s</div>',
			'fields' 			=> apply_filters( 'comment_form_default_fields', $fields ),
		);
		comment_form($args); 
    ?>

</div><!-- #comments -->