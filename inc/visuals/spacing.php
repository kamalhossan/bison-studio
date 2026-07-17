<?php

class Spacing
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('spacing', [&$this, 'spacing']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Spacing", 'greatlab'),
            "base" => "spacing",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(
                array(
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Select height", 'hontrandev'),
                    "param_name" => "height",
                    'value' => ['240px' => 'xxl', '120px' => 'xl', '110px' => 'lg', '90px' => 'wmd', '80px' => 'md', '60px' => 'sm', '40px' => 'xs'],
                    'std' => false,
                    "description" => __("Select height spacing bettwen sections", 'hontrandev')
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Class", 'greatlab'),
                    "param_name" => "class",
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function spacing($atts, $content = null)
    {
        extract(shortcode_atts([
            'height' => 'xl',
            'class' => ''
        ], $atts));
        ob_start();
        ?>
        <div class="spacing spacing__<?php echo $height; ?> <?php echo $class; ?>"></div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new Spacing();