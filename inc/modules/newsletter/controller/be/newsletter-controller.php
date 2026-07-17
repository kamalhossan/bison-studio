<?php
/**
 * Created by PhpStorm.
 * User: hontr
 * Date: 12/18/2019
 * Time: 15:35
 */

class NewsletterController extends DegaminController
{
    private $_model;

    public function __construct($name_module)
    {
        parent::__construct($name_module);
        $this->_model = $this->loadModel('newsletter-model');
        $this->handel_action_url();
    }

    public function handel_action_url()
    {

        $hook = isset($_GET['hook']) ? $_GET['hook'] : ((isset($_GET['action']) && isset($_GET['action2'])) ? $_GET['action'] : '');
        // for action select
        if (strpos('-', $hook) != -1) {
            $atr_hooks = explode('-', $hook);
            $hook = $atr_hooks[0];
            $_status = $atr_hooks[1];
        }
        switch ($hook) {
            case 'update_status':
                if (isset($_GET['id']) && !empty($_GET['id']))
                    $this->_model->update_status_newsletter($_GET['id'], (isset($_GET['status']) ? $_GET['status'] : 1));
                else if (isset($_GET['ids']) && !empty($_GET['ids'])) {
                    foreach ($_GET['ids'] as $id) {
                        $this->_model->update_status_newsletter($id, (isset($_status) ? $_status : 1));
                    }
                }
                break;
            case 'delete':
                if (isset($_GET['ids']) && !empty($_GET['ids']) && count($_GET['ids']) > 1) {
                    $counter = 0;
                    foreach ($_GET['ids'] as $id) {
                        if ($this->_model->delete_newsletter($id)) {
                            $counter++;
                        }
                    }

                    if ($counter > 0) {
                        $_SESSION['flash']['success'] = true;
                        $_SESSION['flash']['message'] = $counter . ' ' . __('Subscriber removal success.', 'greatlab') . ' ' . (count($_GET['ids']) - $counter) . ' items removal fail.';
                    } else if ($counter == 0) {
                        $_SESSION['flash']['success'] = false;
                        $_SESSION['flash']['message'] = __('Can\'t remove. Please try again late.', 'greatlab');
                    }
                } else if (isset($_GET['ids']) && count($_GET['ids']) == 1) {
                    $newsletter_id = $_GET['ids'][0];
                    if ($newsletter_id) {
                        $removeOb = $this->_model->get_newsletter_by_id($newsletter_id);
                        if ($this->_model->delete_newsletter($newsletter_id)) {
                            $_SESSION['flash']['success'] = true;
                            $_SESSION['flash']['message'] = __('Subscriber ' . $removeOb['email'] . ' removal success.', 'degmain');
                        } else {
                            $_SESSION['flash']['success'] = false;
                            $_SESSION['flash']['message'] = __('Can\'t remove. Please try again late.', 'degmain');
                        }
                    }
                }

                break;
            case 'export':
                $file = wp_get_upload_dir()['path'] . "/export-newsletter-email.txt";
                $txt = fopen($file, "w") or die("Unable to open file!");

                $data['orderby'] = isset($_GET['orderby']) ? $_GET['orderby'] : 'date_added';
                $data['order'] = isset($_GET['order']) ? $_GET['order'] : 'DESC';
                $rows = $this->_model->get_newsletters($data);
                $string = '';
                foreach ($rows as $row) {
                    $string .= $row['email'] . PHP_EOL;
                }
                fwrite($txt, $string);
                fclose($txt);

                header('Content-Description: File Transfer');
                header('Content-Disposition: attachment; filename=' . basename($file));
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($file));
                header("Content-Type: text/plain");
                readfile($file);
                break;
            case 'item_delete' :
                $newsletter_id = isset($_GET['id']) ? $_GET['id'] : false;
                if ($newsletter_id) {
                    $removeOb = $this->_model->get_newsletter_by_id($newsletter_id);
                    if ($this->_model->delete_newsletter($newsletter_id)) {
                        $_SESSION['flash']['success'] = true;
                        $_SESSION['flash']['message'] = __('Subscriber ' . $removeOb['email'] . ' removal success.', 'degmain');
                    } else {
                        $_SESSION['flash']['success'] = false;
                        $_SESSION['flash']['message'] = __('Can\'t remove. Please try again late.', 'degmain');
                    }
                }
                break;
        }
        if ($_GET['action'] != -1)
        {
            wp_redirect(wp_get_referer());
            exit();
        }

    }
}