<?php
add_action('wp_footer', function () {
    ?>
    <div id="book-meet" class="popup--main">
        <div class="popup--main-rollback"></div>
        <div class="popup--main-body">
            <div class="popup--main-body-content">
                <div class="popup--main-body-content--wrap">
                    <div class="popup--main-body-content__form">
                        <h4 class="h2 text-center mb-xl-3 mb-2"><?php _e('Book et Designmøde', 'greatlab'); ?></h4>
                        <form id="book-meet--form" class="custom--form" action="#" method="POST">
                            <input type="hidden" name="wp_nonce"
                                   value="<?php echo wp_create_nonce('book_meet'); ?>">

                            <div class="form-group d-block">
                                <input type="text"
                                       class="form-control input--custom-focus" name="full_name"
                                       placeholder="<?php _e('Navn*', 'greatlab'); ?>">
                            </div>

                            <div class="form-group d-block">
                                <input type="text"
                                       class="form-control input--custom-focus" name="tel"
                                       placeholder="<?php _e('Telefon nummer*', 'greatlab'); ?>">
                            </div>
                            <h6 class="form__row__label"><?php _e('Hvornår træffes du bedst?', 'greatlab') ?></h6>
                            <div class="row">
                                <div class="col-sm col-12">
                                    <div class="form-group">
                                        <select class="custom--select" data-search="true" name="date">
                                            <option value="<?php _e('Alle hverdage', 'greatlab') ?>">
                                                <?php _e('Alle hverdage', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Så hurtig som muligt', 'greatlab') ?>">
                                                <?php _e('Så hurtig som muligt', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Mandag', 'greatlab') ?>">
                                                <?php _e('Mandag', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Tirsdag', 'greatlab') ?>">
                                                <?php _e('Tirsdag', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Onsdag', 'greatlab') ?>">
                                                <?php _e('Onsdag', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Torsdag', 'greatlab') ?>">
                                                <?php _e('Torsdag', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Fredag', 'greatlab') ?>">
                                                <?php _e('Fredag', 'greatlab') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm col-12">
                                    <div class="form-group">
                                        <select class="custom--select" data-search="true" name="time">
                                            <option value="<?php _e('Hele dagen', 'greatlab') ?>">
                                                <?php _e('Hele dagen', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Formiddag', 'greatlab') ?>">
                                                <?php _e('Formiddag', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Middag', 'greatlab') ?>">
                                                <?php _e('Middag', 'greatlab') ?>
                                            </option>
                                            <option value="<?php _e('Eftermiddag', 'greatlab') ?>">
                                                <?php _e('Eftermiddag', 'greatlab') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text"
                                       class="form-control input--custom-focus" name="other"
                                       placeholder="<?php _e('Hvis du ønsker et specifikt tidspunkt, så skriv det her...', 'greatlab'); ?>">
                            </div>

                            <div class="form-group">
                                   <textarea class="form-control input--custom-focus" name="message"
                                             placeholder="<?php _e('Hvad drejer det sig om?', 'greatlab') ?>"
                                             rows="3"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="row no-gutters popup--main-body-actions">
                        <div class="col-sm col-12 order-sm-0 order-1">
                            <button type="button"
                                    class="popup--main__btn popup--main__btn--text js-btn--close"><?php _e('Annullér', 'greatlab'); ?></button>
                        </div>
                        <div class="col-sm col-12 order-sm-1 order-0">
                            <button type="button"
                                    class="popup--main__btn popup--main__btn--bg js-btn--submit"><?php _e('Book', 'greatlab'); ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
});