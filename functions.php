<?php
if (!session_id()) session_start();

#globla
global $meta_post, $tax_options;

#Define DIR
define('DEGAMINVER', '19.07.2021.74');
define('GGCAPTCHA_SECRET', '6LeSbfoZAAAAAAjGoIj5yHwaBCW60Dpfi8x4D_nG');
define('DIR_INIT', get_template_directory());
define('DIR_INC', DIR_INIT . DIRECTORY_SEPARATOR . 'inc/');

#Define Url

define('URL_DIST', get_template_directory_uri() . '/dist/');
define('URL_IMAGES', URL_DIST . 'public/images');
define('URL_ICONS', URL_DIST . 'public/icons');
define('URL_VIDEO', URL_DIST . 'public/videos');
define('URL_AUDIO', URL_DIST . 'public/audio');

#Load option framework
define('CS_OPTION_PREFIX', '_cs_options');
require_once DIR_INIT .'/cs-options/codestar-framework.php';

#Load cores
require_once DIR_INC . '/inc.php';

#Degamin them setup
add_action('after_setup_theme', 'degamin_after_setup_theme');
function degamin_after_setup_theme()
{

    /*For admin page*/
    if (!is_admin()) {
        remove_action('template_redirect', '_wp_admin_bar_init', 0);
        remove_action('admin_init', '_wp_admin_bar_init');
        remove_action('before_signup_header', '_wp_admin_bar_init');
        remove_action('activate_header', '_wp_admin_bar_init');
        remove_action('wp_footer', 'wp_admin_bar_render', 1000);
        remove_action('in_admin_header', 'wp_admin_bar_render', 0);
    }

    #add image type svg upload
    add_filter('upload_mimes', 'cc_mime_types');
    function cc_mime_types($mimes)
    {
        $mimes['svg'] = 'image/svg+xml';
        $mimes['svgz'] = 'image/svg+xml';

        $mimes['ts'] = 'video/MP2T';
        $mimes['m3u8'] = 'application/x-mpegURL';

        unset($mimes['exe']);
        return $mimes;
    }

    add_action('wp_ajax_svg_get_attachment_url', 'degamin_get_attachment_url_media_library');
    function degamin_get_attachment_url_media_library()
    {
        $url = '';
        $attachmentID = isset($_REQUEST['attachmentID']) ? $_REQUEST['attachmentID'] : '';
        if ($attachmentID) {
            $url = wp_get_attachment_url($attachmentID);
        }
        echo $url;
        die();
    }

    #Hide message
    add_action('admin_head', 'hide_update_notice_to_all_but_admin_users', 1);
    function hide_update_notice_to_all_but_admin_users()
    {
        if (!current_user_can('update_core')) {
            remove_action('admin_notices', 'update_nag', 3);
        }
    }

    #Hide message
    add_filter('pre_site_transient_update_core', 'remove_core_updates');
    add_filter('pre_site_transient_update_plugins', 'remove_core_updates');
    add_filter('pre_site_transient_update_themes', 'remove_core_updates');
    function remove_core_updates()
    {
        global $wp_version;
        return (object)array('last_checked' => time(), 'version_checked' => $wp_version,);
    }

    #add credit name into footer admin pager
    add_filter('admin_footer_text', function ($text) {
        $text .= '<p style="display: none">' . __(' Develop by') . ' <a href="mailto:dev.hontran@gmail.com" target="_blank">dev.hontran</a> - <a href="https://www.fb.com/dev.hontran" target="_blank">@dev.hontran</a> </p>';
        $text .= __(' Develop by') . ' <a href="https://hontran.dev" target="_blank">dev.hontran</a>';
        return $text;
    });

    /*End for admin page*/

    //-------------------------------------------------------------------------------------//

    /*Frontend*/
    #core theme
    load_theme_textdomain('greatlab', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
        'gallery',
        'status',
        'audio',
        'chat'
    ));
    add_post_type_support('page', 'excerpt');

    #add custom size for image crop
    add_image_size('twitter', 120, 120, true);
    add_image_size('placeholder', 50);

    add_filter('big_image_size_threshold', '__return_false');
