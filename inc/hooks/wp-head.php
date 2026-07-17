<?php
add_action('wp_head', function () {
    ?>
    <style>
        body:not(.site__template-mobile) .is-animation {
            opacity: 0;
        }
    </style>
    <?php
});