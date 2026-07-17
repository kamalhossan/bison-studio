<?php

class Testimonial
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('testimonial_content', [&$this, 'testimonial_content']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Project Single - Testimonial", 'greatlab'),
            "base" => "testimonial_content",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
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
                    "type" => "textarea_html",
                    "class" => "",
                    'holder' => 'div',
                    "heading" => __("Testimonial content", 'greatlab'),
                    "param_name" => "content",
                    "description" => __("Testimonial content", 'greatlab')
                ),
                array(
                    "type" => "textfield",
                    "heading" => __("Name", 'greatlab'),
                    "param_name" => "name",
                    'admin_label' => true
                ),
                array(
                    "type" => "textfield",
                    "heading" => __("Position", 'greatlab'),
                    "param_name" => "position",
                    'admin_label' => true
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function testimonial_content($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'TESTIMONIALS',
            'sub_title' => 'WHAT THEY <br\/> SAID.',
            'name' => 'Sam Urpani',
            'position' => 'Bison studio, founder'
        ], $atts));
        ob_start();
        ?>
        <div class="testimonial">
            <div class="container">
                <div class="lineSection js-animation--lineSection"></div>
                <span class="d-block spacing spacing__md"></span>
                <div class="row mb-lg-0 mb-4">
                    <div class="col-sm-4 col-6">
                        <div class="testimonial_label"><span class="section__dot js-animation--fade--none"></span></div>
                    </div>
                    <div class="offset-2 col-5 d-lg-block d-none">
                        <div class="testimonial_label testimonial_label__quote js-animation--fade--none"
                             data-offset=".15">“
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-2 col-3 ml-auto">
                        <p class="desc__still text-right js-animation--lines mb-0" data-offset=".3">
                            <?php echo $sub_title; ?>
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4 col-12">
                        <h2 class="font-bold text-uppercase text-white js-animation--chars"
                            data-offset=".1"><?php echo $title; ?></h2>
                    </div>
                    <div class="offset-lg-2 offset-sm-1 col-lg-5 col-sm-7 col-12">
                        <div class="testimonial_label d-lg-none d-block testimonial_label__quote js-animation--fade--none"
                             data-offset=".15">“
                        </div>
                        <div class="testimonial_content js-animation--lines" data-offset=".25">
                            <?php echo apply_filters('the_content', $content) ?>
                        </div>
                        <div class="js-animation--fade" data-offset=".3">
                            <p class="testimonial_name"><?php echo $name; ?></p>
                            <p class="testimonial_position"><?php echo $position; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <span class="d-block spacing spacing__xxl"></span>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function showVcVersionNotice()
    {
        echo '<h1>Plugin Visual Composer Not Install</h1>';
    }
}

new Testimonial();