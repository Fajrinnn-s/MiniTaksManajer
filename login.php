<?php
session_start();

$errors = [];

// AKUN DUMMY (hardcoded)
$dummyUser = "admin";
// hash dari password: 12345
$dummyPass = password_hash("12345", PASSWORD_DEFAULT);

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    // cek login
    if ($username === $dummyUser && password_verify($password, $dummyPass)) {
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    } else {
        $errors[] = "Username atau password salah";
    }
}
?>

<!doctype html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4" style="width: 300px;">
    <h4 class="text-center mb-3">Login</h4>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?= implode("<br>", $errors) ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username">
        <input type="password" name="password" class="form-control mb-3" placeholder="Password">
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>

    <small class="text-muted text-center d-block mt-2">
    </small>
</div>

</body>
</html>