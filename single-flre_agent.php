<?php get_header();?>
<?php 
    if (function_exists('finderland_get_agent_by_id')) {
        $agent = finderland_get_agent_by_id(get_the_ID());
        if($agent){
            finderland_get_template("template-parts/agent/content", [ 'agent' => $agent ]);
        }
    }
?>
<?php get_footer();?>