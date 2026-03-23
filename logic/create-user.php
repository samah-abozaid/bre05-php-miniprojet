<?php
require "../models/User.php";
require "../managers/UserManager.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'USER';

    $user = new User($username, $email, $password, $role);

    $userManager = new UserManager();
    $userManager->saveUser($user);

    echo "Utilisateur créé avec succès ! ID: " . $user->getId();
}
?>