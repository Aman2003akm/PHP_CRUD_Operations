<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/classes/User.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $user = new User($conn);

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $dbUser = $user->findByEmail($email);

    if ($dbUser && password_verify($password, $dbUser['password'])) {
        // Login success
        $_SESSION['user_id'] = $dbUser['id'];
        $_SESSION['fullname'] = $dbUser['fullname'];
        $_SESSION['email'] = $dbUser['email'];

        header("Location: profile.php");
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        form { max-width: 400px; margin: auto; display: flex; flex-direction: column; gap: 10px; }
        input { padding: 8px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Login</h2>
    <?php if ($message): ?>
        <p class="error"><?= $message ?></p>
    <?php endif; ?>
    <form id="loginForm" method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required minlength="6">
        <button type="submit">Login</button>
    </form>

    <script>
        $("#loginForm").on("submit", function() {
            let pass = $("input[name='password']").val();
            if (pass.length < 6) {
                alert("Password must be at least 6 characters long");
                return false;
            }
            return true;
        });
    </script>
</body>
</html>
