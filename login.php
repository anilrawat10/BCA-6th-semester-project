<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please refresh the page and try again.';
    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {

            $error = 'Please enter your email and password.';

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = 'Please enter a valid email address.';

        } else {

            try {

                $sql = "
                    SELECT
                        id,
                        name,
                        email,
                        password,
                        role,
                        status
                    FROM users
                    WHERE email = :email
                    LIMIT 1
                ";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':email' => $email
                ]);

                $user = $stmt->fetch();

                /*
                 * Use a generic error message so attackers
                 * cannot determine whether an email exists.
                 */
                if (
                    !$user ||
                    !password_verify($password, $user['password'])
                ) {

                    $error = 'Invalid email or password.';

                } elseif ($user['status'] !== USER_STATUS_ACTIVE) {

                    $error = 'Your account is not active. Please contact the administrator.';

                } else {

                    login_user($user);

                    /*
                     * Upgrade old password hashes automatically
                     * if PHP recommends a stronger hash.
                     */
                    if (password_needs_rehash(
                        $user['password'],
                        PASSWORD_DEFAULT
                    )) {

                        $newHash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $update = $pdo->prepare("
                            UPDATE users
                            SET password = :password
                            WHERE id = :id
                        ");

                        $update->execute([
                            ':password' => $newHash,
                            ':id' => $user['id']
                        ]);
                    }

                    redirect_to_dashboard();
                }

            } catch (PDOException $e) {

                error_log(
                    'Login error: ' . $e->getMessage()
                );

                $error = 'Unable to process login right now. Please try again.';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login | Gyan Kendra</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>

        body {
            min-height: 100vh;
            background: linear-gradient(
                135deg,
                #063b35,
                #087f73
            );
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.20);
        }

        .logo {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #087f73;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 30px;
        }

        .brand {
            text-align: center;
            color: #063b35;
            font-weight: 700;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .form-control {
            min-height: 48px;
            border-radius: 10px;
        }

        .input-group-text {
            background: #f5f7f7;
            border-radius: 10px 0 0 10px;
        }

        .btn-login {
            width: 100%;
            min-height: 48px;
            border: none;
            border-radius: 10px;
            background: #087f73;
            color: white;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #063b35;
            color: white;
        }

        .demo-box {
            background: #f5f7f7;
            border-radius: 10px;
            padding: 12px;
            margin-top: 20px;
            font-size: 13px;
        }

    </style>

</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>

        <h2 class="brand">
            Gyan Kendra
        </h2>

        <p class="subtitle">
            Education Management System
        </p>

        <?php if ($error): ?>

            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <?php if ($success): ?>

            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(csrf_token()) ?>"
            >

            <div class="mb-3">

                <label class="form-label">
                    Email Address
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="fa-solid fa-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="fa-solid fa-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        onclick="togglePassword()"
                    >
                        <i
                            class="fa-solid fa-eye"
                            id="passwordIcon"
                        ></i>
                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-login"
            >
                <i class="fa-solid fa-right-to-bracket"></i>
                Login
            </button>

        </form>

        <div class="demo-box">

            <strong>Development Demo Accounts</strong>

            <hr>

            <div>
                <strong>Admin</strong><br>
                Email: admin@gyankendra.edu<br>
                Password: Admin@123
            </div>

            <hr>

            <div>
                <strong>Student</strong><br>
                Email: student@gyankendra.edu<br>
                Password: Student@123
            </div>

        </div>

    </div>

</div>

<script>

function togglePassword() {

    const password = document.getElementById('password');
    const icon = document.getElementById('passwordIcon');

    if (password.type === 'password') {

        password.type = 'text';

        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');

    } else {

        password.type = 'password';

        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

</script>

</body>

</html>