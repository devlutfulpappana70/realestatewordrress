<?php if ( comments_open() || get_comments_number() ) :?>
    <div id="reviews">
        <?php comments_template();?>
    </div>
<?php endif;?>