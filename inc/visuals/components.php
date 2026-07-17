<?php

class Components
{
    function __construct()
    {

        add_action('init', array($this, 'integrateWithVC'));
        add_shortcode('component', array(&$this, 'component'));
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        $components = [
            'Nominate Component' => 'nominate',
            'Search Nominated Component' => 'search-nominated',
            'Top Nominated Component' => 'top-nominated',
            'List Nominated  Component' => 'list-nominated',
            'Home Banner Component' => 'home-banner',
            'Home Search Form Component' => 'home-search-form',
            'Home Book Component' => 'home-book',
            'Section Information Component' => 'section-information',
            'Section Lasted Product Component' => 'section-lasted-product',
            'Free Reminder Component' => 'free-reminder',
            'Section Home Table Component' => 'section-home-table',
            'Book Detail Banner Component' => 'book-detail-banner',
            'Google Map Component' => 'google-map',
            'Information Section Message Component' => 'information-section-message',
            'Section Priser Tables Component' => 'section-priser-tables',
            'Gode Rad Section Notice Component' => 'gode-rad-section-notice',
            'Gode Rad Section Reminder Component' => 'gode-rad-section-reminder',
            'Gode Rad Section Main Component' => 'gode-rad-section-main',
        ];

        vc_map(array(
            "name" => __("Component", 'hontrandev'),
            "base" => "component",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(

                array(
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Select component", 'hontrandev'),
                    "param_name" => "component",
                    'value' => $components,
                    'std' => false,
                    "description" => __("Select component", 'hontrandev')
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Class component", 'greatlab'),
                    "param_name" => "class",
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function component($atts, $content = null)
    {

        extract(shortcode_atts(array(
            'component' => '',
            'class' => '',
        ), $atts));

        ob_start();
        ?>
        <div class="<?php echo $class; ?> component">
            <?php echo do_shortcode('[' . $component . ']'); ?>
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

new Components();