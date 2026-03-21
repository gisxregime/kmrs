<?php
declare(strict_types=1);

require('config.php');

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$old = [
    'username' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['username'] = trim((string) ($_POST['username'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Invalid session token. Please refresh and try again.';
    }

    if ($old['username'] === '') {
        $errors['username'] = 'Username is required.';
    } elseif (mb_strlen($old['username']) < 3) {
        $errors['username'] = 'Username must be at least 3 characters.';
    }

    if ($old['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (mb_strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        try {
            if (username_exists($old['username'])) {
                $errors['username'] = 'That username is already taken.';
            }

            if (email_exists($old['email'])) {
                $errors['email'] = 'That email is already in use.';
            }

            if (empty($errors)) {
                create_user($old['username'], $old['email'], $password);
                flash_set('Registration successful. Please sign in.');
                redirect('login.php');
            }
        } catch (Throwable $exception) {
            $errors['general'] = 'Database connection issue. Check config.php and schema setup.';
        }
    }
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tribal Tours | Create Account</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <main class="login-shell">
        <section class="aurora"></section>

        <div class="container h-100 py-4">
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="user_card" role="region" aria-label="Sign up panel">
                    <div class="d-flex justify-content-center">
                        <div class="brand_logo_container">
                            <img src="img/logo.png" class="brand_logo" alt="Tribal Tours logo">
                        </div>
                    </div>

                    <header class="text-center mb-4 card-head">
                        <p class="eyebrow">Join Us</p>
                        <h1 class="login-title">Create your account</h1>
                        <p class="login-subtitle">Start planning your next trip with Tribal Tours.</p>
                    </header>

                    <?php if ($flash !== null): ?>
                        <div class="alert alert-warning" role="alert"><?php echo e($flash); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($errors['general'])): ?>
                        <div class="alert alert-danger" role="alert"><?php echo e((string) $errors['general']); ?></div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center form-container">
                        <form action="registration.php" method="post" class="login-form" novalidate>
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    placeholder="Username"
                                    autocomplete="username"
                                    value="<?php echo e($old['username']); ?>"
                                    required
                                >
                            </div>
                            <?php if (!empty($errors['username'])): ?>
                                <p class="field-error"><?php echo e((string) $errors['username']); ?></p>
                            <?php endif; ?>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Email"
                                    autocomplete="email"
                                    value="<?php echo e($old['email']); ?>"
                                    required
                                >
                            </div>
                            <?php if (!empty($errors['email'])): ?>
                                <p class="field-error"><?php echo e((string) $errors['email']); ?></p>
                            <?php endif; ?>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input
                                    type="password"
                                    name="password"
                                    id="reg-password"
                                    class="form-control"
                                    placeholder="Password"
                                    autocomplete="new-password"
                                    required
                                >
                                <button type="button" class="btn toggle-pass" id="toggleRegPassword" aria-label="Show password">
                                    <i class="fa-solid fa-eye" id="toggleRegPasswordIcon"></i>
                                </button>
                            </div>
                            <?php if (!empty($errors['password'])): ?>
                                <p class="field-error"><?php echo e((string) $errors['password']); ?></p>
                            <?php endif; ?>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input
                                    type="password"
                                    name="confirm_password"
                                    id="reg-confirm-password"
                                    class="form-control"
                                    placeholder="Confirm password"
                                    autocomplete="new-password"
                                    required
                                >
                                <button type="button" class="btn toggle-pass" id="toggleRegConfirmPassword" aria-label="Show password confirmation">
                                    <i class="fa-solid fa-eye" id="toggleRegConfirmPasswordIcon"></i>
                                </button>
                            </div>
                            <?php if (!empty($errors['confirm_password'])): ?>
                                <p class="field-error"><?php echo e((string) $errors['confirm_password']); ?></p>
                            <?php endif; ?>

                            <div class="d-grid mt-3 login-container">
                                <button type="submit" name="submit_register" class="btn login_btn">Create Account</button>
                            </div>

                            <div class="text-center mt-4 links">
                                <span>Already have an account?</span>
                                <a href="login.php" class="ms-1">Sign in</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function wirePasswordToggle(buttonId, inputId, iconId) {
            const button = document.getElementById(buttonId);
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (!button || !input || !icon) {
                return;
            }

            button.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            });
        }

        wirePasswordToggle('toggleRegPassword', 'reg-password', 'toggleRegPasswordIcon');
        wirePasswordToggle('toggleRegConfirmPassword', 'reg-confirm-password', 'toggleRegConfirmPasswordIcon');
    </script>
</body>
</html>
