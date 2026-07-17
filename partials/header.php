<header class="header js-header">
    <div class="container header_container">
        <div class="row d-flex align-items-center">
            <div class="col-1 text-left">
                <a class="header_logo js-header_logo" href="<?php bloginfo('url'); ?>">
                    <img src="<?php echo URL_ICONS ?>/bison-logo.svg" width="52.7" height="33" alt="logo">
                </a>
            </div>
            <div class="col-lg-4 col-12 d-lg-block d-none offset-lg-3">
                <?php
                wp_nav_menu(array(
                    'menu' => 'div',
                    'container' => 'nav',
                    'container_class' => 'header_menu js-header_menu',
                    'container_id' => 'header_menu',
                    'menu_class' => 'ul__reset header_menu_primary',
                    'menu_id' => 'header_menu_primary',
                    'echo' => true,
                    'walker' => '',
                    'theme_location' => 'header'
                ));
                ?>
            </div>
            <div class="col-auto ml-lg-auto header_timer">
                <span class="header_timer_text js-header_timer_text">
                    Malta / <span class="js-timeZone"></span>
                </span>
            </div>
            <div class="col-auto d-lg-none d-block ml-auto">
                <button class="menuBtn js-menuBtn">
                    <span class="menuBtn_line js-menuBtn_line"></span>
                    <span class="menuBtn_line js-menuBtn_line"></span>
                </button>
            </div>
        </div>
    </div>
</header>