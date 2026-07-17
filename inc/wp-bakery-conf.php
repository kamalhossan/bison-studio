<?php
/**
 * Created by PhpStorm.
 * User: hontr
 * Date: 05/20/2020
 * Time: 17:04
 */

add_action('after_setup_theme', function () {

    add_action('vc_after_init', 'vc_after_init_actions');
    function vc_after_init_actions()
    {
        $cols = 12;
        $width = ['None' => 'none', 'auto'=>'auto'];
        $offset = ['None' => 'none', '0' => '0'];
        for ($i = 1; $i <= $cols; $i++) {
            $text_col = $i == 1 ? 'column' : 'columns';
            $text_offset = $i == 1 ? 'offset' : 'offsets';
            if ($i == $cols) {
                $width [($i) . ' ' . $text_col . ' - 1/1'] = $i;
            } else {
                $width [($i) . ' ' . $text_col . ' - ' . ($i) . '/' . $cols] = $i;
                $offset [($i) . ' ' . $text_offset . ' - ' . ($i) . '/' . $cols] = $i;
            }

        }

        // Add Params
        $vc_column_text_new_params = array(

            // Example
            array(
                'type' => 'textfield',
                'class' => 'class-name',
                'heading' => __('Offset Animation', 'hontrandev'),
                'param_name' => 'offset_animation',
                'description' => 'data-xl-offset="?" data-lg-offset="?" data-md-offset="?" data-sm-offset="?" data-offset="?"',
                'admin_label' => true,
            ),

            array(
                'type' => 'textfield',
                'class' => 'class-name',
                'heading' => __('Offset OnScreen Animation', 'hontrandev'),
                'param_name' => 'offset_onscreen_animation',
                'description' => 'This is number',
                'admin_label' => true,
            )

        );

        vc_add_params('vc_column_text', $vc_column_text_new_params);

        $vc_single_image_new_params = array(

            // Example
            array(
                'type' => 'textfield',
                'class' => 'class-name',
                'heading' => __('Offset Animation', 'hontrandev'),
                'param_name' => 'offset_animation',
                'description' => 'data-xl-offset="?" data-lg-offset="?" data-md-offset="?" data-sm-offset="?" data-offset="?"',
                'admin_label' => true,
            ),

            array(
                'type' => 'textfield',
                'class' => 'class-name',
                'heading' => __('Offset OnScreen Animation', 'hontrandev'),
                'param_name' => 'offset_onscreen_animation',
                'description' => 'This is number',
                'admin_label' => true,
            )

        );

        vc_add_params('vc_single_image', $vc_single_image_new_params);

        $vc_custom_heading_new_params = array(

            // Example
            array(
                'type' => 'textfield',
                'class' => 'class-name',
                'heading' => __('Offset Animation', 'hontrandev'),
                'param_name' => 'offset_animation',
                'description' => 'data-xl-offset="?" data-lg-offset="?" data-md-offset="?" data-sm-offset="?" data-offset="?"',
                'admin_label' => true,
            ),

            array(
                'type' => 'textfield',
                'class' => 'class-name',
                'heading' => __('Offset OnScreen Animation', 'hontrandev'),
                'param_name' => 'offset_onscreen_animation',
                'description' => 'This is number',
                'admin_label' => true,
            )

        );

        vc_add_params('vc_custom_heading', $vc_custom_heading_new_params);

        $grid_bootstrap = [

            array(
                'type' => 'dropdown',
                'heading' => esc_html__('Width Backend Size Example', 'js_composer'),
                'param_name' => 'width',
                'value' => array(
                    esc_html__('1 column - 1/12', 'js_composer') => '1/12',
                    esc_html__('2 columns - 1/6', 'js_composer') => '1/6',
                    esc_html__('3 columns - 1/4', 'js_composer') => '1/4',
                    esc_html__('4 columns - 1/3', 'js_composer') => '1/3',
                    esc_html__('5 columns - 5/12', 'js_composer') => '5/12',
                    esc_html__('6 columns - 1/2', 'js_composer') => '1/2',
                    esc_html__('7 columns - 7/12', 'js_composer') => '7/12',
                    esc_html__('8 columns - 2/3', 'js_composer') => '2/3',
                    esc_html__('9 columns - 3/4', 'js_composer') => '3/4',
                    esc_html__('10 columns - 5/6', 'js_composer') => '5/6',
                    esc_html__('11 columns - 11/12', 'js_composer') => '11/12',
                    esc_html__('12 columns - 1/1', 'js_composer') => '1/1',
                    esc_html__('20% - 1/5', 'js_composer') => '1/5',
                    esc_html__('40% - 2/5', 'js_composer') => '2/5',
                    esc_html__('60% - 3/5', 'js_composer') => '3/5',
                    esc_html__('80% - 4/5', 'js_composer') => '4/5',
                ),
                'group' => esc_html__('Responsive Options', 'js_composer'),
                'description' => esc_html__('Select column width.', 'js_composer'),
                'std' => '1/1',
            ),

            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Desktop wide [Offset]", 'js_composer'),
                "param_name" => "desktop_wide_offset",
                'value' => $offset,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Desktop wide offset", 'js_composer')
            ),

            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Desktop wide [Width]", 'js_composer'),
                "param_name" => "desktop_wide_width",
                'value' => $width,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Desktop wide width", 'js_composer')
            ),

            //desktop mid
            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Desktop mid [Offset]", 'js_composer'),
                "param_name" => "desktop_mid_offset",
                'value' => $offset,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Desktop mid offset", 'js_composer')
            ),

            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Desktop mid [Width]", 'js_composer'),
                "param_name" => "desktop_mid_width",
                'value' => $width,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Desktop mid width", 'js_composer')
            ),

            // desktop
            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Desktop [Offset]", 'js_composer'),
                "param_name" => "desktop_offset",
                'value' => $offset,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Desktop offset", 'js_composer')
            ),

            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Desktop [Width]", 'js_composer'),
                "param_name" => "desktop_width",
                'value' => $width,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Desktop width", 'js_composer')
            ),

            //table wide
            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Tablet wide [Offset]", 'js_composer'),
                "param_name" => "tablet_wide_offset",
                'value' => $offset,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Tablet wide offset", 'js_composer')
            ),

            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Tablet wide [Width]", 'js_composer'),
                "param_name" => "tablet_wide_width",
                'value' => $width,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Tablet wide width", 'js_composer')
            ),

            //table
            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Tablet [Offset]", 'js_composer'),
                "param_name" => "tablet_offset",
                'value' => $offset,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Table offset", 'js_composer')
            ),

            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Tablet [Width]", 'js_composer'),
                "param_name" => "tablet_width",
                'value' => $width,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Table width", 'js_composer')
            ),

            //phone
            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Phone [Offset]", 'js_composer'),
                "param_name" => "phone_offset",
                'value' => $offset,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Phone offset", 'js_composer')
            ),

            array(
                "type" => "dropdown",
                'admin_label' => true,
                "class" => "",
                "heading" => __("Phone [Width]", 'js_composer'),
                "param_name" => "phone_width",
                'value' => $width,
                'std' => 'none',
                'group' => esc_html__('Responsive Options', 'js_composer'),
                "description" => __("Phone width", 'js_composer')
            )

        ];
        vc_remove_param('vc_column_inner', 'offset');
        vc_add_params('vc_column_inner', $grid_bootstrap);
        vc_remove_param('vc_column', 'offset');
        vc_add_params('vc_column', $grid_bootstrap);

        $row_bootstrap = [
            array(
                'type' => 'checkbox',
                'class' => 'class-name',
                'heading' => __('Is Container', 'hontrandev'),
                'param_name' => 'is_container'
            ),
            array(
                'type' => 'textfield',
                'class' => 'class-name-row',
                'heading' => __('Class row', 'hontrandev'),
                'param_name' => 'class_row',
                'admin_label' => true
            )
        ];
        vc_add_params('vc_row', $row_bootstrap);
        vc_add_params('vc_row_inner', $row_bootstrap);
    }
}, 99);

