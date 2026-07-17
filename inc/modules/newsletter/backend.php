<?php
require_once 'controller/be/newsletter-controller.php';
class BackendNewsletter extends DegaminController
{

    private $_menu_slug = 'newsletter';
    private $_hook = '';
    private $_page = '';
    private $name_module;

    public function __construct($name_module)
    {

        $this->name_module = $name_module;
        parent::__construct($name_module);
        $this->_hook = isset($_GET['hook']) ? $_GET['hook'] : '';
        add_action('current_screen', array($this, 'dispath_hooks'), 9);

        add_action('admin_menu', array($this, 'register_menu_item'));
        $this->_page = isset($_GET['page']) ? $_GET['page'] : '';


    }

    public function dispath_hooks()
    {
        if (!isset($_GET['page']) || $_GET['page'] != $this->_menu_slug) return;
        if ((!isset($_GET['action']) && !isset($_GET['action2'])) && !isset($_GET['hook'])) return;
        switch ($this->_hook) {
            default:
                new NewsletterController($this->name_module);
                break;
        }
    }


    public function register_menu_item()
    {

        $name = __('Subscribers', 'greatlab');
        add_menu_page(__('Subscribers', 'greatlab'), $name,
            'manage_options', $this->_menu_slug, array(&$this, 'dispath_function'),
            //$this->get_ht_helper()->load_module_icons('newsletter-icon.png')
            ''
            , 2);
    }

    public function dispath_function()
    {

        switch ($this->_page) {
            default:
                $newsletter_controller_table = $this->loadController('controller/be/newsletter-controller-table');
                $newsletter_controller_table->_degamin_controller = $this;
                $newsletter_controller_table->_model = $this->loadModel('newsletter-model');
                $newsletter_controller_table->dispath();
                break;
        }
    }

}