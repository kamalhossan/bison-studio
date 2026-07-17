<?php

class BeProjects extends DegaminController
{
    public function __construct($name_module)
    {
        parent::__construct($name_module);
        add_action('admin_menu', array($this, 'register_menu_item'));
    }

    public function register_menu_item()
    {

    }
}

new BeProjects('d2-service');