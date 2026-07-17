<?php
/**
 * Created by PhpStorm.
 * User: hontr
 * Date: 12/18/2019
 * Time: 15:35
 */

require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';

class NewsletterControllerTable extends WP_List_Table
{

    private $_title;
    private $_sortable_columns;
    public $_degamin_controller;
    public $_model;
    public $_message = [];
    private $_limit = 30;

    public function get_bulk_actions()
    {
        $actions = array(
            'delete' => __('Delete', 'degmain'),
//            'update_status-1' => __('Enabled', 'degmain'),
//            'update_status-0' => __('Disabled', 'degmain')
        );
        return $actions;
    }

    public function column_cb($item)
    {
        return sprintf(
            '<input type="checkbox" name="ids[]" value="%s" />', $item['ID']
        );
    }

    public function extra_tablenav($which)
    {
        if ($this->_model->get_newsletter_totals()) {
            echo sprintf('<a href="?page=%s&hook=%s&action=-1" class="button button-primary button-medium">%s</a>', $_GET['page'], 'export', __('Export all', 'greatlab'));
        }
    }

    public function prepare_items()
    {

        $columns = $this->get_columns();
        $hidden = array();
        $sortable = $this->get_sortable_columns();
        $this->_column_headers = array($columns, $hidden, $sortable);

        $data = [];
        if (isset($_GET['s']) && !empty($_GET['s'])) {
            $data['s'] = $_GET['s'];
        }

        if (isset($_GET['action']) && $_GET['action'] == 'filters') {
            $data['filters'][$_GET['key']] = $_GET['value'];
        }

        #sort in table data
        $data['orderby'] = isset($_GET['orderby']) ? $_GET['orderby'] : 'date_added';
        $data['order'] = isset($_GET['order']) ? $_GET['order'] : 'DESC';

        $data['limit'] = $this->_limit;
        $data['current_page'] = (($this->get_pagenum() - 1) * $data['limit']);
        $get_data = $this->_model->get_newsletters($data);
        $this->items = [];
        if (!empty($get_data)) {
            if ($get_data)
                foreach ($get_data as $data) {
                    $this->items[] = array(
                        'ID' => $data['id'],
                        'email' => sprintf('<a href="mailto:%s">%s</a>', $data['email'], $data['email']),
                        '_email' => $data['email'],
                        'status' => $data['status'] == 1 ? __('Enabled', 'degmain') : __('Disabled', 'degmain'),
                        'date_added' => date('m-d-Y H:i:s', strtotime($data['date_added'])),
//                        'action' => sprintf(
//                            '<a href="?page=%s&hook=%s&id=%s&status=%s" class="button button-%s button-medium" title="%s"><i class="fa %s" aria-hidden="true"></i></a>
//                            ', $_REQUEST['page'], 'update_status', $data['id'], ($data['status'] ? 0 : 1), ($data['status'] ? 'danger' : 'success'), (!$data['status'] ? 'Enabled' : 'Disabled'), (!$data['status'] ? 'fa-check' : 'fa-ban'))
                    );
                }
            $total_items = $this->_model->get_newsletter_totals();
            $this->set_pagination_args(array(
                'total_items' => $total_items,
                'per_page' => $this->_limit
            ));
        } else {
            $this->items = [];
        }
    }

    public function get_columns()
    {
        return $this->_title;
    }

    public function get_sortable_columns()
    {

        return $this->_sortable_columns;
    }


    public function column_email($item)
    {

        $actions = array(
            'delete' => sprintf('<a href="?page=%s&hook=%s&id=%s">%s</a>', $_GET['page'], 'item_delete', $item['ID'], __('Delete', 'degmain')),
            'send' => sprintf('<a href="mailto:%s">%s</a>', $item['_email'], __('Send mail', 'degmain'))
        );
        return sprintf('%1$s %2$s', $item['email'], $this->row_actions($actions));
    }

    public function column_default($item, $column_name)
    {
        switch ($column_name) {
            case 'no':
            case 'email':
            case 'status':
            case 'date_added':
                // case 'action':
                return $item[$column_name];
            default:
                return print_r($item, true);
        }
    }

    public function update_status($newsletter_id, $status)
    {
        if (is_array($newsletter_id)) {
            foreach ($newsletter_id as $id) {
                $this->_model->updateStatus($id, $status);
            }
        } else {
            $this->_model->updateStatus($newsletter_id, $status);
        }
        return true;
    }

    public
    function dispath()
    {
        $route = isset($_GET['action']) ? $_GET['action'] : '';
        switch ($route) {
            default :
                $this->render();
                break;
        }
    }

    public
    function render()
    {

        $this->_title = array(
            'cb' => '<input type="checkbox" />',
            'email' => __('Email', 'degmain'),
            'status' => __('Status', 'degmain'),
            'date_added' => __('Date Added', 'degmain'),
            // 'action' => __('Action', 'degmain')
        );

        $this->_sortable_columns = array(
            'no' => array('no', true),
            'email' => array('email', true),
            'status' => array('status', true),
            'date_added' => array('date_added', true),
        );
        $this->prepare_items();
        $this->_degamin_controller->be_wp_table = $this;
        $data = ['wp_table' => $this, 'page' => $_GET['page']];
        if (isset($_SESSION['flash']) && !empty($_SESSION['flash'])) {
            $data['flash'] = $_SESSION['flash'];
            unset($_SESSION['flash']);
        }

        $this->_degamin_controller->loadView('be/newsletter-table', $data);
    }

    public
    function no_items()
    {
        _e('No subscribers found.', 'degmain');
    }
}