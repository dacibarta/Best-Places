<?php
class Menu
{
    // A menüpontok és azok státuszai (pl. 111: mindenki számára látható, 011: bejelentkezett felhasználónak)
    public static $menu = array(
        "home" => array("Nyitólap", "111"),
        "contact" => array("Kapcsolat", "111"),
        "upload" => array("Feltöltés", "011"),
        "places" => array("Szórakozóhelyek", "011"),
        "messages" => array("Üzenőfal", "011"),
        "login" => array("Belépés", "100"),
        "register" => array("Regisztráció", "100"),
        "adminmessages" => array("Admin üzenetek", "001"),
        "export" => array("Exportálás", "001"),
        "logout" => array("Kilépés", "011"),
    );

    public static function getMenu($currentPage)
    {
        $menuHtml = "";

        // Ellenőrizzük, hogy a felhasználó be van-e jelentkezve
        $userLoggedIn = isset($_SESSION['user_id']);

        foreach (self::$menu as $menuIndex => $menuItem) {
            // Megnézzük, hogy a menüpont státusza megfelel-e a felhasználó aktuális státuszának
            $visibility = self::checkMenuVisibility($menuItem[1], $userLoggedIn);

            if ($visibility) {
                $menuHtml .= "<a href='" . $menuIndex . "'>" . $menuItem[0] . "</a>";
            }
        }

        return $menuHtml;
    }

    private static function checkMenuVisibility($menuStatus, $userLoggedIn)
    {
        // A menüpont státusza egy háromjegyű bináris szám, ahol:
        // - 1: látható
        // - 0: nem látható
        // Az első szám a vendégeknek látható menüpontokat jelöli
        // A második szám a bejelentkezett felhasználóknak látható menüpontokat
        // A harmadik szám az admin jogokhoz szükséges menüpontokat jelöli

        if ($menuStatus == '111') {
            return true; // Mindenki számára látható
        }

        if ($menuStatus == '011' && $userLoggedIn) {
            return true; // Bejelentkezett felhasználóknak látható
        }

        if ($menuStatus == '100' && !$userLoggedIn) {
            return true; // Csak be nem jelentkezett felhasználóknak látható
        }

        if ($menuStatus == '001' && isset($_SESSION['admin']) && $_SESSION['admin'] == true) {
            return true; // Admin számára látható
        }

        return false; // Ha nem illeszkedik, nem látható
    }
}
