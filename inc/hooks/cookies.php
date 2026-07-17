<?php

add_action('wp_head', function () {

    if (isset($_COOKIE["is_cookie_preferences"]) && $_COOKIE["is_cookie_preferences"] == true) {
        echo cs_get_option('cookie_marketing');
    }
    if (isset($_COOKIE["is_cookie_statistic"]) && $_COOKIE["is_cookie_statistic"] == true) {
        echo cs_get_option('cookie_statistic');
    }
    if (isset($_COOKIE["is_cookie_marketing"]) && $_COOKIE["is_cookie_marketing"] == true) {
        echo cs_get_option('cookie_marketing');
    }

});
