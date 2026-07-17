<?php

class PageHeading
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('page_heading', [&$this, 'page_heading']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Page Heading", 'greatlab'),
            "base" => "page_heading",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(
                array(
                    "type" => "textarea_raw_html",
                    'admin_label' => true,
                    "heading" => __("Heading", 'greatlab'),
                    "param_name" => "heading",
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function page_heading($atts, $content = null)
    {
        extract(shortcode_atts([
            'heading' => base64_encode('People .culture.<br> services.'),
        ], $atts));
        ob_start();
        ?>
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <h1 class="heading__page js-animation--lines--chars is-animation text-center text-red" data-screen-offset=".2">
                    <?php echo rawurldecode(base64_decode($heading)) ?>
                </h1>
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

new PageHeading();