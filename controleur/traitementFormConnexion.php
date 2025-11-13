<?php
session_start();
require("../metier/DB_connector.php");
require("../metier/User.php");
require("../Dao/UserDao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idUtil'], $_POST['mdpUtil'])) {
    $cnx = new DB_Connector();
    $jeton = $cnx->openConnexion();

    $userManager = new UserDao($jeton);
    $userId = trim($_POST['idUtil']);
    $mdp = $_POST['mdpUtil'];

    if ($userManager->userExist($userId, $mdp)) {
        $_SESSION['id'] = $userId;
        $cnx->closeConnexion();
        header('Location: ../index.php');
        exit;
    } else {
        $_SESSION['errCnx'] = "La combinaison nom d'utilisateur/mot de passe est incorrecte";
        $cnx->closeConnexion();
        header('Location: ../connexion.php');
        exit;
    }
}
?>
