<?php

class HomeSectionInfo
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('home_section_info', [&$this, 'home_section_info']);
    }

    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Home - Section Info", 'greatlab'),
            "base" => "home_section_info",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(

                array(
                    "type" => "textarea_raw_html",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Section number", 'greatlab'),
                    "param_name" => "section_number",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Sub title", 'greatlab'),
                    "param_name" => "sub_title",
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
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link 1", 'greatlab'),
                    "param_name" => "link_1"
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link 2", 'greatlab'),
                    "param_name" => "link_2"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function home_section_info($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => base64_encode("Bison® helps <br\/> grow bussinesses"),
            'sub_title' => 'Digital marketing / SEO / E-Commerce / Website / Digital Products',
            'section_number' => 1,
            'link_1' => false,
            'link_2' => false
        ], $atts));
        ob_start();
        ?>

        <div class="container sectionInfo">
            <div class="row mb-lg-2 mb-1--5">
                <div class="col-1 js-animation--fade--none" data-screen-offset="1.5">
                    <span class="section__dot"></span>
                </div>
                <div class="col-lg-6 col-sm-8 col-11 offset-lg-1">
                    <h2 class="heading__large js-animation--lines mb-0" data-screen-offset="1.6">
                        <?php echo rawurldecode(base64_decode($title)) ?>
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="col-1">
                    <span class="section__number js-animation--fade"><?php echo $section_number; ?></span>
                </div>
                <div class="col-lg-6 col-sm-8 col-11 offset-lg-1">
                    <p class="desc__small__wide text-white js-animation--lines mb-lg-5 mb-2--0"
                       data-offset=".15"><?php echo $sub_title ?></p>
                    <div class="desc__large js-animation--fade text-gray mb-lg-6 mb-2 mp-0 pr-xl-3 pr-sm-0 pr-1" data-offset=".2">
                        <?php echo wpb_js_remove_wpautop(apply_filters('the_content', $content), true); ?>
                    </div>
                    <ul class="row ul__reset">
                        <li class="col-auto sectionInfo_link js-animation--fade sectionInfo_link__left">
                            <?php if ($link_1) createLinkPage(vc_build_link($link_1)['url'], '', vc_build_link($link_1)['target'], vc_build_link($link_1)['rel'], vc_build_link($link_1)['title']); ?>
                        </li>
                        <li class="col-auto sectionInfo_link js-animation--fade sectionInfo_link__right"
                            data-offset=".15">
                            <?php if ($link_2) createLinkPage(vc_build_link($link_2)['url'], '', vc_build_link($link_2)['target'], vc_build_link($link_2)['rel'], vc_build_link($link_2)['title']); ?>
                        </li>
                    </ul>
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

new HomeSectionInfo();