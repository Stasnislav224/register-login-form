<?php

session_start();

require 'controlData.php';



date_default_timezone_set('Europe/Kiev');
$emailErr = $passErr = "";
$isValid = true;
$users = getUsers();



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = test_input($_POST['userName']);
    $password = test_input($_POST['userPassword']);

    if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/', $password)) {
        $passErr = 'Invalid password';
        $isValid = false;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = 'Invalid email address';
        $isValid = false;
    }

    if ($isValid) {
        $user['userName'] = $email;
        $user['password'] = password_hash($password, PASSWORD_DEFAULT);
        $user['createdAt'] = time();

        updateUserDate($user);

        register($user);
    }
}



function test_input ($data) {
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripcslashes($data);
    return $data;
}

?>

<form action="registerForm.php" method="post">
    Login:
    <input
        type="text"
        name="userName"
        placeholder="bogdan@gmail.com"
    >
    <p style='color: red'><?php echo $emailErr ?></p>


    <br>

    Password:
    <input
        type="password"
        name="userPassword"
        placeholder="********"
    >
    <p style='color: red'><?php echo $passErr ?></p>


    <a href="loginForm.php">
        <button type="button">Log in</button></a>

    <input type="submit" value="Register">
</form>