<?php

class DotSection
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('dot_section', [&$this, 'dot_section']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Dot Section", 'greatlab'),
            "base" => "dot_section",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Class", 'greatlab'),
                    "param_name" => "class",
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
    public function dot_section($atts, $content = null)
    {
        extract(shortcode_atts([
            'height' => 'xl',
            'class' => '',
            'offset_animation' => '',
            'offset_onscreen_animation' => ''
        ], $atts));
        ob_start();
        ?>
        <div class="section__dot js-animation--fade--none <?php echo $class; ?>" data-screen-offset="<?php echo $offset_onscreen_animation; ?>" <?php echo $offset_animation; ?>></div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new DotSection();