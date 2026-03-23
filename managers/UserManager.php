<?php

class UserManager {

    private array $users = [];
    private PDO $db;

    public function __construct() {

        $host = "db.3wa.io";
        $port = "3306";
        $dbname = "samahabozaid_userbase_poo";

        $connexionString = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

        $user = "samahabozaid";
        $password = "0090ee5530a6fe63bdb9556ba9405869";

        $this->db = new PDO(
            $connexionString,
            $user,
            $password
        );
    }

    public function getUsers(): array  {  // il renvoi un array
        return $this-> users;
    }

    public function setUsers( $users): void {
        $this->users[] = $users;
    }
//Accéder à une propriété       | `$this->propriete`          
//Accéder à une variable locale | `$variable`                 
//Modifier une propriété        | `$this->propriete = valeur` 

//*************methode loadUser:
//1-récupérer tous les utilisateur==> users
//2- parcourir users et chaque un met dans un instancee de user
//3- stocker tous les users dans  tableau
 public function loadUsers(): void {

    $query = $this->db->prepare('SELECT * FROM users');
    $query->execute();

    $rows = $query->fetchAll(PDO::FETCH_ASSOC);

    $this->users = []; // on réinitialise le tableau

    foreach ($rows as $row) {

        $userObj = new User(
            $row['username'],
            $row['email'],
            $row['password'],
            $row['role']
        );

        // si ton User a setId()
        $userObj->setId($row['id']);

        $this->users[] = $userObj;
       
    }
}
public function saveUser(User $user): void {

    $query = $this->db->prepare('
        INSERT INTO users (username, email, password, role)
        VALUES (:username, :email, :password, :role)
    ');

    $parameters = [
        'username' => $user->getUsername(),
        'email'    => $user->getEmail(),
        'password' => password_hash($user->getPassword(), PASSWORD_DEFAULT),
        'role'     => $user->getRole()
    ];

    $query->execute($parameters);

    // mettre à jour l'ID dans l'objet
    $user->setId($this->db->lastInsertId());
}

  
    public function deleteUser(User $user): void {
        
     $query = $this->db->prepare('DELETE FROM users WHERE id = :id');
      
      $parametere = [
          'id'=>$user->getId()
          ];
      
      $query->execute($parametere);
        
}

}

?>