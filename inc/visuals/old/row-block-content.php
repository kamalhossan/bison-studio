<?php

class RowBlockContent
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('row_block_content', [&$this, 'row_block_content']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Row Block Content", 'greatlab'),
            "base" => "row_block_content",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'D2Studio',
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Sub Title", 'greatlab'),
                    "param_name" => "sub_title",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
                ),
                array(
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Layout", 'greatlab'),
                    "param_name" => "layout",
                    'value' => ['left', 'right'],
                    'std' => 'left',
                    "description" => __("Select layout", 'greatlab')
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail", 'greatlab'),
                    "param_name" => "thumbnail"
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link Book", 'greatlab'),
                    "param_name" => "link"
                ),
                array(
                    "type" => "textarea_html",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Description", 'greatlab'),
                    "param_name" => "content",
                    "description" => __("Description.", 'greatlab')
                )
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function row_block_content($atts, $content = null)
    {
        extract(shortcode_atts([
            'sub_title' => 'Gratis synstjek',
            'title' => 'Gratis synstjek',
            'thumbnail' => false,
            'link' => false,
            'layout' => 'left'
        ], $atts));
        ob_start();
        ?>
        <div class="container">
            <div class="row d-flex align-items-center information-item">
                <div class="col-12 col-sm-6 information-item__col-text <?php echo $layout =='right' ? 'offset-sm-1 order-sm-1' : '' ?>">
                    <p class="text-uppercase information-item__subtitle"><?php echo $sub_title; ?></p>
                    <h3 class="text-uppercase heading heading--supper information-item__title mb-2--8"><?php echo $title ?></h3>
                    <div class="information-item__desc">
                        <?php echo apply_filters('the_content', $content); ?>
                        <?php if ($link) createLinkIcon(vc_build_link($link)['url'], 'btn--yellow', vc_build_link($link)['target'], vc_build_link($link)['rel'], vc_build_link($link)['title']); ?>
                    </div>
                </div>
                <div class="col-12 col-sm-5 <?php echo $layout ==='left' ? 'offset-sm-1' : 'order-sm-0' ?> information-item__col-image">
                    <?php getImageLazyLoad($thumbnail, 'information-item__image', '', 0, '') ?>
                </div>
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

new RowBlockContent();