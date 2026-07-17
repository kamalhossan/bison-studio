<?php

class ProjectGallery
{
    function __construct()
    {

        add_action('init', [$this, 'integrateWithVC']);
        add_shortcode('project_gallery', [&$this, 'project_gallery']);
    }


    public function integrateWithVC()
    {

        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));

            return;
        }

        vc_map(array(
            "name" => __("Project Single - ProjectGallery", 'greatlab'),
            "base" => "project_gallery",
            "class" => "",
            "controls" => "full",
            "icon" => 'ht_show_categories',
            "category" => 'Bison Studio',
            "params" => array(

                array(
                    "type" => "attach_images",
                    "admin_label" => true,
                    "heading" => __("Project Gallery", 'greatlab'),
                    "param_name" => "gallery"
                ),
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function project_gallery($atts, $content = null)
    {
        extract(shortcode_atts([
            'gallery' => false,
        ], $atts));
        ob_start();
        if (!$gallery) return '';
        ?>
        <div class="js-galleryContainer galleryContent_drag js-handler-cursor--drag">
            <div class="container">
                <div class="js-galleryContainer_container galleryContainer_container">
                    <ul class="galleryContainer_list js-galleryContainer_list row flex-nowrap ul__reset">
                        <?php
                        foreach (explode(',', $gallery) as $item) {
                            ?>
                            <li class="col-lg-4 col-sm-5 col-10 js-gallery_item">
                                <?php echo getImageLazyLoad($item); ?>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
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

new ProjectGallery();