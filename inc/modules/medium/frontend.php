<?php

class FrontendMedium extends DegaminController
{
    private $_feed_url;
    private $cache_timeout;

    public function __construct($name_module)
    {
        $this->_feed_url = 'https://medium.com/feed/' . cs_get_option('id_feed_medium', '@bigdaddydrew');
        $this->cache_timeout = 7200;
        parent::__construct($name_module);

        add_action('init', [$this, 'register_post_type_medium'], 5);
        add_action('template_redirect', [$this, 'template_redirect'], 5);
        add_action('pre_get_posts', [$this, 'custom_category_query_post']);
    }

    public function custom_category_query_post($query)
    {
        if (is_category() && !is_admin() && $query->is_main_query()) {
            $query->set('post_type', ['post', 'medium']);
        }
    }

    public function register_post_type_medium()
    {
        $labels = array(
            'name' => __('Medium', 'hontrandev'),
            'singular_name' => __('Medium', 'hontrandev'),
            'add_new' => __('Add new', 'hontrandev'),
            'add_new_item' => __('Add medium', 'hontrandev'),
            'edit_item' => __('Edit medium', 'hontrandev'),
            'new_item' => __('Add new', 'hontrandev'),
            'all_items' => __('View all', 'hontrandev'),
            'view_item' => __('View medium', 'hontrandev'),
            'search_items' => __('Search medium', 'hontrandev'),
            'not_found' => __('Not found medium.', 'hontrandev'),
            'not_found_in_trash' => __('Not found medium in trash', 'hontrandev'),
            'parent_item_colon' => '',
            'menu_name' => __('Medium', 'hontrandev')
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'rewrite' => array('slug' => 'medium'),
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => 5,
            'supports' => array('title', 'excerpt'),
            'map_meta_cap' => true,
        );

        register_post_type('medium', $args);
        register_taxonomy_for_object_type('category', 'medium');

        add_filter('manage_medium_posts_columns', [$this, 'set_medium_columns']);
        add_action('manage_medium_posts_custom_column', [$this, 'columns_medium_content'], 10, 2);

        //POST META WITH CUSTOM POST META

        add_action('load-post.php', [$this, 'ht_option_medium_setup']);
        add_action('load-post-new.php', [$this, 'ht_option_medium_setup']);

    }

    /* Meta box setup function. */
    public function ht_option_medium_setup()
    {

        /* Add meta boxes on the 'add_meta_boxes' hook. */
        add_action('add_meta_boxes', [$this, 'ht_option_medium_add_post_meta_boxes']);
        /* Save post meta on the 'save_post' hook. */
        add_action('save_post', [$this, 'ht_option_medium_save_meta'], 10, 2);
    }

    public function ht_option_medium_add_post_meta_boxes()
    {

        add_meta_box(
            'order_medium',      // Unique ID
            esc_html__('Medium info', 'hontrandev'),    // Title
            [$this, 'ht_option_medium_meta_box'],   // Callback function
            'medium',         // Admin page (or post type)
            'side',         // Context
            'default'         // Priority
        );
    }

    /* Display the post meta box. */
    public function ht_option_medium_meta_box($post)
    { ?>

        <?php wp_nonce_field(basename(__FILE__), 'ht_option_medium_nonce'); ?>
        <p>
            <label for="medium-link"><?php _e("Medium link post", 'hontrandev'); ?></label>
            <br/>
            <input class="widefat" type="text" name="medium_link" id="medium-link"
                   value="<?php echo esc_attr(get_post_meta($post->ID, 'medium_link', true)); ?>" size="30"/>
        </p>

        <p>
            <label for="medium-link"><?php _e("Medium image", 'hontrandev'); ?></label>
            <br/>
            <textarea class="widefat" name="medium_image" id="medium-image" cols="30" rows="10">
                <?php echo esc_attr(get_post_meta($post->ID, 'medium_image', true)); ?>
            </textarea>
        </p>

        <p>
            <label for="medium_image_placeholder"><?php _e("Medium image placeholder", 'hontrandev'); ?></label>
            <br/>
            <textarea class="widefat" name="medium_image_placeholder" id="medium_image_placeholder" cols="30" rows="10">
                <?php echo esc_attr(get_post_meta($post->ID, 'medium_image_placeholder', true)); ?>
            </textarea>
        </p>


    <?php }

