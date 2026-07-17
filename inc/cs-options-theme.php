<?php
// Control core classes for avoid errors
if( class_exists( 'CSF' ) ) {

    //
    // Set a unique slug-like ID
    $prefix = CS_OPTION_PREFIX;

    //
    // Create options
    CSF::createOptions( $prefix, array(
        'menu_title' => 'Theme Options',
        'menu_slug'  => 'cs-theme-options',
    ) );

    //
    // Create a section
    CSF::createSection( $prefix, array(
        'title'  => 'Overview',
        'fields' => array(

            array(
                'id' => 'logo_favicon',
                'type' => 'media',
                'title' => 'Favicon',
            ),
            array(
                'id' => 'phone',
                'type' => 'text',
                'title' => 'Phone',
            ),
            array(
                'id' => 'email',
                'type' => 'text',
                'title' => 'Email',
            ), array(
                'id' => 'address',
                'type' => 'text',
                'title' => 'Address',
            ),
        )
    ) );

    //
    // Create a section
    CSF::createSection( $prefix, array(
        'title'  => 'Loading Page Settings',
        'fields' => array(

            array(
                'id' => 'image_list',
                'type' => 'group',
                'title' => 'Image Lists',
                'button_title' => 'Add new',
                'accordion_title' => 'Add new',
                'fields' => array(
                    array(
                        'id' => 'image_loading',
                        'type' => 'media',
                        'title' => 'Image Loading',
                    ),
                ),
            ),

        )
    ) );

    //
    // Create a section
    CSF::createSection( $prefix, array(
        'title'  => 'Footer setting',
        'fields' => array(

            array(
                'id' => 'social_facebook',
                'type' => 'text',
                'title' => 'Social facebook url',
            ),
            array(
                'id' => 'social_instagram',
                'type' => 'text',
                'title' => 'Social instagram url',
            ),
            array(
                'id' => 'social_twitter',
                'type' => 'text',
                'title' => 'Social twitter url',
            ),
            array(
                'id' => 'social_linkedin',
                'type' => 'text',
                'title' => 'Social linkedin url',
            ),
            array(
                'id' => 'footer_content',
                'type' => 'wp_editor',
                'title' => 'Footer Content',
            ),
        )
    ) );

}