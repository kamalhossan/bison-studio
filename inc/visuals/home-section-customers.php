<?php

class HomeSectionCustomers
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('home_section_customers', [&$this, 'home_section_customers']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Home - Section Customers", 'greatlab'),
            "base" => "home_section_customers",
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
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Sub title", 'greatlab'),
                    "param_name" => "sub_title",
                ),
                array(
                    "type" => "attach_images",
                    "class" => "",
                    "heading" => __("Logo Customers Row 1", 'greatlab'),
                    "param_name" => "logo_1",
                    'admin_label' => true,
                    "description" => __("Select image row 1.", 'greatlab')
                ),
                array(
                    "type" => "attach_images",
                    "class" => "",
                    "heading" => __("Logo Customers Row 2", 'greatlab'),
                    "param_name" => "logo_2",
                    'admin_label' => true,
                    "description" => __("Select image  row 2.", 'greatlab')
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function home_section_customers($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'Friends along for the ride',
            'sub_title' => 'featured engagement',
            'section_number' => 2,
            'logo_1' => false,
            'logo_2' => false
        ], $atts));
        ob_start();

        $array_logos_1 = explode(',', $logo_1);
        $array_logos_2 = explode(',', $logo_2);

        ?>

        <div class="sectionCustomers pt-lg-6 pt-sm-3 pt-2--0">
            <div class="container">
                <div class="row mb-lg-6 mb-sm-5 mb-3">
                    <div class="col-sm-1 col-3 align-self-start js-animation--fade order-0"><span
                                class="section__number">2</span></div>
                    <div class="col-lg-6 col-sm-4 col-8 order-sm-1 order-2 mt-sm-0 mt-4"><h2
                                class="mb-0 text-uppercase font-bold js-animation--chars"><?php echo $title; ?></h2>
                    </div>
                    <div class="col-lg-1 col-sm-2 col-4 ml-auto text-right js-animation--lines order-sm-2 order-1"
                         data-offset=".15">
                        <p class="mb-0 desc__still"><?php echo $sub_title; ?></p>
                    </div>
                </div>
            </div>

            <div class="dragSlideLogos js-dragSlideLogos js-handler-cursor--drag">
                <div class="container">
                    <div class="js-dragSlideLogos_container dragSlideLogos_container">
                        <ul class="dragSlideLogos_row js-dragSlideLogos_row dragSlideLogos_row__top ul__reset d-flex">
                            <?php foreach ($array_logos_1 as $ite) { ?>
                                <li class="logo_item">
                                    <img width="280" height="280"
                                         src="<?php echo wp_get_attachment_image_src($ite, 'full')[0]; ?>"
                                         alt="icon-logo">
                                </li>
                            <?php } ?>

                        </ul>
                        <ul class="dragSlideLogos_row js-dragSlideLogos_row dragSlideLogos_row__bottom ul__reset d-flex">
                            <?php foreach ($array_logos_2 as $ite) { ?>
                                <li class="logo_item">
                                    <img width="280" height="280"
                                         src="<?php echo wp_get_attachment_image_src($ite, 'full')[0]; ?>"
                                         alt="icon-logo">
                                </li>
                            <?php } ?>
                        </ul>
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

new HomeSectionCustomers();