<?php

class ContactSectionInfo
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('contact_section_info', [&$this, 'contact_section_info']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Content - Section info", 'greatlab'),
            "base" => "contact_section_info",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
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
                    "heading" => __("Section number", 'greatlab'),
                    "param_name" => "section_number",
                ),
                array(
                    "type" => "textarea_raw_html",
                    'admin_label' => true,
                    "heading" => __("Sub title", 'greatlab'),
                    "param_name" => "sub_title",
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link", 'greatlab'),
                    "param_name" => "link"
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail", 'greatlab'),
                    "param_name" => "thumbnail"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function contact_section_info($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'We don’t bite.',
            'sub_title' => base64_encode('/info'),
            'link' => false,
            'thumbnail' => false,
        ], $atts));
        ob_start();
        ?>

        <div class="container pt-lg-6 pt-sm-3 pt-2--0 contactInfo">
            <div class="row contactInfo_row contactInfo_row__header align-items-end mb-4">
                <div class="col-sm-2 col-6">
                    <p class="desc__still text-left mb-0 js-animation--lines" data-screen-offset="1.">
                        <?php echo $title ?>
                    </p>
                </div>
                <div class="col-sm-1 col-6 offset-sm-4">
                    <p class="desc__still text-sm-left text-right mb-0 js-animation--lines" data-screen-offset="1.15"
                       data-offset=".15">
                        <?php echo rawurldecode(base64_decode($sub_title)) ?>
                    </p>
                </div>
                <div class="col-auto ml-auto d-sm-block d-none">
                    <span class="section__dot js-animation--fade--none"
                          data-screen-offset="1.3"
                          data-offset=".3"
                    ></span>
                </div>
            </div>
            <div class="row align-items-lg-center contactInfo_row">
                <div class="col-sm-5 col-12 mb-sm-0 mb-4">
                    <?php if ($thumbnail) getImageLazyLoad($thumbnail, 'js-animation--fade', 0, '1.5'); ?>
                </div>
                <div class="col-sm-6 offset-sm-1">
                    <div class="row">
                        <div class="col-lg-6 col-sm-7 col-12">
                            <div class="mb-lg-6 mb-3">
                                <div class="row">
                                    <div class="col-sm-12 col-7 js-animation--lines" data-offset=".25"
                                         data-screen-offset="1.7">
                                        <span class="d-block desc__still contactInfo_label text-left text-gray"><?php _e('Address', 'greatlab') ?></span>
                                        <span class="d-block desc__small text-uppercase text-white"><?php echo cs_get_option('address', 'Balal Road, Malta') ?></span>
                                    </div>
                                    <div class="col-5 d-sm-none d-block pl-1--5 js-animation--fade"
                                         data-screen-offset="1.8">
                                        <?php echo createLinkPage('#', 'contactInfo_direaction', '', '', __('Get direction', 'greatlab')) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-lg-6 mb-3 js-animation--lines" data-offset=".25" data-screen-offset="1.9">
                                <span class="d-block desc__still contactInfo_label text-left text-gray"><?php _e('Number', 'greatlab') ?></span>
                                <a href="tel:<?php echo cs_get_option('phone', '+356 79081890') ?>"
                                   class="d-block desc__small text-uppercase text-white"><?php echo cs_get_option('phone', '+356 79081890') ?></a>
                            </div>
                            <div class="mb-sm-0 mb-3 js-animation--lines" data-offset=".25" data-screen-offset="2">
                                <span class="d-block desc__still contactInfo_label text-left text-gray"><?php _e('Email', 'greatlab') ?></span>
                                <a class="d-block desc__small text-uppercase text-white"
                                   href="mailto: <?php echo cs_get_option('email', 'bison@bison-studio.com') ?>"><?php echo cs_get_option('email', 'bison@bison-studio.com') ?></a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-5 col-12">
                            <div class="pl-lg-0 pl-sm-1">
                                <div class="mb-lg-6 mb-3 d-sm-block d-none js-animation--fade" data-offset=".5"
                                     data-screen-offset="2">
                                    <?php echo createLinkPage('#', 'contactInfo_direaction', '', '', __('Get direction', 'greatlab')) ?>
                                </div>
                                <div class="js-animation--lines contactInfo_socials" data-offset=".5"
                                     data-screen-offset="2.1">
                                    <span class="d-block desc__still contactInfo_label text-left text-gray"><?php _e('Social', 'greatlab') ?></span>
                                    <ul class="ul__reset js-animation--lines">
                                        <li>
                                            <a target="_blank"
                                               class="desc__small text-uppercase text-white"
                                               href="<?php echo cs_get_option('social_instagram', '#') ?>">
                                                Instagram
                                            </a>
                                        </li>
                                        <li>
                                            <a target="_blank"
                                               class="desc__small text-uppercase text-white"
                                               href="<?php echo cs_get_option('social_facebook', '#') ?>">
                                                Facebook
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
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

new ContactSectionInfo();