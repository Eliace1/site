<?php
class UserDao {
    private $_db;

    public function __construct(PDO $db) {
        $this->setDb($db);
    }

    /**
     * Vérifie si un utilisateur existe avec identifiant + mot de passe
     */
   public function userExist($userId, $userPwd) {
    $stmt = $this->_db->prepare("SELECT userPwd FROM user WHERE userId = :userId");
    $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
    $stmt->execute();

    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        return md5($userPwd) === $row['userPwd'];
    }
    return false;
}


    /**
     * Vérifie si un identifiant existe déjà
     */
    public function idExist($userId) {
        $stmt = $this->_db->prepare("SELECT userId FROM user WHERE userId = :userId");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch() ? true : false;
    }

    /**
     * Récupère tous les utilisateurs
     */
    public function getList() {
        $users = [];
        $stmt = $this->_db->prepare("SELECT * FROM user");
        $stmt->execute();

        while ($donnees = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = new User($donnees);
        }
        return $users;
    }

    /**
     * Ajoute un nouvel utilisateur (mot de passe hashé)
     */
    public function add(User $user) {
		$stmt = $this->_db->prepare("INSERT INTO user(userId, userPwd) VALUES(:userId, :userPwd)");
		$stmt->bindValue(':userId', $user->getUserId(), PDO::PARAM_STR);
		$stmt->bindValue(':userPwd', md5($user->getUserPwd()), PDO::PARAM_STR);
		return $stmt->execute();
	}


    public function setDb(PDO $db) {
        $this->_db = $db;
    }
}
