
<div class="ps-grid__column" v-for="(agent, index) in agentItems" v-bind:key="agent.key">
    <div class="ps-block--agent">
        <div class="ps-block__thumbnail" v-if="agent.avatar != ''">
            <div class="ps-block__image">
                <img src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" :data-src="agent.avatar" class="finderland-lazy" :alt="agent.name" />
            </div>
            <a class="ps-block__overlay" :href="agent.url"><span v-text="formatName(agent.name)"></span></a>
        </div>
        <div class="ps-block__content">
            <a class="ps-block__name" :href="agent.url">{{ agent.name }}</a>
            <p class="ps-block__position" v-if="agent.agencies"><?php esc_html_e('Company agent at', 'finderland');?> <span v-html="agent.agencies"></span></p>
            <div class="ps-block__meta">
                <p v-if="agent.email">
                    <a :href="'mailto:' + agent.email" class="ps-block__meta-email"> {{ agent.email }}</a><br/>{{agent.mobile_number}}
                </p>
            </div>
            <div class="ps-block__social">
                <div class="ps-social-links">
                    <a v-if="agent.facebook_url" target="_blank" :href="agent.facebook_url" class="icon-facebook"><i class="fa fa-facebook-f"></i></a>
                    <a v-if="agent.twitter_url" target="_blank" :href="agent.twitter_url" class="icon-twitter"><i class="fa fa-twitter"></i></a>
                    <a v-if="agent.instagram_url" target="_blank" :href="agent.instagram_url" class="icon-instagram"><i class="fa fa-instagram"></i></a>
                    <a v-if="agent.linkedin_url" target="_blank" :href="agent.linkedin_url" class="icon-linkedin"><i class="fa fa-linkedin"></i></a>
                    <a v-if="agent.whatsapp" target="_blank" :href="agent.whatsapp" class="icon-whatsapp"><i class="fa fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
