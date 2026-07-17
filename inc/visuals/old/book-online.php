<?php

class BookOnlineBlock
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('book_online_block', [&$this, 'book_online_block']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Book Online Block", 'greatlab'),
            "base" => "book_online_block",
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

                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Icon Block 1", 'greatlab'),
                    "param_name" => "icon_block_1"
                ),
                array(
                    "type" => "textfield",
                    "admin_label" => true,
                    "heading" => __("Title Block 1", 'greatlab'),
                    "param_name" => "title_block_1"
                ),
                array(
                    "type" => "textarea",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Description Block 1", 'greatlab'),
                    "param_name" => "desc_block_1",
                ),

                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Icon Block 2", 'greatlab'),
                    "param_name" => "icon_block_2"
                ),
                array(
                    "type" => "textfield",
                    "admin_label" => true,
                    "heading" => __("Title Block 2", 'greatlab'),
                    "param_name" => "title_block_2"
                ),
                array(
                    "type" => "textarea",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Description Block 2", 'greatlab'),
                    "param_name" => "desc_block_2",
                ),

                array(

                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Icon Block 3", 'greatlab'),
                    "param_name" => "icon_block_3"
                ),
                array(
                    "type" => "textfield",
                    "admin_label" => true,
                    "heading" => __("Title Block 3", 'greatlab'),
                    "param_name" => "title_block_3"
                ),
                array(
                    "type" => "textarea",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Description Block 3", 'greatlab'),
                    "param_name" => "desc_block_31",
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function book_online_block($atts, $content = null)
    {
        extract(shortcode_atts([
            'sub_title' => 'BOOK ONLINE',
            'title' => 'Book nemt og hurtigt',
            'icon_block_1' => false,
            'title_block_1' => 'Vælg synshal',
            'desc_block_1' => 'Vælg et af vores 3 synshaller i henholdsvis Odense, Marslev
og Langeskov.',
            'icon_block_2' => false,
            'title_block_2' => 'Vælg synshal',
            'desc_block_2' => 'Vælg et af vores 3 synshaller i henholdsvis Odense, Marslev
og Langeskov.',
            'icon_block_3' => false,
            'title_block_3' => 'Vælg synshal',
            'desc_block_3' => 'Vælg et af vores 3 synshaller i henholdsvis Odense, Marslev
og Langeskov.',
        ], $atts));
        ob_start();
        ?>
        <section class="container home-book text-center">
            <p class="text-uppercase home-book__subtitle"><?php echo $sub_title; ?></p>
            <h2 class="text-uppercase home-book__title heading heading--supper"><?php echo $title; ?></h2>
            <div class="row">
                <div class="col-12 col-sm-4 col-md-3 col-lg-4 col-xl-2 offset-xl-2">
                    <div class="home-book__item home-book__item--first">
                        <div class="item-image">
                            <img src="<?php echo wp_get_attachment_image_src($icon_block_1, 'full')[0] ?>"
                                 alt="<?php echo $title_block_1 ?>">
                        </div>
                        <div class="item-title"><?php echo $title_block_1; ?></div>
                        <div class="item-desc">
                            <?php echo $desc_block_1 ?>
                        </div>
                        <img class="d-none d-sm-none d-md-block item-dash-vector item-dash-vector--first"
                             src="<?php echo URL_IMAGES ?>/book-dash.svg" alt="Vælg synshal dash"/>
                        <img class="d-none d-sm-block d-md-none item-dash-vector item-dash-vector--first"
                             src="<?php echo URL_IMAGES ?>/book-dash-mobile-1.svg" alt="Vælg synshal dash"/>
                    </div>
                </div>
                <div class="col-12 col-sm-4 col-md-6 col-lg-4 col-xl-2 offset-xl-1">
                    <div class="home-book__item home-book__item--second">
                        <div class="item-image">
                            <img src="<?php echo wp_get_attachment_image_src($icon_block_2, 'full')[0] ?>"
                                 alt="<?php echo $title_block_2 ?>">
                        </div>
                        <div class="item-title"><?php echo $title_block_2; ?></div>
                        <div class="item-desc">
                            <?php echo $desc_block_2; ?>
                        </div>
                        <img class="d-none d-sm-none d-md-block item-dash-vector item-dash-vector--second"
                             src="<?php echo URL_IMAGES ?>/book-dash.svg" alt="Vælg dato dash"/>
                        <img class="d-none d-sm-block d-md-none item-dash-vector item-dash-vector--second"
                             src="<?php echo URL_IMAGES ?>/book-dash-mobile-2.svg" alt="Vælg synshal dash"/>

                    </div>
                </div>
                <div class="col-12 col-sm-4 col-md-3 col-lg-4 col-xl-2 offset-xl-1">
                    <div class="home-book__item home-book__item--third">
                        <div class="item-image">
                            <img src="<?php echo wp_get_attachment_image_src($icon_block_3, 'full')[0] ?>"
                                 alt="<?php echo $title_block_3 ?>">
                        </div>
                        <div class="item-title"><?php echo $title_block_3 ?></div>
                        <div class="item-desc">
                            <?php echo $desc_block_3 ?>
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

new BookOnlineBlock();