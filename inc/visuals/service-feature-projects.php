<?php

class ServiceFeatureProjects
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('service_feature_projects', [&$this, 'service_feature_projects']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        $produce_terms = get_terms(['taxonomy' => 'product_cat']);
        $produce_terms_dropdown = [];

        foreach ($produce_terms as $term) {
            $produce_terms_dropdown[$term->name] = $term->term_id;
        }

        vc_map(array(
            "name" => __("Service Feature Projects", 'greatlab'),
            "base" => "service_feature_projects",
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
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Select Service Category", 'hontrandev'),
                    "param_name" => "term_id",
                    'value' => $produce_terms_dropdown,
                    'std' => false,
                    "description" => __("Select Service Category", 'hontrandev')
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function service_feature_projects($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'Featured works',
            'term_id' => false
        ], $atts));

        $term = get_term($term_id);
        $works = get_posts([
            'post_type' => 'product',
            'numberposts' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'id',
                    'terms' => $term_id
                )
            )
        ]);
        ob_start();
        ?>

        <div class="container pt-lg-6 pt-sm-3 pt-2--0 serviceProjects js-sectionProjectsWrapper">
            <div class="serviceProjects_inner mb-lg-10 mb-4">
                <div class="row serviceProjects_row serviceProjects_row__header">
                    <div class="col-lg-1 col-10 order-0">
                        <span class="section__dot js-animation--fade--none"></span>
                    </div>
                    <div class="col-lg-6 col-sm-3 col-6 offset-lg-1 order-lg-1 order-2 mt-lg-0 mt-4">
                        <h2 class="mb-0 text-uppercase font-bold js-animation--chars"
                            data-offset=".15"><?php echo $title; ?></h2>
                    </div>
                    <div class="col-lg-1 col-2 ml-lg-auto text-right js-animation--fade order-lg-2 order-1" data-offset=".3">
                        <span class="desc__still">
                            /05
                        </span>
                    </div>
                </div>
            </div>
            <div class="js-sectionProjectsWrapper_dragger d-block">
                <div class="row flex-nowrap serviceProjects_row serviceProjects_row__cards js-sectionProjects_trans">
                    <?php
                    $offset = 0;
                    foreach ($works as $work) {
                        ?>
                        <div class="col-lg-3 col-sm-5 col-8">
                            <?php projectCard($work, $offset); ?>
                        </div>
                        <?php
                        $offset += .15;
                    } ?>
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

new ServiceFeatureProjects();