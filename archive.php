<?php
get_header();
$category = get_category(get_query_var('cat'));
$cat_id = $category->cat_ID;
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
?>
<div class="categoryArticle">
    <div class="container categoryArticle_header" data-scroll-section>
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="heading__page mb-lg-3 mb-2--0 categoryArticle_header_heading js-animation--lines--chars text-center text-red"
                    data-screen-offset=".2">
                    <?php _e('our stories', 'greatlab') ?>
                </h1>
            </div>
        </div>
        <div class="row align-items-end">
            <div class="col-sm-2 col-10 order-sm-0 order-1">
                <div class="col__inner">
                    <div class="wpb_text_column wpb_content_element desc__still text-left mp-0 js-animation--lines"
                         data-screen-offset=".9" data-offset=".3">
                        Bison®
                        <br>
                        /<?php echo single_cat_title() ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-8 col-12 mb-sm-0 mb-4 offset-lg-1 order-sm-1 order-0">
                <div class="col__inner">
                    <div class="wpb_text_column wpb_content_element desc__medium text-uppercase mp-0 js-animation--lines text-center pl-xl-5 pr-xl-5"
                         data-screen-offset=".75" data-offset=".15">
                        <p>
                            Once you’ve got the right digital experience and strategy, it’s time to hunt down the right
                            people
                            to your site. That’s where Digital Marketing comes in.
                        </p>
                    </div>
                </div>
            </div>
            <div class="ml-auto col-auto order-2">
                <div class="col__inner">
                    <div class="section__dot js-animation--fade--none"
                         data-screen-offset=".6"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="container" data-scroll-section>
        <span class="d-block spacing spacing__xxl"></span>
        <div class="lineSection js-animation--lineSection" data-screen-offset=".9"></div>
        <div class="row categoryArticle_posts mb-0">
            <ul class="categoryArticle_list js-categoryArticle_list mb-0 col-sm-9 col-12 container-col-9 offset-sm-3">
                <?php
                $offset = 1.2;
                while (have_posts()) {
                    the_post();
                    ?>
                    <li class="postList js-postList js-animation--fade" data-screen-offset="<?php echo $offset; ?>">
                        <a href="<?php the_permalink(); ?>" class="row font-0">
                            <div class="col-sm-4 col-12 mb-sm-0 mb-1--5">
                                <div class="postList_thumbnail image__object-fit">
                                    <?php the_post_thumbnail('full'); ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-5 col-12 postList_info">
                                <h4 class="postList_info_heading h3">
                                    <?php echo the_title(); ?>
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
                                        <span class="desc__body text-gray font-bold"><?php the_time('d.m.Y'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </li>
                    <?php
                    $offset += .2;
                }
                ?>
            </ul>
        </div>

        <div class="d-block article_loader js-article__loader" data-paged="<?php
        echo $paged;
        ?>"
             data-category="<?php echo $cat_id; ?>"></div>
    </div>
</div>
<?php get_footer(); ?>