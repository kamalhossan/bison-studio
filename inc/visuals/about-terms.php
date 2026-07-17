<?php


class AboutTermsContainer extends WPBakeryShortCodesContainer
{

    function __construct()
    {
        add_action('init', array($this, 'integrateWithVC'));
        add_shortcode('about_terms_container', array($this, 'about_terms_container'));
        add_shortcode('about_term_item', array($this, 'about_term_item'));
    }

    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));
            return;
        }

        vc_map(array(
            "name" => __("About Categories", "degamin"),
            "base" => "about_terms_container",
            "controls" => "full",
            "class" => "slide-content-container",
            "as_parent" => array('only' => 'about_term_item'),
            // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
            "content_element" => true,
            "show_settings_on_create" => true,
            "is_container" => true,
            "icon" => 'icon-wpb-ui-pageable',
            "category" => "Bison Studio",
            "js_view" => 'VcColumnView',
            "params" => array(
                array(
                    "type" => "textfield",
                    "heading" => __("Class name", 'greatlab'),
                    "param_name" => "class_name",
                    'admin_label' => true
                ),
            )
        ));
        vc_map(array(
            "name" => __("Category item", "degamin"),
            "base" => "about_term_item",
            "content_element" => true,
            "controls" => "full",
            "category" => "Bison Studio",
            "icon" => 'icon-wpb-single-image',
            "as_child" => array('only' => 'about_terms_container'),
            // Use only|except attributes to limit parent (separate multiple values with comma)
            "params" => array(
                array(
                    "type" => "textfield",
                    "heading" => __("Number label", 'greatlab'),
                    "param_name" => "number_label",
                    'admin_label' => true
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Service category link", 'greatlab'),
                    "param_name" => "name"
                ),
            )
        ));
    }

    public function about_terms_container($attrs, $content)
    {
        extract(shortcode_atts(array(
            'class_name' => ''
        ), $attrs));
        ob_start();
        ?>
        <div class="container js-aboutTerms">
            <?php echo do_shortcode($content) ?>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function about_term_item($atts, $content = null)
    {
        extract(shortcode_atts(array(
            'number_label' => '1',
            'name' => 'ECOMMERCE',
        ), $atts));

        $linEx = vc_build_link($name);

        ob_start();
        ?>
        <div class="row js-aboutTerm_item">
            <div class="col-sm-1 col-2 offset-sm-5 offset-2">
                <h6 class="section__number mb-0 ml-auto js-aboutTerm_item_fade section__number__heading js-animation--fade--none animation--fade is-handler is-animation-handler is-animation-completed">
                    <?php echo $number_label; ?></h6>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-5 col-8">
                <a href="<?php echo $linEx['url']?>">
                    <h2
                            class="heading__term js-linkNone js-aboutTerm_item_char text-left mb-0">
                        <?php echo $linEx['title']?>
                    </h2>
                </a>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }
}

if (class_exists('WPBakeryShortCodesContainer')) {
    class WPBakeryShortCode_About_Terms_Container extends WPBakeryShortCodesContainer
    {
    }
}
if (class_exists('WPBakeryShortCode')) {
    class WPBakeryShortCode_About_Term_Item extends WPBakeryShortCode
    {
    }
}


new AboutTermsContainer();
