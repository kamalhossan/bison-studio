<?php
add_shortcode('section-home-table', function () {
    $table_opening = cs_get_option('address_map');
    ?>
    <section class="section-home-table">
        <div class="container">
            <p class="text-uppercase section-home-table__subtitle mb-0--8 text-center">ÅBNINGSTIDER</p>
            <div class="text-uppercase heading heading--supper mb-2--8 text-center">Vi er her for dig</div>
            <p class="section-home-table__desc text-center">
                Vil du sikre dig et helt fast tidspunkt, så kan du bestille tid gennem deres online booking eller ved at ringe til en af synshallerne.
            </p>
            <div class="home-table <?php echo (count($table_opening) < 4) ? 'home-table--four-columns' : 'home-table--five-columns' ?>">
                <button class="d-md-none btn home-table__btn-control home-table__btn-control--prev">
                    <img width="24" height="24"
                         src="http://localhost:8888/nem-bilsyn/wp-content/themes/degamin/dist/public/icons/icon-arrow-sm-down.svg">
                </button>
                <button class="d-md-none btn home-table__btn-control home-table__btn-control--next">
                    <img width="24" height="24"
                         src="http://localhost:8888/nem-bilsyn/wp-content/themes/degamin/dist/public/icons/icon-arrow-sm-down.svg">
                </button>
                <?php foreach ($table_opening as $key => $item) {
                    $key_name = '';
                    switch ($key) {
                        case 1 :
                            $key_name = 'home-table__vertical-line--first';
                            break;
                        case 2 :
                            $key_name = 'home-table__vertical-line--second';
                            break;
                        case 3 :
                            $key_name = 'home-table__vertical-line--third';
                            break;
                        case 4 :
                            $key_name = 'home-table__vertical-line--fourth';
                            break;
                    }
                    ?>
                    <div class="home-table__vertical-line <?php echo $key_name; ?>"></div>
                <?php } ?>
                <!-- Meta -->
                <div class="home-table__meta table-row js-table-row">
                    <div class="table-col table-col--meta table-col--first js-table-col"></div>

                    <?php foreach ($table_opening as $key => $item) {
                        $key_name = '';
                        switch ($key) {
                            case 1 :
                            case 2 :
                                $key_name = 'table-col--second';
                                break;
                            case 3 :
                                $key_name = 'table-col--third';
                                break;
                            case 4 :
                                $key_name = 'table-col--fourth';
                                break;
                        }
                        ?>
                        <div class="table-col table-col--meta <?php echo $key_name; ?> js-table-col">
                            <div class="meta-title"><?php echo $item['title'] ?></div>
                            <div class="meta-desc">
                                <?php echo $item['address_table'] ?>
                            </div>
                            <div class="meta-number mb-2--8"> <?php echo $item['phone'] ?></div>
                            <a href="<?php echo $item['link'] ?>"
                               class="btn btn--yellow"><?php _e('Book tid til syn', 'greatlab') ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>
                <!-- Header  -->
                <div class="home-table__header">
                    <div class="table-row s-table-row">
                        <div class="table-col table-col--header table-col--left table-col--first js-table-col">
                            <?php _e('Åbningstider', 'greatlab') ?>
                        </div>
                        <div class="table-col table-col--header table-col--second js-table-col"></div>
                        <div class="table-col table-col--header table-col--third js-table-col">
                            <?php _e('Midlertidigt lukket', 'greatlab') ?>
                        </div>
                        <div class="table-col table-col--header table-col--fourth js-table-col"></div>
                        <div class="table-col table-col--header table-col--fifth js-table-col"></div>
                    </div>
                </div>
                <!-- Body -->
                <div class="home-table__body">
                    <div class="table-row table-row--body js-table-row">
                        <div class="table-col table-col--body table-col--left table-col--first js-table-col">
                            <?php _e('Mandag', 'greatlab') ?>
                        </div>
                        <?php foreach ($table_opening as $key => $item) {

                            $key_name = '';
                            switch ($key) {
                                case 1 :
                                    $key_name = 'table-col--second';
                                    break;
                                case 2 :
                                    $key_name = 'table-col--third';
                                    break;
                                case 3 :
                                    $key_name = 'table-col--fourth';
                                    break;
                                case 4 :
                                    $key_name = 'table-col--fifth';
                                    break;
                            }

                            ?>
                            <div class="table-col table-col--body <?php echo $key_name; ?> js-table-col">
                                <?php echo $item['times']['mon'] ?>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="table-row table-row--body js-table-row">

                        <div class="table-col table-col--body table-col--left table-col--first js-table-col">
                            <?php _e('Tirsdag', 'greatlab') ?>
                        </div>
                        <?php foreach ($table_opening as $key => $item) {

                            $key_name = '';
                            switch ($key) {
                                case 1 :
                                    $key_name = 'table-col--second';
                                    break;
                                case 2 :
                                    $key_name = 'table-col--third';
                                    break;
                                case 3 :
                                    $key_name = 'table-col--fourth';
                                    break;
                                case 4 :
                                    $key_name = 'table-col--fifth';
                                    break;
                            }

                            ?>
                            <div class="table-col table-col--body <?php echo $key_name; ?> js-table-col">
                                <?php echo $item['times']['tue'] ?>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="table-row table-row--body js-table-row">

                        <div class="table-col table-col--body table-col--left table-col--first js-table-col">
                            <?php _e('Onsdag', 'greatlab') ?>
                        </div>
                        <?php foreach ($table_opening as $key => $item) {

                            $key_name = '';
                            switch ($key) {
                                case 1 :
                                    $key_name = 'table-col--second';
                                    break;
                                case 2 :
                                    $key_name = 'table-col--third';
                                    break;
                                case 3 :
                                    $key_name = 'table-col--fourth';
                                    break;
                                case 4 :
                                    $key_name = 'table-col--fifth';
                                    break;
                            }

                            ?>
                            <div class="table-col table-col--body <?php echo $key_name; ?> js-table-col">
                                <?php echo $item['times']['wed'] ?>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="table-row table-row--body js-table-row">

                        <div class="table-col table-col--body table-col--left table-col--first js-table-col">
                            <?php _e('Torsdag', 'greatlab') ?>
                        </div>
                        <?php foreach ($table_opening as $key => $item) {

                            $key_name = '';
                            switch ($key) {
                                case 1 :
                                    $key_name = 'table-col--second';
                                    break;
                                case 2 :
                                    $key_name = 'table-col--third';
                                    break;
                                case 3 :
                                    $key_name = 'table-col--fourth';
                                    break;
                                case 4 :
                                    $key_name = 'table-col--fifth';
                                    break;
                            }

                            ?>
                            <div class="table-col table-col--body <?php echo $key_name; ?> js-table-col">
                                <?php echo $item['times']['thu'] ?>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="table-row table-row--body js-table-row">

                        <div class="table-col table-col--body table-col--left table-col--first js-table-col">
                            <?php _e('Fredag', 'greatlab') ?>
                        </div>
                        <?php foreach ($table_opening as $key => $item) {

                            $key_name = '';
                            switch ($key) {
                                case 1 :
                                    $key_name = 'table-col--second';
                                    break;
                                case 2 :
                                    $key_name = 'table-col--third';
                                    break;
                                case 3 :
                                    $key_name = 'table-col--fourth';
                                    break;
                                case 4 :
                                    $key_name = 'table-col--fifth';
                                    break;
                            }

                            ?>
                            <div class="table-col table-col--body <?php echo $key_name; ?> js-table-col">
                                <?php echo $item['times']['fri'] ?>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="table-row table-row--body js-table-row">

                        <div class="table-col table-col--body table-col--left table-col--first js-table-col">
                            <?php _e('Lørdag', 'greatlab') ?>
                        </div>
                        <?php foreach ($table_opening as $key => $item) {

                            $key_name = '';
                            switch ($key) {
                                case 1 :
                                    $key_name = 'table-col--second';
                                    break;
                                case 2 :
                                    $key_name = 'table-col--third';
                                    break;
                                case 3 :
                                    $key_name = 'table-col--fourth';
                                    break;
                                case 4 :
                                    $key_name = 'table-col--fifth';
                                    break;
                            }

                            ?>
                            <div class="table-col table-col--body <?php echo $key_name; ?> js-table-col">
                                <?php echo $item['times']['sat'] ?>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="table-row table-row--body js-table-row">

                        <div class="table-col table-col--body table-col--left table-col--first js-table-col">
                            <?php _e('Søndag', 'greatlab') ?>
                        </div>
                        <?php foreach ($table_opening as $key => $item) {

                            $key_name = '';
                            switch ($key) {
                                case 1 :
                                    $key_name = 'table-col--second';
                                    break;
                                case 2 :
                                    $key_name = 'table-col--third';
                                    break;
                                case 3 :
                                    $key_name = 'table-col--fourth';
                                    break;
                                case 4 :
                                    $key_name = 'table-col--fifth';
                                    break;
                            }

                            ?>
                            <div class="table-col table-col--body <?php echo $key_name; ?> js-table-col">
                                <?php echo $item['times']['sun'] ?>
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
});