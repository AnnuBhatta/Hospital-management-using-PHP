<?php
$lock_file = __DIR__ . '/setup.lock';
$locked = file_exists($lock_file);
$errors = [];
$success = null;

function run_multi_query($conn, $sql)
{
    if (!mysqli_multi_query($conn, $sql)) {
        return mysqli_error($conn);
    }
    do {
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));

    if (mysqli_errno($conn)) {
        return mysqli_error($conn);
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$locked) {
    $db_host = trim($_POST['db_host'] ?? 'localhost');
    $db_user = trim($_POST['db_user'] ?? 'root');
    $db_pass = $_POST['db_pass'] ?? '';
    $db_name = trim($_POST['db_name'] ?? 'hospital_db');

    $admin_username = trim($_POST['admin_username'] ?? 'admin');
    $admin_email = trim($_POST['admin_email'] ?? 'admin@hospital.local');
    $admin_password = $_POST['admin_password'] ?? '';

    if ($db_host === '' || $db_user === '' || $db_name === '') {
        $errors[] = 'Database host, user, and name are required.';
    }
    if ($admin_username === '' || $admin_email === '' || $admin_password === '') {
        $errors[] = 'Admin username, email, and password are required.';
    }

    if (!$errors) {
        $conn = @mysqli_connect($db_host, $db_user, $db_pass);
        if (!$conn) {
            $errors[] = 'Database connection failed: ' . mysqli_connect_error();
        } else {
            if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `" . mysqli_real_escape_string($conn, $db_name) . "`")) {
                $errors[] = 'Failed to create database: ' . mysqli_error($conn);
            } elseif (!mysqli_select_db($conn, $db_name)) {
                $errors[] = 'Failed to select database: ' . mysqli_error($conn);
            } else {
                mysqli_set_charset($conn, 'utf8mb4');
                $schema_path = __DIR__ . '/database/hospital_db.sql';
                $schema_sql = @file_get_contents($schema_path);
                if ($schema_sql === false) {
                    $errors[] = 'Could not read schema file: ' . $schema_path;
                } else {
                    $schema_error = run_multi_query($conn, $schema_sql);
                    if ($schema_error) {
                        $errors[] = 'Schema import failed: ' . $schema_error;
                    }
                }

                if (!$errors) {
                    $admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
                    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, email, user_type) VALUES (?, ?, ?, 'admin')");
                    if (!$stmt) {
                        $errors[] = 'Failed to prepare admin insert: ' . mysqli_error($conn);
                    } else {
                        mysqli_stmt_bind_param($stmt, 'sss', $admin_username, $admin_hash, $admin_email);
                        if (!mysqli_stmt_execute($stmt)) {
                            $errors[] = 'Failed to create admin user: ' . mysqli_stmt_error($stmt);
                        }
                        mysqli_stmt_close($stmt);
                    }
                }

                if (!$errors && isset($_POST['seed_demo'])) {
                    $seed_path = __DIR__ . '/database/seed.sql';
                    $seed_sql = @file_get_contents($seed_path);
                    if ($seed_sql === false) {
                        $errors[] = 'Could not read seed file: ' . $seed_path;
                    } else {
                        $seed_error = run_multi_query($conn, $seed_sql);
                        if ($seed_error) {
                            $errors[] = 'Seed import failed: ' . $seed_error;
                        }
                    }
                }

                if (!$errors) {
                    $config = "<?php\n";
                    $config .= "if (session_status() === PHP_SESSION_NONE) {\n    session_start();\n}\n\n";
                    $config .= "define('DB_HOST', '" . addslashes($db_host) . "');\n";
                    $config .= "define('DB_USER', '" . addslashes($db_user) . "');\n";
                    $config .= "define('DB_PASS', '" . addslashes($db_pass) . "');\n";
                    $config .= "define('DB_NAME', '" . addslashes($db_name) . "');\n\n";
                    $config .= "$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);\n";
                    $config .= "if (!\$conn) {\n    die('Connection failed: ' . mysqli_connect_error());\n}\n\n";
                    $config .= "mysqli_set_charset(\$conn, 'utf8mb4');\n";
                    $config .= "date_default_timezone_set('Asia/Kolkata');\n";
                    $config .= "?>\n";

                    $config_path = __DIR__ . '/includes/config.php';
                    if (@file_put_contents($config_path, $config) === false) {
                        $errors[] = 'Failed to write config file: ' . $config_path;
                    } else {
                        @file_put_contents($lock_file, 'Setup completed on ' . date('Y-m-d H:i:s'));
                        $success = 'Setup completed successfully. You can now open index.php.';
                        $locked = true;
                    }
                }
            }
            mysqli_close($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
            padding: 30px;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        h1 { margin-bottom: 10px; }
        p { margin: 0 0 20px 0; }
        .field { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input[type="text"], input[type="password"], input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .row { display: flex; gap: 12px; }
        .row .field { flex: 1; }
        .btn {
            background: #2c3e50;
            color: #fff;
            border: none;
            padding: 12px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }
        .error { color: #c0392b; margin-bottom: 10px; }
        .success { color: #27ae60; margin-bottom: 10px; }
        .note { background: #f9f9f9; padding: 12px; border-radius: 6px; border: 1px solid #eee; }
        .locked { background: #fff3cd; padding: 12px; border-radius: 6px; border: 1px solid #ffeeba; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hospital Management Setup</h1>
        <p>Fill the form to create the database, tables, and admin account.</p>

        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
            <div class="note">
                For security, delete <strong>setup.php</strong> or keep the <strong>setup.lock</strong> file to prevent re-runs.
            </div>
        <?php elseif ($locked): ?>
            <div class="locked">Setup is locked. Delete <strong>setup.lock</strong> if you need to run setup again.</div>
        <?php else: ?>
            <?php foreach ($errors as $error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endforeach; ?>

            <form method="POST">
                <h3>Database Settings</h3>
                <div class="row">
                    <div class="field">
                        <label>DB Host</label>
                        <input type="text" name="db_host" value="<?php echo htmlspecialchars($_POST['db_host'] ?? 'localhost'); ?>" required>
                    </div>
                    <div class="field">
                        <label>DB Name</label>
                        <input type="text" name="db_name" value="<?php echo htmlspecialchars($_POST['db_name'] ?? 'hospital_db'); ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="field">
                        <label>DB User</label>
                        <input type="text" name="db_user" value="<?php echo htmlspecialchars($_POST['db_user'] ?? 'root'); ?>" required>
                    </div>
                    <div class="field">
                        <label>DB Password</label>
                        <input type="password" name="db_pass" value="">
                    </div>
                </div>

                <h3>Admin Account</h3>
                <div class="row">
                    <div class="field">
                        <label>Admin Username</label>
                        <input type="text" name="admin_username" value="<?php echo htmlspecialchars($_POST['admin_username'] ?? 'admin'); ?>" required>
                    </div>
                    <div class="field">
                        <label>Admin Email</label>
                        <input type="email" name="admin_email" value="<?php echo htmlspecialchars($_POST['admin_email'] ?? 'admin@hospital.local'); ?>" required>
                    </div>
                </div>
                <div class="field">
                    <label>Admin Password</label>
                    <input type="password" name="admin_password" required>
                </div>

                <div class="field">
                    <label>
                        <input type="checkbox" name="seed_demo" checked>
                        Install demo doctor/patient data
                    </label>
                </div>

                <button type="submit" class="btn">Run Setup</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
