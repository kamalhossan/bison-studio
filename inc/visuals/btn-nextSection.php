<?php

class ButtonNextSection
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('button_next_section', [&$this, 'button_next_section']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Button Next Section", 'greatlab'),
            "base" => "button_next_section",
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
    public function button_next_section($atts, $content = null)
    {
        extract(shortcode_atts([
            'height' => 'xl',
            'class' => '',
            'offset_animation' => '',
            'offset_onscreen_animation' => ''
        ], $atts));
        ob_start();
        ?>
        <a class="upSite upSite__next js-btnNextSection js-animation--fade--none" href="#next-section"
           data-screen-offset="<?php echo $offset_onscreen_animation; ?>" <?php echo $offset_animation; ?>
        >
                    <span class="upSite_icon js-upSite_icon">
                        <img
                                width="38px"
                                height="44px"
                                src="<?php echo URL_ICONS ?>/icon-arrow-page.svg"
                                class="svg upSite_arrow js-upSite_arrow"
                                alt="icon-arrow-page">
                    </span>
            <img src="<?php echo URL_ICONS ?>/icon-oval-upsite.svg"
                 width="116"
                 height="116"
                 class="svg upSite_oval js-upSite_oval"
                 alt="icon-oval-upsite">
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

new ButtonNextSection();