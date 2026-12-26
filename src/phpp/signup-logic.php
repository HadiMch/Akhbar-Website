<?php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: ' . ROOT_URL . 'signup.php');
    exit();
}

$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $_POST['createpassword'] ?? '';
$confirmPassword = $_POST['confirmpassword'] ?? '';
$avatar = $_FILES['avatar'] ?? null;

if ($firstname === '') {
    $_SESSION['signup-error'] = 'Please enter your first name.';
} elseif ($lastname === '') {
    $_SESSION['signup-error'] = 'Please enter your last name.';
} elseif ($username === '') {
    $_SESSION['signup-error'] = 'Please enter a username.';
} elseif (!$email) {
    $_SESSION['signup-error'] = 'Please enter a valid email.';
} elseif (strlen($password) < 8) {
    $_SESSION['signup-error'] = 'Password must be at least 8 characters.';
} elseif ($password !== $confirmPassword) {
    $_SESSION['signup-error'] = 'Passwords do not match.';
} elseif (!$avatar || ($avatar['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    $_SESSION['signup-error'] = 'Please select an avatar image.';
} elseif (($avatar['size'] ?? 0) > 1000000 || !is_uploaded_file($avatar['tmp_name'])) {
    $_SESSION['signup-error'] = 'Avatar must be a valid upload smaller than 1 MB.';
} else {
    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($avatar['tmp_name']);
    $extensions = ['image/png' => 'png', 'image/jpeg' => 'jpg'];
    $extension = $extensions[$mimeType] ?? null;

    if ($extension === null) {
        $_SESSION['signup-error'] = 'Avatar must be a PNG or JPEG image.';
    } else {
        try {
            $check = $connection->prepare(
                'SELECT users_id FROM users WHERE users_username = ? OR users_email = ? LIMIT 1'
            );
            $check->bind_param('ss', $username, $email);
            $check->execute();
            $check->store_result();
            $alreadyExists = $check->num_rows > 0;
            $check->close();

            if ($alreadyExists) {
                $_SESSION['signup-error'] = 'Username or email already exists.';
            } else {
                $avatarName = bin2hex(random_bytes(16)) . '.' . $extension;
                $avatarDirectory = __DIR__ . '/images/';
                if (!is_dir($avatarDirectory) &&
                    !mkdir($avatarDirectory, 0750, true) &&
                    !is_dir($avatarDirectory)) {
                    throw new RuntimeException('Unable to prepare avatar storage.');
                }

                $avatarPath = $avatarDirectory . $avatarName;
                if (!move_uploaded_file($avatar['tmp_name'], $avatarPath)) {
                    throw new RuntimeException('Unable to store avatar.');
                }

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $connection->prepare(
                    'INSERT INTO users
                     (users_firstname, users_lastname, users_username, users_email,
                      users_password, users_avatar, is_admin)
                     VALUES (?, ?, ?, ?, ?, ?, 0)'
                );
                $insert->bind_param(
                    'ssssss',
                    $firstname,
                    $lastname,
                    $username,
                    $email,
                    $passwordHash,
                    $avatarName
                );
                $insert->execute();
                $insert->close();

                $_SESSION['signup-success'] = 'Registration successful. Please sign in.';
                header('Location: ' . ROOT_URL . 'signin.php');
                exit();
            }
        } catch (mysqli_sql_exception $exception) {
            if (isset($avatarPath) && is_file($avatarPath)) {
                unlink($avatarPath);
            }
            error_log('Akhbar sign-up failed: ' . $exception->getMessage());
            $_SESSION['signup-error'] = 'Registration could not be completed.';
        } catch (RuntimeException $exception) {
            if (isset($avatarPath) && is_file($avatarPath)) {
                unlink($avatarPath);
            }
            error_log('Akhbar avatar upload failed: ' . $exception->getMessage());
            $_SESSION['signup-error'] = 'Avatar upload could not be completed.';
        }
    }
}

if (isset($_SESSION['signup-error'])) {
    $_SESSION['signup-data'] = [
        'firstname' => $firstname,
        'lastname' => $lastname,
        'username' => $username,
        'email' => $email ?: '',
    ];
    header('Location: ' . ROOT_URL . 'signup.php');
    exit();
}