function getClassBootstrap($attr)
{
    extract($attr);
    $class = ((!empty($phone_width) && $phone_width != 'none') ? 'col-' . $phone_width : 'col');
    $class .= (!empty($tablet_width) && $tablet_width != 'none') ? ' col-sm-' . $tablet_width : '';
    $class .= (!empty($tablet_wide_width) && $tablet_wide_width != 'none') ? ' col-md-' . $tablet_wide_width : '';
    $class .= (!empty($desktop_width) && $desktop_width != 'none') ? ' col-lg-' . $desktop_width : '';
    $class .= (!empty($desktop_mid_width) && $desktop_mid_width != 'none') ? ' col-xl-' . $desktop_mid_width : '';
    $class .= (!empty($desktop_wide_width) && $desktop_wide_width != 'none') ? ' col-xxl-' . $desktop_wide_width : '';
    return $class;
}

function getOffsetBootstrap($attr)
{
    extract($attr);
    $offset = ((!empty($phone_offset) && $phone_offset != 0) ? 'offset-' . $phone_offset : (($phone_offset !='none') ? ' offset-0' : ''));
    $offset .= (!empty($tablet_offset) && $tablet_offset != 0) ? ' offset-sm-' . $tablet_offset : (($tablet_offset !='none') ? ' offset-sm-0' : '');
    $offset .= (!empty($tablet_wide_offset) && $tablet_wide_offset != 0) ? ' offset-md-' . $tablet_wide_offset : (($tablet_wide_offset !='none') ? ' offset-md-0' : '');
    $offset .= (!empty($desktop_offset) && $desktop_offset != 0) ? ' offset-lg-' . $desktop_offset : (($desktop_offset !='none') ? ' offset-lg-0' : '');
    $offset .= (!empty($desktop_mid_offset) && $desktop_mid_offset != 0) ? ' offset-xl-' . $desktop_mid_offset : (($desktop_mid_offset !='none') ? ' offset-xl-0' : '');
    $offset .= (!empty($desktop_wide_offset) && $desktop_wide_offset != 0) ? ' offset-xxl-' . $desktop_wide_offset : (($desktop_wide_offset !='none') ? ' offset-xxl-0' : '');
    return $offset;
}