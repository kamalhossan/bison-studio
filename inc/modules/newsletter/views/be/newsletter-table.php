<div class="wrap">
    <h1>
        <?php _e('Subscribes', 'storefront'); ?>
    </h1>
    <form method="GET">
        <input type="hidden" name="page" value="<?php echo $this->data['page']; ?>"/>
        <?php $this->be_wp_table->search_box('search', 'search_id'); ?>
    </form>
    <?php echo isset($this->data['message']) ? '<p class="message">' . $this->data['message'] . '</p>' : ''; ?>
    <?php echo isset($this->data['flash']) ? '<p class="message ' . ($this->data['flash']['success'] ? 'text-success' : 'text-danger') . '">' . $this->data['flash']['message'] . '</p>' : ''; ?>

    <form id="newsletters-filter" method="get">
        <input type="hidden" name="page" value="<?php echo $this->data['page']; ?>"/>
        <?php
        $this->be_wp_table->display();
        ?>
    </form>
</div>