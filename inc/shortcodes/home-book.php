<?php
add_shortcode('home-book', function () {
    ?>
      <section class="container home-book text-center">
        <p class="text-uppercase home-book__subtitle">BOOK ONLINE</p>
        <h2 class="text-uppercase home-book__title heading heading--supper">Book nemt og hurtigt</h2>
        <div class="row">
          <div class="col-12 col-sm-4 col-md-3 col-lg-4 col-xl-2 offset-xl-2">
            <div class="home-book__item home-book__item--first">
              <div class="item-image">
                <img src="<?php echo URL_IMAGES ?>/book-location-pin.svg" alt="Vælg synshal"  />
              </div>
              <div class="item-title">Vælg synshal</div>
              <div class="item-desc">
                Vælg et af vores 3 synshaller i henholdsvis Odense, Marslev og Langeskov.
              </div>
              <img class="d-none d-sm-none d-md-block item-dash-vector item-dash-vector--first" src="<?php echo URL_IMAGES ?>/book-dash.svg" alt="Vælg synshal dash"  />
              <img class="d-none d-sm-block d-md-none item-dash-vector item-dash-vector--first" src="<?php echo URL_IMAGES ?>/book-dash-mobile-1.svg" alt="Vælg synshal dash"  />
            </div>
          </div>
          <div class="col-12 col-sm-4 col-md-6 col-lg-4 col-xl-2 offset-xl-1">
            <div class="home-book__item home-book__item--second">
              <div class="item-image">
                <img src="<?php echo URL_IMAGES ?>/book-calendar.svg" alt="Vælg dato"  />
              </div>
              <div class="item-title">Vælg dato</div>
              <div class="item-desc">
                Indtast registrerings nummer og udfyld oplysninger om dit køretøj dernæst vælg dato.
              </div>
              <img class="d-none d-sm-none d-md-block item-dash-vector item-dash-vector--second" src="<?php echo URL_IMAGES ?>/book-dash.svg" alt="Vælg dato dash"  />
              <img class="d-none d-sm-block d-md-none item-dash-vector item-dash-vector--second" src="<?php echo URL_IMAGES ?>/book-dash-mobile-2.svg" alt="Vælg synshal dash"  />

            </div>
          </div>
          <div class="col-12 col-sm-4 col-md-3 col-lg-4 col-xl-2 offset-xl-1">
            <div class="home-book__item home-book__item--third">
              <div class="item-image">
                <img src="<?php echo URL_IMAGES ?>/book-file.svg" alt="Gem kvittering"  />
              </div>
              <div class="item-title">Gem kvittering</div>
              <div class="item-desc">
                Når du har udfyldt alle felter modtager du en kvittering på din email. Vi glæder os til at se dig.
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php
});