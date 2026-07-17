<?php


/// Control core classes for avoid errors
if (class_exists('CSF')) {

    $prefix = '_cs_post_option';
    CSF::createMetabox($prefix, array(
        'title' => 'Post Options',
        'post_type' => 'post',
        'context'   => 'side',
    ));

    CSF::createSection($prefix, array(
        'fields' => array(
            array(
                'id' => 'image_poster',
                'type' => 'media',
                'title' => 'Hero image'
            )
        )
    ));

    // for works

    $prefix = '_cs_product_images';
    CSF::createMetabox($prefix, array(
        'title' => 'Product Options',
        'post_type' => 'product',
        'context'   => 'normal',
    ));

    CSF::createSection($prefix, array(
        'fields' => array(
            array(
                'id' => 'cat_image',
                'type' => 'media',
                'title' => 'Category image'
            ),
            array(
                'id' => 'hero_image',
                'type' => 'media',
                'title' => 'Hero image'
            ),
            array(
                'id' => 'client',
                'type' => 'text',
                'title' => 'Client name'
            ),
            array(
                'id' => 'year',
                'type' => 'text',
                'title' => 'Year'
            ),
            array(
                'id' => 'website',
                'type' => 'text',
                'title' => 'Website'
            ),
            array(
                'id' => 'desc',
                'type' => 'wp_editor',
                'title' => 'Description'
            )
        )
    ));

}
