<?php if ( comments_open() || get_comments_number() ) :?>
    <div class="ps-project__block ps-project__review">
        <h3 class="ps-project__heading"><?php esc_html_e('Customer Reviews', 'finderland');?></h3>
        <div id="reviews">
            <?php comments_template();?>
        </div>
    </div>
<?php endif;?>