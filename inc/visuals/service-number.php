<?php

class ServiceNumber
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('service_number', [&$this, 'service_number']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Service number", 'greatlab'),
            "base" => "service_number",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(
                array(
                    "type" => "textfield",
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
    public function service_number($atts, $content = null)
    {
        extract(shortcode_atts([
            'heading' => '/01',
        ], $atts));
        ob_start();
        ?>
        <h6 class="heading__medium service__number text-red js-animation--lines is-animation text-left "
            data-screen-offset=".2">
            <?php echo $heading ?>
        </h6>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new ServiceNumber();