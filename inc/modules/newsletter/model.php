<?php
/**
 * Created by PhpStorm.
 * User: Master
 * Date: 03/17/2019
 * Time: 01:19
 */


class NewsletterModel
{
    public function __construct()
    {
        global $wpdb;
        $this->_wpdb = $wpdb;

        $this->create_database_table();
    }

    private function remove_database_table()
    {
        $removes = [
            'DROP TABLE ' . $this->_wpdb->prefix . 'newsletter_meta',
            'DROP TABLE ' . $this->_wpdb->prefix . 'newsletter'
        ];
        foreach ($removes as $item) {
            try {
                $this->_wpdb->query($item);
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }

        update_option('active_module_newsletter', false);

    }

    private function create_database_table()
    {
        if (!get_option('active_module_newsletter')) {
            $creates = [];
            $creates[] = " CREATE TABLE " . $this->_wpdb->prefix . "newsletter (
                id BIGINT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR (150) NOT NULL,
                status int(1) NOT NULL DEFAULT 0,
                date_added datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
                )";

            $creates[] = " CREATE TABLE " . $this->_wpdb->prefix . "newsletter_meta (
                id BIGINT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                id_newsletter  BIGINT(11) UNSIGNED NOT NULL,
                meta_key VARCHAR (250) NOT NULL,
                meta_value longtext NULL,
                 CONSTRAINT pk_meta_newsletter FOREIGN KEY (id_newsletter) REFERENCES " . $this->_wpdb->prefix . "newsletter (id) ON DELETE CASCADE
                ) ";

            foreach ($creates as $item) {
                try {
                    $this->_wpdb->query($item);
                } catch (Exception $e) {
                    die($e->getMessage());
                }
            }

            update_option('active_module_newsletter', 1);
        }
    }

    public function get_newsletters($data)
    {
        $table = $this->_wpdb->prefix . 'newsletter';
        $sql = 'SELECT * FROM ' . $table;

        if (isset($data['s']) && !empty($data['s']))
            $sql .= ' Where email like \'%' . $data['s'] . '%\'';

        if (isset($data['filters'])) {
            foreach ($data['filters'] as $key => $value)
                $sql .= ' AND ' . $key . '=\'' . $value . '\'';
        }

        $sql .= ' ORDER BY ' . $data['orderby'] . ' ' . $data['order'];
        if (isset($data['limit']))
            $sql .= ' LIMIT ' . $data['current_page'] . ', ' . $data['limit'];
        try {
            $results = $this->_wpdb->get_results($sql, ARRAY_A);
        } catch (ErrorException $e) {
            die($e->getMessage());
        }

        return $results;
    }

    public function get_newsletter_by_id($newsletter_id)
    {
        $subscribe = $this->_wpdb->get_row($this->_wpdb->prepare('select * from ' . $this->_wpdb->prefix . 'newsletter where id = %d', (int)$newsletter_id), 'ARRAY_A');
        if (!empty($subscribe))
            return $subscribe;

        return false;
    }

    public function get_newsletter_by_email($email)
    {
        $subscribe = $this->_wpdb->get_row($this->_wpdb->prepare('select * from ' . $this->_wpdb->prefix . 'newsletter where email = %s', $email), ARRAY_A);
        if (!empty($subscribe))
            return $subscribe;

        return false;
    }

    public function get_newsletter_meta($newsletter_id, $meta_key, $default_value)
    {
        $sql = 'select meta_value from ' . $this->_wpdb->prefix . 'newsletter-meta where newsletter_id = ' . $newsletter_id . ' AND key_meta="' . $meta_key . '"';
        $meta_value = $this->_wpdb->get_row($this->_wpdb->prepare($sql));
        if (!empty($meta_value))
            return $meta_value;
        return $default_value;
    }

    public function save_newsletter($data)
    {
        try {
            $this->_wpdb->insert(
                $this->_wpdb->prefix . 'newsletter',
                array(
                    'email' => $data['email'],
                    'status' => $data['status']
                ),
                array(
                    '%s',
                    '%d'
                )
            );
            return true;
        } catch (ErrorException $exception) {
            return false;
        }
    }

    public function get_newsletter_totals()
    {
        try {
            $result = $this->_wpdb->get_col($this->_wpdb->prepare('select count(id) as total from ' . $this->_wpdb->prefix . 'newsletter'));
            return $result[0];
        } catch (ErrorException $e) {
            return 0;
        }
    }

    public function update_status_newsletter($id, $status)
    {
        try {
            $this->_wpdb->update($this->_wpdb->prefix . 'newsletter', ['status' => $status], ['id' => $id], ['%d'], ['%d']);
            return true;
        } catch (ErrorException $e) {
            return false;
        }
    }

    public function delete_newsletter($id)
    {
        try {
            $this->_wpdb->delete($this->_wpdb->prefix . 'newsletter', ['id' => $id], ['%d']);
            return true;
        } catch (ErrorException $e) {
            return false;
        }
    }
}