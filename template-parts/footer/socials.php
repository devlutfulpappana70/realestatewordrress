<?php 
$facebook_url = finderland_get_option('facebook_url');
$twitter_url = finderland_get_option('twitter_url');
$pinterest_url = finderland_get_option('pinterest_url');
$linkedin_url = finderland_get_option('linkedin_url');
$instagram_url = finderland_get_option('instagram_url');
$youtube_url = finderland_get_option('youtube_url');
?>

<?php if(!empty($facebook_url)):?>
    <a href="<?php echo esc_url($facebook_url);?>" target="_blank" class="icon-facebook"><i class="fa fa-facebook-f"></i></a>
<?php endif;?>

<?php if(!empty($twitter_url)):?>
    <a href="<?php echo esc_url($twitter_url);?>" target="_blank" class="icon-twitter"><i class="fa fa-twitter"></i></a>
<?php endif;?>

<?php if(!empty($pinterest_url)):?>
    <a href="<?php echo esc_url($pinterest_url);?>" target="_blank" class="icon-pinterest"><i class="fa fa-pinterest"></i></a>
<?php endif;?>

<?php if(!empty($linkedin_url)):?>
    <a href="<?php echo esc_url($linkedin_url);?>" target="_blank" class="icon-linkedin"><i class="fa fa-linkedin"></i></a>
<?php endif;?>

<?php if(!empty($instagram_url)):?>
    <a href="<?php echo esc_url($instagram_url);?>" target="_blank" class="icon-instagram"><i class="fa fa-instagram"></i></a>
<?php endif;?>

<?php if(!empty($youtube_url)):?>
    <a href="<?php echo esc_url($youtube_url);?>" target="_blank" class="icon-youtube"><i class="fa fa-youtube-play"></i></a>
<?php endif;?>