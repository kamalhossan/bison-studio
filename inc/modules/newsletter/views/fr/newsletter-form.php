<div id="newsletter__form-wrap" class="animation__fade">
    <form action="" id="newsletter__form-form" method="POST">
        <div class="row no-gutters align-items-center">
            <div class="form-group col mb-0 pr-md-2 pr-1">
                <input type="hidden" name="wp_nonce" value="<?php echo wp_create_nonce('p_newsletter') ?>">
                <input type="email" id="newsletter__email" name="newsletter__email" class="form-control" value=""
                       placeholder="<?php _e('Email address*', 'hontrandev'); ?>">
            </div>
            <div class="form-group col-auto ml-auto mb-0">
                <button id="newsletter__form-button"
                        class="btn btn-primary"><?php _e('Subscribe', 'hontrandev'); ?></button>
            </div>
        </div>
    </form>
</div>