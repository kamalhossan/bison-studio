<?php
/**
 * Created by PhpStorm.
 * User: Master
 * Date: 03/16/2019
 * Time: 13:30
 */

require_once 'articles.php';

add_action('wp_ajax_get_projects', 'get_projects');
add_action('wp_ajax_nopriv_get_projects', 'get_projects');

function get_projects()
{
    if (!isset($_GET['action']) && $_GET['action'] != 'get_projects') wp_die();

    $page = isset($_GET['paged']) ? $_GET['paged'] : 1;
    $projects = get_posts(['post_type' => 'product', 'paged' => $page, 'posts_per_page' => 7]);
    $data = [];
    $index = (($page - 1) * 7);
    foreach ($projects as $key => $project) {
        ob_start();
        $offset = '';
        if ($key == 4 || $key == 1) {
            $offset = 'data-offset=".15"';
        }
        $terms = get_the_terms($project, 'product_cat');
        ?>
        <li class="projectFat js-projectFat projectFat__<?php echo $index ?> js-animation--fade <?php echo $key == 4 ? 'js-trigger-loadmore' : '' ?>" <?php echo $offset ?>>
            <a href="<?php echo get_the_permalink($project->ID) ?>" class="d-block font-0">
                <?php getImageLazyLoad(get_post_thumbnail_id($project->ID), 'projectFat_thumbnail'); ?>
                <div class="projectFat_info js-projectFat_info">
                    <h2 class="js-projectFat_info_heading projectFat_info_heading text-white">
                        <?php echo get_the_title($project->ID); ?>
                    </h2>
                    <p class="projectFat_info_desc desc__root js-projectFat_info_desc text-uppercase text-white">
                        <?php foreach ($terms as $key => $term) {
                            if ($key == 0) {
                                echo $term->name;
                            } else {
                                echo ', ' . $term->name;
                            }
                        } ?>
                    </p>
                </div>
            </a>
        </li>
        <?php
        $content = ob_get_contents();
        ob_end_clean();
        $index++;
        $data[] = $content;
    }

    echo json_encode($data);
    wp_die();
}
