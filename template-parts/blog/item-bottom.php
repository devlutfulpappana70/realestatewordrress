<?php 
$author_enable = finderland_get_option('post_item_author_enable', 1);
if($author_enable == 1){
?>
<span class="ps-post__author"><i class="lnil lnil-user"></i><?php esc_html_e('by', 'finderland');?><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"> <?php echo get_the_author(); ?></a></span>
<?php }?>

<?php 
$comment_enable = finderland_get_option('post_item_comment_enable', 1);
if($comment_enable == 1){
?>
<span class="ps-post__author"><i class="lnil lnil-comments"></i><a href="<?php the_permalink(); ?>#comments"><?php printf( _nx( '%1$s Comment', '%1$s Comments', $commentCount, 'views title', 'finderland' ), number_format_i18n( $commentCount ) );?></a></span>
<?php }?>

<?php 
$view_enable = finderland_get_option('post_item_view_enable', 1);
if($view_enable == 1){
?>
<span class="ps-post__counter"><i class="lnil lnil-eye"></i><?php printf( _nx( '%1$s View', '%1$s Views', $view, 'views title', 'finderland' ), number_format_i18n( $view ) );?></span>
<?php }?>