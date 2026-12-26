<?php 
require_once __DIR__ . '/../config/constants.php';

//get back form data if there was a registration error
$firstname = $_SESSION['signup-data']['firstname'] ?? null;
$lastname = $_SESSION['signup-data']['lastname'] ?? null;
$username = $_SESSION['signup-data']['username'] ?? null;
$email = $_SESSION['signup-data']['email'] ?? null;
$createpassword = null;
$confirmpassword = null;

// delete signup data session
unset($_SESSION['signup-data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link rel="stylesheet" href="../css/style.css">
    <title>Sign up Page</title>
</head>
<body>

<section class="form-section">
    <div class="container form-section-container">
        <h2 style="text-align: center;">Sign Up</h2>
        <?php if(isset($_SESSION['signup-error'])) : ?>
  <div class="alert-message error">
    <?= htmlspecialchars((string) $_SESSION['signup-error'], ENT_QUOTES, 'UTF-8') ;
        unset($_SESSION['signup-error']);
     ?>
  </p></div>
  <?php endif ?>
        <form action="<?= ROOT_URL ?>signup-logic.php" enctype="multipart/form-data" method="post">
            <input type="text" name="firstname" value="<?= htmlspecialchars((string) ($firstname ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="First Name">
            <input type="text" name="lastname" value="<?= htmlspecialchars((string) ($lastname ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Last Name">
            <input type="text" name="username" value="<?= htmlspecialchars((string) ($username ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Username">
            <input type="email" name="email" value="<?= htmlspecialchars((string) ($email ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Email">
            <input type="password" name="createpassword" value="<?= $createpassword ?>" placeholder="Create Password">
            <input type="password" name="confirmpassword" value="<?= $confirmpassword ?>" placeholder="Confirm Password">
            <div class="form-control">
                <label for="avatar">User Avatar</label>
                <input type="file" name="avatar" id="avatar">
            </div>
            <button type="submit" name="submit" class="btn" style="align-self: center;">Sign Up</button>
            <small>Already have an account? <a href="signin.php">Sign In</a></small>
        </form>
    </div>
</section>

</body>

</html>