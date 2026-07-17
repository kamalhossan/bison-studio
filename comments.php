<?php
/**
 * The template file for displaying the comments and comment form for the
 * Twenty Twenty theme.
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since 1.0.0
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
*/
if (post_password_required()) {
    return;
}


if (comments_open() || pings_open()) {

    $comment_args = array(
        'comment_notes_before' => '',
        'fields' => apply_filters('comment_form_default_fields', array(
            'author' => '<div class="row">
<div class="col-6">
<p class="comment-form-author">' .
                '<input id="author" name="author" type="text" placeholder="' . __('Name') . '" value="' . esc_attr($commenter['comment_author']) . '" size="30" required /></p>
</div>',
            'email' => '<div class="col-6"><p class="comment-form-email">' .
                '<input id="email" name="email" type="text" placeholder="' . __('Email') . '" value="' . esc_attr($commenter['comment_author_email']) . '" size="30" required />' . '</p></div></div>')),
        'comment_field' => '<p>' . '<textarea id="comment" name="comment" cols="45" rows="8" required placeholder="' . __('Comments') . '"></textarea>' . '</p>',
        'comment_notes_after' => '',
        'label_submit' => __('Send Reply', 'hontrandev'),
    );
    ?>

    <div class="row mb-7">
        <div class="col-6 offset-3">
            <?php comment_form($comment_args); ?>
        </div>
    </div>

    <?php

}

if ($comments) {
    ?>
    <div class="comments" id="comments">
        <div class="row">
            <div class="col-6 offset-3">
                <h5 class="text-st-voral text-uppercase mb-4"><?php _e('Comments', 'hontrandev'); ?></h5>
            </div>
        </div>
        <div class="comments-inner section-inner thin max-percentage">

            <?php
            wp_list_comments(
                array(
                    'walker' => new Custom_Walker_Comment(),
                    'avatar_size' => false,
                    'style' => 'div',
                )
            );

            $comment_pagination = paginate_comments_links(
                array(
                    'echo' => false,
                    'end_size' => 0,
                    'mid_size' => 0,
                    'next_text' => __('Newer Comments', 'twentytwenty') . ' <span aria-hidden="true">&rarr;</span>',
                    'prev_text' => '<span aria-hidden="true">&larr;</span> ' . __('Older Comments', 'twentytwenty'),
                )
            );

            if ($comment_pagination) {
                $pagination_classes = '';

                // If we're only showing the "Next" link, add a class indicating so.
                if (false === strpos($comment_pagination, 'prev page-numbers')) {
                    $pagination_classes = ' only-next';
                }
                ?>

                <nav class="comments-pagination pagination<?php echo $pagination_classes; //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static output ?>"
                     aria-label="<?php esc_attr_e('Comments', 'twentytwenty'); ?>">
                    <?php echo wp_kses_post($comment_pagination); ?>
                </nav>

                <?php
            }
            ?>

        </div><!-- .comments-inner -->
    </div><!-- .comments-inner -->


    <?php
}