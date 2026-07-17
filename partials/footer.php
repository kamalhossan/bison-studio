<footer data-scroll-section class="footer">
    <div class="container">
        <div class="lineSection js-animation--lineSection"></div>
        <div class="row footer_row pt-lg-6 pt-sm-3 pt-2--0 footer_row__top">
            <div class="col-sm-1 col-12 js-animation--fade--none mb-sm-0 mb-4">
                <span class="section__dot"></span>
            </div>
            <div class="col-sm-6 col-12 js-animation--lines mp-0 mb-sm-0 mb-5">
                <div class="footer_desc desc__supper">
                    <?php echo apply_filters('the_content', cs_get_option('footer_content')) ?>
                </div>
            </div>
            <div class="col-lg-1 col-sm-2 col-6 pt-lg-2 offset-lg-2 offset-sm-1 offset-6 js-animation--lines mb-sm-0 mb-5" data-offset=".2">
                <?php
                wp_nav_menu(array(
                    'menu' => 'div',
                    'container' => 'nav',
                    'container_class' => 'footer_menu',
                    'container_id' => 'footer_menu',
                    'menu_class' => 'footer_menu_list ul__reset',
                    'menu_id' => 'footer_menu_list',
                    'echo' => true,
                    'walker' => '',
                    'theme_location' => 'footer'
                ));
                ?>
            </div>
            <div class="col-lg-1 pt-lg-2 col-sm-2 col-6 offset-lg-1 offset-sm-0 offset-6">
                <ul class="footer_socials ul__reset js-animation--lines" data-offset=".4">
                    <li><a target="_blank" href="<?php echo cs_get_option('social_facebook', '#') ?>">Facebook</a></li>
                    <li><a target="_blank" href="<?php echo cs_get_option('social_instagram', '#') ?>">Instagram</a>
                    </li>
                    <li><a target="_blank" href="<?php echo cs_get_option('social_twitter', '#') ?>">Twitter</a></li>
                    <li><a target="_blank" href="<?php echo cs_get_option('social_linkedin', '#') ?>">LinkedIn</a></li>
                </ul>
            </div>
        </div>
        <div class="row footer_row align-items-end footer_row__bottom pt-sm-0 pt-5">
            <div class="col-sm-3 col-6 offset-sm-1 order-sm-0 order-1">
                <h5 class="heading__large mb-0">
                    Bison®
                </h5>
            </div>
            <div class="col-lg-2 col-sm-3 col-6 offset-lg-5 offset-sm-4 order-sm-1 order-2">
                <ul class="ul__reset footer_contact mb-1-lg--5 mb-1 js-animation--lines">
                    <li>
                        <a class="text-uppercase text-white"
                           href="mailto:<?php echo cs_get_option('email', 'bison@bison-studio.com') ?>"><?php echo cs_get_option('email', 'bison@bison-studio.com') ?></a>
                    </li>
                    <li>
                        <a class="text-uppercase text-white"
                           href="tel:<?php echo cs_get_option('phone', '+356 79081890') ?>"><?php echo cs_get_option('phone', '+356 79081890') ?></a>
                    </li>
                </ul>
                <ul class="ul__reset footer_pages js-animation--lines">
                    <li>
                        <a class="text-gray text-uppercase"
                           href="<?php echo cs_get_option('privacy', '#') ?>"><?php _e('privacy policy', 'greatlab') ?></a>
                    </li>
                    <li>
                        <a class="text-gray text-uppercase"
                           href="<?php echo cs_get_option('terms', '#') ?>"><?php _e('terms and conditions', 'greatlab') ?></a>
                    </li>
                </ul>
            </div>
            <div class="col-sm-1 col-12 text-right order-sm-2 order-0">
                <a class="footer_upSite upSite js-upSite" href="#move-top">
                    <span class="upSite_icon js-upSite_icon">
                        <img
                                width="38px"
                                height="44px"
                                src="<?php echo URL_ICONS ?>/icon-arrow-page.svg"
                                class="svg upSite_arrow js-upSite_arrow"
                                alt="icon-arrow-page">
                    </span>
                    <img
                            width="116"
                            height="116"
                            src="<?php echo URL_ICONS ?>/icon-oval-upsite.svg" class="svg upSite_oval js-upSite_oval"
                            alt="icon-oval-upsite">
                </a>
            </div>
        </div>
    </div>
</footer>