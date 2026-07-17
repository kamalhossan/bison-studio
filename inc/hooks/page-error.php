<?php
/**
 * Created by PhpStorm.
 * User: Master
 * Date: 04/06/2019
 * Time: 20:30
 */

add_action('after_body', function () {
    ?>
    <div class="pageError  js-pageError">
        <div class="pageError__inner">
            <div class="pageError__content">
                <h2 class="font-weight-normal pageError__content__title mb-1">
                    Something this wrong!
                </h2>
                <p class="pageError__content__desc">
                    Please try again later, thank you.
                </p>
            </div>
        </div>
    </div>
    <?php
});