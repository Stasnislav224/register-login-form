<?php

function getUsers() {
    try {
        $file = fopen('data.json', 'r') or die('Error: cant open file');
        $content = fread($file, filesize('data.json'));
        fclose($file);

        $data = json_decode($content, true);

        return $data ?? [];

    } catch (Exception $e) {
        echo $e -> getMessage();
        fclose($file);
    }
}

function updateUserDate($data) {
    try {

        if (empty($data)) {
            throw new Exception('Data not found');
            return;
        }

        if (isUserExists($data)) {
            return '<p style="color: red"> User with this email is exists <p>';
        }

        $users = getUsers();
        $users[] = $data;

        $file = fopen('data.json', 'w') or die('Error: cant create or update file');

        $content = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        fwrite($file, $content);

        fclose($file);
    } catch (Exception $e) {
        echo $e -> getMessage();

    }
}

function isUserExists($user) {
    $users = getUsers();

    for ($i = 0; $i < count($users); $i++) {
        if ($users[$i]['userName'] === $user['userName']) {
            return true;
        }
    }
    return false;
}

function register($user) {

    $_SESSION["user"] = $user;

    header("Location: userProfile.php");

    exit;

}

function login($user) {
    $users = getUsers();

    foreach($users as $u) {
        if ($u['userName'] === $user['userName']) {
            if (password_verify($user['password'], $u['password'])) {
                $_SESSION["user"] = $user;

                header("Location: userProfile.php");

                exit;
            }
        }
    }

    header("Location: registerForm.php");

    exit;

}
