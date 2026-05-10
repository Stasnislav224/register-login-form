<?php
session_start();

$user = [];

if (isset($_SESSION["user"])) {
    $user = $_SESSION["user"];
}

$email = $user['userName'];

if (isset($_POST['logout'])) {
    logout();
}

function logout() {
    unset($_SERVER['user']);

    header('Location: loginForm.php');

    exit;
}
?>

<h1>Hello <?php echo $email ?></h1>

<form action="userProfile.php" method="post">
    <button type="submit" name="logout">Log out</button>
</form>

