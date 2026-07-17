<?php
add_shortcode('home-banner', function () {
    ?>
    <section class="home-banner">
    	<div class="container">
    		<div class="row home-banner__row align-items-center">
    			<div class="col-12 col-sm-5 col-md-6 col-lg-5 col-xl-4 home-banner__left">
    				<h1 class="heading--supper">
    					Gratis synstjek
    				</h1>
    				<div class="home-banner__desc">
    					<div>Få først tjekket bilen igennem hos <b>Authuset Fyn</b>.</div>
						Det er gratis for faste kunder!
    				</div>
    				<div class="home-banner__btns">
						<a class="btn--first btn btn--yellow">
							Book tid til syn
						</a>
						<a class="btn btn--second">
							Se mere later
						</a>
    				</div>
    			</div>
    			<div class="col-12 col-sm-7 col-md-6 col-lg-7 col-xl-8 home-banner__right">
    				<figure class="home-banner__image">
    					<img src="<?php echo URL_IMAGES ?>/home-banner.png" alt="Gratis synstjek" />
    					<div class="d-none d-sm-flex flex-column justify-content-center align-items-center box-discount bg-primary">
    						<span class="d-block box-discount__label">Bilsyn fra kun</span>
    						<span class="box-discount__value">295,-</span>
    					</div>
    				</figure>
    			</div>
    		</div>
    	</div>
    </section>

    <?php
});