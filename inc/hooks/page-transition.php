<?php
/**
 * Created by PhpStorm.
 * User: Master
 * Date: 04/06/2019
 * Time: 20:30
 */

add_action('wp_footer', function () {
    ?>
    <svg class="js-shapeOverlays shapeOverlays" viewBox="0 0 100 100" preserveAspectRatio="none">
        <path class="shapeOverlays_path"></path>
        <path class="shapeOverlays_path"></path>
        <path class="shapeOverlays_path"></path>
    </svg>
    <?php
});