<?php
add_shortcode('section-priser-tables', function () {
    $synstype = cs_get_option('synstype');
    $attester_mv = cs_get_option('attester_mv');
    $nummerplader = cs_get_option('nummerplader');
    $supplerende_attester = cs_get_option('supplerende_attester');
    ?>
    <section class="section-priser-tables">
        <div class="container priser-list-tables">
            <h2 class="heading heading--supper"><?php echo cs_get_option('prices_title', 'Priser') ?></h2>
            <!-- 1 -->
            <div class="priser-table priser-table--4columns">
                <div class="priser-table__header bg-black">
                    <div class="row">
                        <div class="col-xs-auto col-sm-6 col-md-5 col-xl-7 priser-table--4columns__col-first">
                            <div class="m-0 text-yellow priser-table__col-pl priser-table__header__item"><?php _e('Synstype', 'greatlab') ?></div>
                        </div>
                        <div class="col-sm-1 col-md-1 offset-md-1 offset-xl-0 priser-table--4columns__col-second">
                            <div class="m-0 text-yellow priser-table__header__item"><?php _e('Syn', 'greatlab') ?></div>
                        </div>
                        <div class="col-sm-1 offset-sm-1 priser-table--4columns__col-third">
                            <div class="m-0 text-yellow priser-table__header__item"><?php _e('Omsyn', 'greatlab') ?></div>
                        </div>
                        <div class="col-12 col-sm-3 col-md-2 offset-md-1 offset-xl-0 priser-table--4columns__col-fourth"></div>
                    </div>
                </div>
                <div class="priser-table__body">
                    <?php foreach ($synstype as $item) {
                        if ($item['enabled']) { ?>
                            <div class="priser-table__body__row priser-table__body__row--has-btn">
                                <div class="row">
                                    <div class="col-xs-auto col-sm-6 col-md-5 col-xl-7 priser-table--4columns__col-first">
                                        <div class="priser-table__col-pl">
                                            <?php echo $item['title'] ?>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 col-md-1 offset-md-1 offset-xl-0 priser-table--4columns__col-second">
                                        <?php echo $item['syn'] ?>
                                    </div>
                                    <div class="col-sm-1 offset-sm-1 priser-table--4columns__col-third">
                                        <?php echo $item['omsyn'] ?>
                                    </div>
                                    <div class="col-12 col-sm-3 col-md-2 offset-md-1 offset-xl-0 priser-table--4columns__col-fourth text-center">
                                        <a href="<?php echo cs_get_option('book_url') ?>"
                                           class="btn btn--yellow"><?php _e('Book tid her', 'greatlab') ?></a>
                                    </div>
                                </div>
                            </div>

                        <?php } else { ?>
                            <div class="priser-table__body__row">
                                <div class="row">
                                    <div class="col-xs-auto col-sm-6 col-md-5 col-xl-7 priser-table--4columns__col-first">
                                        <div class="priser-table__col-pl">
                                            <?php echo $item['title'] ?>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 col-md-1 offset-md-1 offset-xl-0 priser-table--4columns__col-second">
                                        <?php echo $item['syn'] ?>
                                    </div>
                                    <div class="col-sm-1 offset-sm-1 priser-table--4columns__col-third">
                                        <?php echo $item['omsyn'] ?>
                                    </div>
                                    <div class="col-12 col-sm-3 col-md-2 offset-md-1 offset-xl-0 priser-table--4columns__col-fourth text-center"></div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
            <!-- 2 -->
            <div class="priser-table priser-table--2columns">
                <div class="priser-table__header bg-black">
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-xl-7 priser-table--2columns__col-first">
                            <div class="m-0 text-yellow priser-table__col-pl priser-table__header__item"><?php _e('Attester mv.', 'greatlab') ?>
                            </div>
                        </div>
                        <div class="col-sm-1 col-md-1 offset-sm-2 offset-md-0 offset-xl-0 priser-table--2columns__col-second">
                            <div class="m-0 text-yellow priser-table__header__item"><?php _e('Pris', 'greatlab') ?></div>
                        </div>
                    </div>
                </div>
                <div class="priser-table__body">
                    <?php foreach ($attester_mv as $item) { ?>
                        <div class="priser-table__body__row">
                            <div class="row">
                                <div class="col-sm-6 col-md-6 col-xl-7 priser-table--2columns__col-first">
                                    <div class="priser-table__col-pl">
                                        <?php echo $item['title'] ?>
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 offset-sm-2 offset-md-0 offset-xl-0 priser-table--2columns__col-second">
                                    <?php echo $item['syn'] ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <!-- 3 -->
            <div class="priser-table priser-table--3columns">
                <div class="priser-table__header bg-black">
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-xl-7 priser-table--2columns__col-first">
                            <div class="m-0 text-yellow priser-table__col-pl priser-table__header__item">
                                <?php _e('Nummerplader', 'greatlab') ?>
                            </div>
                        </div>
                        <div class="col-sm-1 col-md-1 offset-sm-2 offset-md-0 offset-xl-0 priser-table--2columns__col-second">
                            <div class="m-0 text-yellow priser-table__header__item">  <?php _e('Pris', 'greatlab') ?></div>
                        </div>
                    </div>
                </div>
                <div class="priser-table__body">
                    <?php foreach ($nummerplader as $item) { ?>
                        <div class="priser-table__body__row">
                            <div class="row">
                                <div class="col-sm-6 col-md-6 col-xl-7 priser-table--2columns__col-first">
                                    <div class="priser-table__col-pl">
                                        <?php echo $item['title'] ?>
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 offset-sm-2 offset-md-0 offset-xl-0 priser-table--2columns__col-second">
                                    <?php echo $item['syn'] ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <!-- 4 -->
            <div class="priser-table priser-table--3columns">
                <div class="priser-table__header bg-black">
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-xl-7 priser-table--2columns__col-first">
                            <div class="m-0 text-yellow priser-table__col-pl priser-table__header__item">
                                <?php _e('Supplerende
                                attester', 'greatlab') ?>
                            </div>
                        </div>
                        <div class="col-sm-1 col-md-1 offset-sm-2 offset-md-0 offset-xl-0 priser-table--2columns__col-second">
                            <div class="m-0 text-yellow priser-table__header__item"><?php _e('Pris', 'greatlab') ?></div>
                        </div>
                    </div>
                </div>
                <div class="priser-table__body">
                    <?php foreach ($supplerende_attester as $item) { ?>
                        <div class="priser-table__body__row">
                            <div class="row">
                                <div class="col-sm-6 col-md-6 col-xl-7 priser-table--2columns__col-first">
                                    <div class="priser-table__col-pl">
                                        <?php echo $item['title'] ?>
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 offset-sm-2 offset-md-0 offset-xl-0 priser-table--2columns__col-second">
                                    <?php echo $item['syn'] ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    <?php
});