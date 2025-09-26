<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/classes/User.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $user = new User($conn);

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $age = intval($_POST['age']);
    $profilePic = $_FILES['profile_pic'];

    // Validate inputs
    if (empty($fullname) || empty($email) || empty($password) || empty($age)) {
        $message = " All fields are required.";
    } elseif ($user->findByEmail($email)) {
        $message = " Email already exists.";
    } else {
        // Handle profile picture upload
        $picName = null;
        if ($profilePic['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (in_array($profilePic['type'], $allowedTypes) && $profilePic['size'] < 2*1024*1024) {
                $ext = pathinfo($profilePic['name'], PATHINFO_EXTENSION);
                $picName = uniqid() . "." . $ext;
                $dest = __DIR__ . "/assets/uploads/" . $picName;
                move_uploaded_file($profilePic['tmp_name'], $dest);
            } else {
                $message = "⚠️ Invalid profile picture.";
            }
        }

        if (empty($message)) {
            $userCreated = $user->create($fullname, $email, $password, $age, $picName);
            if ($userCreated) {
                $message = "✅ Signup successful! You can now <a href='login.php'>login</a>.";
            } else {
                $message = "❌ Signup failed, try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        form { max-width: 400px; margin: auto; display: flex; flex-direction: column; gap: 10px; }
        input { padding: 8px; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h2>Signup</h2>
    <?php if ($message): ?>
        <p class="<?= strpos($message, '✅') !== false ? 'success' : 'error' ?>"><?= $message ?></p>
    <?php endif; ?>
    <form id="signupForm" method="post" enctype="multipart/form-data">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required minlength="6">
        <input type="number" name="age" placeholder="Age" required min="13">
        <input type="file" name="profile_pic" accept="image/*">
        <button type="submit">Signup</button>
    </form>

    <script>
        $("#signupForm").on("submit", function() {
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
