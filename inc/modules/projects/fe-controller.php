<?php

class FeProjects extends DegaminController
{
    public function __construct($name_module)
    {
        parent::__construct($name_module);
        add_action('init', [$this, 'register_post_type_product'], 5);
        //add_action('wp_ajax_product_page', [$this, 'product_page']);
        //add_action('wp_ajax_nopriv_product_page', [$this, 'product_page']);
    }

    public function register_post_type_product()
    {

        $labels = array(
            'name' => __('Works', 'greatlab'),
            'singular_name' => __('Works', 'greatlab'),
            'add_new' => __('Add new', 'greatlab'),
            'add_new_item' => __('Add work', 'greatlab'),
            'edit_item' => __('Edit work', 'greatlab'),
            'new_item' => __('Add new', 'greatlab'),
            'all_items' => __('View all', 'greatlab'),
            'view_item' => __('View work', 'greatlab'),
            'search_items' => __('Search work', 'greatlab'),
            'not_found' => __('Not found work.', 'greatlab'),
            'not_found_in_trash' => __('Not found work in trash', 'greatlab'),
            'parent_item_colon' => '',
            'menu_name' => __('Works', 'greatlab')
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'rewrite' => array('slug' => 'work'),
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => 5,
            'supports' => array('title', 'thumbnail', 'editor', 'excerpt'),
            'map_meta_cap' => true,
        );

        register_post_type('product', $args);
        // register_taxonomy_for_object_type('category', 'product');
        register_taxonomy('product_cat', array('product'), array(
            'hierarchical' => true,
            'labels' => [
                'name' => __('Categories', 'greatlab'),
                'singular_name' => __('Categories', 'greatlab'),
                'add_new' => __('Add new', 'greatlab'),
                'add_new_item' => __('Add category', 'greatlab'),
                'edit_item' => __('Edit category', 'greatlab'),
                'new_item' => __('Add new', 'greatlab'),
                'all_items' => __('View all', 'greatlab'),
                'view_item' => __('View category', 'greatlab'),
                'search_items' => __('Search category', 'greatlab'),
                'not_found' => __('Not found category.', 'greatlab'),
                'not_found_in_trash' => __('Not found category in trash', 'greatlab'),
                'parent_item_colon' => '',
                'menu_name' => __('Categories', 'greatlab')
            ],
            'show_ui' => true,
            'show_admin_column' => true,
            'query_var' => true,
            'rewrite' => array('slug' => 'product-category'),
        ));


        add_filter('manage_product_posts_columns', [$this, 'set_product_columns']);
        add_action('manage_product_posts_custom_column', [$this, 'columns_product_content'], 10, 2);

        //POST META WITH CUSTOM POST META

        add_action('load-post.php', [$this, 'ht_option_product_setup']);
        add_action('load-post-new.php', [$this, 'ht_option_product_setup']);


        if (class_exists('MultiPostThumbnails')) {
            new MultiPostThumbnails(array(
                    'label' => 'Featured Large image',
                    'id' => 'image_large',
                    'post_type' => 'product'
                )
            );
        }
    }


    /* Meta box setup function. */
    public function ht_option_product_setup()
    {

        /* Add meta boxes on the 'add_meta_boxes' hook. */
       // add_action('add_meta_boxes', [$this, 'ht_option_product_add_post_meta_boxes']);
        /* Save post meta on the 'save_post' hook. */
      //  add_action('save_post', [$this, 'ht_option_product_save_meta'], 10, 2);
    }

    /* Create one or more meta boxes to be displayed on the post editor screen. */
    public function ht_option_product_add_post_meta_boxes()
    {

        add_meta_box(
            'order_product',      // Unique ID
            esc_html__('Meta Product', 'greatlab'),    // Title
            [$this, 'ht_option_product_meta_box'],   // Callback function
            'product',         // Admin page (or post type)
            'side',         // Context
            'default'         // Priority
        );
    }

