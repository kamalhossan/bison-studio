<?php

// Ht Laste Post post.
class  HTVideoPlayer
{
    function __construct()
    {
        add_action('init', array($this, 'integrateWithVC'));
        add_shortcode('ht_video_player', array($this, 'ht_video_player'));
    }

    public function integrateWithVC()
    {
        if (!defined('WPB_VC_VERSION')) {
            add_action('admin_notices', array($this, 'showVcVersionNotice'));
            return;
        }
        vc_map(array(
            "name" => __("HT Video player", 'greatlab'),
            "description" => __("HT Video player", 'greatlab'),
            "base" => "ht_video_player",
            "class" => "",
            "controls" => "full",
            "icon" => 'icon-wpb-film-youtube',
            "category" => 'Bison Studio',
            "params" => array(
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Thumb video loop", 'greatlab'),
                    "param_name" => "video_thumbnail",
                ),
                array(
                    "type" => "textfield",
                    'admin_label' => true,
                    "heading" => __("Video full", 'greatlab'),
                    "param_name" => "video_full",
                ),
                array(
                    "type" => "textfield",
                    "admin_label" => true,
                    "heading" => __("Class", 'greatlab'),
                    "param_name" => "class"
                ),
                array(
                    'type' => 'textfield',
                    'class' => 'class-name',
                    'heading' => __('Offset Animation', 'greatlab'),
                    'param_name' => 'offset_animation',
                    'description' => 'data-xl-offset="?" data-lg-offset="?" data-md-offset="?" data-sm-offset="?" data-offset="?"',
                    'admin_label' => true,
                ),

                array(
                    'type' => 'textfield',
                    'class' => 'class-name',
                    'heading' => __('Offset OnScreen Animation', 'greatlab'),
                    'param_name' => 'offset_onscreen_animation',
                    'description' => 'This is number',
                    'admin_label' => true,
                )
            )
        ));
    }

    /*
    Shortcode logic how it should be rendered
    */
    public function ht_video_player($atts, $content = null)
    {
        extract(shortcode_atts([
            'auto_play' => false,
            'mute_sound' => false,
            'loop_video' => false,
            'poster' => false,
            'width_video' => 19200,
            'height_video' => 1080,
            'class' => '',
            'url' => '#',
            'video_thumbnail' => false,
            'video_full' => 'https://sample-videos.com/video123/mp4/720/big_buck_bunny_720p_1mb.mp4',
            'offset_animation' => '',
            'offset_onscreen_animation' => ''
        ], $atts));

        ob_start();
        ?>
        <div class="video__player js-video__player <?php echo $auto_play ? 'video__auto-play' : 'video__control-play' ?>">
            <div class="video__wrap js-video__wrap d-block font-0">
                <div class="video__over js-video__over <?php echo $class; ?>"
                     data-screen-offset="<?php echo $offset_onscreen_animation; ?>" <?php echo $offset_animation; ?>>
                    <?php if ($video_thumbnail) { ?>
                        <video
                                class="js-videoThumb videoThumb"
                                preload="auto"
                                muted
                                loop
                                playsinline>
                            <source src="<?php echo $video_thumbnail ?>" type="video/mp4">
                        </video>
                    <?php } ?>
                    <video
                            class="js-videoPlayer videoPlayer"
                            preload="auto"
                            muted
                            playsinline
                    >
                        <source src="<?php echo $video_full ?>" type="video/mp4">
                    </video>

                </div>
            </div>
            <button class="video__player_btn js-video__player_btn">
                <span class="btn_inner">
                    <span class="btn_text">
                    <?php if ($video_thumbnail) { ?>
                        <span class="js-btn_text__play btn_text_child">
                                   OUR REELS
                               </span>
                        <span class="js-btn_text__pause btn_text_child">
                                   PAUSE
                               </span>
                        <span class="js-btn_text__resume btn_text_child">
                                   CONTINUE
                               </span>
                    <?php } else { ?>
                        <span class="js-btn_text__play btn_text_child">
                                  PLAY
                               </span>
                        <span class="js-btn_text__pause btn_text_child">
                                   PAUSE
                               </span>
                        <span class="js-btn_text__resume btn_text_child">
                                   CONTINUE
                               </span>
                    <?php } ?>
                    </span>
                    <span class="btn_icon">
                        <img class="js-btn_icon__play btn_icon_child" src="<?php echo URL_ICONS ?>/button-play.svg"
                             alt="button-play">
                         <img class="js-btn_icon__pause btn_icon_child" src="<?php echo URL_ICONS ?>/button-pause.svg"
                              alt="button-pause">
                    </span>
                </span>
            </button>
            <div class="video_sound js-video_sound">
                <button type="button" class="js-video_btnMute video_btnMute">
                    <span class="video_btnMute_icon video_btnMute_icon__sound js-video_btnMute_icon__sound">
                            <img src="<?php echo URL_ICONS ?>/icon-sound.svg" alt="icon-sound">
                        </span>
                    <span class="video_btnMute_icon video_btnMute_icon__mute js-video_btnMute_icon__mute">
                            <img src="<?php echo URL_ICONS ?>/icon-muted.svg" alt="icon-muted">
                        </span>
                </button>
            </div>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }
}

new HTVideoPlayer();