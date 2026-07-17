<?php

class OpeningTable
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('opening_table', [&$this, 'opening_table']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Opening time table", 'greatlab'),
            "base" => "opening_table",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'D2Studio',
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Sub title", 'greatlab'),
                    "param_name" => "sub_title",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
                ),
                array(
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Description", 'greatlab'),
                    "param_name" => "desc",
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function opening_table($atts, $content = null)
    {
        extract(shortcode_atts([
            'sub_title' => 'ÅBNINGSTIDER',
            'title' => 'Vi er her for dig',
            'desc' => 'Vil du sikre dig et helt fast tidspunkt, så kan du bestille tid gennem deres online booking eller ved at ringe til en af synshallerne.',
        ], $atts));
        ob_start();
        $table_opening = cs_get_option('address_map');
        ?>
        <section class="section-home-table js-home-table">
            <div class="container">
                <p class="text-uppercase section-home-table__subtitle mb-0--8 text-center"><?php echo $sub_title; ?></p>
                <div class="text-uppercase heading heading--supper mb-2--8 text-center"><?php echo $title; ?></div>
                <p class="section-home-table__desc text-center">
                    <?php echo $desc; ?>
                </p>

                <div class="home-table">
                    <div class="home-table__row js-home-table__row no-gutters row">
                        <div class="home-table__col col-xl-3 col-md-2 col-sm-3 d-sm-block d-none">
                            <div class="row align-items-end no-gutters h-100">
                                <div class="home-table__col__body col-12">
                                    <div class="home-table__col__body__row home-table__col__body__row--label">
                                        <span><?php _e('Åbningstider', 'greatlab') ?></span>
                                    </div>
                                    <div class="home-table__col__body__row home-table__col__body__row--text">
                                        <?php _e('Mandag', 'greatlab') ?>
                                    </div>
                                    <div class="home-table__col__body__row home-table__col__body__row--text">
                                        <?php _e('Tirsdag', 'greatlab') ?>
                                    </div>
                                    <div class="home-table__col__body__row home-table__col__body__row--text">
                                        <?php _e('Onsdag', 'greatlab') ?>
                                    </div>
                                    <div class="home-table__col__body__row home-table__col__body__row--text">
                                        <?php _e('Torsdag', 'greatlab') ?>
                                    </div>
                                    <div class="home-table__col__body__row home-table__col__body__row--text">
                                        <?php _e('Fredag', 'greatlab') ?>
                                    </div>
                                    <div class="home-table__col__body__row home-table__col__body__row--text">
                                        <?php _e('Lørdag', 'greatlab') ?>
                                    </div>
                                    <div class="home-table__col__body__row home-table__col__body__row--text">
                                        <?php _e('Søndag', 'greatlab') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="home-table__col col-xl-9 col-md-10 col-sm-9 col-12">
                            <div class="home-table__row__arrows">
                                <div class="col-auto">
                                    <button class="btn btn--none btn--prev js-btn__prev">
                                        <img src="<?php echo URL_ICONS ?>/icon-arrow-sm-down.svg" alt="icon-arrow-sm-down">
                                    </button>
                                </div>
                                <div class="col-auto">
                                    <button class="btn btn--none btn--next js-btn__next">
                                        <img src="<?php echo URL_ICONS ?>/icon-arrow-sm-down.svg" alt="icon-arrow-sm-down">
                                    </button>
                                </div>
                            </div>
                            <div class="row no-gutters flex-nowrap js-prices__slider">
                                <?php foreach ($table_opening as $key => $item) { ?>
                                    <div class="home-table__col__value col-md col-sm-6 text-center">
                                        <div class="home-table__col__label">
                                            <h4 class="home-table__col__label__name">
                                                <?php echo $item['title'] ?>
                                            </h4>
                                            <p class="home-table__col__label__address">
                                                <?php echo $item['address_table'] ?>
                                            </p>
                                            <p class="home-table__col__label__phone">
                                                <a href="tel:<?php echo $item['phone'] ?>">
                                                    <?php echo $item['phone'] ?>
                                                </a>
                                            </p>
                                            <p class="home-table__col__label__book">
                                                <a href="<?php echo $item['link'] ?>" target="_blank" rel="nofollow"
                                                   class="btn btn--yellow">
                                                    <?php _e('Book tid til syn', 'greatlab') ?>
                                                </a>
                                            </p>
                                        </div>
                                        <div class="home-table__col__body">
                                            <div class="home-table__col__body__row home-table__col__body__row--label">
                                                <?php if ($key == 2) { ?>
                                                    <span><?php _e('Midlertidigt lukket', 'greatlab') ?></span>
                                                <?php } else { ?>
                                                    <span style="opacity: 0;"><?php _e('Midlertidigt lukket', 'greatlab') ?></span>
                                                <?php } ?>
                                            </div>
                                            <div class="home-table__col__body__row home-table__col__body__row--text">
                                                <span class="d-sm-none d-block label"><?php _e('Mandag', 'greatlab') ?></span>
                                                <span class="time"><?php echo $item['times']['mon'] ?></span>
                                            </div>
                                            <div class="home-table__col__body__row home-table__col__body__row--text">
                                                <span class="d-sm-none d-block label"><?php _e('Tirsdag', 'greatlab') ?></span>
                                                <span class="time"><?php echo $item['times']['tue'] ?></span>
                                            </div>
                                            <div class="home-table__col__body__row home-table__col__body__row--text">
                                                <span class="d-sm-none d-block label"><?php _e('Onsdag', 'greatlab') ?></span>
                                                <span class="time"><?php echo $item['times']['wed'] ?></span>
                                            </div>
                                            <div class="home-table__col__body__row home-table__col__body__row--text">
                                                <span class="d-sm-none d-block label"><?php _e('Torsdag', 'greatlab') ?></span>
                                                <span class="time"><?php echo $item['times']['thu'] ?></span>
                                            </div>
                                            <div class="home-table__col__body__row home-table__col__body__row--text">
                                                <span class="d-sm-none d-block label"><?php _e('Fredag', 'greatlab') ?></span>
                                                <span class="time"><?php echo $item['times']['fri'] ?></span>
                                            </div>
                                            <div class="home-table__col__body__row home-table__col__body__row--text">
                                                <span class="d-sm-none d-block label"><?php _e('Lørdag', 'greatlab') ?></span>
                                                <span class="time"><?php echo $item['times']['sat'] ?></span>
                                            </div>
                                            <div class="home-table__col__body__row home-table__col__body__row--text">
                                                <span class="d-sm-none d-block label"><?php _e('Søndag', 'greatlab') ?></span>
                                                <span class="time"><?php echo $item['times']['sun'] ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new OpeningTable();