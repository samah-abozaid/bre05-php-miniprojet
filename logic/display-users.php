<?php
//1-vous allez instancier une instance de la classe UserManager
//2-puis appeler sa méthode loadUsers 
//-3-en stocker le résultat dans une variable.

require_once "./managers/UserManager.php";
require_once "./models/User.php";

$userManager = new UserManager();
$userManager->loadUsers(); // appelle la méthode
$users = $userManager->getUsers(); 
var_dump($users); // affiche tous les users
?>