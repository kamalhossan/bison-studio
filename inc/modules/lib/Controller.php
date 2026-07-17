<?php

class DegaminController
{

    private $data;
    private $_path_module;
    public $be_wp_table;

    public function get_current_url()
    {
        return urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
    }

    public function __construct($name_module)
    {
        $this->_path_module = DIR_INIT . '/inc/modules/' . $name_module . '/';
    }

    public function loadController($file)
    {
        require_once $this->_path_module . $file . '.php';
        $class = $this->getStringClass($file);
        $controller = new $class;
        return $controller;
    }

    public function loadView($file, $data = array())
    {
        $this->data = $data;
        require $this->_path_module . 'views/' . $file . '.php';
        return true;
    }

    public function loadModel($file)
    {
        require_once $this->_path_module . 'model.php';
        $class = $this->getStringClass($file);
        $model = new $class;
        return $model;
    }

    private function getStringClass($file_name)
    {
        $ex_file = explode('/', $file_name);
        $ex = explode('-', $ex_file[(count($ex_file) - 1)]);
        $class = '';
        foreach ($ex as $str) {
            $class .= ucfirst($str);
        }
        return $class;
    }

    public function loadStyles($file_name)
    {
        return get_template_directory_uri() . '/dist/' . $file_name;
    }
}