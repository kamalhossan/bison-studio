<?php
/**
 * Created by PhpStorm.
 * User: Master
 * Date: 04/06/2019
 * Time: 20:30
 */

add_action('after_body', function () {

    if (is_category() || (is_single() && get_post_type() == 'post')) {
        echo '<div class="pageLoading js-pageLoading"></div>';
    } else {
        ?>
        <div class="pageLoading js-pageLoading">
            <div class="container pageLoading_wrap js-pageLoading_wrap">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-sm-10 col-12">
                        <ul class="pageLoading_images js-pageLoading_images">
                            <?php $image_list = cs_get_option('image_list');
                            foreach ($image_list as $key => $item) {

                                if ($key % 2 == 0) { ?>
                                    <li class="pageLoading_item pageLoading_item__h">
                                        <div class="js-pageLoading_item w-100 h-100">
                                            <img width="433" height="622"
                                                 src="<?php echo $item['image_loading']['url'] ?>"
                                                 alt="image_loading">
                                        </div>
                                    </li>
                                    <?php
                                } else { ?>
                                    <li class="pageLoading_item pageLoading_item__w">
                                        <div class="js-pageLoading_item w-100 h-100">
                                            <img width="886" height="416"
                                                 src="<?php echo $item['image_loading']['url'] ?>"
                                                 alt="image_loading">
                                        </div>
                                    </li>
                                <?php }
                            }
                            ?>
                        </ul>
                        <div class="pageLoading_number js-pageLoading_number heading__large">
                            <div class="pageLoading_number_text js-pageLoading_number_text">
                                <span>000</span>
                            </div>
                            <div class="pageLoading_processing">
                                <span class="pageLoading_processing_bar js-pageLoading_bar"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
});