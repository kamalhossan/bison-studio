<?php
/*
 * Template Name: Page builder
 * Author: HonTran
 * */
get_header(); ?>
    <?php while (have_posts()) {
        the_post();
        the_content();
    } ?>
<?php get_footer(); ?>

