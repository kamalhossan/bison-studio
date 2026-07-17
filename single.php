<?php
get_header(); ?>
<div id="content-page" class="singleArticle pt-lg-7 pt-sm-2 js-animation--fade" data-screen-offset=".8">
    <div class="container pt-lg-1">
        <?php while (have_posts()) {
        the_post();
        $post_meta = get_post_meta(get_the_ID(), '_cs_post_option', true);
        ?>
        <div class="singleArticle_header">
            <div class="row">
                <div class="singleArticle_header_backBlog col-sm-3 col-12 mb-sm-0 mb-4">
                    <a class="linkPage js-btnBack linkPage__back"
                       href="<?php echo get_category_link(get_category_by_slug('blogs')) ?>">
                        <span class="linkPage_icon">
                            <img
                                    class="js-linkPage_icon_img"
                                    width="16"
                                    height="16"
                                    src="<?php echo URL_ICONS ?>/icon-arrow-back.svg" alt="icon-arrow-back">
                        </span>
                        <span class="linkPage_text">
                            Back to blogs
                        </span>
                    </a>
                </div>
                <div class="singleArticle_header_heading col-lg-7 offset-lg-0 col-sm-8 offset-sm-1 col-12 container-col-lg-7">
                    <h1 class="heading__large mb-lg-5 mb-4">
                        <?php echo single_post_title() ?>
                    </h1>
                    <div class="row align-items-center">
                        <div class="col-lg-1 mr-lg-0 mr-sm-1 col-sm-3 col-6 singleArticle_header_heading_date text-gray desc__body font-bold"><?php the_date('d.m.Y'); ?></div>
                        <div class="col-sm col-6 singleArticle_header_heading_category">
                            <?php the_category(', '); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <span class="d-block spacing spacing__lg mb-lg-0 mb-sm-1--5"></span>
        <div <?php post_class('post__single'); ?>>
            <div class="singleArticle_thumbnail">
                <?php if ($post_meta && $post_meta['image_poster']) {
                    getImageLazyLoad($post_meta['image_poster']);
                } ?>
            </div>
            <span class="d-sm-block d-none spacing spacing__lg"></span>
            <div class="singleArticle_content js-singleArticle_content row">
                <div class="singleArticle_content_sharing col-lg-2 col-sm-3 col-12">
                    <div class="singleArticle_content_sharing_sticky js-singleArticle_content_sharing">
                        <h5 class="text-gray text-uppercase d-lg-block d-sm-none d-block"><?php _e('share:', 'greatlab') ?></h5>
                        <?php

                        $link_sharing = urlencode(get_the_permalink(get_the_ID()));
                        $title = urlencode(get_the_title(get_the_ID()));

                        ?>
                        <div class="socials">
                            <div class="social__item">
                                <a target="_blank" rel="nofollow"
                                   href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $link_sharing; ?>&p[title]=<?php echo $title; ?>">
                                    <img width="20px"
                                         height="20px"
                                         class="svg" src="<?php echo URL_ICONS ?>/icon-logo-fb.svg"
                                         alt="icon-logo-fb">
                                </a>
                            </div>
                            <div class="social__item">
                                <a class="twitter-share-button" target="_blank" rel="nofollow"
                                   href="https://twitter.com/share?text=<?php echo $title; ?>&url=<?php echo $link_sharing; ?>">
                                    <img width="20px"
                                         height="20px"
                                         class="svg" src="<?php echo URL_ICONS ?>/icon-logo-tw.svg" alt="icon-logo-tw">
                                </a>
                            </div>
                            <div class="social__item">
                                <a href="mailto:?subject=<?php _e('I wanted you to see this site', 'greatlab') ?>&body=<?php _e('Check out this site', 'greatlab') ?> <?php $link_sharing ?>">
                                    <img width="20px"
                                         height="20px"
                                         class="svg" src="<?php echo URL_ICONS ?>/icon-logo-mail.svg"
                                         alt="icon-logo-mail">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-8 col-12 offset-sm-1">
                    <div class="desc__large mp-0 mb-lg-6 mb-5">
                        <p class="text-white">
                            <?php echo get_the_excerpt(); ?>
                        </p>
                    </div>
                    <div class="container-col-8">
                        <div class="row">
                            <div class="col-lg-6 col-sm-7 col-12 singleArticle_content_main">
                                <?php the_content(); ?>
                                <?php echo do_shortcode('[contact-form-7 id="4ba5f91" title="Contact form blog"]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            } ?>
        </div>
    </div>
</div>
<span class="d-block spacing spacing__xxl"></span>
<?php get_footer(); ?>