<?php
add_action('wp_ajax_get_articles', 'get_articles');
add_action('wp_ajax_nopriv_get_articles', 'get_articles');

function get_articles()
{

    if (!isset($_GET['action']) && $_GET['action'] != 'get_articles' || !isset($_GET['cat'])) wp_die();

    $paged = isset($_GET['paged']) ? $_GET['paged'] : 2;
    $articals = get_posts(
        [
            'category' => $_GET['cat'],
            'post_type' => 'post',
            'paged' => $paged,
            'posts_per_page' => get_option('posts_per_page')
        ]);
    ob_start();
    $offset = 1.6;
    foreach ($articals as $article) {
        ?>
        <li class="postList js-postList js-animation--fade" data-screen-offset="<?php echo $offset; ?>">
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
        $offset += .2;
    }

    $content = ob_get_contents();
    ob_end_clean();

    echo json_encode($content);
    exit();
}
