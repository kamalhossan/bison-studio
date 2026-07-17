<?php
/**
 * Created by PhpStorm.
 * User: master-hontran
 * Date: 2019-06-24
 * Time: 15:35
 */

add_action('wp_footer', function () {
    ?>
    <div class="grid-debug js-grid-debug">
        <div class="vc_row-fluid">
            <div class="row">
                <div class="col">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-1 col">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-sm-1 col">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-sm-1 col">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-sm-1 col">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-sm-1 col">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-sm-1 col">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-1 d-sm-block d-none">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-1 d-sm-block d-none">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-1 d-sm-block d-none">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-1 d-sm-block d-none">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-1 d-sm-block d-none">
                                <div class="grid-col"></div>
                            </div>
                            <div class="col-1 d-sm-block d-none">
                                <div class="grid-col"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
});