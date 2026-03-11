<?php
// Alapértelmezett oldal
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Az oldal betöltése és az útvonalak kezelése
switch ($page) {
    case 'home':
        require_once 'HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
    case 'adminmessages':
        require_once 'ContactController.php';
        $controller = new ContactController();
        $controller->viewAdminMessages();
        break;
    case 'export':
        require_once 'controllers/ExportController.php';  // A controller elérési útja
        $controller = new ExportController();

        if ($action == 'exportPDF') {
            $controller->exportPDF();  // A PDF exportálás hívása
        } else {
            $controller->showExportPage();  // Az export oldal megjelenítése
        }
        break;
    case 'contact':
        require_once 'ContactController.php';
        $controller = new ContactController();
        $controller->sendMessage();
        break;
    case 'register':
        require_once 'UserController.php';
        $controller = new UserController();
        $controller->register();
        break;
    case 'login':
        require_once 'UserController.php';
        $controller = new UserController();
        $controller->login();
        break;
    case 'logout':
        require_once 'UserController.php';
        $controller = new UserController();
        $controller->logout();
        break;
    case 'messages':
        require_once 'MessageController.php';
        $controller = new MessageController();
        $controller->viewWall();
        break;
    case 'postMessage':
        require_once 'MessageController.php';
        $controller = new MessageController();
        $controller->postMessage();
        break;
    case 'upload':
        require_once 'PlaceController.php';
        $controller = new PlaceController();
        // Feltöltés űrlap megjelenítése
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->postPlace();
        } else {
            $controller->showUploadForm(); // Az űrlap megjelenítése, nem feltöltés
        }
        break;
    case 'places':
        require_once 'PlaceController.php';
        $controller = new PlaceController();
        // Helyek megjelenítése
        $controller->viewPlaces();
        break;

    default:
        echo "404 - Az oldal nem található!";
        break;
}
