<?php
// controllers/PlaceController.php

require_once 'models/PlaceModel.php';

class PlaceController
{
    private $model;

    public function __construct()
    {
        $this->model = new PlaceModel();
    }

    // Hely feltöltésének megjelenítése
    public function showUploadForm($feedback = null)
    {
        $contentPage = 'views/upload.php';
        require_once 'views/layout.php';
    }

    // Hely feltöltése
    public function postPlace()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $name = $_POST['name'];
            $address = $_POST['address'];
            $image = $_FILES['image']['name']; // Feltöltött kép neve

            // Kép mentése a szerverre
            $targetDir = "uploads/";
            $targetFile = $targetDir . basename($_FILES["image"]["name"]);
            move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

            if ($this->model->savePlace($user_id, $name, $address, $image)) {
                $feedback = "Hely sikeresen elmentve!";
            } else {
                $feedback = "Hiba történt a hely mentésekor.";
            }
        }

        // Visszairányítás a feltöltési oldalra
        $this->showUploadForm($feedback ?? null);
    }

    // Helyek megjelenítése
    public function viewPlaces($feedback = null)
    {
        $places = $this->model->getAllPlaces();
        $contentPage = 'views/places.php';
        require_once 'views/layout.php';
    }
}
