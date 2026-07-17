<?php

class FrontendNewsletter extends DegaminController
{

    private $_model;

    public function __construct($name_module)
    {
        parent::__construct($name_module);

        $this->_model = $this->loadModel('newsletter-model');
        //add_shortcode('newsletter-form', [$this, 'get_newsletter_form']);
        add_action('wp_ajax_save_newsletter', [$this, 'save_post_newsletter']);
        add_action('wp_ajax_nopriv_save_newsletter', [$this, 'save_post_newsletter']);
    }

    public function get_newsletter_form()
    {
        $this->loadView('fr/newsletter-form');
    }

    public function save_post_newsletter()
    {
        $validate = $this->validate_post_newsletter();
        if (empty($validate)) {

            $data ['email'] = $_POST['email'];
            $data['status'] = 1;

            $newsletter = $this->_model->get_newsletter_by_email($data['email']);
            if(!$newsletter){
                if ($this->_model->save_newsletter($data)) {
                    $validate['status'] = 200;
                    $validate['message'] = 'You\'re all set! Thank you.';
                } else {
                    $validate['status'] = 300;
                    $validate['message'] = 'Request can\'t send. Please try again later.';
                }
            }else{
               $validate['status'] = 200;
               $validate['message'] = 'Your email already exists. Thank you';
            }

        } else {
            if(isset($validate['system'])){
                $validate['status'] = 300;
                $validate['message'] = $validate['system']['wp_nonce'];
            }else{
                $validate['status'] = 301;
            }
        }

        echo json_encode($validate);
        wp_die();
    }

    private function validate_post_newsletter()
    {
        $data = [];
        if (wp_verify_nonce($_POST['wp_nonce'], 'save_newsletter')) {
            if (!isset($_POST['email']) || $_POST['email'] == '' || !preg_match('/[a-z0-9!#$%&\'*+\/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&\'*+\/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?/', $_POST['email'])) {
                $data['errors']['email'] = __('Email is empty or not validate.', 'greatlab');
            }
        } else {
            $data['system']['wp_nonce'] = __('Data request not safe.', 'greatlab');
        }

        return $data;

    }
}