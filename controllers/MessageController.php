<?php
// controllers/MessageController.php

require_once 'models/MessageModel.php';

class MessageController {
    private $model;

    public function __construct() {
        $this->model = new MessageModel();
    }

    // Üzenet beküldése az üzenőfalra
    public function postMessage() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $message = $_POST['message'];

            if ($this->model->saveWallMessage($user_id, $message)) {
                $feedback = "Üzenet sikeresen elmentve!";
            } else {
                $feedback = "Hiba történt az üzenet mentésekor.";
            }
        }

        $this->viewWall($feedback ?? null);
    }

    // Az üzenőfal megtekintése
    public function viewWall($feedback = null) {
        $messages = $this->model->getAllWallMessages();
        $contentPage = 'views/wall.php';
        require_once 'views/layout.php';
        // Visszaadjuk az üzeneteket és az esetleges visszajelzést
    }
}