//    add_filter('wp_generate_attachment_metadata', function ($data, $attachment_id) {
//        $file = get_attached_file($attachment_id);
//        $size = [];
//        $size['x1.1'] = ['w' => $data['width'] * .55, 'h' => $data['height'] * .55];
//        $resized = image_make_intermediate_size($file, $size['x1.1']['w'], $size['x1.1']['h'], array('center', 'center'));
//        $data['sizes'][$size['x1.1']['w'] . 'x' . $size['x1.1']['h']] = $resized;
//
//        $size['x1.5'] = ['w' => $data['width'] * .75, 'h' => $data['height'] * .75];
//        $resized = image_make_intermediate_size($file, $size['x1.5']['w'], $size['x1.5']['h'], array('center', 'center'));
//        $data['sizes'][$size['x1.5']['w'] . 'x' . $size['x1.5']['h']] = $resized;
//        return $data;
//    }, 10, 2);

    add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment, $size) {

        if ((!is_admin() && isset($attr['srcset'])) || (wp_doing_ajax() && isset($attr['srcset']))) {
            $attr['src'] = wp_get_attachment_image_url($attachment->ID, 'placeholder');
            $attr['data-srcset'] = $attr['srcset'];
            unset($attr['srcset'], $attr['loading']);
            $attr['class'] .= ' js-image--lazy';
            $attr['role'] = 'img';
        }

        return $attr;
    }, 10, 3);

//    add_filter('wp_get_attachment_image_src', function ($image, $attachment_id, $size, $icon) {
//        if (!is_admin() && $size === 'full') {
//            $image_meta = wp_get_attachment_metadata($attachment_id);
//            if (isset($image_meta['sizes']) && isset($image_meta['sizes']['placeholder'])) {
//                $image[1] = $image_meta['sizes']['placeholder']['width'];
//                $image[2] = $image_meta['sizes']['placeholder']['height'];
//            }
//        }
//        return $image;
//    }, 10, 4);


    #Register Menu
    register_nav_menus(array(
        'header' => __('Header', 'greatlab'),
        'footer' => __('Footer', 'greatlab'),
    ));

    #filter add tag span for menu item
    add_filter('nav_menu_item_title', function ($title) {
        return '<span class="d-block">' . $title . '</span>';
    }, 10, 1);

    #filter custom class for menu item
//    add_filter('nav_menu_css_class', function ($classes, $item) {
//
//        preg_match('/^' . str_replace('/', '\/', get_bloginfo('url')) . '\/(.*)/', trim($item->url, '/'), $output_array);
//        $classes = array_merge($classes, ['menu-slug-item-' . (isset($output_array[1]) ? $output_array[1] : 'home')]);
//        return $classes;
//    }, 10, 2);

    #Extends
    add_action('admin_footer', 'degamin_wp_color_picker_default');
    function degamin_wp_color_picker_default()
    {
        ?>
        <script>
            jQuery(document).ready(function ($) {
                $.wp.wpColorPicker.prototype.options = {
                    palettes: ['#1B1C22', '#2B65E3', '#AAC1F4', '#73757D', '#D6D9E4', '#FAFAFA', '#FFFFFF']
                };
            });
        </script>
        <?php
    }

    /*End frontend*/

    add_filter('number_format_i18n', function ($formatted, $number, $decimals) {
        return str_replace(',', '.', $formatted);
    }, 10, 3);
}

#Degamin theme style
add_action('wp_enqueue_scripts', 'degamin_scripts');
function degamin_scripts()
{

    #Style
    wp_enqueue_style('frontend-min', URL_DIST . 'frontend.min.css', [], DEGAMINVER, 'all');

    #Js
//    wp_enqueue_script('fetch-video.worker.bundle.worker', URL_DIST . 'fetch-video.worker.bundle.worker.js', [], DEGAMINVER, true);
    wp_enqueue_script('vendors-frontend-bundle', URL_DIST . 'vendors~frontend.bundle.js', [], DEGAMINVER, true);
    wp_enqueue_script('frontend-bundle', URL_DIST . 'frontend.bundle.js', [], DEGAMINVER, true);

    wp_localize_script('frontend-bundle', 'wpData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'iconUrl' => URL_ICONS,
        'videoURL' => URL_VIDEO,
        'homeUrl' => get_bloginfo('url'),
        'urlSite' => get_template_directory_uri(),
        'media' => URL_DIST . 'public/'
    ]);

    if (!is_admin()) {
        wp_dequeue_style('wp-block-library');
        wp_deregister_script('jquery');
    }

    function add_defer_attribute($tag, $handle)
    {
        // add script handles to the array below
        $scripts_to_defer = array('disqus_count', 'vendors-frontend-bundle', 'frontend-bundle');

        foreach ($scripts_to_defer as $defer_script) {
            if ($defer_script === $handle) {
                return str_replace(' src', ' async defer src', $tag);
            }
        }
        return $tag;
    }

    add_filter('script_loader_tag', 'add_defer_attribute', 10, 2);
}


