<?php

class SectionLastedProduct
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('section_lasted_product', [&$this, 'section_lasted_product']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Section Lasted Product", 'greatlab'),
            "base" => "section_lasted_product",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'D2Studio',
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Class", 'greatlab'),
                    "param_name" => "class",
                ),
                array(
                    "type" => "checkbox",
                    'admin_label' => true,
                    "heading" => __("Have Link Prices", 'greatlab'),
                    "param_name" => "have_link_price",
                    'value' => true
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function section_lasted_product($atts, $content = null)
    {
        extract(shortcode_atts([
            'have_link_price' => false,
            'class'=>'section-lasted-product--homepage'
        ], $atts));
        ob_start();
        $book_component = cs_get_option('book');
        ?>
        <section class="section-lasted-product <?php echo $class ?> bg-primary">
            <div class="container">
                <div class="row">
                    <div class="col-sm-5 col-lg-4 offset-xl-1 section-lasted-product__col-text">
                        <h4 class="section-lasted-product__title"><?php echo $book_component['sub_title'] ?></h4>
                        <p class="section-lasted-product__discount"><?php echo $book_component['title'] ?></p>
                        <div class="section-lasted-product__desc">
                            <?php echo apply_filters('the_content', $book_component['content']) ?>
                        </div>
                        <div class="d-flex">
                            <a href="<?php echo $book_component['link_book'] ?>"
                               class="section-lasted-product__btn btn btn--black"><?php _e('Se alle priser', 'greatlab') ?></a>
                            <?php if ($have_link_price) { ?>
                                <a href="<?php echo $book_component['link_price'] ?>"
                                   class="section-lasted-product__btn btn btn--underline"><?php _e('Se priser her', 'greatlab') ?></a>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-md-7 col-lg-8 col-xl-7 section-lasted-product__col-image">
                        <?php getImageLazyLoad($book_component['thumbnail'], 'section-lasted-product__image', '', 0, ''); ?>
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

new SectionLastedProduct();