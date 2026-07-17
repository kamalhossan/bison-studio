<?php
/**
 * Created by PhpStorm.
 * User: Master
 * Date: 04/06/2019
 * Time: 20:30
 */

add_action('after_body', function () {
    ?>
    <div class="pageLoading js-pageLoading">
        <div class="container pageLoading_wrap js-pageLoading_wrap">
            <div class="row justify-content-center">
                <div class="col-6">
                    <ul class="pageLoading_images js-pageLoading_images">
                        <li class="pageLoading_item pageLoading_item__w">
                            <div class="js-pageLoading_item w-100 h-100">
                                <img src="https://images.unsplash.com/photo-1626161800195-9426002066e3?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1629&q=80"
                                     alt="">
                            </div>
                        </li>
                        <li class="pageLoading_item js-pageLoading_anchor pageLoading_item__h">
                            <div class="js-pageLoading_item w-100 h-100">
                                <img src="https://images.unsplash.com/photo-1606787364406-a3cdf06c6d0c?ixid=MnwxMjA3fDF8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=934&q=80"
                                     alt="">
                            </div>
                        </li>
                        <li class="pageLoading_item pageLoading_item__w">
                            <div class="js-pageLoading_item w-100 h-100">
                                <img src="https://images.unsplash.com/photo-1626157352909-6d4936b55e21?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1655&q=80"
                                     alt="">
                            </div>
                        </li>
                        <li class="pageLoading_item pageLoading_item__h">
                            <div class="js-pageLoading_item w-100 h-100">
                                <img src="https://images.unsplash.com/photo-1626110686532-e542846883c5?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=934&q=80"
                                     alt="">
                            </div>
                        </li>
                        <li class="pageLoading_item pageLoading_item__w">
                            <div class="js-pageLoading_item w-100 h-100">
                                <img src="https://images.unsplash.com/photo-1593642532454-e138e28a63f4?ixid=MnwxMjA3fDF8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1650&q=80"
                                     alt="">
                            </div>
                        </li>
                        <li class="pageLoading_item pageLoading_item__h">
                            <div class="js-pageLoading_item w-100 h-100">
                                <img src="https://images.unsplash.com/photo-1534353436294-0dbd4bdac845?ixid=MnwxMjA3fDF8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=934&q=80"
                                     alt="">
                            </div>
                        </li>
                    </ul>
                    <div class="pageLoading_number js-pageLoading_number heading__large">
                        <ul>
                            <li class="js-pageLoading_number_t">
                                <span>0</span>
                                <span>1</span>
                            </li>
                            <li class="js-pageLoading_number_c">
                                <span>0</span>
                                <span>1</span>
                                <span>2</span>
                                <span>3</span>
                                <span>4</span>
                                <span>5</span>
                                <span>6</span>
                                <span>7</span>
                                <span>8</span>
                                <span>9</span>
                            </li>
                            <li class="js-pageLoading_number_v">
                                <span>0</span>
                                <span>1</span>
                                <span>2</span>
                                <span>3</span>
                                <span>4</span>
                                <span>5</span>
                                <span>6</span>
                                <span>7</span>
                                <span>8</span>
                                <span>9</span>
                            </li>
                        </ul>
                        <div class="pageLoading_processing">
                            <span class="pageLoading_processing_bar js-pageLoading_bar"></span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
});