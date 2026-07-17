<?php
add_shortcode('section-lasted-product', function () {
    $book_component = cs_get_option('book');
    ?>
    <section class="section-lasted-product section-lasted-product--homepage bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-sm-5 col-lg-4 offset-xl-1 section-lasted-product__col-text">
                    <h4 class="section-lasted-product__title"><?php echo $book_component['sub_title'] ?></h4>
                    <p class="section-lasted-product__discount"><?php echo $book_component['title'] ?></p>
                    <div class="section-lasted-product__desc">
                        <?php echo apply_filters('the_content', $book_component['content']) ?>
                    </div>
                    <div class="d-flex">
                        <a href="<?php echo $book_component['link_book'] ?>"
                           class="section-lasted-product__btn btn btn--black"><?php _e('Se mere her', 'greatlab') ?></a>
                        <a href="<?php echo $book_component['link_price'] ?>"
                           class="section-lasted-product__btn btn btn--underline"><?php _e('Se priser her', 'greatlab') ?></a>
                    </div>
                </div>
                <div class="col-md-7 col-lg-8 col-xl-7 section-lasted-product__col-image">
                    <?php getImageLazyLoad($book_component['thumbnail'], 'section-lasted-product__image', '', 0, ''); ?>
                </div>
            </div>
        </div>
    </section>
    <?php
});