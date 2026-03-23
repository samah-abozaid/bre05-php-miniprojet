<?php

require '../models/User.php';
require  '../managers/UserManager.php';


if (isset($_GET['id'])) {

    $id =  $_GET['id'];
}
  
    $user = new User('', '', '', '');
    $user->setId($id);

    $userManager = new UserManager();
    $userManager->deleteUser($user);