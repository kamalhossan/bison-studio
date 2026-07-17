<?php
get_header(); ?>
<div id="content-page" class="page page-default mt-7">
    <!--start-load-page-ajax-->
    <?php while (have_posts()) { ?>
        <h1><?php the_title(); ?></h1>
        <?php
        the_post();
        the_content();
    } ?>
    <!--end-load-page-ajax-->
</div>
<?php get_footer(); ?>

