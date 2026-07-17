<?php

class HomeSectionProjects
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('home_section_projects', [&$this, 'home_section_projects']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        $projects = get_posts(['post_type' => 'product', 'posts_per_page' => -1]);
        $listProject = [];
        foreach ($projects as $project) {
            $listProject[$project->post_title] = $project->ID;
        }

        vc_map(array(
            "name" => __("Home - Section Projects", 'greatlab'),
            "base" => "home_section_projects",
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
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Background labe", 'greatlab'),
                    "param_name" => "bg_label",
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
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Select project card", 'hontrandev'),
                    "param_name" => "project_1",
                    'value' => $listProject,
                    'std' => false,
                    "description" => __("Select project", 'hontrandev')
                ),
                array(
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Select project card", 'hontrandev'),
                    "param_name" => "project_2",
                    'value' => $listProject,
                    'std' => false,
                    "description" => __("Select project", 'hontrandev')
                ), array(
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Select project card", 'hontrandev'),
                    "param_name" => "project_3",
                    'value' => $listProject,
                    'std' => false,
                    "description" => __("Select project", 'hontrandev')
                ),
                array(
                    "type" => "dropdown",
                    'admin_label' => true,
                    "class" => "",
                    "heading" => __("Select project card", 'hontrandev'),
                    "param_name" => "project_4",
                    'value' => $listProject,
                    'std' => false,
                    "description" => __("Select project", 'hontrandev')
                ),
                array(
                    "type" => "vc_link",
                    "admin_label" => true,
                    "heading" => __("Link all project", 'greatlab'),
                    "param_name" => "link"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function home_section_projects($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'What we do',
            'sub_title' => base64_encode("featured <br> works"),
            'section_number' => 3,
            'bg_label' => greatlab_dynamic_bg_label(),
            'project_1' => false,
            'project_2' => false,
            'project_3' => false,
            'project_4' => false,
            'link' => false,
        ], $atts));
        ob_start();
        ?>
        <div class="sectionProjectsWrapper js-sectionProjectsWrapper">
            <div class="container pt-lg-6 pt-sm-3 pt-2--0 sectionProjects js-sectionProjects_container">
                <div class="sectionProjects_inner">
                    <div class="row">
                        <div class="col-12 order-0">
                            <div class="d-sm-block d-none">
                                <div class="row mb-lg-0 mb-sm-6 mb-4 sectionProjects_row sectionProjects_row__header">
                                    <div class="col-1 align-self-start"><span
                                                class="section__number js-animation--fade"><?php echo $section_number ?></span>
                                    </div>
                                    <div class="col-4">
                                        <h2 class="mb-0 text-uppercase font-bold js-animation--chars"><?php echo $title; ?></h2>
                                    </div>
                                    <div class="col-lg-2 col-sm-4 offset-1 mp-0 desc__small__wide js-animation--lines"
                                         data-offset=".15">
                                        <?php echo wpb_js_remove_wpautop(apply_filters('the_content', $content), true); ?>
                                    </div>
                                    <div class="col-auto ml-auto align-self-start"><span
                                                class="section__dot js-animation--fade--none"
                                                data-offset=".3"></span></div>
                                </div>
                            </div>
                            <div class="d-sm-none d-block">
                                <div class="row mb-lg-0 mb-sm-6 mb-4 sectionProjects_row sectionProjects_row__header">
                                    <div class="col-1 align-self-start">
                                        <span
                                                class="section__number"><?php echo $section_number ?></span>
                                    </div>
                                    <div class="col-auto ml-auto align-self-start"><span
                                                class="section__dot"></span></div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-6">
                                        <h2 class="mb-0 text-uppercase font-bold"><?php echo $title; ?></h2>
                                    </div>
                                    <div class="col-auto ml-auto">
                                        <p class="desc__still text-left js-animation--lines">
                                            <?php echo rawurldecode(base64_decode($sub_title)) ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="mp-0 desc__small__wide mb-4">
                                    <?php echo wpb_js_remove_wpautop(apply_filters('the_content', $content), true); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 order-sm-1 order-2">
                            <div class="row sectionProjects_row sectionProjects_row__textBg align-items-end mb-sm-5 pb-sm-1">
                                <div class="col-1 d-sm-block d-none">
                                    <p class="desc__still text-left js-animation--lines">
                                        <?php echo rawurldecode(base64_decode($sub_title)) ?>
                                    </p>
                                </div>
                                <div class="col-auto offset-sm-5 mt-sm-0 mt-5">
                                    <div class="projectLabel js-animation--fade d-sm-block d-none" data-offset=".1">
                                        <?php if ($link) createLinkPage(vc_build_link($link)['url'], '', vc_build_link($link)['target'], vc_build_link($link)['rel'], vc_build_link($link)['title']); ?>
                                    </div>
                                    <div class="projectLabel d-sm-none d-block">
                                        <?php if ($link) createLinkPage(vc_build_link($link)['url'], '', vc_build_link($link)['target'], vc_build_link($link)['rel'], vc_build_link($link)['title']); ?>
                                    </div>
                                </div>
                                <div class="col-auto ml-auto d-lg-block d-none">
                                    <span class="section__bgLabel js-animation--chars--2d" data-offset=".15">
                                        <?php echo greatlab_dynamic_bg_label($bg_label); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 order-sm-2 order-1 js-sectionProjectsWrapper_dragger">
                            <div class="row flex-nowrap sectionProjects_row js-sectionProjects_trans sectionProjects_row__cards">
                                <div class="col-lg-3 col-sm-5 col-8">
                                    <?php if ($project_1) {
                                        projectCard($project_1, 0);
                                    } ?>
                                </div>

                                <div class="col-lg-3 col-sm-5 col-8">
                                    <?php if ($project_2) {
                                        projectCard($project_2, .15);
                                    } ?>
                                </div>
                                <div class="col-lg-3 col-sm-5 col-8">
                                    <?php if ($project_3) {
                                        projectCard($project_3, .3);
                                    } ?>
                                </div>
                                <div class="col-lg-3 col-sm-5 col-8">
                                    <?php if ($project_4) {
                                        projectCard($project_4, .45);
                                    } ?>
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

new HomeSectionProjects();