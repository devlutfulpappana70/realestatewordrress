<div class="ps-widget--search">
	<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	  <input class="form-control" type="text" value="<?php echo esc_attr(get_search_query());?>" name="s" placeholder="<?php esc_attr_e('Search in blog', 'finderland');?>">
	  <button type="submit"><i class="lnil lnil-search-alt"></i></button>
	</form>
</div>