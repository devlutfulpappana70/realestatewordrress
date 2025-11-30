<template #loading>
    <div class="infinite-loading">
        <?php esc_html_e('Loading...', 'finderland');?>
    </div>
</template>

<template #no-more>
    <div class="infinite-no-more"><?php esc_html_e('No more results.', 'finderland');?></div>
</template>


<template #no-results>
    <div class="infinite-no-results"><?php esc_html_e('No more results.', 'finderland');?></div>
</template>

<template #error>
    <div class="infinite-error"><?php esc_html_e('Oops. We\'ve got an error.', 'finderland');?></div>
</template>