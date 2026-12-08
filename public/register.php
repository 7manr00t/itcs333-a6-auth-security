<?php
declare(strict_types=1);
include '../src/users.php';
include '../src/csrf.php';

// 1. Sessions: needed to store and check the CSRF token
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Basic validation
    $flag = true;
    $message = "";

    // 2. CSRF check: the form must send back the token we gave it
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        $flag = false;
        $message = $message . "Invalid request (CSRF token) <br/>";
    }

    if (empty($username) || empty($password)) {
        $flag = false;
        $message = $message . "Some fields are empty <br/>";
    }

    if (strlen($password) < 8) {
        $flag = false;
        $message = $message . "Password must be at least 8 characters <br/>";
    }

    if ($flag) {
        /* 3. HASHING THE PASSWORD:
           user_create() uses password_hash(), so only the hash is saved
           in the database, never the real password.
        */
        if (user_create($username, $password)) {
            // After register, go to the login page
            header('location: login.php');
            exit();
        } else {
            $message = "Username already taken!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
    <h1>Register | Sign up</h1>
    <form method="POST" action="">
        <!-- Hidden CSRF token -->
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        Username: <input type="text" name="username" required><br/>
        Password: <input type="password" name="password" required><br/>
        <button name="submit" type="submit">Register</button>
    </form>

    <?php if (isset($message)) echo $message; ?>

    <p><a href="login.php">Already have an account? Login</a></p>
</body>
</html>