<?php
session_start();
require("../metier/DB_connector.php");
require("../metier/User.php");
require("../Dao/UserDao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idUtilCreation'], $_POST['pwdCreation'], $_POST['pwdBis'])) {
    $cnx = new DB_Connector();
    $jeton = $cnx->openConnexion();
    $userManager = new UserDao($jeton);

    $id = trim($_POST['idUtilCreation']);
    $pwd = trim($_POST['pwdCreation']);
    $pwdBis = trim($_POST['pwdBis']);

    if ($userManager->idExist($id)) {
        $_SESSION['errId'] = "Cet identifiant est déjà utilisé";
        $cnx->closeConnexion();
        header('Location: ../connexion.php');
        exit;
    }

    if ($pwd !== $pwdBis) {
        $_SESSION['errMdp'] = "Les mots de passe ne correspondent pas";
        $cnx->closeConnexion();
        header('Location: ../connexion.php');
        exit;
    }

    $newUser = new User([
        'userId' => $id,
        'userPwd' => $pwd // sera transformé en md5() dans UserDao->add()
    ]);

    if ($userManager->add($newUser)) {
		// ✅ Pas de connexion automatique
		$_SESSION['creationOk'] = "Nouvel utilisateur créé. Veuillez vous connecter.";
		$cnx->closeConnexion();
		header('Location: ../connexion.php');
		exit;
	} else {
		$_SESSION['creationNok'] = "Erreur lors de la création de l'utilisateur";
		$cnx->closeConnexion();
		header('Location: ../connexion.php');
		exit;
	}

}
?>
