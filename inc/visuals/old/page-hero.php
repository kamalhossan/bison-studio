<?php

class PageHero
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('page_banner_hero', [&$this, 'page_banner_hero']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Page Banner Hero", 'greatlab'),
            "base" => "page_banner_hero",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'D2Studio',
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Sub Title", 'greatlab'),
                    "param_name" => "sub_title",
                ),
                array(
                    "type" => "textarea_html",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Description", 'greatlab'),
                    "param_name" => "content",
                    "description" => __("Description.", 'greatlab')
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail", 'greatlab'),
                    "param_name" => "thumbnail"
                ),

                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Price sub title", 'greatlab'),
                    "param_name" => "price_sub_title",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Price value", 'greatlab'),
                    "param_name" => "price_value",
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function page_banner_hero($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'Gratis synstjek',
            'sub_title' => 'Bilsyn fra kun',
            'thumbnail' => false,
            'price_value' => false,
            'price_sub_title' => 'Bilsyn fra kun',
        ], $atts));
        ob_start();
        ?>
        <section class="book-detail-banner book-detail-banner--book-tid">
            <div class="container book-detail-banner__content">
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-7 col-xl-6">
                        <p class="text-yellow text-uppercase book-detail-banner__subtitle mb-0--8"><?php echo $sub_title; ?></p>
                        <h1 class="text-bg-yellow text-white text-uppercase heading heading--supper mb-2--8"><?php echo $title; ?></h1>
                        <div class="text-bg-yellow text-white book-detail-banner__desc">
                            <?php echo apply_filters('the_content', $content); ?>
                        </div>
                        <a href="<?php echo cs_get_option('book_url'); ?>"
                           class="btn btn--yellow d-block d-sm-none text-center book-detail-banner__btn-mobile">
                            <?php _e('Book tid', 'greatlab') ?>
                        </a>
                    </div>
                    <div class="col-12 col-sm-5 offset-sm-1 offset-md-1 offset-lg-0 offset-xl-1">
                        <div class="book-detail-banner__image">
                            <?php if ($price_value) { ?>
                                <div class="d-flex flex-column justify-content-center align-items-center box-discount bg-primary">
                                    <span class="d-block box-discount__label"><?php echo $price_sub_title; ?></span>
                                    <span class="box-discount__value"><?php echo $price_value; ?></span>
                                </div>
                            <?php } ?>
                            <?php
                            if ($thumbnail) getImageLazyLoad($thumbnail, '', '', 0, '');
                            ?>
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

new PageHero();