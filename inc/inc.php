<?php

/**
 * Created by PhpStorm.
 * User: master-hontran
 * Date: 2019-06-24
 * Time: 15:02
 */

require_once 'components-helper.php';
require_once 'wp-bakery-conf.php';

require_once 'cs-meta-box.php';
require_once 'cs-options-theme.php';

#Hooks
#require_once 'hooks/language.php';
require_once 'hooks/wp-head.php';
require_once 'hooks/page-loading.php';
require_once 'hooks/noise-bg.php';
//require_once 'hooks/grid-debug.php';
require_once 'hooks/cursor.php';
require_once 'hooks/page-transition.php';
require_once 'hooks/project-transition.php';
require_once 'hooks/mobile-menu.php';
require_once 'hooks/gg-a.php';
//require_once 'hooks/menu.php';
//require_once 'hooks/book-popup.php';
//require_once 'hooks/cookie-popup.php';
#require_once 'hooks/cookies.php';

#Modules
require_once 'modules/index.php';

#Visuals
require_once 'visuals/components.php';
require_once 'visuals/spacing.php';
require_once 'visuals/line-section.php';
require_once 'visuals/dot-section.php';
require_once 'visuals/btn-nextSection.php';
require_once 'visuals/supper-heading.php';
require_once 'visuals/page-heading.php';
require_once 'visuals/video-player.php';
require_once 'visuals/home-section-info.php';
require_once 'visuals/home-section-projects.php';
require_once 'visuals/home-section-customers.php';
require_once 'visuals/home-section-news.php';
require_once 'visuals/services-section-category.php';
require_once 'visuals/contact-section-info.php';
require_once 'visuals/big-link.php';
require_once 'visuals/service-number.php';
require_once 'visuals/service-block-content.php';
require_once 'visuals/service-feature-projects.php';
require_once 'visuals/about-our.php';
require_once 'visuals/about-teams.php';
require_once 'visuals/about-recognitions.php';
require_once 'visuals/about-terms.php';
require_once 'visuals/project-testimonial.php';
require_once 'visuals/project-gallery.php';
require_once 'visuals/blog-project-link.php';

#Ajax
require_once 'ajaxs/ajax.php';

#ShortCode
#require_once 'shortcodes/home-search-form.php';

