<?php
$errors = [];
$success = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    /* ---------- VALIDATION ---------- */

    if (empty($name)) {
        $errors['name'] = "Name is required";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match";
    }

    /* ---------- JSON HANDLING ---------- */

    if (empty($errors)) {

        $file = "users.json";

        if (!file_exists($file)) {
            $errors['file'] = "users.json file not found";
        } else {

            $jsonData = file_get_contents($file);
            $users = json_decode($jsonData, true);

            if (!is_array($users)) {
                $errors['file'] = "Invalid JSON format";
            } else {

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $users[] = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashedPassword
                ];

                if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                    $success = "Registration successful!";
                } else {
                    $errors['file'] = "Failed to write to JSON file";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if ($success): ?>
    <div class="success"><?= $success ?></div>
<?php endif; ?>

<?php if (!empty($errors['file'])): ?>
    <div class="error"><?= $errors['file'] ?></div>
<?php endif; ?>

<form method="POST">

    <label>Name:</label><br>
    <input type="text" name="name">
    <div class="error"><?= $errors['name'] ?? '' ?></div><br>

    <label>Email:</label><br>
    <input type="text" name="email">
    <div class="error"><?= $errors['email'] ?? '' ?></div><br>

    <label>Password:</label><br>
    <input type="password" name="password">
    <div class="error"><?= $errors['password'] ?? '' ?></div><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password">
    <div class="error"><?= $errors['confirm_password'] ?? '' ?></div><br>

    <button type="submit" name="register">Register</button>

</form>

</body>
</html>
