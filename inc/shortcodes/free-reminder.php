<?php
add_shortcode('free-reminder', function () {
    $cs_free_reminder = cs_get_option('create_reminder');
    ?>
    <section class="free-reminder">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-sm-6 col-md-4 offset-md-1">
                    <?php getImageLazyLoad($cs_free_reminder['thumbnail'], 'free-reminder__image', '', 0, ''); ?>
                </div>
                <div class="col-12 col-sm-6 col-md-5 offset-md-1">
                    <p class="d-block text-uppercase free-reminder__subtitle"><?php echo $cs_free_reminder['sub_title']; ?></p>
                    <h5 class="d-block text-uppercase heading heading--supper mb-2--8"><?php echo $cs_free_reminder['title']; ?></h5>
                    <div class="d-block free-reminder__desc mb-2--8">
                        <?php echo apply_filters('the_content', $cs_free_reminder['create_reminder_content']); ?>
                    </div>
                    <a class="free-reminder__btn btn btn--black d-inline-block"
                       href="<?php echo $cs_free_reminder['link_reminder'] ?>">
                        <?php _e('Opret påmindelse', 'greatlab'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php
});