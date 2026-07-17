<?php
add_action('wp_footer', function () {

    $cookie_screen_accept = cs_get_option('cookie_screen_accept');
    $cookie_screen_settings = cs_get_option('cookie_screen_details');

    if (!isset($_COOKIE["is_popup_cookies"])) {
        ?>
        <div id="cookie-popup" class="popup--main">
            <div class="popup--main-rollback"></div>
            <div class="popup--main-body">
                <div class="popup--main-body-content">
                    <div class="popup--main-body-content--wrap">
                        <div class="cookies">
                            <div class="cookies__thumb js-cookies__thumb">
                                <?php getImageLazyLoad(cs_get_option('cookie_thumbnail'), '', '', 0, ''); ?>
                            </div>
                            <div class="cookies__body">
                                <div class="cookies__label">
                                    <h5><?php _e('Cookies', 'greatlab'); ?></h5>
                                    <a href="#view-terms"
                                       class="cookies__btn__expand">
                                                    <span class="text">
                                                        <?php _e('Skjul detaljer', 'greatlab'); ?>
                                                    </span>
                                        <span class="icon">
                                                        <img src="<?php echo URL_ICONS ?>/icon-down-oval.svg" width="16" height="16"
                                                             alt="icon-down-oval" class="svg svg-reveres">
                                                    </span>
                                    </a>
                                </div>
                                <div class="cookies__content">
                                    <div class="cookies__content__inner js-cookies__content__inner">
                                        <div class="cookies__screen cookies__screen--terms js-cookies__screen--terms">
                                            <div class="cookies__screen__inner">
                                                <h4 class="h2 cookies__screen__heading pr-lg-2"><?php echo $cookie_screen_accept['heading']; ?></h4>
                                                <div class="cookies__screen__content mp-0">
                                                    <?php echo apply_filters('the_content', $cookie_screen_accept['cookie_screen_content']); ?>
                                                </div>
                                                <div class="cookies__screen__actions row">
                                                    <div class="col">
                                                        <a href="#apply-options">
                                                            <span class="text">
                                                                <?php _e('Tillad udvalgte', 'greatlab'); ?>
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="col">
                                                        <a href="#apply-all">
                                                            <span class="text">
                                                                <?php _e('Tillad alle cookies', 'greatlab'); ?>
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href="#view-details"
                                                   class="cookies__btn__expand">
                                                    <span class="text">
                                                      <?php _e('Vis detaljer', 'greatlab'); ?>
                                                    </span>
                                                    <span class="icon">
                                                        <img src="<?php echo URL_ICONS ?>/icon-down-oval.svg" width="16" height="16"
                                                             alt="icon-down-oval" class="svg">
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="cookies__screen cookies__screen--details js-cookies__screen--details">
                                            <div class="cookies__screen__inner">
                                                <a href="#view-terms"
                                                   class="cookies__btn__expand">
                                                    <span class="text">
                                                        <?php _e('Skjul detaljer', 'greatlab'); ?>
                                                    </span>
                                                    <span class="icon">
                                                        <img src="<?php echo URL_ICONS ?>/icon-down-oval.svg" width="16" height="16"
                                                             alt="icon-down-oval" class="svg svg-reveres">
                                                    </span>
                                                </a>
                                                <div class="cookies__screen__content mp-0">
                                                    <?php echo apply_filters('the_content', $cookie_screen_settings['cookie_screen_detail']); ?>
                                                </div>
                                                <div class="cookies__screen__actions row">
                                                    <div class="col">
                                                        <a href="#apply-options">
                                                            <span class="text">
                                                                <?php _e('Tillad udvalgte', 'greatlab'); ?>
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="col">
                                                        <a href="#apply-all">
                                                            <span class="text">
                                                                <?php _e('Tillad alle cookies', 'greatlab'); ?>
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="cookies__footer">
                                <div class="cookies__label">
                                    <h5><?php _e('Cookies', 'greatlab'); ?></h5>
                                </div>
                                <div class="cookies__content">
                                    <form class="cookies__form-options js-cookies__form-options" action="#"
                                          method="POST">
                                        <div class="row no-gutters">
                                            <label for="" class="col-lg-auto col-6 cookies__footer__col">
                                                <input type="checkbox" name="necessary" checked disabled
                                                       class="js-checkbox is-dark-theme ht-custom-checkbox"
                                                       value="yes">
                                                <span class="label"><?php _e('Nødvendige', 'greatlab') ?></span>
                                            </label>
                                            <label for="" class="col-lg-auto col-6 cookies__footer__col">
                                                <input type="checkbox" name="preferences"
                                                       class="js-checkbox is-dark-theme ht-custom-checkbox"
                                                       value="yes">
                                                <span class="label"><?php _e('Præferencer', 'greatlab') ?></span>
                                            </label>
                                            <label for="" class="col-lg-auto col-6 cookies__footer__col">
                                                <input type="checkbox" name="statistic"
                                                       class="js-checkbox is-dark-theme ht-custom-checkbox"
                                                       value="yes">
                                                <span class="label"><?php _e('Statistik', 'greatlab') ?></span>
                                            </label>
                                            <label for="" class="col-lg-auto col-6 cookies__footer__col">
                                                <input type="checkbox" name="marketing"
                                                       class="js-checkbox is-dark-theme ht-custom-checkbox"
                                                       value="yes">
                                                <span class="label"><?php _e('Markedsføring', 'greatlab') ?></span>
                                            </label>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
});