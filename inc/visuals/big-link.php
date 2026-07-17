<?php

class BigLink
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('big_link', [&$this, 'big_link']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Big Link", 'greatlab'),
            "base" => "big_link",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link", 'greatlab'),
                    "param_name" => "link"
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Class name", 'greatlab'),
                    "param_name" => "classname",
                ),
                // Example
                array(
                    'type' => 'textfield',
                    'class' => 'class-name',
                    'heading' => __('Offset Animation', 'greatlab'),
                    'param_name' => 'offset_animation',
                    'description' => 'data-xl-offset="?" data-lg-offset="?" data-md-offset="?" data-sm-offset="?" data-offset="?"',
                    'admin_label' => true,
                ),

                array(
                    'type' => 'textfield',
                    'class' => 'class-name',
                    'heading' => __('Offset OnScreen Animation', 'greatlab'),
                    'param_name' => 'offset_onscreen_animation',
                    'description' => 'This is number',
                    'admin_label' => true,
                )
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function big_link($atts, $content = null)
    {
        extract(shortcode_atts([
            'height' => 'xl',
            'classname' => '',
            'link' => '#',
            'offset_animation' => '',
            'offset_onscreen_animation' => ''
        ], $atts));
        ob_start();

        $linEx = vc_build_link($link);

        ?>
        <a class="bigLink js-bigLink d-block text-center <?php echo $classname; ?>" href="<?php echo $linEx['url']; ?>"
           data-screen-offset="<?php echo $offset_onscreen_animation; ?>" <?php echo $offset_animation; ?>
        >
            <?php echo $linEx['title']; ?>
        </a>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new BigLink();