    /* Display the post meta box. */
    public function ht_option_product_meta_box($post)
    { ?>

        <?php wp_nonce_field(basename(__FILE__), 'ht_option_product_nonce'); ?>
        <!--        <p>-->
        <!--            <label for="product-link">--><?php //_e("Service", 'greatlab');
        ?><!--</label>-->
        <!--            <br/>-->
        <!--            <input class="widefat" type="text" name="product_service" id="product-service"-->
        <!--                   value="--><?php //echo esc_attr(get_post_meta($post->ID, 'product_service', true));
        ?><!--" size="30"/>-->
        <!--        </p>-->
        <!---->
        <!--        <p>-->
        <!--            <label for="product-link">--><?php //_e("Category", 'greatlab');
        ?><!--</label>-->
        <!--            <br/>-->
        <!--            <input class="widefat" type="text" name="product_category" id="product-category"-->
        <!--                   value="--><?php //echo esc_attr(get_post_meta($post->ID, 'product_category', true));
        ?><!--" size="30"/>-->
        <!--        </p>-->
        <!---->
        <!--        <p>-->
        <!--            <label for="product-client">--><?php //_e("Industry", 'greatlab');
        ?><!--</label>-->
        <!--            <br/>-->
        <!--            <input class="widefat" type="text" name="product_industry" id="product-industry"-->
        <!--                   value="--><?php //echo esc_attr(get_post_meta($post->ID, 'product_industry', true));
        ?><!--" size="30"/>-->
        <!--        </p>-->
        <!---->
        <!--        <p>-->
        <!--            <label for="product-client">--><?php //_e("Partners", 'greatlab');
        ?><!--</label>-->
        <!--            <br/>-->
        <!--            <input class="widefat" type="text" name="product_partners" id="product-partners"-->
        <!--                   value="--><?php //echo esc_attr(get_post_meta($post->ID, 'product_partners', true));
        ?><!--" size="30"/>-->
        <!--        </p>-->
        <!--        <p>-->
        <!--            <label for="product-client">--><?php //_e("Partners link", 'greatlab');
        ?><!--</label>-->
        <!--            <br/>-->
        <!--            <input class="widefat" type="text" name="product_partners_link" id="product-partners-link"-->
        <!--                   value="--><?php //echo esc_attr(get_post_meta($post->ID, 'product_partners_link', true));
        ?><!--" size="30"/>-->
        <!--        </p>-->

        <p>
            <label for="product-client"><?php _e("Client", 'greatlab'); ?></label>
            <br/>
            <input class="widefat" type="text" name="product_client" id="product-client"
                   value="<?php echo esc_attr(get_post_meta($post->ID, 'product_client', true)); ?>" size="30"/>
        </p>
        <p>
            <label for="product-client"><?php _e("By", 'greatlab'); ?></label>
            <br/>
            <input class="widefat" type="text" name="product_by" id="product-by"
                   value="<?php echo esc_attr(get_post_meta($post->ID, 'product_by', true)); ?>" size="30"/>
        </p>

        <!--        <p>-->
        <!--            <label for="product-link">--><?php //_e("Link Website", 'greatlab');
        ?><!--</label>-->
        <!--            <br/>-->
        <!--            <input class="widefat" type="text" name="product_link" id="product-link"-->
        <!--                   value="--><?php //echo esc_attr(get_post_meta($post->ID, 'product_link', true));
        ?><!--" size="30"/>-->
        <!--        </p>-->
        <!---->
        <!--        <p>-->
        <!--            <label for="product-link">--><?php //_e("Target blank", 'greatlab');
        ?><!--</label>-->
        <!--            <br/>-->
        <!--            <input class="widefat" type="checkbox" name="product_link_target" id="product-link-target"-->
        <!--                   value="1" --><?php //echo esc_attr(get_post_meta($post->ID, 'product_link_target', true)) == 1 ? 'checked' : '';
        ?>
        <!--                   size="30"/>-->
        <!--        </p>-->


    <?php }

