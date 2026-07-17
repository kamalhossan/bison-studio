<?php

class AboutOur
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('about_action_our', [&$this, 'about_action_our']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("About - Section Our", 'greatlab'),
            "base" => "about_action_our",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(

                array(
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array(
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Sub title", 'greatlab'),
                    "param_name" => "sub_title",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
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
                    "heading" => __("Thumbnail center", 'greatlab'),
                    "param_name" => "thumbnail_center"
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail left top", 'greatlab'),
                    "param_name" => "thumbnail_left_top"
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail left bottom", 'greatlab'),
                    "param_name" => "thumbnail_left_bottom"
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail right top", 'greatlab'),
                    "param_name" => "thumbnail_right_top"
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail right bottom", 'greatlab'),
                    "param_name" => "thumbnail_right_bottom"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function about_action_our($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => "our hq",
            'sub_title' => 'THE \n STUDIO',
            'thumbnail_center' => false,
            'thumbnail_left_top' => false,
            'thumbnail_left_bottom' => false,
            'thumbnail_right_top' => false,
            'thumbnail_right_bottom' => false,
        ], $atts));
        ob_start();
        ?>

        <div class="container aboutOur js-aboutOur">
            <div class="row mb-sm-0 mb-4">
                <div class="col-sm-1 col-6 order-0 mb-sm-0 mb-3">
                    <p class="js-animation--lines text-left desc__still mb-0">
                        <?php echo $sub_title; ?>
                    </p>
                </div>
                <div class="col-sm-3 col-12 offset-sm-1 order-sm-1 order-2 mb-sm-0 mb-4">
                    <h2 class="js-animation--chars font-bold text-uppercase mb-0" data-offset=".15">
                        <?php echo $title ?>
                    </h2>
                </div>
                <div class="col-lg-4 col-sm-5 col-12 offset-sm-1 order-sm-2 order-3">
                    <div class="js-animation--lines desc__main mp-0" data-offset=".3">
                        <?php echo wpb_js_remove_wpautop(apply_filters('the_content', $content), true); ?>
                    </div>
                </div>
                <div class="col-auto ml-auto order-sm-4 order-1 mb-sm-0 mb-3">
                    <span class="section__dot js-animation--fade--none" data-offset=".45"></span>
                </div>
            </div>
            <span class="d-sm-block d-none spacing spacing__xl"></span>
            <span class="d-lg-block d-none spacing spacing__md"></span>
            <div class="row justify-content-center mb-lg-4">
                <div class="col-lg-4 col-12 aboutOur_interactive js-aboutOur_interactive js-handler-cursor--expand">
                    <div class="aboutOur_interactive_inner js-aboutOur_interactive_inner">
                        <?php getImageLazyLoad($thumbnail_center, 'js-thumb__center thumb__item thumb__center'); ?>
                        <?php getImageLazyLoad($thumbnail_left_top, 'js-thumb__left_top thumb__item thumb__expand thumb__left_top'); ?>
                        <?php getImageLazyLoad($thumbnail_left_bottom, 'js-thumb__left_bottom thumb__item thumb__expand thumb__left_bottom'); ?>
                        <?php getImageLazyLoad($thumbnail_right_top, 'js-thumb__right_top thumb__item thumb__expand thumb__right_top'); ?>
                        <?php getImageLazyLoad($thumbnail_right_bottom, 'js-thumb__right_bottom thumb__item thumb__expand thumb__right_bottom'); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new AboutOur();