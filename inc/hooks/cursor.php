<?php
/**
 * Created by PhpStorm.
 * User: Master
 * Date: 04/06/2019
 * Time: 20:30
 */

add_action('wp_footer', function () {
    ?>
    <div class="cursor js-cursor">
        <div class="cursor_bg js-cursor_bg"></div>
        <div class="cursor_drag js-cursor_drag">
            <div class="cursor_inner">
                <span class="cursor_text mb-0">
                   <span class="js-cursor_text">
                        DRAG
                   </span>
                </span>
            </div>
        </div>
        <div class="cursor_link js-cursor_link">
            <div class="cursor_inner">
                <span class="cursor_text">
                   <span class="js-cursor_text">
                       VIEW
                   </span>
                </span>
                <span class="cursor_link_icon">
                    <img class="js-cursor_link_icon" src="<?php echo URL_ICONS ?>/icon-arrow-link.svg"
                         alt="icon-arrow-link">
                </span>
            </div>
        </div>
        <div class="cursor_expand js-cursor_expand">
            <div class="cursor_inner">
                <span class="cursor_expand_icon">
                    <img class="js-cursor_expand_icon__open cursor_expand_icon__open"
                         src="<?php echo URL_ICONS ?>/icon-screen-enlarge.svg"
                         alt="icon-screen-enlarge">
                    <img class="js-cursor_expand_icon__close cursor_expand_icon__close"
                         src="<?php echo URL_ICONS ?>/icon-expand-close.svg"
                         alt="icon-expand-close">
                </span>
            </div>
        </div>
    </div>
    <?php
});