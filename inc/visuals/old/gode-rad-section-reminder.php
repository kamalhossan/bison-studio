<?php

class GodeRadSectionReminder
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('gode_rad_section_reminder', [&$this, 'gode_rad_section_reminder']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Gode Rad Section Reminder", 'greatlab'),
            "base" => "gode_rad_section_reminder",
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
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Sub Title", 'greatlab'),
                    "param_name" => "sub_title",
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
                    "heading" => __("Thumbnail Xs", 'greatlab'),
                    "param_name" => "thumbnail_xs"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function gode_rad_section_reminder($atts, $content = null)
    {
        extract(shortcode_atts([
            'sub_title' => 'RUSTBESKYTTELSE',
            'title' => 'sKAL JEG RUSTBESKYTTE MIN BIL?',
            'thumbnail_xl' => false,
            'thumbnail_xs' => false,
        ], $atts));
        ob_start();
        ?>
        <section class="gode-rad-section-reminder">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6">
                        <p class="text-uppercase gode-rad-section-reminder__subtitle"><?php echo $sub_title; ?></p>
                        <h5 class="text-uppercase heading heading--supper mb-2--8"><?php echo $title; ?></h5>
                        <div class="gode-rad-section-reminder__desc">
                            <?php echo apply_filters('the_content', $content); ?>
                        </div>
                    </div>
                    <div class="d-none d-lg-block col-lg-5 offset-lg-1">
                        <?php
                        if ($thumbnail_xl) getImageLazyLoad($thumbnail_xl, 'gode-rad-section-reminder__image', '', 0, '');
                        ?>
                    </div>
                </div>
            </div>
            <div class="d-block d-lg-none gode-rad-section-reminder__image-container-mobile">
                <?php
                if ($thumbnail_xs) getImageLazyLoad($thumbnail_xs, 'gode-rad-section-reminder__image', '', 0, '');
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

new GodeRadSectionReminder();