<?php 
$menu_sticky = finderland_get_option('header_menu_sticky_enable', 1);
$sticky = 'false';
$class = ' header--not-fixed';
if($menu_sticky == 1){
    $sticky = 'true';
    $class = ' header--fixed';
}
?>
<header class="header header--desktop header--one header--transparent <?php echo esc_attr($class);?>" data-sticky="<?php echo esc_attr($sticky);?>">
    <div class="container">
        <div class="header__wrapper">
            <div class="header__left">
                <div class="header__logo">
                    <?php finderland_logo('light');?>
                    <?php finderland_logo();?>
                </div>
                <?php if (has_nav_menu('menu-header')) : ?>
					<?php wp_nav_menu(array(
						'theme_location' => 'menu-header',
						'menu_class' => 'menu menu--desktop',
						'container' => false,
					)); 
				endif; ?>
            </div>

            <?php 
            $phone = finderland_get_option('phone');
            if(!empty($phone)):
            ?>
            <div class="header__right">
                <div class="header__actions">
                    <div class="header__submit-listing">
                        <a href="" class="ps-btn ps-btn--with-opacity"><?php echo esc_html($phone);?><i class="lnil lnil-headphone"></i></a>
                    </div>
                </div>
            </div>
            <?php endif;?>
        </div>
    </div>
</header>
<header class="header header--mobile" data-sticky="true">
    <div class="header__left">
        <div class="header__logo">
            <?php finderland_logo();?>
        </div>
    </div>
    <div class="header__right">
        <a class="header__menu-toggle ps-toggle-drawer" href="#" data-target="drawer-menu"><i class="lnil lnil-menu"></i></a>
    </div>
</header>