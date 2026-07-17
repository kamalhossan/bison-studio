<?php

add_action('wp_footer', function () {
    ?>
    <div class="header_menuMobile js-header_menuMobile">
        <div class="container">
            <div class="header_menuMobile_inner">
                <div class="row">
                    <div class="col-sm-4 col-6 header_menuMobile_col header_menuMobile_col__info">
                        <div class="header_menuMobile_block">
                            <span class="section__dot js-header_menuMobile_dot__social"></span>
                            <ul class="header_menuMobile_socials js-header_menuMobile_socials ul__reset">
                                <li><a target="_blank"
                                       href="<?php echo cs_get_option('social_facebook', '#') ?>">Facebook</a></li>
                                <li><a target="_blank"
                                       href="<?php echo cs_get_option('social_instagram', '#') ?>">Instagram</a>
                                </li>
                                <li><a target="_blank"
                                       href="<?php echo cs_get_option('social_twitter', '#') ?>">Twitter</a>
                                </li>
                                <li><a target="_blank"
                                       href="<?php echo cs_get_option('social_linkedin', '#') ?>">LinkedIn</a></li>
                            </ul>
                        </div>
                        <div class="header_menuMobile_block header_menuMobile_block__info">
                            <span class="section__dot js-header_menuMobile_dot__info"></span>
                            <p class="header_menuMobile_info js-header_menuMobile_info mb-0">
                                <?php echo cs_get_option('address', 'Balal Road, San Gwann') ?>
                                <br>
                                <?php echo cs_get_option('phone', '+356 79081890') ?>
                                <br>
                                <?php echo cs_get_option('email', 'bison@bison-studio.com') ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-5 col-sm-4 col-6 offset-sm-3 header_menuMobile_col header_menuMobile_col__menu">
                        <p class="header_menuMobile_label js-header_menuMobile_label">/menu</p>
                        <?php
                        wp_nav_menu(array(
                            'menu' => 'div',
                            'container' => 'nav',
                            'container_class' => 'header_menu_mobile js-header_menu_mobile',
                            'container_id' => 'header_menu_mobile',
                            'menu_class' => 'ul__reset header_menu_mobile_primary',
                            'menu_id' => 'header_menu_mobile_primary',
                            'echo' => true,
                            'walker' => '',
                            'theme_location' => 'footer'
                        ));
                        ?>
                    </div>
                </div>
                <div class="header_menuMobile_block header_menuMobile_block__heading">
                    <h4 class="header_menuMobile_heading js-header_menuMobile_heading">
                        Bison®
                    </h4>
                </div>
            </div>
        </div>
    </div>
    <?php
});