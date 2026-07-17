<?php

class InformationSectionMessage
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('information_section_message', [&$this, 'information_section_message']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Information Section Message", 'greatlab'),
            "base" => "information_section_message",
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
                    "heading" => __("Thumbnail", 'greatlab'),
                    "param_name" => "thumbnail"
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link", 'greatlab'),
                    "param_name" => "link"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function information_section_message($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'sKAL JEG RUSTBESKYTTE MIN BIL?',
            'thumbnail' => false,
            'link' => false,
        ], $atts));
        ob_start();
        ?>
        <div class="container container--information-section-message">
            <div class="information-section-message">
                <div class="row d-flex align-items-center">
                    <div class="col-12 col-sm-5 col-xl-6">
                        <?php
                        if ($thumbnail) getImageLazyLoad($thumbnail, 'information-section-message__image', '', 0, '');
                        ?>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-5">
                        <h3 class="text-uppercase heading heading--supper mb-2--8">Synstjek før syn</h3>
                        <div class="information-section-message__desc">
                            <?php echo apply_filters('the_content', $content) ?>
                        </div>
                        <?php if ($link) createLinkIcon(vc_build_link($link)['url'], 'btn--yellow', vc_build_link($link)['target'], vc_build_link($link)['rel'], vc_build_link($link)['title']); ?>
                    </div>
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

new InformationSectionMessage();