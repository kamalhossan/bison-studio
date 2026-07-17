<?php


class ServiceSectionCategory extends WPBakeryShortCodesContainer
{

    function __construct()
    {
        add_action('init', array($this, 'integrateWithVC'));
        add_shortcode('section_category_container', array($this, 'section_category_container'));
        add_shortcode('section_category_item', array($this, 'section_category_item'));
        add_shortcode('line_break_item', array($this, 'line_break_item'));
        add_shortcode('line_break_row', array($this, 'line_break_row'));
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
            "name" => __("Service Section Categories", "degamin"),
            "base" => "section_category_container",
            "controls" => "full",
            "class" => "slide-content-container",
            "as_parent" => array('only' => 'section_category_item, line_break_item, line_break_row'),
            // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
            "content_element" => true,
            "show_settings_on_create" => true,
            "is_container" => true,
            "icon" => 'icon-wpb-ui-pageable',
            "category" => "Bison Studio",
            "js_view" => 'VcColumnView',
            "params" => array(
                array(
                    "type" => "textfield",
                    "heading" => __("Class name", 'greatlab'),
                    "param_name" => "class_name",
                    'admin_label' => true
                ),
            )
        ));
        vc_map(array(
            "name" => __("Category item", "degamin"),
            "base" => "section_category_item",
            "content_element" => true,
            "controls" => "full",
            "category" => "Bison Studio",
            "icon" => 'icon-wpb-single-image',
            "as_child" => array('only' => 'section_category_container'),
            // Use only|except attributes to limit parent (separate multiple values with comma)
            "params" => array(
                array(
                    "type" => "textfield",
                    "heading" => __("Number label", 'greatlab'),
                    "param_name" => "number_label",
                    'admin_label' => true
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

        vc_map(array(
            "name" => __("Line break item", "degamin"),
            "base" => "line_break_item",
            "content_element" => true,
            "controls" => "full",
            "category" => "Bison Studio",
            "icon" => 'icon-wpb-single-image',
            "as_child" => array('only' => 'section_category_container'),
            // Use only|except attributes to limit parent (separate multiple values with comma)
            "params" => array(
                array(
                    'type' => 'textfield',
                    'class' => 'class-name',
                    'heading' => __('Offset Animation', 'greatlab'),
                    'param_name' => 'offset_animation',
                    'admin_label' => true,
                ),
            )
        ));

        vc_map(array(
            "name" => __("Line break row", "degamin"),
            "base" => "line_break_row",
            "content_element" => true,
            "controls" => "full",
            "category" => "Bison Studio",
            "icon" => 'icon-wpb-single-image',
            "as_child" => array('only' => 'section_category_container'),
            // Use only|except attributes to limit parent (separate multiple values with comma)
            "params" => array(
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

    public function section_category_container($attrs, $content)
    {
        extract(shortcode_atts(array(
            'class_name' => ''
        ), $attrs));
        ob_start();
        ?>
        <div class="serviceCategory js-serviceCategory js-data-is-next-section <?php echo $class_name; ?> container">
            <div class="serviceCategory_header">
                <span class="lineSection d-block js-animation--lineSection"></span>
                <div class="row align-items-center">
                    <div class="col-auto">
                        <ul class="serviceCategory_header_tabs js-serviceCategory_header_filter ul__reset no-gutters row">
                            <li class="col-auto"><a href="#services"
                                                    class="is-active linkPage">
                                    <span
                                            class="linkPage_text"><?php _e('Services', 'greatlab') ?></span>
                                </a>
                            </li>
                            <li class="col-auto">
                                <a href="#all-projects" class="linkPage"><span
                                            class="linkPage_text"><?php _e('all projects', 'greatlab') ?>
                                    </span></a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-auto ml-auto js-animation--fade" data-offset=".45">
                        <span class="desc__still">/</span>
                        <span class="serviceCategory_header_counter desc__still js-serviceCategory_header_counter"
                              data-projects="<?php echo wp_count_posts('product')->publish; ?>">
                        </span>
                    </div>
                </div>
                <span class="lineSection d-block js-animation--lineSection" data-screen-offset=".1"
                      data-offset=".1"></span>
            </div>
            <div class="serviceCategory_list js-serviceCategory_lists row">
                <?php echo do_shortcode($content); ?>
            </div>
            <div class="serviceCategory_projects js-serviceCategory_projects">
                <ul class="serviceCategory_projects_lists js-serviceCategory_projects_lists ul__reset"></ul>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function section_category_item($atts, $content = null)
    {
        extract(shortcode_atts(array(
            'term_id' => '',
            'number_label' => '1',
            'class_name' => '',
            'offset_animation' => 0
        ), $atts));
        ob_start();
        ?>

        <?php
        $term = get_term($term_id);
        $meta = get_term_meta($term_id, '_product_cat_meta', true);
        $works = get_posts([
            'post_type' => 'product',
            'numberposts' => 2,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'id',
                    'terms' => $term_id
                )
            )
        ]);
        ?>
        <div class="col-sm-6 col-12 serviceCategory_term js-serviceCategory_term <?php echo $class_name ?>">
            <div class="serviceCategory_term_inner">
            <span class="d-block text-center mb-lg-3 mb-2--5">
                <span class="serviceCategory_term_number js-animation--fade ml-auto mr-auto section__number"
                      data-offset="<?php echo $offset_animation; ?>"><?php echo $number_label; ?></span>
            </span>
                <h2 class="serviceCategory_term_heading js-animation--chars heading__term text-center mb-lg-2 mb-1--5"
                    data-offset="<?php echo $offset_animation; ?>">
                    <?php echo $term->name ?>
                </h2>
                <p class="serviceCategory_term_desc js-animation--lines desc__root mb-lg-3 mb-2--5 text-gray"
                   data-offset="<?php echo $offset_animation + 0.2; ?>">
                    <?php echo $term->description ?>
                </p>
                <p class="mb-0 js-animation--fade" data-offset="<?php echo $offset_animation + 0.2; ?>">
                    <?php createLinkPage(get_bloginfo('url') . (isset($meta['link_page']) ? $meta['link_page'] : ''), '', '', '', __('Explore ' . $term->name)); ?>
                </p>
                <div class="js-sectionProjectsWrapper is-mobile">
                    <ul class="serviceCategory_term_works flex-nowrap row ul__reset mb-0 js-sectionProjects_trans">
                        <?php
                        $offset = $offset_animation;
                        foreach ($works as $work) {
                            ?>
                            <li class="projectCard js-animation--fade js-projectCard__category projectCard__category js-animation-animation col-sm-6 col-8"
                                data-offset="<?php echo $offset; ?>">
                                <a href="<?php echo get_the_permalink($work) ?>"
                                   class="d-block font-0">
                                    <div class="projectCard_thumbnail projectCard_thumbnail__term image__object-fit">
                                        <?php echo wp_get_attachment_image(get_post_thumbnail_id($work->ID), 'full'); ?>
                                    </div>
                                    <p class="mb-0 text-left">
                                    <span class="d-inline-block desc__medium linkPage js-linePage__projectCard">
                                        <span class="linkPage_text">
                                        <?php echo get_the_title($work->ID) ?>
                                        </span>
                                        <span class="linkPage_icon">
                                            <img class="js-linkPage_img" width="14" height="14"
                                                 src="<?php echo URL_ICONS ?>/icon-arrow-link.svg"
                                                 alt="icon-arrow-link">
                                        </span>
                                        <span class="linkPage_line js-linkPage_line"></span>
                                    </span>
                                    </p>
                                </a>
                            </li>
                            <?php
                            $offset += .15;
                        } ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function line_break_item($atts, $content = null)
    {
        extract(shortcode_atts(array(
            'offset_animation' => 0
        ), $atts));
        ob_start();
        ?>
        <div class="col-sm-auto col-12 serviceCategory_lineBreak">
            <span class="js-animation--lineSection lineBreak d-sm-block d-none"></span>
            <span class="lineSection js-animation--lineSection d-sm-none d-block"></span>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function line_break_row($atts, $content = null)
    {
        extract(shortcode_atts(array(
            'offset_animation' => 0
        ), $atts));
        ob_start();
        ?>
        <div class="col-12 serviceCategory_term__line">
            <span class="lineSection js-animation--lineSection"></span>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }

}

if (class_exists('WPBakeryShortCodesContainer')) {
    class WPBakeryShortCode_Section_Category_Container extends WPBakeryShortCodesContainer
    {
    }
}
if (class_exists('WPBakeryShortCode')) {
    class WPBakeryShortCode_Section_Category_Item extends WPBakeryShortCode
    {
    }
}

if (class_exists('WPBakeryShortCode')) {
    class WPBakeryShortCode_Line_Break_Row extends WPBakeryShortCode
    {
    }
}

if (class_exists('WPBakeryShortCode')) {
    class WPBakeryShortCode_Line_Break_Item extends WPBakeryShortCode
    {
    }
}

new ServiceSectionCategory();