    /* Save the meta box's post metadata. */
    public function ht_option_medium_save_meta($post_id, $post)
    {

        /* Verify the nonce before proceeding. */
        if (!isset($_POST['ht_option_medium_nonce']) || !wp_verify_nonce($_POST['ht_option_medium_nonce'], basename(__FILE__)))
            return $post_id;

        /* Get the post type object. */
        $post_type = get_post_type_object($post->post_type);

        /* Check if the current user has permission to edit the post. */
        if (!current_user_can($post_type->cap->edit_post, $post_id))
            return $post_id;

        /* Get the posted data and sanitize it for use as an HTML class. */
        $new_meta_value['medium_link'] = esc_html(isset($_POST['medium_link']) ? $_POST['medium_link'] : '');
        $new_meta_value['medium_image'] = (isset($_POST['medium_image']) ? $_POST['medium_image'] : '');
        $new_meta_value['medium_image_placeholder'] = (isset($_POST['medium_image_placeholder']) ? $_POST['medium_image_placeholder'] : '');

        foreach ($new_meta_value as $meta_key => $item) {
            update_post_meta($post_id, $meta_key, $item);
        }
    }

    public function set_medium_columns($columns)
    {
        $custom = array(
            'cb' => '<input type="checkbox" />',
            'title' => __('Medium title', 'hontrandev'),
        );
        unset($columns['cb']);
        unset($columns['title']);
        $columns = array_merge($custom, $columns);
        return $columns;
    }

    public function columns_medium_content($column_name, $post_ID)
    {
        if ($column_name == 'thumb') {

            if (has_post_thumbnail($post_ID)) {
                echo get_the_post_thumbnail($post_ID, array(60, 60));
            } else {
                echo '<img src="' . URL_IMAGES . '/default-thumbnail.png" width="80" height="80" alt="image default">';
            }
        }
    }

    public function get_rss_medium_html()
    {

        // get feeds and parse items
        $rss = new DOMDocument();
        $cache_file = wp_get_upload_dir()['path'] . md5($this->_feed_url);

        // load from file or load content
        if ($this->cache_timeout > 0 &&
            is_file($cache_file) &&
            (filemtime($cache_file) + $this->cache_timeout > time())) {
            $rss->load($cache_file);
        } else {
            $rss->load($this->_feed_url);
            if ($this->cache_timeout > 0) {
                $rss->save($cache_file);
            }
        }


        global $wpdb;
        $medium_slug = $wpdb->get_col($wpdb->prepare('select post_name from ' . $wpdb->prefix . 'posts' . ' where post_status = \'publish\' AND post_type=\'%s\'', 'medium'));

        foreach ($rss->getElementsByTagName('item') as $node) {

            $item = array(
                'title' => $node->getElementsByTagName('title')->item(0)->nodeValue,
                'desc' => $node->getElementsByTagName('description')->item(0)->nodeValue,
                'content' => $node->getElementsByTagName('description')->item(0)->nodeValue,
                'link' => $node->getElementsByTagName('link')->item(0)->nodeValue,
                'date' => $node->getElementsByTagName('pubDate')->item(0)->nodeValue,
            );

            preg_match('/<p class="medium-feed-image"><a[^>]*>(.*?)<\/a><\/p>/i', $item['desc'], $image_output);
            preg_match('/<p class="medium-feed-snippet">(.*?)<\/p>/i', $item['desc'], $dec_output);

            preg_match('/src="(.*?)"/', $image_output[1], $image_url);
            preg_match('/max\/(.*?)\/1*/', $image_url[1], $image_size);

            $item['image'] = str_replace('/' . $image_size[1] . '/', '/500/', $image_url[1]);
            $item['image_placeholder'] = str_replace('/' . $image_size[1] . '/', '/50/', $image_url[1]);
            $item['excerpt'] = $dec_output[0];

            $content = $node->getElementsByTagName('encoded'); // <content:encoded>
            if ($content->length > 0) {
                $item['content'] = $content->item(0)->nodeValue;
            }

            unset($item['desc']);
            unset($item['content']);

            $item_slug = sanitize_title($item['title']);
            if (array_search($item_slug, $medium_slug) === false) {
                $my_medium = array(
                    'post_title' => wp_strip_all_tags($item['title']),
                    'post_status' => 'publish',
                    'post_type' => 'medium',
                    'post_author' => 1,
                    'post_date' => date('Y-m-d H:i:s', strtotime($item['date'])),
                    'post_excerpt' => wp_strip_all_tags($item['excerpt']),
                    'post_category' => [1]
                );

                $medium_id = wp_insert_post($my_medium);
                update_post_meta($medium_id, 'medium_link', $item['link']);
                update_post_meta($medium_id, 'medium_image', $item['image']);
                update_post_meta($medium_id, 'medium_image_placeholder', $item['image_placeholder']);
            }
        }
    }

    public function template_redirect()
    {
        if (is_home() || is_front_page() || is_category()) {
            $this->get_rss_medium_html();
        }
    }
}