function my_deregister_scripts()
{
    wp_dequeue_script('wp-embed');
}

add_action('wp_footer', 'my_deregister_scripts');

add_action('template_redirect', function () {

    $page_access = ['admin', 'login', 'logout', 'wp-admin', 'wp-login'];
    global $wp_query;

    if (is_tax() && get_queried_object()->taxonomy == 'product_cat') {
        $meta = get_term_meta(get_queried_object()->term_id, '_product_cat_meta', true);
        wp_redirect(get_bloginfo('url') . $meta['link_page']);
        exit();
    }

    if (is_404() && !in_array(strtolower((isset($wp_query->query['pagename']) ? $wp_query->query['pagename'] : (isset($wp_query->query['name']) ? $wp_query->query['name'] : ''))), $page_access)) {
        wp_redirect(get_bloginfo('url'));
        exit();
    }

});

add_action('init', function () {
    $args = array(
        'name' => __('Language', 'greatlab'),
        'id' => 'language',
        'description' => '',
        'class' => 'box-language',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '',
        'after_title' => '');

    register_sidebars('1', $args);


    $args = array(
        'name' => __('Footer widget', 'greatlab'),
        'id' => 'footer_widget',
        'description' => '',
        'class' => 'footer-col-widget',
        'before_widget' => '<div id="%1$s" class="widget widget--footer %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h5 class="footer--menu-title text-uppercase">',
        'after_title' => '<h5>');

    register_sidebars('4', $args);


    add_filter('the_content', function ($content) {
        global $post;
        if ($post->post_type == 'post') {
            preg_match_all('/<img.*?src="(.*?)"[^\>]+>/m', $content, $output_array);

            if (is_array($output_array) && is_array($output_array[0])) {

                foreach ($output_array[0] as $image) {

                    preg_match('/wp-image-([0-9]+)/', $image, $rex_image_id);

                    if (isset($rex_image_id[1])) {

                        $src_placeholder = wp_get_attachment_image_url($rex_image_id[1], 'placeholder');
                        preg_match('/class="(.*?)"/', $image, $class_image);

                        $image_new = str_replace('src="', 'data-original="', $image);
                        $image_new = str_replace('img', 'img src="' . $src_placeholder . '" ', $image_new);

                        if (strpos($image, 'srcset') !== -1) {
                            $image_new = str_replace('class="', 'rel="has-lazy-load" class="data__original-lazy js-image--lazy has--srcset ', $image_new);
                            $image_new = str_replace('srcset', 'data-srcset', $image_new);

                        } else {
                            $image_new = str_replace('class="', 'rel="has-lazy-load" class="data__original-lazy ', $image_new);
                        }

                        $image_new = str_replace('loading="', '__loading__="origin', $image_new);
                        $image_new = str_replace(['aligncenter', 'alignleft', 'alignright'], '', $image_new);
                        $content = str_replace($image, '<div class="wrap__original-lazy' . (isset($class_image[1]) ? ' ' . $class_image[1] : '') . '"><div class="wrap--image font-0 image__object-fit mb-0">' . $image_new . '</div></div>', $content);
                    }
                }
            }
        }
        return $content;
    });

});

#Customer description length
function shortDescription($string, $length, $char = '...', $post_id = false)
{
    if ($post_id && !empty($post_id)) {

        $post = get_post($post_id);
        if (!empty(__($post->post_excerpt)))
            $string = strip_tags(__($post->post_excerpt));
        else {
            $string = strip_tags(__($post->post_content));
        }
    }
    if (strlen($string) > $length) {
        $substring = substr($string, 0, $length);
        $ex_string = explode(' ', $substring);
        unset($ex_string[count($ex_string) - 1]);
        $string = implode(' ', $ex_string);
        return !empty($string) ? __($string) . $char : '';
    }
    return $string;
}

function alt($string)
{
    return sanitize_title($string);
}

