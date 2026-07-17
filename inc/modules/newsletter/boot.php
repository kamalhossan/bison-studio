<?php
require_once 'backend.php';
require_once 'frontend.php';

class BootNewsletter extends DegaminController
{

    private $_frontend;
    private $_backend;

    public function __construct()
    {
        parent::__construct('newsletter');

        if (is_admin()) {
            $this->_backend = new BackendNewsletter('newsletter');
            if (isset($_POST) && isset($_POST['action'])) {
                $this->_frontend = new FrontendNewsletter('newsletter');
            }
        } else {
            $this->_frontend = new FrontendNewsletter('newsletter');
        }

    }
}

new BootNewsletter();