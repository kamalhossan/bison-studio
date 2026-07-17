<?php
#require 'multiple-post-thumbnails/multi-post-thumbnails.php';
require_once 'lib/Controller.php';
#require_once 'newsletter/boot.php';
require_once 'projects/boot.php';
//require_once 'medium/boot.php';


class Modules extends DegaminController
{
    public function __construct()
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_styles']);
    }

    public function enqueue_admin_styles()
    {

        wp_enqueue_style('ht-admin-module-backend-css', $this->loadStyles('backend.min.css'), array(), '1.0.0', 'all');

        wp_enqueue_script('ht-admin-module-backend-js', $this->loadStyles('backend.bundle.js'), ['jquery']);
        wp_localize_script('ht-admin-module-backend-js', 'wpData',
            array('ajaxUrl' => admin_url('admin-ajax.php')));
    }
}

add_action('after_setup_theme', function () {
    new Modules();
});
