<?php
add_shortcode('gode-rad-section-main', function () {

    $step_1 = cs_get_option('check_1');
    $step_2 = cs_get_option('check_2');
    $step_3 = cs_get_option('check_3');
    $step_4 = cs_get_option('check_4');
    $step_5 = cs_get_option('check_5');
    $step_6 = cs_get_option('check_6');
    $step_7 = cs_get_option('check_7');

    $image_desk = cs_get_option('car_image_desk');
    $image_mobile = cs_get_option('car_image_mobile');

    ?>
    <section class="gode-rad-section-main">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12">
                    <h2 class="text-uppercase text-left text-sm-center heading heading--supper">
                        <?php echo cs_get_option('car_title'); ?>
                    </h2>
                </div>
                <div class="d-none d-sm-block col-sm-12 col-xl-10 offset-xl-1">
                    <div class="gode-rad-main">
                        <!-- Center -->
                        <div class="gode-rad-main__line gode-rad-main__line--center">
                            <p class="gode-rad-main__line__title"><?php echo $step_1['title'] ?></p>
                            <p class="gode-rad-main__line__desc"><?php echo $step_1['desc'] ?></p>
                            <img class="d-none d-md-block gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-center.svg"/>
                            <img class="d-xs-none d-sm-block d-md-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical-tablet.svg"/>
                        </div>
                        <!-- Top Left -->
                        <div class="gode-rad-main__line gode-rad-main__line--top-left">
                            <p class="gode-rad-main__line__title"><?php echo $step_2['title'] ?></p>
                            <p class="gode-rad-main__line__desc"><?php echo $step_2['desc'] ?></p>
                            <img class="d-none d-lg-block gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-left.svg"/>
                            <img class="d-none d-md-block d-lg-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-left-tablet.svg"/>
                            <img class="d-none d-sm-block d-md-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-left-smtablet.svg"/>
                        </div>
                        <!-- Middle Left -->
                        <div class="gode-rad-main__line gode-rad-main__line--middle-left">
                            <p class="gode-rad-main__line__title"><?php echo $step_3['title'] ?></p>
                            <p class="gode-rad-main__line__desc"><?php echo $step_3['desc'] ?></p>
                            <img class="d-none d-lg-block gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical.svg"/>
                            <img class="d-none d-sm-block d-lg-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical-tablet.svg"/>
                        </div>
                        <!-- Bottom Left -->
                        <div class="gode-rad-main__line gode-rad-main__line--bottom-left">
                            <p class="gode-rad-main__line__title"><?php echo $step_4['title'] ?></p>
                            <p class="gode-rad-main__line__desc"><?php echo $step_4['desc'] ?></p>
                            <img class="d-none d-lg-block gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical.svg"/>
                            <img class="d-none d-sm-block d-lg-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical-tablet.svg"/>
                        </div>

                        <div class="gode-rad-main__imageWrap">
                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-6">
                                        <?php getImageLazyLoad($image_desk, 'gode-rad-main__image'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="gode-rad-main__line gode-rad-main__line--top-right">
                            <p class="gode-rad-main__line__title"><?php echo $step_5['title'] ?></p>
                            <p class="gode-rad-main__line__desc"><?php echo $step_5['desc'] ?></p>
                            <img class="d-none d-lg-block gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-left.svg"/>
                            <img class="d-none d-md-block d-lg-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-left-tablet.svg"/>
                            <img class="d-none d-sm-block d-md-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-left-smtablet.svg"/>
                        </div>
                        <!-- Middle Right -->
                        <div class="gode-rad-main__line gode-rad-main__line--middle-right">
                            <p class="gode-rad-main__line__title"><?php echo $step_6['title'] ?></p>
                            <p class="gode-rad-main__line__desc"><?php echo $step_6['desc'] ?></p>
                            <img class="d-none d-lg-block gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical.svg"/>
                            <img class="d-none d-sm-block d-lg-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical-tablet.svg"/>
                        </div>
                        <!-- Bottom Right -->
                        <div class="gode-rad-main__line gode-rad-main__line--bottom-right">
                            <p class="gode-rad-main__line__title"><?php echo $step_7['title'] ?></p>
                            <p class="gode-rad-main__line__desc"><?php echo $step_7['desc'] ?></p>
                            <img class="d-none d-lg-block gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical.svg"/>
                            <img class="d-none d-sm-block d-lg-none gode-rad-main__line__image"
                                 src="<?php echo URL_IMAGES ?>/gode-rad-main-car-line-vertical-tablet.svg"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="gode-rad-main js-gode-rad-main gode-rad-main--mobile d-sm-none">
            <div class="gode-rad-main--mobile__left">
                <div class="gode-rad-main--mobile__item gode-rad-main--mobile__item--active">
                    <div class="gode-rad-main--mobile__item__title"><?php echo $step_1['title'] ?></div>
                    <div class="gode-rad-main--mobile__item__desc"><?php echo $step_1['desc'] ?></div>
                </div>
                <div class="gode-rad-main--mobile__item">
                    <div class="gode-rad-main--mobile__item__title"><?php echo $step_2['title'] ?></div>
                    <div class="gode-rad-main--mobile__item__desc"><?php echo $step_2['desc'] ?></div>
                </div>
                <div class="gode-rad-main--mobile__item">
                    <div class="gode-rad-main--mobile__item__title"><?php echo $step_5['title'] ?></div>
                    <div class="gode-rad-main--mobile__item__desc"><?php echo $step_5['desc'] ?></div>
                </div>
                <div class="gode-rad-main--mobile__item">
                    <div class="gode-rad-main--mobile__item__title"><?php echo $step_3['title'] ?></div>
                    <div class="gode-rad-main--mobile__item__desc"><?php echo $step_3['desc'] ?>
                    </div>
                </div>
                <div class="gode-rad-main--mobile__item">
                    <div class="gode-rad-main--mobile__item__title"><?php echo $step_6['title'] ?></div>
                    <div class="gode-rad-main--mobile__item__desc"><?php echo $step_6['desc'] ?></div>
                </div>
                <div class="gode-rad-main--mobile__item">
                    <div class="gode-rad-main--mobile__item__title"><?php echo $step_4['title'] ?></div>
                    <div class="gode-rad-main--mobile__item__desc"><?php echo $step_4['desc'] ?>
                    </div>
                </div>
                <div class="gode-rad-main--mobile__item">
                    <div class="gode-rad-main--mobile__item__title"><?php echo $step_7['title'] ?></div>
                    <div class="gode-rad-main--mobile__item__desc"><?php echo $step_7['desc'] ?>
                    </div>
                </div>
            </div>
            <div class="gode-rad-main--mobile__image js-gode-rad-main--mobile__image">
                <div class="gode-rad-main--mobile__image__el js-gode-rad-main--mobile__image__el">
                    <?php getImageLazyLoad($image_mobile, 'gode-rad-main--mobile__image__inner'); ?>
                </div>
            </div>
        </div>
    </section>

    <?php
});