    /* Save the meta box's post metadata. */
    public function ht_option_product_save_meta($post_id, $post)
    {

        /* Verify the nonce before proceeding. */
        if (!isset($_POST['ht_option_product_nonce']) || !wp_verify_nonce($_POST['ht_option_product_nonce'], basename(__FILE__)))
            return $post_id;

        /* Get the post type object. */
        $post_type = get_post_type_object($post->post_type);

        /* Check if the current user has permission to edit the post. */
        if (!current_user_can($post_type->cap->edit_post, $post_id))
            return $post_id;

        /* Get the posted data and sanitize it for use as an HTML class. */
        //$new_meta_value['product_link'] = esc_html(isset($_POST['product_link']) ? $_POST['product_link'] : '');
        //$new_meta_value['product_link_target'] = (isset($_POST['product_link_target']) ? $_POST['product_link_target'] : 0);
        //$new_meta_value['sub_title'] = esc_html(isset($_POST['sub_title']) ? $_POST['sub_title'] : '');
        $new_meta_value['product_client'] = esc_html(isset($_POST['product_client']) ? $_POST['product_client'] : '');
        $new_meta_value['product_by'] = esc_html(isset($_POST['product_by']) ? $_POST['product_by'] : '');
//        $new_meta_value['product_industry'] = esc_html(isset($_POST['product_industry']) ? $_POST['product_industry'] : '');
//        $new_meta_value['product_service'] = esc_html(isset($_POST['product_service']) ? $_POST['product_service'] : '');
//        $new_meta_value['product_category'] = esc_html(isset($_POST['product_category']) ? $_POST['product_category'] : '');
//        $new_meta_value['product_partners'] = esc_html(isset($_POST['product_partners']) ? $_POST['product_partners'] : '');
//        $new_meta_value['product_partners_link'] = esc_html(isset($_POST['product_partners_link']) ? $_POST['product_partners_link'] : '');

        foreach ($new_meta_value as $meta_key => $item) {
            update_post_meta($post_id, $meta_key, $item);
        }
    }

    public function set_product_columns($columns)
    {
        $custom = array(
            'cb' => '<input type="checkbox" />',
            'thumb' => __('Thumbnail', 'greatlab'),
            'title' => __('Product name', 'greatlab'),
        );
        unset($columns['cb']);
        unset($columns['title']);
        $columns = array_merge($custom, $columns);
        return $columns;
    }

    public function columns_product_content($column_name, $post_ID)
    {
        if ($column_name == 'thumb') {

            if (has_post_thumbnail($post_ID)) {
                echo get_the_post_thumbnail($post_ID, array(60, 60));
            } else {
                echo '<img src="' . URL_IMAGES . '/default-thumbnail.png" width="80" height="80" alt="image default">';
            }
        }
    }

    public function product_page()
    {

        $paged = isset($_GET['page']) ? $_GET['page'] : 1;
        $last_products = new WP_Query(['post_type' => 'product', 'paged' => $paged]);
        ob_start();
        while ($last_products->have_posts()) {
            $last_products->the_post();
            $product_meta = get_post_meta(get_the_ID(), '_cs_product_option', true);
            ?>
            <li <?php post_class('product') ?>>
                <a href="<?php the_permalink(); ?>" class="d-block pt-7 pb-6 product__link product__link-handle"
                   data-image="<?php echo wp_get_attachment_image_url($product_meta['image_hover'], 'full'); ?>">
                    <div class="row product__row product">
                        <div class="col-6 product__heading-wrap">
                            <h2 class="product__heading"><?php the_title(); ?></h2>
                        </div>
                        <div class="col-6 product__desc">
                            <div class="product__desc-text mb-6">
                                <?php the_excerpt(); ?>
                            </div>
                        </div>
                    </div>
                </a>
            </li>
            <?php
        }
        wp_reset_postdata();
        wp_reset_query();

        $html = ob_get_contents();
        ob_end_clean();
        $result = [
            'product_item_html' => $html,
            'next_page' => ($last_products->max_num_pages > $paged)
        ];
        echo json_encode($result);
        die();

    }

}

new FeProjects('product');