<?php

class HomeSectionNews
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('home_section_news', [&$this, 'home_section_news']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Home - Section News", 'greatlab'),
            "base" => "home_section_news",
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
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function home_section_news($atts, $content = null)
    {
        extract(shortcode_atts([
            'title' => 'News and blogs',
            'sub_title' => base64_encode('featured <br> blogs'),
            'section_number' => 4,
            'link' => false,
        ], $atts));
        $articles = get_posts(['posts_per_page' => 4, 'order' => 'DESC', 'orderby' => 'Date']);
        ob_start();
        ?>

        <div class="container pt-lg-6 pt-sm-3 pt-2--0 sectionNews">
            <div class="row sectionNews_row sectionNews_row__header align-items-center">
                <div class="col-sm-1 col-8 align-self-start js-animation--fade mb-sm-0 mb-3">
                    <span class="section__number">
                        <?php echo $section_number; ?>
                    </span>
                </div>
                <div class="col-sm-1 col-4 mb-sm-0 mb-3">
                    <p class="desc__still text-sm-left text-right mb-0 js-animation--lines" data-offset=".1">
                        <?php echo rawurldecode(base64_decode($sub_title)) ?>
                    </p>
                </div>
                <div class="col-sm-4 col-6 offset-sm-1">
                    <h2 class="mb-0 text-uppercase font-medium js-animation--chars"
                        data-offset=".2"><?php echo $title; ?></h2>
                </div>
                <div class="col-auto ml-auto align-self-start js-animation--fade" data-offset=".4">
                    <?php if ($link) createLinkPage(vc_build_link($link)['url'], '', vc_build_link($link)['target'], vc_build_link($link)['rel'], vc_build_link($link)['title']); ?>
                </div>
            </div>
            <div class="row mb-0">
                <ul class="sectionNews_list col-sm-9 col-12 container-col-9 offset-sm-3">
                    <?php
                    foreach ($articles as $article) {
                        ?>
                        <li class="postList js-postList js-animation--fade">
                            <a href="<?php echo get_the_permalink($article); ?>" class="row font-0">
                                <div class="col-sm-4 col-12 mb-sm-0 mb-1--5">
                                    <div class="postList_thumbnail image__object-fit">
                                        <?php echo get_the_post_thumbnail($article, 'full'); ?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-5 col-12 postList_info">
                                    <h4 class="postList_info_heading h3">
                                        <?php echo get_the_title($article); ?>
                                    </h4>
                                    <div class="postList_info_meta row align-items-center">
                                        <div class="col">
                                            <button type="button"
                                                    class="linkPost linkPost__none js-linkPost">
                                                    <span class="linkPage_text">
                                                        <?php _e('Read More', 'greatlab') ?>
                                                    </span>
                                                <span class="linkPage_icon">
                                                        <img class="js-linkPage_img" width="14" height="14"
                                                             src="<?php echo URL_ICONS ?>/icon-arrow-link.svg"
                                                             alt="icon-arrow-link">
                                                    </span>
                                                <span class="linkPage_line js-linkPage_line"></span>
                                            </button>
                                        </div>
                                        <div class="col-lg col-auto ml-lg-0 ml-auto">
                                            <span class="desc__body text-gray font-bold"><?php echo get_the_time('m.d.Y', $article); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <?php
                    }
                    ?>
                </ul>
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

new HomeSectionNews();