<?php

class SupperHeading
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('supper_heading', [&$this, 'supper_heading']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Supper Heading", 'greatlab'),
            "base" => "supper_heading",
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
    public function supper_heading($atts, $content = null)
    {
        extract(shortcode_atts([
            'heading' => 'BISON© studio',
        ], $atts));
        ob_start();
        ?>
        <h1 class="heading__supper js-animation--chars is-animation text-center text-red"
            data-screen-offset=".2">
            <?php echo $heading; ?>
        </h1>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new SupperHeading();