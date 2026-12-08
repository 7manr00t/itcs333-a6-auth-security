<?php
declare(strict_types=1);
include '../src/users.php';
include '../src/csrf.php';

// Sessions: This allows the website to "remember" who you are as you move between pages
// session_start() must be at the very top of every page that needs to remember the user.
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

    if ($flag) {
        /* 3. VERIFYING THE HASH:
           We get the user by username, then password_verify() checks
           the typed password against the hash stored in the database.
        */
        $row = user_find($username);

        if ($row && password_verify($password, $row['password_hash'])) {
            // 4. New session id after login (stops session fixation)
            session_regenerate_id(true);

            // 5. Session Assignment: Storing data in $_SESSION makes it accessible in other files
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            // After login, we navigate the user to the protected page.
            header('location: dashboard.php');
            exit();
        } else {
            $message = "Invalid username or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
    <h1>Login | Sign in</h1>
    <form method="POST" action="">
        <!-- Hidden CSRF token -->
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        Username: <input type="text" name="username" required><br/>
        Password: <input type="password" name="password" required><br/>
        <button name="submit" type="submit">Login</button>
    </form>

    <?php if (isset($message)) echo $message; ?>

    <p><a href="register.php">No account? Register</a></p>
</body>
</html>