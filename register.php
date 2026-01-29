<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    redirect_to('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');
    $user_type = 'patient';

    if ($username === '' || $email === '' || $password_raw === '' || $full_name === '') {
        $error = 'All fields are required.';
    } else {
        $exists = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' OR email='$email'");
        if ($exists && mysqli_num_rows($exists) > 0) {
            $error = 'Username or email already exists.';
        } else {
            $password = password_hash($password_raw, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password, email, user_type)
                    VALUES ('$username', '$password', '$email', '$user_type')";

            if (mysqli_query($conn, $sql)) {
                $user_id = mysqli_insert_id($conn);
                $patient_sql = "INSERT INTO patients (user_id, full_name)
                               VALUES ('$user_id', '$full_name')";
                mysqli_query($conn, $patient_sql);

                $_SESSION['success'] = 'Registration successful. Please login.';
                redirect_to('login.php');
            } else {
                $error = 'Registration failed: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="form-container">
        <h2>Create Patient Account</h2>
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
        <p style="margin-top: 15px; text-align: center;">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</body>
</html>
