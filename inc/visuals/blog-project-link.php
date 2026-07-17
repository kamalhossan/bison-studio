<?php

class BlogServiceLink
{
    function __construct()
    {
        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('blog_service_link', [&$this, 'blog_service_link']);
    }

    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Blog - service category link", 'greatlab'),
            "base" => "blog_service_link",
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
                // Example
                array(
                    'type' => 'textfield',
                    'class' => 'class-name',
                    'heading' => __('Offset Animation', 'greatlab'),
                    'param_name' => 'offset_animation',
                    'description' => 'data-xl-offset="?" data-lg-offset="?" data-md-offset="?" data-sm-offset="?" data-offset="?"',
                    'admin_label' => true,
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function blog_service_link($atts, $content = null)
    {
        extract(shortcode_atts([
            'link' => '#',
            'offset_animation' => '',
        ], $atts));
        ob_start();

        $linEx = vc_build_link($link);

        ?>
        <div class="js-animation--fade" <?php echo $offset_animation; ?>>
            <a class="d-inline-block" href="<?php echo $linEx['url'] ?>">
                <h4
                        class="heading__term js-linkNone js-aboutTerm_item_char text-left mb-0">
                    <?php echo $linEx['title'] ?>
                </h4>
            </a>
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

new BlogServiceLink();