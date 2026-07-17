<?php
add_shortcode('home-search-form', function () {
    ?>
    <div class="container section-home-search-form">
        <div class="row">
            <div class="col-sm-10 col-md-8 col-xl-6 offset-sm-1 offset-md-2 offset-xl-3">
                <form class="d-flex bg-white home-search-form js-home-search-form">
                    <div class="d-flex flex-grow-1 align-items-center home-search-form__content">
                <span class="d-flex align-items-center home-search-form__icon-location">
                  <img width="24" height="24" src="<?php echo URL_ICONS ?>/icon-location.svg"
                       alt="Search location icon"/>
                </span>
                        <input class="flex-grow-1 home-search-form__input" type="text" readonly
                               placeholder="Vælg synshal"/>
                        <span class="d-flex align-items-center mx-2--0 home-search-form__icon-dropdown">
                  <img width="24" height="24" src="<?php echo URL_ICONS ?>/icon-arrow-sm-down.svg"/>
                </span>
                    </div>
                    <ul class="home-search-form__dropdown js-home-search-form__dropdown">
                        <?php $table_opening = cs_get_option('address_map');
                        foreach ($table_opening as $item) {
                            ?>
                            <li class="home-search-form__dropdown__item" data-url="<?php echo $item['link'] ?>"
                                data-text="<?php echo $item['title'] ?>">
                                <span class="office d-none d-sm-inline-block"><?php echo $item['title'] ?></span>
                                <span class="office-location"><?php echo $item['address'] ?></span>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                    <a href="#" class="btn btn--yellow home-search-form__btn-submit js-home-search-form__btn-submit">
                        <?php _e('Book tid til syn', 'greatlab'); ?>
                    </a>
                </form>
            </div>
        </div>
    </div>
    <?php
});