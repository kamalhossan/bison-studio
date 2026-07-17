<?php

require_once 'frontend.php';

class BootMedium extends DegaminController
{

    private $_frontend;

    public function __construct()
    {
        parent::__construct('medium');
        $this->_frontend = new FrontendMedium('medium');
    }
}

new BootMedium();
