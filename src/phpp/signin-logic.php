<?php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: ' . ROOT_URL . 'signin.php');
    exit();
}

$usernameEmail = trim($_POST['username_email'] ?? '');
$password = $_POST['password'] ?? '';

if ($usernameEmail === '') {
    $_SESSION['signin-error'] = 'Username or email is required.';
} elseif ($password === '') {
    $_SESSION['signin-error'] = 'Password is required.';
} else {
    try {
        $stmt = $connection->prepare(
            'SELECT users_id, users_password, is_admin
             FROM users
             WHERE users_username = ? OR users_email = ?
             LIMIT 2'
        );
        $stmt->bind_param('ss', $usernameEmail, $usernameEmail);
        $stmt->execute();
        $stmt->bind_result($userId, $storedPassword, $isAdmin);

        $found = $stmt->fetch();
        $stmt->close();

        if ($found && password_verify($password, $storedPassword)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_is_admin'] = ((int) $isAdmin === 1);
            header('Location: ' . ROOT_URL . (((int) $isAdmin === 1) ? 'admin/' : ''));
            exit();
        }

        $_SESSION['signin-error'] = 'Please check your username/email and password.';
    } catch (mysqli_sql_exception $exception) {
        error_log('Akhbar sign-in failed: ' . $exception->getMessage());
        $_SESSION['signin-error'] = 'Sign-in is temporarily unavailable.';
    }
}

$_SESSION['signin-data'] = ['username_email' => $usernameEmail];
header('Location: ' . ROOT_URL . 'signin.php');
exit();
