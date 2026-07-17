<?php

class SectionLastedProductFlexibility
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('section_lasted_product_flexibility', [&$this, 'section_lasted_product_flexibility']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Section Lasted Product Flexibility", 'greatlab'),
            "base" => "section_lasted_product_flexibility",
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
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Sub Title", 'greatlab'),
                    "param_name" => "sub_title",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
                ),
                array(
                    "type" => "textarea_html",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Description", 'greatlab'),
                    "param_name" => "content",
                    "description" => __("Description", 'greatlab')
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail", 'greatlab'),
                    "param_name" => "thumbnail"
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link primary", 'greatlab'),
                    "param_name" => "link_1"
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link secondary", 'greatlab'),
                    "param_name" => "link_2"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function section_lasted_product_flexibility ($atts, $content = null)
    {
        $book_component = cs_get_option('book');
        extract(shortcode_atts([
            'have_link_price' => false,
            'class'=>'section-lasted-product--homepage',
            'title'=> $book_component['title'],
            'sub_title'=> $book_component['sub_title'],
            'link_1'=> false,
            'link_2'=> false,
            'thumbnail'=> $book_component['thumbnail'],
        ], $atts));

        if(empty($content)){
            $content = $book_component['content'];
        }

        ob_start();

        ?>
        <section class="section-lasted-product <?php echo $class ?> bg-primary">
            <div class="container">
                <div class="row">
                    <div class="col-sm-5 col-lg-4 offset-xl-1 section-lasted-product__col-text">
                        <h4 class="section-lasted-product__title"><?php echo $sub_title ?></h4>
                        <p class="section-lasted-product__discount"><?php echo $title ?></p>
                        <div class="section-lasted-product__desc">
                            <?php echo apply_filters('the_content', $content) ?>
                        </div>
                        <div class="d-flex">
                            <?php if ($link_1) createLinkIcon(vc_build_link($link_1)['url'], 'section-lasted-product__btn btn btn--black', vc_build_link($link_1)['target'], vc_build_link($link_1)['rel'], vc_build_link($link_1)['title']); ?>
                            <?php if ($link_2) createLinkIcon(vc_build_link($link_2)['url'], 'section-lasted-product__btn btn btn--underline', vc_build_link($link_2)['target'], vc_build_link($link_2)['rel'], vc_build_link($link_2)['title']); ?>
                        </div>
                    </div>
                    <div class="col-md-7 col-lg-8 col-xl-7 section-lasted-product__col-image">
                        <?php getImageLazyLoad($thumbnail, 'section-lasted-product__image', '', 0, ''); ?>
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

new SectionLastedProductFlexibility();