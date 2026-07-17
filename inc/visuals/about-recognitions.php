<?php


class Recognitions extends WPBakeryShortCodesContainer
{

    function __construct()
    {
        add_action('init', array($this, 'integrateWithVC'));
        add_shortcode('recognition_container', array($this, 'recognition_container'));
        add_shortcode('recognition_item', array($this, 'recognition_item'));
    }

    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }
        vc_map(array(
            "name" => __("Recognition Container", "degamin"),
            "base" => "recognition_container",
            "controls" => "full",
            "class" => "slide-content-container",
            "as_parent" => array('only' => 'recognition_item'),
            // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
            "content_element" => true,
            "show_settings_on_create" => true,
            "is_container" => true,
            "icon" => 'icon-wpb-ui-pageable',
            "category" => "Bison Studio",
            "js_view" => 'VcColumnView',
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
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Label", 'greatlab'),
                    "param_name" => "bg_label",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array(
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Description", 'greatlab'),
                    "param_name" => "description",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array(
                    "type" => "textfield",
                    "heading" => __("Class name", 'greatlab'),
                    "param_name" => "class_name",
                    'admin_label' => true
                ),
            )
        ));
        vc_map(array(
            "name" => __("Recognition item", "degamin"),
            "base" => "recognition_item",
            "content_element" => true,
            "controls" => "full",
            "category" => "Bison Studio",
            "icon" => 'icon-wpb-single-image',
            "as_child" => array('only' => 'recognition_container'),
            // Use only|except attributes to limit parent (separate multiple values with comma)
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Number", 'greatlab'),
                    "param_name" => "number",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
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
                    "heading" => __("Recognition", 'greatlab'),
                    "param_name" => "recognition",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array(
                    "type" => "textfield",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Year", 'greatlab'),
                    "param_name" => "year"
                ),
            )
        ));


    }

    public function recognition_container($attrs, $content)
    {
        extract(shortcode_atts(array(
            'class_name' => '',
            'title' => 'recognitions',
            'sub_title' => 'our achievements',
            'bg_label' => greatlab_dynamic_bg_label(),
            'description' => 'Some fancy awards we have won along the way',
        ), $attrs));
        ob_start();
        ?>
        <div class="container recognitions">
            <div class="recognitions_inner">
                <div class="row recognitions_header">
                    <div class="col-sm-2 col-12 mb-sm-0 mb-3">
                        <p class="desc__still text-left js-animation--lines">
                            <?php echo $sub_title ?>
                        </p>
                    </div>
                    <div class="col-sm-4 col-12 recognitions_header_content mb-sm-0 mb-4">
                        <h2 class="js-animation--chars font-bold recognitions_header_content_heading text-uppercase"
                            data-offset=".2"><?php echo $title; ?></h2>
                        <div class="js-animation--lines recognitions_header_content_desc d-sm-block d-none"
                             data-offset=".3">
                            <?php echo $description; ?>
                        </div>
                    </div>
                    <div class="col-sm-auto ml-sm-auto col-12">
                        <div class="row align-items-end">
                            <div class="col-6 d-sm-none d-block">
                                <div class="js-animation--lines recognitions_header_content_desc"
                                     data-offset=".3">
                                    <?php echo $description; ?>
                                </div>
                            </div>
                            <div class="col-sm-12 col-6 text-right">
                                <span class="section__bgLabel js-animation--chars--2d" data-offset=".15">
                                    <?php echo greatlab_dynamic_bg_label($bg_label); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="recognitions_list">
                    <?php echo do_shortcode($content); ?>
                    <div class="row">
                        <div class="col-10 offset-2">
                            <span class="lineSection js-animation--lineSection d-block"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function recognition_item($atts, $content = null)
    {
        extract(shortcode_atts(array(
            'number' => '/01',
            'title' => 'Awwwards',
            'recognition' => 'honorable mention \n bison studio',
            'year' => '18’'
        ), $atts));
        ob_start();
        ?>

        <?php
        ?>
        <div class="recognition_item js-team">
            <div class="row">
                <div class="col-10 offset-2">
                    <span class="lineSection js-animation--lineSection d-block"></span>
                </div>
            </div>
            <div class="row recognition_item_info align-items-sm-center">
                <div class="col-sm-1 col-2 offset-2 mb-sm-0 mb-2--0 desc__large desc__large__noLetter js-animation--lines">
                    <?php echo $number; ?>
                </div>
                <div class="col-sm-3 col-8 offset-lg-1 mb-sm-0 mb-2--0 desc__large desc__large__noLetter js-animation--lines"
                     data-offset=".1">
                    <?php echo $title; ?>
                </div>
                <div class="col-lg-3 col-sm-4 col-6 offset-sm-1 offset-4 desc__root text-uppercase text-left js-animation--lines"
                     data-offset=".2">
                    <?php echo $recognition; ?>
                </div>
                <div class="col-sm-1 col-2 text-right js-animation--lines" data-offset=".3">
                    <?php echo $year; ?>
                </div>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

}

if (class_exists('WPBakeryShortCodesContainer')) {
    class WPBakeryShortCode_Recognition_Container extends WPBakeryShortCodesContainer
    {
    }
}
if (class_exists('WPBakeryShortCode')) {
    class WPBakeryShortCode_Recognition_Item extends WPBakeryShortCode
    {
    }
}

new Recognitions();