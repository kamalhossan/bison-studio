<?php
get_header();
while (have_posts()) {
    the_post();

    $meta = get_post_meta(get_the_ID(), '_cs_product_images', true);
    $terms = get_the_terms(get_the_ID(), 'product_cat');
    $next_post = get_random_post($terms);

    ?>

    <div class="productSingle">
        <div class="productSingle_header" data-scroll-section>
            <div class="productSingle_header_thumbnail js-productSingle_header_thumbnail">
                <?php
                if (!empty($meta['hero_image'])) {
                    getImageLazyLoad($meta['hero_image']);
                }
                ?>
            </div>
            <div class="container">
                <h1 class="productSingle_header_title text-center
            heading__page text-white js-animation--lines--chars mb-lg-7 mb-3"
                    data-screen-offset=".2"><?php single_post_title(); ?></h1>
                <div class="productSingle_header_meta">
                    <div class="row">
                        <div class="col-lg-6 col-sm-5 col-6 order-sm-0 order-1">
                            <div class="row">
                                <div class="col-lg-4 col-sm-8 col-12 js-animation--lines order-0 mb-sm-0 mb-3"
                                     data-screen-offset=".6">
                                    <p class="metaLabel desc__still text-gray">
                                        Client
                                    </p>
                                    <p class="metaValue desc__small text-white mb-0">
                                        <?php echo $meta['client']; ?>
                                    </p>
                                </div>
                                <div class="col-lg-4 col-12 js-animation--lines order-lg-1 order-sm-2 mt-lg-0 mt-sm-2 mb-sm-0 mb-3"
                                     data-offset=".15" data-screen-offset=".75">
                                    <p class="metaLabel desc__still text-gray">
                                        Category
                                    </p>
                                    <ul class="metaValue ul__reset">
                                        <?php foreach ($terms as $term) { ?>
                                            <li class="cat_item">
                                                <a href="<?php get_term_link($term) ?>"
                                                   class="desc__small linkNone js-linkNone text-white">
                                                    <?php echo $term->name ?>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12 js-animation--lines order-lg-2 order-sm-1"
                                     data-offset=".3" data-screen-offset=".9">
                                    <p class="metaLabel desc__still text-gray">
                                        Year
                                    </p>
                                    <span class="metaValue desc__small text-white">
                                 <?php echo $meta['year']; ?>
                                </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-sm-7 col-12 order-sm-1 order-0 mb-sm-0 mb-4">
                            <div class="mp-0 mb-lg-6 mb-sm-4 desc__medium text-white js-animation--lines text-uppercase"
                                 data-offset=".5" data-screen-offset="1.05">
                                <?php echo apply_filters('the_content', $meta['desc']) ?>
                            </div>
                            <p class="sectionInfo_link js-animation--fade sectionInfo_link__left d-sm-block d-none"
                               data-offset=".5"
                               data-screen-offset="1.15">
                                <?php createLinkPage($meta['website'], '', '_blank', '', 'View Website'); ?>
                            </p>
                        </div>

                        <div class="col-6 d-sm-none d-block order-2 mt-1">
                            <p class="sectionInfo_link js-animation--fade sectionInfo_link__left" data-offset=".5"
                               data-screen-offset="1.15">
                                <?php createLinkPage($meta['website'], '', '_blank', '', 'View Website'); ?>
                            </p>
                        </div>

                        <div class="col-auto ml-auto d-lg-block d-none order-3">
                            <a class="upSite upSite__next js-btnNextSection js-animation--fade--none"
                               href="#next-section"
                               data-screen-offset="1.2"
                               data-offset=".65"
                            >
                            <span class="upSite_icon js-upSite_icon">
                                <img
                                        width="38px"
                                        height="44px"
                                        src="<?php echo URL_ICONS ?>/icon-arrow-page.svg"
                                        class="svg upSite_arrow js-upSite_arrow"
                                        alt="icon-arrow-page">
                            </span>
                                <img src="<?php echo URL_ICONS ?>/icon-oval-upsite.svg"
                                     width="116"
                                     height="116"
                                     class="svg upSite_oval js-upSite_oval"
                                     alt="icon-oval-upsite">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="productSingle_content">
            <?php the_content(); ?>
        </div>
        <?php

        wp_reset_query();
        wp_reset_postdata();

        if ($next_post) {
            $meta_next_post = get_post_meta($next_post->ID, '_cs_product_images', true);
            ?>
            <div class="productSingle_next js-productSingle_next" data-scroll-section>
                <div class="container">
                    <div class="lineSection js-animation--lineSection"></div>
                    <div class="productSingle_next_inner text-center">
                        <div class="productSingle_next_wrapper d-inline-block">
                            <a class="bigLink js-bigLink d-inline-block mb-0" data-type="product"
                               href="<?php echo get_the_permalink($next_post) ?>">next project</a>
                            <div class="productSingle_next_thumbnails">
                                <div class="productSingle_next_thumbnail productSingle_next_thumbnail__card js-productSingle_next_thumbnail__card">
                                    <?php getImageLazyLoad(get_post_thumbnail_id($next_post)) ?>
                                </div>
                                <div class="productSingle_next_thumbnail productSingle_next_thumbnail__hero js-productSingle_next_thumbnail__hero">
                                    <?php getImageLazyLoad($meta_next_post['hero_image']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <?php
}
get_footer();
?>

