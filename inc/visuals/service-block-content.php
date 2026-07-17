<?php

class ServiceBlockContent
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('service_block_content', [&$this, 'service_block_content']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Service block content", 'greatlab'),
            "base" => "service_block_content",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Label number", 'greatlab'),
                    "param_name" => "number",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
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
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Offset animation", 'greatlab'),
                    "param_name" => "offset",
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function service_block_content($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'Ecommerce Strategy',
            'number' => 1,
            'offset' => 0
        ], $atts));
        ob_start();
        ?>
        <div class="serviceContentBlock js-animation--contentBlock" data-offset="<?php echo $offset; ?>">
            <p class="serviceContentBlock_label section__number js-section__number"><?php echo $number; ?></p>
            <h2 class="serviceContentBlock_heading desc__large js-desc__large"><?php echo $title; ?></h2>
            <div class="serviceContentBlock_desc text-gray js-desc__small__wide mp-0">
                <?php echo wpb_js_remove_wpautop(apply_filters('the_content', $content), true); ?>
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

new ServiceBlockContent();