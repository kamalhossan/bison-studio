<?php
add_shortcode('gode-rad-section-notice', function () {
    ?>
    <section class="gode-rad-section-notice bg-black">
        <div class="container gode-rad-section-notice__content">
            <div class="row align-items-center">
                <div class="col-12 col-md-8 col-lg-7 col-xl-6">
                    <h5 class="text-uppercase heading heading--supper">Husk, når du skal købe nummerplade</h5>
                    <ul class="gode-rad-section-notice__list">
                        <li>
                            <img class="svg" src="<?php echo URL_ICONS ?>/icon-check-rectangle.svg"
                                 alt="Gratis synspåmindelse"/>
                            <span>Medbring kørekort/pas</span>
                        </li>
                        <li>
                            <img class="svg" src="<?php echo URL_ICONS ?>/icon-check-rectangle.svg"
                                 alt="Gratis synspåmindelse"/>
                            <span>Tag den originale <span
                                        class="d-block d-sm-inline"> registreringsattest med</span></span>
                        </li>
                        <li>
                            <img class="svg" src="<?php echo URL_ICONS ?>/icon-check-rectangle.svg"
                                 alt="Gratis synspåmindelse"/>
                            <span>Husk eventuelt fuldmagt</span>
                        </li>
                        <li>
                            <img class="svg" src="<?php echo URL_ICONS ?>/icon-check-rectangle.svg"
                                 alt="Gratis synspåmindelse"/>
                            <span>Hvilket selskab skal der forsikres i</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <figure class="gode-rad-section-notice__image">
            <img class="d-none d-xl-block" src="<?php echo URL_IMAGES ?>/gode-rad-notice.jpg"
                 alt="Gratis synspåmindelse"/>
            <img class="d-none d-lg-block d-xl-none" src="<?php echo URL_IMAGES ?>/gode-rad-notice-lg.jpg"
                 alt="Gratis synspåmindelse"/>
            <img class="d-block d-sm-none d-md-block d-lg-none" src="<?php echo URL_IMAGES ?>/gode-rad-notice-md.jpg"
                 alt="Gratis synspåmindelse"/>
        </figure>
    </section>

    <?php
});