function page_nav()
{
    if (is_singular())
        return;
    global $wp_query;
    /** Stop execution if there's only 1 page */
    if ($wp_query->max_num_pages <= 1) {
        echo '<div class="mb-4"></div>';
        return;
    }
    $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;
    $max = intval($wp_query->max_num_pages);
    /**    Add current page to the array */
    if ($paged >= 1)
        $links[] = $paged;
    /**    Add the pages around the current page to the array */
    if ($paged >= 3) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }
    if (($paged + 2) <= $max) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }
    echo '<div class="navigation"><ul class="reset__ul row no-gutters justify-content-sm-start justify-content-center">' . "\n";
    /**    Link to first page, plus ellipses if necessary */
    if (!in_array(1, $links)) {
        $class = 1 == $paged ? 'active' : '';
        printf('<li class="navigation__item navigation__item-min col-auto %s"><a href="%s">%s</a></li>' . "\n", $class, esc_url(get_pagenum_link(1)), '1');

        if (!in_array(2, $links))
            printf('<li class="navigation__item navigation__item-more col-auto"><span>...</span></li>' . "\n");
    }
    /**    Link to current page, plus 2 pages in either direction if necessary */
    sort($links);
    foreach ((array)$links as $link) {
        $class = $paged == $link ? 'navigation__item-active' : '';
        if ($paged == $link) {
            printf('<li class="%s navigation__item col-auto"><span>%s</span></li>' . "\n", $class, $link);
        } else {
            printf('<li class="%s navigation__item col-auto"><a href="%s">%s</a></li>' . "\n", $class, esc_url(get_pagenum_link($link)), $link);
        }

    }
    /**    Link to last page, plus ellipses if necessary */
    if (!in_array($max, $links)) {
        if (!in_array($max - 1, $links)) {
            printf('<li class="navigation__item navigation__item-more col-auto"><span>...</span></li>' . "\n");
        }
        $class = $paged == $max ? 'active' : '';
        printf('<li class="navigation__item navigation__item-max col-auto %s"><a href="%s">%s</a></li>' . "\n", $class, esc_url(get_pagenum_link($max)), $max);
    }

    echo '</ul></div>' . "\n";
}


function get_random_post($terms)
{

    if (!isset($_SESSION['post_related'])) {
        $_SESSION['post_related'] = [get_the_ID()];
    } else {
        $_SESSION['post_related'][] = get_the_ID();
    }

    $term_id = [];
    foreach ($terms as $term) {
        $term_id[] = $term->term_id;
    }

    $_SESSION['post_related'] = array_unique($_SESSION['post_related']);
    if (count($_SESSION['post_related']) >= wp_count_posts('product')->publish)
        $_SESSION['post_related'] = [get_the_ID()];

    $postNext = get_posts([
        'numberposts' => 1,
        'post_type' => 'product',
        'exclude' => array_unique($_SESSION['post_related']),
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'id',
                'terms' => $term_id
            )
        )
    ]);

    if (!empty($postNext)) {
        return $postNext[0];
    } else {

        $postNext = get_posts([
            'numberposts' => 1,
            'post_type' => 'product',
            'exclude' => array_unique($_SESSION['post_related']),
            'orderby' => 'rand'
        ]);

        if (!empty($postNext)) {
            return $postNext[0];
        }

        return false;
    }
}

function get_random_post_pf()
{
    if (!isset($_SESSION['post_related'])) {
        $_SESSION['post_related'] = [];
    }

    $_SESSION['post_related'] = array_unique($_SESSION['post_related']);
    if (count($_SESSION['post_related']) >= wp_count_posts('product')->publish)
        $_SESSION['post_related'] = [get_the_ID()];

    $postNext = get_posts(['numberposts' => 1,
        'post_type' => 'product',
        'exclude' => array_unique($_SESSION['post_related'])]);
    return $postNext;
}

add_action('wp_footer', 'bison_spacebar_fix_footer');
function bison_spacebar_fix_footer() {
    echo "<script>
        // Target the form using its classes
        const wpcf7Form = document.querySelector('.wpcf7-form.init');

        // Make sure the form exists on the page before adding the listener
        if (wpcf7Form) {
        wpcf7Form.addEventListener('keydown', function(e) {
            // Check if the pressed key is the Spacebar
            if (e.key === ' ' || e.keyCode === 32) {
            const target = e.target;
            
            // Check if the user is inside an input or textarea
            if (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA') {
                // Stop the spacebar event from bubbling up to the window and scrolling
                e.stopPropagation(); 
            }
            }
        });
    }
    </script>";
}

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script('wp-i18n');
}, 1);
