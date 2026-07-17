<?php

class GodeRadSectionNotice
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('gode_rad_section_notice', [&$this, 'gode_rad_section_notice']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Gode Rad Section Notice", 'greatlab'),
            "base" => "gode_rad_section_notice",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'D2Studio',
            "params" => array(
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
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail Xl", 'greatlab'),
                    "param_name" => "thumbnail_xl"
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail Lg", 'greatlab'),
                    "param_name" => "thumbnail_lg"
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail Md", 'greatlab'),
                    "param_name" => "thumbnail_md"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function gode_rad_section_notice($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'Husk, når du skal købe nummerplade',
            'thumbnail_xl' => false,
            'thumbnail_lg' => false,
            'thumbnail_md' => false,
        ], $atts));
        ob_start();
        ?>
        <section class="gode-rad-section-notice bg-black">
            <div class="container gode-rad-section-notice__content">
                <div class="row align-items-center">
                    <div class="col-12 col-md-8 col-lg-7 col-xl-6">
                        <h5 class="text-uppercase heading heading--supper"><?php echo $title; ?></h5>
                        <div class="gode-rad-section-notice__list">
                            <?php echo apply_filters('the_content', $content); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="gode-rad-section-notice__image">
                <?php
                if ($thumbnail_xl) getImageLazyLoad($thumbnail_xl, 'd-none d-xl-block', '', 0, '');
                if ($thumbnail_lg) getImageLazyLoad($thumbnail_lg, 'd-none d-lg-block d-xl-none', '', 0, '');
                if ($thumbnail_md) getImageLazyLoad($thumbnail_md, 'd-block d-sm-none d-md-block d-lg-none', '', 0, '');
                ?>
            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new GodeRadSectionNotice();