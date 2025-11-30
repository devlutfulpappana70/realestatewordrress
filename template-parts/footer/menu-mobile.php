<div class="ps-drawer" id="drawer-menu">
    <div class="ps-drawer__top">
        <div class="ps-drawer__heading"><?php esc_html_e('Menu', 'finderland');?></div><a class="ps-drawer__close" href="#"><i class="ln-cross"></i></a>
    </div>
    <div class="ps-drawer__bottom">
        <?php if (has_nav_menu('menu-header')) : ?>
            <?php wp_nav_menu(array(
                'theme_location' => 'menu-header',
                'menu_class' => 'menu--mobile',
                'container' => false,
            )); 
        endif; ?>
    </div>
</div>