<?php
// controllers/ContactController.php

require_once 'models/AdminMessageModel.php';

class ContactController
{
    private $model;

    public function __construct()
    {
        $this->model = new MessageModel();
    }



    public function sendMessage()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $message = $_POST['message'];

            // Üzenet tárolása
            $this->model->saveMessage($email, $phone, $message);
            header('Location: index.php?page=contact&success=1');
            exit();
        }

        $contentPage = 'views/contact.php';
        require_once 'views/layout.php';
    }

    public function viewAdminMessages()
    {
        // Csak adminisztrátor férhet hozzá

        if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
            header('Location: index.php?page=login');
            exit();
        }

        // Üzenetek lekérése
        $messages = $this->model->getAllMessages();

        // Admin üzenetek nézet megjelenítése
        $contentPage = 'views/adminmessages.php';
        require_once 'views/layout.php';
    }
}
