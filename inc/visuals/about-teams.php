<?php


class AboutSectionTeams extends WPBakeryShortCodesContainer
{

    function __construct()
    {
        add_action('init', array($this, 'integrateWithVC'));
        add_shortcode('about_section_teams', array($this, 'about_section_teams'));
        add_shortcode('team_item', array($this, 'team_item'));
    }

    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Teams Container", "degamin"),
            "base" => "about_section_teams",
            "controls" => "full",
            "class" => "slide-content-container",
            "as_parent" => array('only' => 'team_item'),
            // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
            "content_element" => true,
            "show_settings_on_create" => true,
            "is_container" => true,
            "icon" => 'icon-wpb-ui-pageable',
            "category" => "Bison Studio",
            "js_view" => 'VcColumnView',
            "params" => array(
                array(
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Title", 'greatlab'),
                    "param_name" => "title",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array(
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Sub title", 'greatlab'),
                    "param_name" => "sub_title",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array(
                    "type" => "textarea",
                    'admin_label' => true,
                    "heading" => __("Description", 'greatlab'),
                    "param_name" => "description",
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array(
                    "type" => "textfield",
                    "heading" => __("Class name", 'greatlab'),
                    "param_name" => "class_name",
                    'admin_label' => true
                ),
            )
        ));
        vc_map(array(
            "name" => __("Team item", "degamin"),
            "base" => "team_item",
            "content_element" => true,
            "controls" => "full",
            "category" => "Bison Studio",
            "icon" => 'icon-wpb-single-image',
            "as_child" => array('only' => 'about_section_teams'),
            // Use only|except attributes to limit parent (separate multiple values with comma)
            "params" => array(
                array(
                    "type" => "textarea",
                    "heading" => __("Name", 'greatlab'),
                    "param_name" => "name",
                    'admin_label' => true,
                    'dependency' => array(
                        'element' => 'source',
                        'is_empty' => true,
                    ),
                ),
                array('type' => 'textfield',
                    'admin_label' => true,
                    'heading' => __('Position', 'greatlab'),
                    'param_name' => 'position',
                ),
                array(
                    "type" => "attach_image",
                    "admin_label" => true,
                    "heading" => __("Thumbnail", 'greatlab'),
                    "param_name" => "thumbnail"
                ),
                array('type' => 'textfield',
                    'admin_label' => true,
                    'heading' => __('Class name', 'greatlab'),
                    'param_name' => 'class_name',
                ),
                array(
                    'type' => 'textfield',
                    'class' => 'class-name',
                    'heading' => __('Offset Animation', 'greatlab'),
                    'param_name' => 'offset_animation',
                    'admin_label' => true,
                ),
            )
        ));


    }

    public function about_section_teams($attrs, $content)
    {
        extract(shortcode_atts(array(
            'class_name' => '',
            'title' => 'the herd',
            'sub_title' => 'the team',
            'description' => 'One team. Many talents. A singular drive and focus. The people you meet and talk to will be the guys working on your brand, so there’s no disconnect between the thinking and the doing. ',
        ), $attrs));
        ob_start();
        ?>

        <div class="teamsContainer">
            <div class="teamsContainer_header">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-1 col-2 order-0">
                            <span class="section__dot js-animation--fade--none"></span>
                        </div>
                        <div class="col-sm-6 col-12 mt-sm-0 mt-4 text-center offset-sm-2 order-sm-1 order-2">
                            <h2 class="js-animation--chars font-bold text-uppercase"
                                data-offset=".2"><?php echo $title; ?></h2>
                            <div class="js-animation--lines" data-offset=".3">
                                <?php echo $description; ?>
                            </div>
                        </div>
                        <div class="col-auto ml-auto order-sm-2 order-1">
                            <p class="js-animation--lines desc__still mb-0" data-offset=".5">
                                <?php echo $sub_title; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <span class="spacing spacing__md d-block mb-sm-0 mb-2"></span>
            <div class="js-teamsContainer teamsContainer_drag js-handler-cursor--drag">
                <div class="container">
                    <div class="js-teamsContainer_container teamsContainer_container">
                        <div class="teamsContainer_list js-teamsContainer_list row nowrap">
                            <?php echo do_shortcode($content); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function team_item($atts, $content = null)
    {
        extract(shortcode_atts(array(
            'name' => 'Michael gatt',
            'thumbnail' => false,
            'class_name' => '',
            'position' => 'Co-Founder & Lead Developer',
            'offset_animation' => 0
        ), $atts));
        ob_start();
        ?>

        <?php
        ?>
        <div class="team js-team col-lg-3 col-sm-5 col-8">
            <div class="team_thumbnail">
                <?php echo getImageLazyLoad($thumbnail); ?>
            </div>
            <div class="team_info js-team_info">
                <h3 class="team_info_name js-team_info_name heading__term"><?php echo $name; ?></h3>
                <p class="team_info_position js-team_info_position desc__small__wide"><?php echo $position; ?></p>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

}

if (class_exists('WPBakeryShortCodesContainer')) {
    class WPBakeryShortCode_About_Section_Teams extends WPBakeryShortCodesContainer
    {
    }
}
if (class_exists('WPBakeryShortCode')) {
    class WPBakeryShortCode_Team_Item extends WPBakeryShortCode
    {
    }
}

new AboutSectionTeams();
