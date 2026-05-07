<?php

session_start();

require 'controlData.php';


$users = getUsers();



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = [];
    $user['userName'] = htmlspecialchars($_POST['userName']);
    $user['password'] = $_POST['password'];

    login($user);
}


?>



<h2>Log in</h2>

<form action="loginForm.php" method="post">
    Login:
    <input
        type="text"
        name="userName"
        placeholder="bogdan@gmail.com"
    >

    Password:
    <input
        type="password"
        name="password"
        placeholder="********"
    >

    <input type="submit" value="Log in">

    <a href="registerForm.php">
        <button type="button">Register</button></a>
</form>