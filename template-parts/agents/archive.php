<div class="ps-page--inner" id="agents">

    <div class="container">
        <div class="ps-page__header">
            <?php get_template_part( 'template-parts/agents/search' );?>
            
            <?php the_archive_title( '<h1 class="ps-page__heading">', '</h1>' );?>
            
            <?php finderland_breadcrumbs();?>
        </div>
    </div>

    <div class="ps-page__content">
        <div class="container">
            <div id="agent-archive" class="ps-agents">
                <div class="ps-section__top">
                    <p><strong v-text="found_posts"></strong> <?php esc_html_e('Agents Found', 'finderland');?></p>
                </div>
                <div class="ps-section__content">
                    <div v-if="loading"><?php get_template_part( 'template-parts/listing/loader' );?></div>
                    <div v-else class="ps-section__items ps-grid" data-columns="5">
                        <?php if (function_exists('finderland_get_template')) {finderland_get_template( 'template-parts/agents/item');}?>
                    </div>
                </div>

                <div class="ps-section__bottom" v-if="parseInt(totalPages) > 1">
                    <div class="infinite" v-if="pagination === 'infinite'">
                        <vue-eternal-loading :load="infiniteHandler"><?php get_template_part( 'template-parts/listing/infinite-slot' );?></vue-eternal-loading>
                    </div>
                    <ul v-else class="ps-pagination">
                        <li v-bind:class = "(isInFirstPage) ? 'page-item disabled' : 'page-item'"><a @click="onClickFirstPage" class="page-link"><i class="lnil lnil-chevron-left"></i></a></li>
                        <li v-for="page in pages" :key="page.name" v-bind:class = "(page.isDisabled) ? 'page-item active' : 'page-item'">
                            <a class="page-link" @click="onClickPage(page.name)" href="javascript:;" v-text="page.name"></a>
                        </li>
                        <li v-bind:class = "(isInLastPage) ? 'page-item disabled' : 'page-item'"><a @click="onClickLastPage" class="page-link"><i class="lnil lnil-chevron-right"></i></a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>