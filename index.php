<?php get_header();?>
	<?php 
	$layout = finderland_get_option('blog_posts_layout', 'list');
	if(isset($_GET['view_mode']) && !empty($_GET['view_mode'])){
        $viewFromRequest = sanitize_text_field($_GET['view_mode']);
        if($viewFromRequest === 'grid'){
            $layout = 'grid';
        } elseif($viewFromRequest === 'list'){
            $layout = 'list';
        }
    }
	?>
	<?php get_template_part("template-parts/blog/" . $layout);?>	
<?php get_footer();?>