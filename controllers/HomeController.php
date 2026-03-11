<?php
require_once 'models/HomeModel.php';

class HomeController{
    private $model;
    public function __construct()
    {
        $this->model= new HomeModel();
    }
    public function index(){
        $message=$this->model->getMessasge();
        $info=$this->model->getInfo();
        $contentPage = 'views/home.php';
        require_once 'views/layout.php';
    }
}